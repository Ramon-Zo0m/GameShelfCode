<?php

namespace App\Http\Controllers;

use App\Enums\StatusJogo;
use App\Models\Notificacao;
use App\Services\BibliotecaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BibliotecaController extends Controller
{
    public function __construct(
        private readonly BibliotecaService $bibliotecaService
    ) {
    }

    public function index(Request $request)
    {
        $usuarioId = (int) Auth::id();

        $filtros = [
            'pesquisa' => $request->query('txtPesquisa'),
            'genero_id' => $request->query('cbxGenero'),
            'plataforma_id' => $request->query('cbxPlataforma'),
            'status' => $request->query('cbxStatus'),
            'nota' => $request->query('cbxNota'),
        ];

        $jogosBiblioteca = $this->bibliotecaService->listarPorUsuario($usuarioId, $filtros);
        $generos = $this->bibliotecaService->listarGeneros();
        $plataformas = $this->bibliotecaService->listarPlataformas();
        $statusOpcoes = StatusJogo::opcoes();

        return view('biblioteca.index', compact(
            'jogosBiblioteca',
            'generos',
            'plataformas',
            'statusOpcoes',
            'filtros'
        ));
    }

    public function reviews(Request $request)
    {
        $filtros = [
            'pesquisa' => $request->query('txtPesquisa'),
            'loja_origem' => $request->query('cbxLoja'),
            'nota' => $request->query('cbxNota'),
        ];

        $reviews = $this->bibliotecaService->listarReviews($filtros, 12);

        return view('reviews.index', compact('reviews', 'filtros'));
    }

    public function visualizarPerfil(Request $request, int $id)
    {
        $pesquisa = trim((string) $request->query('txtPesquisa', ''));
        $perfil = $this->bibliotecaService->buscarPerfilUsuario($id, $pesquisa);
        if (! $perfil) {
            abort(404);
        }

        return view('perfis.visualizar', [
            'perfilUsuario' => $perfil['usuario'],
            'estatisticas' => $perfil['estatisticas'],
            'distribuicaoNotas' => $perfil['distribuicao'],
            'jogosBiblioteca' => $perfil['jogos'],
            'reviewsUsuario' => $perfil['reviews'],
            'pesquisa' => $perfil['pesquisa'],
            'registroFavorito' => $perfil['registro_favorito'],
        ]);
    }

    public function configurarPerfil()
    {
        $usuario = $this->bibliotecaService->buscarUsuarioComFavorito((int) Auth::id());
        $opcoesFavorito = $this->bibliotecaService->listarJogosParaFavorito((int) Auth::id());

        return view('perfis.configuracoes', compact('usuario', 'opcoesFavorito'));
    }

    public function salvarPerfil(Request $request)
    {
        $validado = $request->validate([
            'txtNome' => ['nullable', 'string', 'min:2', 'max:120'],
            'txtBiografia' => ['nullable', 'string', 'max:500'],
            'cbxJogoFavorito' => ['nullable', 'integer', 'exists:jogos,id'],
        ], [
            'txtNome.min' => 'O nome deve ter ao menos 2 caracteres.',
            'txtBiografia.max' => 'A biografia pode ter no máximo 500 caracteres.',
            'cbxJogoFavorito.exists' => 'O jogo favorito selecionado não foi encontrado.',
        ]);

        $this->bibliotecaService->atualizarPerfilUsuario((int) Auth::id(), [
            'nome' => $validado['txtNome'] ?? null,
            'biografia' => $validado['txtBiografia'] ?? null,
            'jogo_favorito_id' => $validado['cbxJogoFavorito'] ?? null,
        ]);

        return redirect()
            ->route('perfis.visualizar', Auth::id())
            ->with('sucesso', 'Configurações do perfil atualizadas com sucesso!');
    }

    public function reagirReview(Request $request, int $jogoBibliotecaId)
    {
        $validado = $request->validate([
            'tipo' => ['required', 'in:like,dislike'],
        ]);

        $resultado = $this->bibliotecaService->reagirReview(
            $jogoBibliotecaId,
            (int) Auth::id(),
            $validado['tipo']
        );

        if ($request->expectsJson()) {
            return response()->json($resultado);
        }

        return back();
    }

    public function marcarNotificacaoLida(int $id)
    {
        $notificacao = Notificacao::where('usuario_id', (int) Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        if (! $notificacao->lida_em) {
            $notificacao->update(['lida_em' => now()]);
        }

        return back();
    }

    public function marcarTodasNotificacoesLidas()
    {
        Notificacao::where('usuario_id', (int) Auth::id())
            ->whereNull('lida_em')
            ->update(['lida_em' => now()]);

        return back()->with('sucesso', 'Todas as notificações foram marcadas como lidas.');
    }
}
