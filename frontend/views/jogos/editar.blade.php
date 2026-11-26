@extends('layouts.app')

@section('titulo', 'Editar Jogo')

@section('conteudo')
<section class="caixa">
    <div class="titulo">
        <span>EDITAR JOGO: {{ $item->jogo->nome }}</span>
        <a href="{{ route('jogos.visualizar', $item->id) }}" class="botao botao_secundario botao_pequeno">
            Voltar aos Detalhes
        </a>
    </div>

    <form action="{{ route('jogos.atualizar', $item->id) }}" method="POST" onsubmit="return validarFormularioJogo(this);">
        @csrf
        @method('PUT')

        <div class="formulario_grid">
            <div class="campo_grupo">
                <label for="txtNome">Nome do Jogo *</label>
                <input
                    type="text"
                    id="txtNome"
                    name="txtNome"
                    value="{{ old('txtNome', $item->jogo->nome) }}"
                    required
                >
            </div>

            <div class="campo_grupo">
                <label for="cbxGenero">Gênero *</label>
                <select id="cbxGenero" name="cbxGenero" required>
                    @foreach ($generos as $genero)
                        <option value="{{ $genero->id }}" {{ old('cbxGenero', $item->jogo->genero_id) == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="campo_grupo">
                <label for="cbxPlataforma">Plataforma *</label>
                <select id="cbxPlataforma" name="cbxPlataforma" required>
                    @foreach ($plataformas as $plataforma)
                        <option value="{{ $plataforma->id }}" {{ old('cbxPlataforma', $item->plataforma_id) == $plataforma->id ? 'selected' : '' }}>
                            {{ $plataforma->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="campo_grupo">
                <label for="cbxStatus">Status *</label>
                <select id="cbxStatus" name="cbxStatus" required>
                    @foreach ($statusOpcoes as $valor => $rotulo)
                        <option value="{{ $valor }}" {{ old('cbxStatus', $item->status->value) == $valor ? 'selected' : '' }}>
                            {{ $rotulo }}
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
                    value="{{ old('txtDesenvolvedora', $item->jogo->desenvolvedora) }}"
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
                    value="{{ old('txtAnoLancamento', $item->jogo->ano_lancamento) }}"
                >
            </div>

            <div class="campo_grupo">
                <label for="txtNota">Nota Pessoal (0 a 10)</label>
                <input
                    type="number"
                    id="txtNota"
                    name="txtNota"
                    step="0.1"
                    min="0"
                    max="10"
                    value="{{ old('txtNota', $item->nota) }}"
                >
            </div>

            <div class="campo_grupo">
                <label for="txtHoras">Horas Jogadas</label>
                <input
                    type="number"
                    id="txtHoras"
                    name="txtHoras"
                    min="0"
                    value="{{ old('txtHoras', $item->horas_jogadas) }}"
                >
            </div>

            <div class="campo_grupo">
                <label for="txtDataInicio">Data de Início</label>
                <input
                    type="date"
                    id="txtDataInicio"
                    name="txtDataInicio"
                    value="{{ old('txtDataInicio', $item->data_inicio?->format('Y-m-d')) }}"
                >
            </div>

            <div class="campo_grupo">
                <label for="txtDataConclusao">Data de Conclusão</label>
                <input
                    type="date"
                    id="txtDataConclusao"
                    name="txtDataConclusao"
                    value="{{ old('txtDataConclusao', $item->data_conclusao?->format('Y-m-d')) }}"
                >
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtCapa">URL da Capa</label>
                <input
                    type="url"
                    id="txtCapa"
                    name="txtCapa"
                    value="{{ old('txtCapa', $item->jogo->capa) }}"
                >
                <div class="preview_capa_box">
                    <img
                        id="imgPreviewCapa"
                        src="{{ old('txtCapa', $item->jogo->capa) ?: '/images/capa-padrao.svg' }}"
                        alt="Capa do jogo"
                        onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
                    >
                </div>
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtDescricao">Descrição do Jogo</label>
                <textarea id="txtDescricao" name="txtDescricao">{{ old('txtDescricao', $item->jogo->descricao) }}</textarea>
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtComentario">Comentário Pessoal</label>
                <textarea id="txtComentario" name="txtComentario">{{ old('txtComentario', $item->comentario) }}</textarea>
            </div>
        </div>

        <div class="acoes_formulario">
            <button type="submit" id="btnSalvar" name="btnSalvar" class="botao botao_principal">
                Salvar Alterações
            </button>
            <a href="{{ route('biblioteca') }}" class="botao botao_secundario">Cancelar</a>
        </div>
    </form>
</section>
@endsection
