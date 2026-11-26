@extends('layouts.app')

@section('titulo', 'Adicionar Jogo')

@section('conteudo')
<section class="caixa">
    <div class="titulo">
        <span>ADICIONAR JOGO À BIBLIOTECA</span>
        <button type="button" id="btnModoManual" class="botao botao_secundario botao_pequeno">
            @include('partials.icone', ['nome' => 'edit', 'tamanho' => 14]) Preencher / Editar Manualmente
        </button>
    </div>
    <p class="subtitulo">
        Pesquise qualquer jogo (PlayStation 5, Steam, Epic Games e mais) e clique no card para preencher capa, descrição, gênero e plataforma automaticamente.
    </p>

    <div class="barra_busca_unificada">
        <div class="busca_unificada_topo">
            <input
                type="text"
                id="txtBuscaJogo"
                placeholder="Digite o nome do jogo (ex: Elden Ring, Spider-Man, Batman, Alan Wake, Mario)..."
                autocomplete="off"
            >
            <div class="filtros_loja_pills" role="group" aria-label="Filtrar por loja">
                <button type="button" class="loja_pill ativo" data-loja="">Todos</button>
                <button type="button" class="loja_pill" data-loja="PlayStation 5">PS5</button>
                <button type="button" class="loja_pill" data-loja="Steam">Steam</button>
                <button type="button" class="loja_pill" data-loja="Epic Games">Epic</button>
            </div>
        </div>
        <div id="statusBuscaJogo" class="texto_ajuda" style="margin-top:8px;">
            Pesquise qualquer título e clique no card para preencher os dados automaticamente.
        </div>

        <div id="gradeSelecaoJogos" class="grade_selecao_jogos">
            @foreach ($jogosIniciais as $j)
                <button
                    type="button"
                    class="card_selecao_jogo {{ $jogoSelecionado && $jogoSelecionado->id === $j['jogo_id'] ? 'selecionado' : '' }}"
                    data-jogo-id="{{ $j['jogo_id'] }}"
                    data-nome="{{ $j['nome'] }}"
                    data-capa="{{ $j['capa'] }}"
                    data-descricao="{{ $j['descricao'] }}"
                    data-ano="{{ $j['ano_lancamento'] }}"
                    data-desenvolvedora="{{ $j['desenvolvedora'] }}"
                    data-genero-id="{{ $j['genero_id'] }}"
                    data-genero-nome="{{ $j['genero_nome'] }}"
                    data-loja="{{ $j['loja_origem'] }}"
                    data-fonte="{{ $j['fonte_externa'] }}"
                    data-external-id="{{ $j['external_id'] }}"
                    data-plataforma-id="{{ $j['plataforma_sugerida_id'] }}"
                >
                    <div class="sel_capa">
                        <img
                            src="{{ $j['capa'] ?: '/images/capa-padrao.svg' }}"
                            alt="{{ $j['nome'] }}"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
                        >
                        <span class="sel_loja">{{ $j['loja_origem'] }}</span>
                    </div>
                    <div class="sel_info">
                        <span class="sel_titulo" title="{{ $j['nome'] }}">{{ $j['nome'] }}</span>
                        <span class="sel_sub">{{ $j['ano_lancamento'] ?? '-' }} • {{ $j['genero_nome'] }}</span>
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</section>

<section class="caixa">
    <form action="{{ route('jogos.salvar') }}" method="POST" onsubmit="return validarFormularioJogo(this);">
        @csrf

        <input type="hidden" id="cbxJogoCatalogo" name="cbxJogoCatalogo" value="{{ old('cbxJogoCatalogo', $jogoSelecionado?->id) }}">
        <input type="hidden" id="txtLojaOrigem" name="txtLojaOrigem" value="{{ old('txtLojaOrigem', $jogoSelecionado?->loja_origem) }}">
        <input type="hidden" id="txtFonteExterna" name="txtFonteExterna" value="{{ old('txtFonteExterna', $jogoSelecionado?->fonte_externa) }}">
        <input type="hidden" id="txtExternalId" name="txtExternalId" value="{{ old('txtExternalId', $jogoSelecionado?->external_id) }}">

        <div
            id="cardJogoSelecionado"
            class="jogo_selecionado_card"
            style="{{ old('txtNome', $jogoSelecionado?->nome) ? '' : 'display:none;' }}"
        >
            <div class="sel_resumo_poster">
                <img
                    id="imgPreviewCapa"
                    src="{{ old('txtCapa', $jogoSelecionado?->capa) ?: '/images/capa-padrao.svg' }}"
                    alt="Capa do jogo selecionado"
                    onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
                >
            </div>
            <div class="sel_resumo_corpo">
                <div class="sel_resumo_badges">
                    <span id="badgeLojaSelecionada" class="sel_badge">{{ old('txtLojaOrigem', $jogoSelecionado?->loja_origem) ?: 'Catálogo' }}</span>
                    <span id="badgeGeneroSelecionado" class="sel_badge">{{ $jogoSelecionado?->genero?->nome ?? 'Gênero' }}</span>
                    <span id="badgeAnoSelecionado" class="sel_badge">{{ old('txtAnoLancamento', $jogoSelecionado?->ano_lancamento) ?: '-' }}</span>
                </div>
                <h2 id="tituloJogoSelecionado">{{ old('txtNome', $jogoSelecionado?->nome) }}</h2>
                <p id="devJogoSelecionado" class="sel_resumo_dev">
                    {{ old('txtDesenvolvedora', $jogoSelecionado?->desenvolvedora) ?: 'Estúdio não informado' }}
                </p>
                <p id="descJogoSelecionado" class="sel_resumo_desc">
                    {{ old('txtDescricao', $jogoSelecionado?->descricao) ?: 'Sem sinopse cadastrada.' }}
                </p>
            </div>
        </div>

        <div
            id="blocoDadosTecnicosJogo"
            class="formulario_grid"
            style="margin-bottom: 18px; {{ old('txtNome', $jogoSelecionado?->nome) ? 'display:none;' : '' }}"
        >
            <div class="campo_grupo">
                <label for="txtNome">Nome do Jogo *</label>
                <input
                    type="text"
                    id="txtNome"
                    name="txtNome"
                    value="{{ old('txtNome', $jogoSelecionado?->nome) }}"
                    placeholder="Selecione um jogo acima ou digite o nome"
                    required
                >
            </div>

            <div class="campo_grupo">
                <label for="cbxGenero">Gênero *</label>
                <select id="cbxGenero" name="cbxGenero" required>
                    <option value="">Selecione...</option>
                    @foreach ($generos as $genero)
                        <option value="{{ $genero->id }}" {{ old('cbxGenero', $jogoSelecionado?->genero_id) == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="campo_grupo">
                <label for="txtDesenvolvedora">Desenvolvedora</label>
                <input
                    type="text"
                    id="txtDesenvolvedora"
                    name="txtDesenvolvedora"
                    value="{{ old('txtDesenvolvedora', $jogoSelecionado?->desenvolvedora) }}"
                    placeholder="Ex: Santa Monica Studio"
                >
            </div>

            <div class="campo_grupo">
                <label for="txtAnoLancamento">Ano de Lançamento</label>
                <input
                    type="number"
                    id="txtAnoLancamento"
                    name="txtAnoLancamento"
                    min="1970"
                    max="{{ date('Y') + 2 }}"
                    value="{{ old('txtAnoLancamento', $jogoSelecionado?->ano_lancamento) }}"
                >
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtCapa">URL da Imagem de Capa</label>
                <input
                    type="url"
                    id="txtCapa"
                    name="txtCapa"
                    value="{{ old('txtCapa', $jogoSelecionado?->capa) }}"
                    placeholder="https://..."
                >
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtDescricao">Descrição do Jogo</label>
                <textarea id="txtDescricao" name="txtDescricao" placeholder="Sinopse ou detalhes do título...">{{ old('txtDescricao', $jogoSelecionado?->descricao) }}</textarea>
            </div>
        </div>

        <div class="secao_cabecalho">
            <h2>Seu Registro na Estante</h2>
        </div>

        <div class="formulario_grid">
            <div class="campo_grupo">
                <label for="cbxPlataforma">Plataforma Jogada *</label>
                <select id="cbxPlataforma" name="cbxPlataforma" required>
                    <option value="">Selecione...</option>
                    @foreach ($plataformas as $plataforma)
                        <option
                            value="{{ $plataforma->id }}"
                            {{ old('cbxPlataforma', $plataformaSugeridaId) == $plataforma->id ? 'selected' : '' }}
                        >
                            {{ $plataforma->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="campo_grupo">
                <label for="cbxStatus">Status na Estante *</label>
                <select id="cbxStatus" name="cbxStatus" required>
                    @foreach ($statusOpcoes as $valor => $rotulo)
                        <option value="{{ $valor }}" {{ old('cbxStatus', 1) == $valor ? 'selected' : '' }}>
                            {{ $rotulo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="campo_grupo">
                <label for="txtNota">Sua Nota (0 a 10)</label>
                <div id="seletorEstrelas" class="seletor_estrelas_form" aria-label="Selecionar nota por estrelas">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" class="estrela_btn" data-estrela="{{ $i }}" title="{{ $i * 2 }} / 10">★</button>
                    @endfor
                </div>
                <input
                    type="number"
                    id="txtNota"
                    name="txtNota"
                    step="0.1"
                    min="0"
                    max="10"
                    value="{{ old('txtNota') }}"
                    placeholder="Ex: 9.5"
                >
            </div>

            <div class="campo_grupo">
                <label for="txtHoras">Horas Jogadas</label>
                <input
                    type="number"
                    id="txtHoras"
                    name="txtHoras"
                    min="0"
                    value="{{ old('txtHoras', 0) }}"
                >
            </div>

            <div class="campo_grupo">
                <label for="txtDataInicio">Data de Início</label>
                <input type="date" id="txtDataInicio" name="txtDataInicio" value="{{ old('txtDataInicio') }}">
            </div>

            <div class="campo_grupo">
                <label for="txtDataConclusao">Data de Conclusão</label>
                <input type="date" id="txtDataConclusao" name="txtDataConclusao" value="{{ old('txtDataConclusao') }}">
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtComentario">Sua Review / Comentário Pessoal</label>
                <textarea id="txtComentario" name="txtComentario" placeholder="Compartilhe o que achou do jogo...">{{ old('txtComentario') }}</textarea>
            </div>
        </div>

        <div class="acoes_formulario">
            <button type="submit" id="btnSalvar" name="btnSalvar" class="botao botao_principal">
                Salvar na Minha Estante
            </button>
            <a href="{{ route('biblioteca') }}" class="botao botao_secundario">Cancelar</a>
        </div>
    </form>
</section>
@endsection
