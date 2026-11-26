<?php

namespace App\Services;

use App\Models\JogoBiblioteca;
use App\Repositories\BibliotecaRepository;
use App\Repositories\JogoRepository;
use Illuminate\Database\Eloquent\Collection;

class DashboardService
{
    public function __construct(
        private readonly BibliotecaRepository $bibliotecaRepository,
        private readonly JogoRepository $jogoRepository
    ) {
    }

    public function buscarEstatisticas(int $usuarioId): array
    {
        return $this->bibliotecaRepository->buscarEstatisticas($usuarioId);
    }

    public function buscarUltimosJogos(int $usuarioId, int $limite = 6): Collection
    {
        return $this->bibliotecaRepository->buscarUltimosJogos($usuarioId, $limite);
    }

    public function buscarReviewsRecentes(int $limite = 6): Collection
    {
        return $this->bibliotecaRepository->listarReviewsRecentes($limite);
    }

    public function buscarDistribuicaoNotas(int $usuarioId): array
    {
        return $this->bibliotecaRepository->buscarDistribuicaoNotasUsuario($usuarioId);
    }

    public function buscarRegistroFavorito(int $usuarioId, ?int $jogoId): ?JogoBiblioteca
    {
        if (! $jogoId) {
            return null;
        }

        return $this->bibliotecaRepository->buscarPorJogoEUsuario($jogoId, $usuarioId);
    }

    public function buscarDadosDashboardPublica(): array
    {
        return [
            'estatisticas_gerais' => $this->bibliotecaRepository->buscarEstatisticasComunidade(),
            'jogos_populares' => $this->jogoRepository->listarPopulares(8),
            'reviews_recentes' => $this->bibliotecaRepository->listarReviewsRecentes(6),
        ];
    }
}
