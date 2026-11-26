<?php

namespace App\Repositories;

use App\Enums\StatusJogo;
use App\Models\JogoBiblioteca;
use App\Models\ReviewReacao;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class BibliotecaRepository
{
    public function listarPorUsuario(int $usuarioId, array $filtros = []): Collection
    {
        $query = JogoBiblioteca::with(['jogo.genero', 'plataforma'])
            ->where('usuario_id', $usuarioId);

        if (! empty($filtros['pesquisa'])) {
            $pesquisa = trim($filtros['pesquisa']);
            $query->whereHas('jogo', function ($q) use ($pesquisa) {
                $q->where('nome', 'like', "%{$pesquisa}%");
            });
        }

        if (! empty($filtros['genero_id'])) {
            $generoId = (int) $filtros['genero_id'];
            $query->whereHas('jogo', function ($q) use ($generoId) {
                $q->where('genero_id', $generoId);
            });
        }

        if (! empty($filtros['plataforma_id'])) {
            $query->where('plataforma_id', (int) $filtros['plataforma_id']);
        }

        if (isset($filtros['status']) && $filtros['status'] !== '') {
            $status = StatusJogo::fromEntrada($filtros['status']);
            $query->where('status', $status->value);
        }

        if (isset($filtros['nota']) && $filtros['nota'] !== '') {
            $query->where('nota', '>=', (float) $filtros['nota']);
        }

        return $query->orderByDesc('updated_at')->orderByDesc('id')->get();
    }

    public function buscarPorId(int $id, int $usuarioId): JogoBiblioteca
    {
        return JogoBiblioteca::with(['jogo.genero', 'plataforma', 'usuario'])
            ->where('usuario_id', $usuarioId)
            ->where('id', $id)
            ->firstOrFail();
    }

    public function buscarPorIdPublico(int $id): ?JogoBiblioteca
    {
        return JogoBiblioteca::with(['jogo', 'usuario'])->find($id);
    }

    public function buscarPorJogoEUsuario(int $jogoId, int $usuarioId): ?JogoBiblioteca
    {
        return JogoBiblioteca::where('usuario_id', $usuarioId)
            ->where('jogo_id', $jogoId)
            ->first();
    }

    public function salvar(array $dados): JogoBiblioteca
    {
        return JogoBiblioteca::create($dados);
    }

    public function atualizar(int $id, int $usuarioId, array $dados): JogoBiblioteca
    {
        $item = $this->buscarPorId($id, $usuarioId);
        $item->update($dados);

        return $item->fresh(['jogo.genero', 'plataforma', 'usuario']);
    }

    public function deletar(int $id, int $usuarioId): bool
    {
        $item = $this->buscarPorId($id, $usuarioId);

        return (bool) $item->delete();
    }

    public function buscarEstatisticas(int $usuarioId): array
    {
        $base = JogoBiblioteca::where('usuario_id', $usuarioId);
        $mediaNota = (clone $base)->whereNotNull('nota')->avg('nota');

        return [
            'total' => (clone $base)->count(),
            'quero_jogar' => (clone $base)->where('status', StatusJogo::QUERO_JOGAR->value)->count(),
            'jogando' => (clone $base)->where('status', StatusJogo::JOGANDO->value)->count(),
            'concluidos' => (clone $base)->where('status', StatusJogo::CONCLUIDO->value)->count(),
            'abandonados' => (clone $base)->where('status', StatusJogo::ABANDONADO->value)->count(),
            'total_horas' => (int) (clone $base)->sum('horas_jogadas'),
            'media_nota' => $mediaNota !== null ? round((float) $mediaNota, 1) : null,
        ];
    }

    public function buscarEstatisticasComunidade(): array
    {
        return [
            'total_jogadores' => \App\Models\Usuario::where('is_admin', false)->count(),
            'total_jogos' => \App\Models\Jogo::count(),
            'total_reviews' => JogoBiblioteca::whereNotNull('comentario')->where('comentario', '!=', '')->count(),
            'total_horas' => (int) JogoBiblioteca::sum('horas_jogadas'),
        ];
    }

    public function buscarUltimosJogos(int $usuarioId, int $limite = 6): Collection
    {
        return JogoBiblioteca::with(['jogo.genero', 'plataforma'])
            ->where('usuario_id', $usuarioId)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit($limite)
            ->get();
    }

    public function listarReviews(array $filtros = [], int $porPagina = 12): LengthAwarePaginator
    {
        $query = JogoBiblioteca::with(['usuario', 'jogo.genero', 'plataforma'])
            ->where(function ($q) {
                $q->whereNotNull('nota')
                    ->orWhere(function ($sub) {
                        $sub->whereNotNull('comentario')->where('comentario', '!=', '');
                    });
            });

        $this->aplicarContagemReacoes($query);

        if (! empty($filtros['pesquisa'])) {
            $termo = trim($filtros['pesquisa']);
            $query->whereHas('jogo', fn ($jq) => $jq->where('nome', 'like', "%{$termo}%"));
        }

        if (! empty($filtros['loja_origem'])) {
            $loja = $filtros['loja_origem'];
            $query->whereHas('jogo', fn ($jq) => $jq->where('loja_origem', $loja));
        }

        if (isset($filtros['nota']) && $filtros['nota'] !== '') {
            $query->where('nota', '>=', (float) $filtros['nota']);
        }

        return $query->orderByDesc('updated_at')->orderByDesc('id')->paginate($porPagina)->withQueryString();
    }

    public function listarReviewsRecentes(int $limite = 6): Collection
    {
        $query = JogoBiblioteca::with(['usuario', 'jogo.genero', 'plataforma'])
            ->whereNotNull('comentario')
            ->where('comentario', '!=', '');

        $this->aplicarContagemReacoes($query);

        return $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit($limite)
            ->get();
    }

    public function listarReviewsPorJogo(int $jogoId): Collection
    {
        $query = JogoBiblioteca::with(['usuario', 'plataforma'])
            ->where('jogo_id', $jogoId)
            ->where(function ($q) {
                $q->whereNotNull('nota')
                    ->orWhere(function ($sub) {
                        $sub->whereNotNull('comentario')->where('comentario', '!=', '');
                    });
            });

        $this->aplicarContagemReacoes($query);

        return $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();
    }

    public function listarReviewsPorUsuario(int $usuarioId): Collection
    {
        $query = JogoBiblioteca::with(['jogo.genero', 'plataforma'])
            ->where('usuario_id', $usuarioId)
            ->where(function ($q) {
                $q->whereNotNull('nota')
                    ->orWhere(function ($sub) {
                        $sub->whereNotNull('comentario')->where('comentario', '!=', '');
                    });
            });

        $this->aplicarContagemReacoes($query);

        return $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();
    }

    public function toggleReacao(int $jogoBibliotecaId, int $usuarioId, string $tipo): array
    {
        JogoBiblioteca::findOrFail($jogoBibliotecaId);

        $existente = ReviewReacao::where('jogo_biblioteca_id', $jogoBibliotecaId)
            ->where('usuario_id', $usuarioId)
            ->first();

        if ($existente && $existente->tipo === $tipo) {
            $existente->delete();
            $minhaReacao = null;
        } elseif ($existente) {
            $existente->update(['tipo' => $tipo]);
            $minhaReacao = $tipo;
        } else {
            ReviewReacao::create([
                'jogo_biblioteca_id' => $jogoBibliotecaId,
                'usuario_id' => $usuarioId,
                'tipo' => $tipo,
            ]);
            $minhaReacao = $tipo;
        }

        $likes = ReviewReacao::where('jogo_biblioteca_id', $jogoBibliotecaId)
            ->where('tipo', ReviewReacao::TIPO_LIKE)
            ->count();
        $dislikes = ReviewReacao::where('jogo_biblioteca_id', $jogoBibliotecaId)
            ->where('tipo', ReviewReacao::TIPO_DISLIKE)
            ->count();

        return [
            'review_id' => $jogoBibliotecaId,
            'likes' => $likes,
            'dislikes' => $dislikes,
            'minha_reacao' => $minhaReacao,
        ];
    }

    private function aplicarContagemReacoes($query): void
    {
        $query->withCount([
            'reacoes as likes_count' => fn ($q) => $q->where('tipo', ReviewReacao::TIPO_LIKE),
            'reacoes as dislikes_count' => fn ($q) => $q->where('tipo', ReviewReacao::TIPO_DISLIKE),
        ]);

        if (Auth::id()) {
            $usuarioId = (int) Auth::id();
            $query->with([
                'reacoes' => fn ($q) => $q->where('usuario_id', $usuarioId),
            ]);
        }
    }

    public function estatisticasJogo(int $jogoId): array
    {
        $registros = JogoBiblioteca::where('jogo_id', $jogoId)->get();
        $comNota = $registros->whereNotNull('nota');

        return [
            'total_na_estante' => $registros->count(),
            'total_reviews' => $registros->filter(fn ($r) => ! empty(trim((string) $r->comentario)))->count(),
            'media_nota' => $comNota->count() > 0 ? round((float) $comNota->avg('nota'), 1) : null,
            'concluidos' => $registros->where('status', StatusJogo::CONCLUIDO)->count(),
            'jogando' => $registros->where('status', StatusJogo::JOGANDO)->count(),
            'distribuicao' => $this->montarHistogramaNotas($comNota->pluck('nota')->all()),
        ];
    }

    public function buscarDistribuicaoNotasUsuario(int $usuarioId): array
    {
        $notas = JogoBiblioteca::where('usuario_id', $usuarioId)
            ->whereNotNull('nota')
            ->pluck('nota')
            ->all();

        return $this->montarHistogramaNotas($notas);
    }

    private function montarHistogramaNotas(array $notas): array
    {
        $faixas = [
            1 => ['rotulo' => '1★', 'min' => 0.0, 'max' => 2.99, 'qtd' => 0],
            2 => ['rotulo' => '2★', 'min' => 3.0, 'max' => 4.99, 'qtd' => 0],
            3 => ['rotulo' => '3★', 'min' => 5.0, 'max' => 6.99, 'qtd' => 0],
            4 => ['rotulo' => '4★', 'min' => 7.0, 'max' => 8.99, 'qtd' => 0],
            5 => ['rotulo' => '5★', 'min' => 9.0, 'max' => 10.0, 'qtd' => 0],
        ];

        foreach ($notas as $n) {
            $valor = (float) $n;
            foreach ($faixas as $k => $f) {
                if ($valor >= $f['min'] && $valor <= $f['max']) {
                    $faixas[$k]['qtd']++;
                    break;
                }
            }
        }

        $maxQtd = max(1, max(array_column($faixas, 'qtd')));
        foreach ($faixas as $k => $f) {
            $faixas[$k]['altura'] = $f['qtd'] > 0 ? max(18, (int) round(($f['qtd'] / $maxQtd) * 100)) : 8;
        }

        return $faixas;
    }
}
