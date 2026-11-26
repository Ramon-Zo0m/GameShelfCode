<?php

namespace App\Services;

use App\Models\Notificacao;
use App\Models\Report;
use App\Repositories\BibliotecaRepository;
use App\Repositories\ReportRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ReportService
{
    public function __construct(
        private readonly ReportRepository $reportRepository,
        private readonly BibliotecaRepository $bibliotecaRepository
    ) {
    }

    public function criarReportReview(int $usuarioId, int $jogoBibliotecaId, string $motivo, string $descricao): Report
    {
        $review = $this->bibliotecaRepository->buscarPorIdPublico($jogoBibliotecaId);
        if (! $review) {
            throw new InvalidArgumentException('A review informada não foi encontrada.');
        }

        $report = $this->reportRepository->salvar([
            'usuario_id' => $usuarioId,
            'jogo_biblioteca_id' => $review->id,
            'tipo' => 'review',
            'motivo' => trim($motivo),
            'descricao' => trim($descricao),
            'pagina_url' => '/catalogo/' . $review->jogo_id,
            'status' => 'pendente',
        ]);

        Log::info('Nova denúncia de review registrada.', [
            'report_id' => $report->id,
            'usuario_id' => $usuarioId,
            'jogo_biblioteca_id' => $review->id,
        ]);

        return $report;
    }

    public function criarReportBug(
        int $usuarioId,
        string $tipo,
        string $motivo,
        string $descricao,
        ?string $paginaUrl = null
    ): Report {
        $tipoValido = in_array($tipo, ['bug', 'sugestao'], true) ? $tipo : 'bug';

        $report = $this->reportRepository->salvar([
            'usuario_id' => $usuarioId,
            'jogo_biblioteca_id' => null,
            'tipo' => $tipoValido,
            'motivo' => trim($motivo),
            'descricao' => trim($descricao),
            'pagina_url' => $paginaUrl ? trim($paginaUrl) : null,
            'status' => 'pendente',
        ]);

        Log::info('Novo reporte técnico registrado.', [
            'report_id' => $report->id,
            'usuario_id' => $usuarioId,
            'tipo' => $tipoValido,
        ]);

        return $report;
    }

    public function listarReportsAdmin(array $filtros = [], int $porPagina = 15): LengthAwarePaginator
    {
        return $this->reportRepository->listarTodos($filtros, $porPagina);
    }

    public function estatisticasAdmin(): array
    {
        return $this->reportRepository->buscarEstatisticas();
    }

    public function listarMeusReports(int $usuarioId): Collection
    {
        return $this->reportRepository->listarPorUsuario($usuarioId);
    }

    public function moderarReport(
        int $reportId,
        int $adminId,
        string $status,
        ?string $respostaAdmin = null,
        bool $removerComentarioReview = false
    ): Report {
        $report = $this->reportRepository->buscarPorId($reportId);

        if ($removerComentarioReview && $report->jogoBiblioteca) {
            $reviewAlvo = $report->jogoBiblioteca;
            $trechoOriginal = $reviewAlvo->comentario;
            $jogoNome = $reviewAlvo->jogo->nome ?? 'Jogo';

            $detalheMotivo = $respostaAdmin !== null && trim($respostaAdmin) !== ''
                ? "{$report->motivo} — " . trim($respostaAdmin)
                : $report->motivo;

            Notificacao::create([
                'usuario_id' => $reviewAlvo->usuario_id,
                'admin_id' => $adminId,
                'jogo_nome' => $jogoNome,
                'tipo' => 'review_removida',
                'titulo' => 'Sua review foi removida pela moderação',
                'motivo' => $detalheMotivo,
                'trecho_review' => ! empty($trechoOriginal) ? Str::limit($trechoOriginal, 180) : null,
            ]);

            $reviewAlvo->reacoes()->delete();
            $reviewAlvo->update([
                'nota' => null,
                'comentario' => null,
            ]);
            $status = 'resolvido';
        }

        $dadosAtualizacao = [
            'status' => $status,
            'resposta_admin' => $respostaAdmin !== null && trim($respostaAdmin) !== '' ? trim($respostaAdmin) : $report->resposta_admin,
            'admin_id' => $adminId,
            'resolvido_em' => in_array($status, ['resolvido', 'rejeitado'], true) ? now() : null,
        ];

        $atualizado = $this->reportRepository->atualizar($report, $dadosAtualizacao);

        Log::info('Report moderado pelo administrador.', [
            'report_id' => $atualizado->id,
            'admin_id' => $adminId,
            'status' => $atualizado->status,
            'comentario_removido' => $removerComentarioReview,
        ]);

        return $atualizado;
    }

    public function removerReviewDiretamente(int $jogoBibliotecaId, int $adminId, ?string $motivo = null): void
    {
        $review = $this->bibliotecaRepository->buscarPorIdPublico($jogoBibliotecaId);
        if (! $review) {
            abort(404);
        }

        $jogoNome = $review->jogo->nome ?? 'Jogo';
        $trechoOriginal = $review->comentario;
        $motivoFinal = trim((string) $motivo) !== ''
            ? trim((string) $motivo)
            : 'Review removida pela moderação por violar as diretrizes da comunidade.';

        Notificacao::create([
            'usuario_id' => $review->usuario_id,
            'admin_id' => $adminId,
            'jogo_nome' => $jogoNome,
            'tipo' => 'review_removida',
            'titulo' => 'Sua review foi removida pela moderação',
            'motivo' => $motivoFinal,
            'trecho_review' => ! empty($trechoOriginal) ? Str::limit($trechoOriginal, 180) : null,
        ]);

        $review->reacoes()->delete();
        $review->update([
            'nota' => null,
            'comentario' => null,
        ]);

        Report::where('jogo_biblioteca_id', $review->id)
            ->whereIn('status', ['pendente', 'em_analise'])
            ->update([
                'status' => 'resolvido',
                'admin_id' => $adminId,
                'resposta_admin' => $motivoFinal,
                'resolvido_em' => now(),
            ]);

        Log::info('Review removida diretamente pelo administrador.', [
            'jogo_biblioteca_id' => $review->id,
            'admin_id' => $adminId,
            'motivo' => $motivoFinal,
        ]);
    }
}
