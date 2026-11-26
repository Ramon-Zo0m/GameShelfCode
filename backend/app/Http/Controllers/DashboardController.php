<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {
    }

    public function exibirDashboardPublico()
    {
        if (Auth::check()) {
            return Auth::user()->ehAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return $this->exibirExplorar();
    }

    public function exibirExplorar()
    {
        $dados = $this->dashboardService->buscarDadosDashboardPublica();

        return view('dashboard.publico', [
            'estatisticasGerais' => $dados['estatisticas_gerais'],
            'jogosPopulares' => $dados['jogos_populares'],
            'reviewsRecentes' => $dados['reviews_recentes'],
        ]);
    }

    public function exibirDashboard()
    {
        $usuarioId = (int) Auth::id();
        $usuario = Auth::user()->fresh(['jogoFavorito.genero']) ?? Auth::user();
        $registroFavorito = $this->dashboardService->buscarRegistroFavorito($usuarioId, $usuario->jogo_favorito_id);

        $estatisticas = $this->dashboardService->buscarEstatisticas($usuarioId);
        $ultimosJogos = $this->dashboardService->buscarUltimosJogos($usuarioId, 6);
        $reviewsRecentes = $this->dashboardService->buscarReviewsRecentes(6);
        $distribuicaoNotas = $this->dashboardService->buscarDistribuicaoNotas($usuarioId);

        return view('dashboard.index', compact(
            'usuario',
            'registroFavorito',
            'estatisticas',
            'ultimosJogos',
            'reviewsRecentes',
            'distribuicaoNotas'
        ));
    }
}
