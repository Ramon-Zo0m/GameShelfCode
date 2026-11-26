<?php

namespace App\Http\Controllers;

use App\Enums\StatusJogo;
use App\Services\BibliotecaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JogoController extends Controller
{
    public function __construct(
        private readonly BibliotecaService $bibliotecaService
    ) {
    }

    public function criar(Request $request)
    {
        $generos = $this->bibliotecaService->listarGeneros();
        $plataformas = $this->bibliotecaService->listarPlataformas();
        $statusOpcoes = StatusJogo::opcoes();
        $jogosIniciais = $this->bibliotecaService->buscarJogosParaAdicionar('', null);

        $jogoSelecionado = null;
        $plataformaSugeridaId = null;

        if ($request->filled('jogo_id')) {
            $jogoSelecionado = $this->bibliotecaService->buscarJogoCatalogo((int) $request->query('jogo_id'));
            if ($jogoSelecionado) {
                $plataformaSugeridaId = $this->bibliotecaService->sugerirPlataformaId($jogoSelecionado->loja_origem, $plataformas);
            }
        }

        return view('jogos.cadastro', compact(
            'generos',
            'plataformas',
            'statusOpcoes',
            'jogosIniciais',
            'jogoSelecionado',
            'plataformaSugeridaId'
        ));
    }

    public function buscarParaBiblioteca(Request $request)
    {
        $termo = (string) $request->query('q', '');
        $loja = $request->query('loja');

        $resultados = $this->bibliotecaService->buscarJogosParaAdicionar($termo, $loja);

        return response()->json([
            'resultados' => $resultados,
        ]);
    }

    public function detalhesParaFormulario(Request $request)
    {
        $jogoId = $request->filled('jogo_id') ? (int) $request->query('jogo_id') : null;
        $fonte = $request->query('fonte_externa');
        $externalId = $request->query('external_id');

        $detalhes = $this->bibliotecaService->obterDetalhesParaFormulario(
            $jogoId,
            $fonte,
            $externalId,
            [
                'nome' => $request->query('nome', ''),
                'capa' => $request->query('capa'),
                'descricao' => $request->query('descricao'),
                'ano_lancamento' => $request->query('ano_lancamento'),
                'desenvolvedora' => $request->query('desenvolvedora'),
                'genero' => $request->query('genero_nome', 'Ação'),
                'loja_origem' => $request->query('loja_origem'),
            ]
        );

        return response()->json($detalhes);
    }

    public function salvar(Request $request)
    {
        $dados = $this->validarFormularioJogo($request);

        $this->bibliotecaService->salvarJogoNaBiblioteca((int) Auth::id(), $dados);

        return redirect()
            ->route('biblioteca')
            ->with('sucesso', 'Jogo adicionado à sua estante com sucesso!');
    }

    public function buscarPorId(int $id)
    {
        $item = $this->bibliotecaService->buscarPorId($id, (int) Auth::id());
        $statusOpcoes = StatusJogo::opcoes();
        $estatisticasJogo = $this->bibliotecaService->estatisticasJogo($item->jogo_id);
        $reviewsJogo = $this->bibliotecaService->listarReviewsPorJogo($item->jogo_id);

        return view('jogos.visualizar', compact(
            'item',
            'statusOpcoes',
            'estatisticasJogo',
            'reviewsJogo'
        ));
    }

    public function visualizarCatalogo(int $id)
    {
        $jogo = $this->bibliotecaService->buscarJogoCatalogo($id);
        if (! $jogo) {
            abort(404);
        }

        $estatisticasJogo = $this->bibliotecaService->estatisticasJogo($jogo->id);
        $reviewsJogo = $this->bibliotecaService->listarReviewsPorJogo($jogo->id);
        $itemUsuario = Auth::check()
            ? $this->bibliotecaService->buscarPorJogoEUsuario($jogo->id, (int) Auth::id())
            : null;
        $plataformas = $this->bibliotecaService->listarPlataformas();
        $statusOpcoes = StatusJogo::opcoes();

        return view('catalogo.visualizar', compact(
            'jogo',
            'estatisticasJogo',
            'reviewsJogo',
            'itemUsuario',
            'plataformas',
            'statusOpcoes'
        ));
    }

    public function editar(int $id)
    {
        $item = $this->bibliotecaService->buscarPorId($id, (int) Auth::id());
        $generos = $this->bibliotecaService->listarGeneros();
        $plataformas = $this->bibliotecaService->listarPlataformas();
        $statusOpcoes = StatusJogo::opcoes();

        return view('jogos.editar', compact('item', 'generos', 'plataformas', 'statusOpcoes'));
    }

    public function atualizar(Request $request, int $id)
    {
        $dados = $this->validarFormularioJogo($request);

        $this->bibliotecaService->atualizarJogoNaBiblioteca($id, (int) Auth::id(), $dados);

        return redirect()
            ->route('biblioteca')
            ->with('sucesso', 'Jogo atualizado com sucesso!');
    }

    public function deletar(int $id)
    {
        $this->bibliotecaService->deletarJogoDaBiblioteca($id, (int) Auth::id());

        return redirect()
            ->route('biblioteca')
            ->with('sucesso', 'Jogo removido da sua biblioteca com sucesso!');
    }

    public function concluir(int $id)
    {
        $this->bibliotecaService->concluirJogo($id, (int) Auth::id());

        return back()->with('sucesso', 'Jogo marcado como Concluído!');
    }

    public function avaliar(Request $request, int $id)
    {
        $validados = $request->validate([
            'txtNota' => 'required|numeric|min:0|max:10',
            'txtComentario' => 'nullable|string|max:2000',
        ], [
            'txtNota.required' => 'Informe uma nota de 0 a 10.',
            'txtNota.numeric' => 'A nota deve ser numérica.',
            'txtNota.min' => 'A nota mínima é 0.',
            'txtNota.max' => 'A nota máxima é 10.',
        ]);

        $this->bibliotecaService->avaliarJogo(
            $id,
            (int) Auth::id(),
            (float) $validados['txtNota'],
            (string) ($validados['txtComentario'] ?? '')
        );

        return back()->with('sucesso', 'Review registrada com sucesso!');
    }

    public function catalogo(Request $request)
    {
        $filtros = [
            'pesquisa' => $request->query('txtPesquisa'),
            'genero_id' => $request->query('cbxGenero'),
            'loja_origem' => $request->query('cbxLoja'),
        ];

        $jogosCatalogo = $this->bibliotecaService->listarCatalogo($filtros, 18);
        $generos = $this->bibliotecaService->listarGeneros();
        $plataformas = $this->bibliotecaService->listarPlataformas();
        $statusOpcoes = StatusJogo::opcoes();

        return view('catalogo.index', compact(
            'jogosCatalogo',
            'generos',
            'plataformas',
            'statusOpcoes',
            'filtros'
        ));
    }

    public function buscarOnline(Request $request)
    {
        $termo = trim((string) $request->query('q', ''));
        $fonte = (string) $request->query('fonte', 'todos');
        $limite = min(max((int) $request->query('limite', 8), 1), 20);

        if ($termo === '' && $fonte !== 'epic') {
            return response()->json([
                'resultados' => [],
                'mensagem' => 'Digite o nome de um jogo para pesquisar na Steam ou Epic Games Store.',
            ]);
        }

        $resultados = $this->bibliotecaService->buscarJogosOnline($termo, $fonte, $limite);

        return response()->json([
            'resultados' => $resultados,
        ]);
    }

    public function importarOnline(Request $request)
    {
        $validados = $request->validate([
            'nome' => 'required|string|max:255',
            'capa' => 'nullable|string|max:500',
            'descricao' => 'nullable|string|max:2000',
            'ano_lancamento' => 'nullable|integer|min:1970|max:' . (date('Y') + 2),
            'desenvolvedora' => 'nullable|string|max:255',
            'genero' => 'nullable|string|max:100',
            'loja_origem' => 'required|string|max:60',
            'fonte_externa' => 'required|string|max:40',
            'external_id' => 'nullable|string|max:80',
            'adicionar_biblioteca' => 'nullable|boolean',
            'cbxPlataforma' => 'nullable|exists:plataformas,id',
            'cbxStatus' => 'nullable|integer|in:1,2,3,4',
        ]);

        $jogo = $this->bibliotecaService->importarJogoOnline($validados);

        if ($request->boolean('adicionar_biblioteca')) {
            $plataformaId = $validados['cbxPlataforma'] ?? $this->bibliotecaService->listarPlataformas()->first()?->id;

            if ($plataformaId) {
                $this->bibliotecaService->salvarJogoNaBiblioteca((int) Auth::id(), [
                    'jogo_id' => $jogo->id,
                    'nome' => $jogo->nome,
                    'genero_id' => $jogo->genero_id,
                    'plataforma_id' => $plataformaId,
                    'status' => $validados['cbxStatus'] ?? StatusJogo::QUERO_JOGAR->value,
                    'horas_jogadas' => 0,
                ]);
            }

            return redirect()
                ->route('biblioteca')
                ->with('sucesso', "Jogo \"{$jogo->nome}\" adicionado à sua biblioteca!");
        }

        return redirect()
            ->route('catalogo.index')
            ->with('sucesso', "Jogo \"{$jogo->nome}\" adicionado ao catálogo!");
    }

    private function validarFormularioJogo(Request $request): array
    {
        $validados = $request->validate([
            'cbxJogoCatalogo' => 'nullable|exists:jogos,id',
            'txtNome' => 'required|string|max:255',
            'txtCapa' => 'nullable|string|max:500',
            'txtDescricao' => 'nullable|string|max:2000',
            'txtAnoLancamento' => 'nullable|integer|min:1970|max:' . (date('Y') + 2),
            'txtDesenvolvedora' => 'nullable|string|max:255',
            'txtLojaOrigem' => 'nullable|string|max:60',
            'txtFonteExterna' => 'nullable|string|max:40',
            'txtExternalId' => 'nullable|string|max:80',
            'cbxGenero' => 'required|exists:generos,id',
            'cbxPlataforma' => 'required|exists:plataformas,id',
            'cbxStatus' => 'required|integer|in:1,2,3,4',
            'txtNota' => 'nullable|numeric|min:0|max:10',
            'txtHoras' => 'nullable|integer|min:0|max:100000',
            'txtComentario' => 'nullable|string|max:2000',
            'txtDataInicio' => 'nullable|date',
            'txtDataConclusao' => 'nullable|date',
        ], [
            'txtNome.required' => 'O nome do jogo é obrigatório.',
            'cbxGenero.required' => 'Selecione um gênero.',
            'cbxPlataforma.required' => 'Selecione uma plataforma.',
            'cbxStatus.required' => 'Selecione o status do jogo.',
            'txtNota.numeric' => 'A nota deve ser um número entre 0 e 10.',
            'txtNota.min' => 'A nota mínima permitida é 0.',
            'txtNota.max' => 'A nota máxima permitida é 10.',
            'txtHoras.integer' => 'As horas jogadas devem ser um número inteiro.',
            'txtHoras.min' => 'As horas jogadas não podem ser negativas.',
        ]);

        return [
            'jogo_id' => $validados['cbxJogoCatalogo'] ?? null,
            'nome' => $validados['txtNome'],
            'capa' => $validados['txtCapa'] ?? null,
            'descricao' => $validados['txtDescricao'] ?? null,
            'ano_lancamento' => $validados['txtAnoLancamento'] ?? null,
            'desenvolvedora' => $validados['txtDesenvolvedora'] ?? null,
            'loja_origem' => $validados['txtLojaOrigem'] ?? null,
            'fonte_externa' => $validados['txtFonteExterna'] ?? null,
            'external_id' => $validados['txtExternalId'] ?? null,
            'genero_id' => $validados['cbxGenero'],
            'plataforma_id' => $validados['cbxPlataforma'],
            'status' => (int) $validados['cbxStatus'],
            'nota' => $validados['txtNota'] ?? null,
            'horas_jogadas' => $validados['txtHoras'] ?? 0,
            'comentario' => $validados['txtComentario'] ?? null,
            'data_inicio' => $validados['txtDataInicio'] ?? null,
            'data_conclusao' => $validados['txtDataConclusao'] ?? null,
        ];
    }
}
