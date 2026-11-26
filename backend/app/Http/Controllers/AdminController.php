<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {
    }

    public function index(Request $request)
    {
        $filtros = [
            'tipo' => $request->query('cbxTipo'),
            'status' => $request->query('cbxStatus'),
            'pesquisa' => $request->query('txtPesquisa'),
        ];

        $reports = $this->reportService->listarReportsAdmin($filtros, 15);
        $estatisticas = $this->reportService->estatisticasAdmin();

        return view('admin.dashboard', compact('reports', 'estatisticas', 'filtros'));
    }

    public function atualizarReport(Request $request, int $id)
    {
        $dados = $request->validate([
            'cbxStatus' => 'required|in:pendente,em_analise,resolvido,rejeitado',
            'txtRespostaAdmin' => 'nullable|string|max:2000',
            'chkRemoverComentario' => 'nullable|boolean',
        ]);

        $this->reportService->moderarReport(
            $id,
            (int) Auth::id(),
            $dados['cbxStatus'],
            $dados['txtRespostaAdmin'] ?? null,
            $request->boolean('chkRemoverComentario')
        );

        return redirect()
            ->route('admin.dashboard')
            ->with('sucesso', 'Report atualizado com sucesso pela moderação.');
    }

    public function removerReview(Request $request, int $jogoBibliotecaId)
    {
        $validado = $request->validate([
            'cbxMotivoRemocao' => 'nullable|string|max:160',
            'txtDetalhesRemocao' => 'nullable|string|max:1000',
        ]);

        $base = trim((string) ($validado['cbxMotivoRemocao'] ?? ''));
        $detalhes = trim((string) ($validado['txtDetalhesRemocao'] ?? ''));

        $motivo = null;
        if ($base !== '' && $detalhes !== '') {
            $motivo = "{$base} — {$detalhes}";
        } elseif ($base !== '') {
            $motivo = $base;
        } elseif ($detalhes !== '') {
            $motivo = $detalhes;
        }

        $this->reportService->removerReviewDiretamente($jogoBibliotecaId, (int) Auth::id(), $motivo);

        return redirect()
            ->back()
            ->with('sucesso', 'Review removida e autor notificado sobre o motivo.');
    }
}
