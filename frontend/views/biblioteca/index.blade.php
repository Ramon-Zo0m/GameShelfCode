@extends('layouts.app')

@section('titulo', 'Minha Estante')

@section('conteudo')
<div class="barra_topo_biblioteca">
    <div>
        <h1>MINHA ESTANTE DE JOGOS</h1>
        <span class="contador_resultados">
            {{ $jogosBiblioteca->count() }} {{ $jogosBiblioteca->count() === 1 ? 'título registrado' : 'títulos registrados' }}
        </span>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('catalogo.index') }}" class="botao botao_secundario">
            @include('partials.icone', ['nome' => 'globe', 'tamanho' => 15]) Catálogo &amp; Online
        </a>
        <a href="{{ route('jogos.criar') }}" class="botao botao_principal">
            + Adicionar Jogo
        </a>
    </div>
</div>

<section class="barra_filtros">
    <form action="{{ route('biblioteca') }}" method="GET">
        <div class="linha_pesquisa">
            <div class="campo_busca">
                <label for="txtPesquisa" style="display:none;">Pesquisar jogo</label>
                <input
                    type="text"
                    id="txtPesquisa"
                    name="txtPesquisa"
                    value="{{ $filtros['pesquisa'] ?? '' }}"
                    placeholder="Pesquisar pelo nome do jogo..."
                >
            </div>
            <button type="submit" id="btnPesquisar" name="btnPesquisar" class="botao botao_principal">
                @include('partials.icone', ['nome' => 'search', 'tamanho' => 15]) Pesquisar
            </button>
        </div>

        <div class="linha_filtros">
            <div class="filtro_item">
                <label for="cbxGenero">Gênero</label>
                <select name="cbxGenero" id="cbxGenero">
                    <option value="">Todos os gêneros</option>
                    @foreach ($generos as $genero)
                        <option value="{{ $genero->id }}" {{ ($filtros['genero_id'] ?? '') == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filtro_item">
                <label for="cbxPlataforma">Plataforma</label>
                <select name="cbxPlataforma" id="cbxPlataforma">
                    <option value="">Todas as plataformas</option>
                    @foreach ($plataformas as $plataforma)
                        <option value="{{ $plataforma->id }}" {{ ($filtros['plataforma_id'] ?? '') == $plataforma->id ? 'selected' : '' }}>
                            {{ $plataforma->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filtro_item">
                <label for="cbxStatus">Status</label>
                <select name="cbxStatus" id="cbxStatus">
                    <option value="">Todos os status</option>
                    @foreach ($statusOpcoes as $valor => $rotulo)
                        <option value="{{ $valor }}" {{ ($filtros['status'] ?? '') == (string) $valor ? 'selected' : '' }}>
                            {{ $rotulo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filtro_item">
                <label for="cbxNota">Nota Mínima</label>
                <select name="cbxNota" id="cbxNota">
                    <option value="">Qualquer nota</option>
                    <option value="9" {{ ($filtros['nota'] ?? '') == '9' ? 'selected' : '' }}>9.0 ou mais</option>
                    <option value="8" {{ ($filtros['nota'] ?? '') == '8' ? 'selected' : '' }}>8.0 ou mais</option>
                    <option value="7" {{ ($filtros['nota'] ?? '') == '7' ? 'selected' : '' }}>7.0 ou mais</option>
                    <option value="5" {{ ($filtros['nota'] ?? '') == '5' ? 'selected' : '' }}>5.0 ou mais</option>
                </select>
            </div>

            <div class="filtro_acoes">
                <button type="submit" id="btnFiltrar" name="btnFiltrar" class="botao botao_sucesso">Filtrar</button>
                <a href="{{ route('biblioteca') }}" id="btnLimpar" class="botao botao_secundario">Limpar</a>
            </div>
        </div>
    </form>
</section>

@if ($jogosBiblioteca->isEmpty())
    <div class="estado_vazio">
        <div class="icone_vazio">@include('partials.icone', ['nome' => 'gamepad', 'tamanho' => 36])</div>
        <h3>Nenhum jogo encontrado</h3>
        <p>Ajuste os filtros ou adicione títulos de PS5, Steam e Epic à sua biblioteca.</p>
        <a href="{{ route('catalogo.index') }}" class="botao botao_principal">Ir para o Catálogo</a>
    </div>
@else
    <div class="grade_posteres">
        @foreach ($jogosBiblioteca as $item)
            <article class="poster_card">
                <div class="poster_capa">
                    <img
                        src="{{ $item->jogo->capa ?: '/images/capa-padrao.svg' }}"
                        alt="{{ $item->jogo->nome }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
                    >
                    @if ($item->jogo->loja_origem)
                        <span class="badge_loja">{{ $item->jogo->loja_origem }}</span>
                    @endif
                    <span class="badge_status {{ $item->status->classeCss() }}">
                        {{ $item->status->rotulo() }}
                    </span>

                    <div class="poster_overlay">
                        <div class="poster_overlay_meta">
                            {{ $item->plataforma->nome ?? '-' }} • {{ $item->horas_jogadas }}h
                        </div>
                        <div class="poster_acoes">
                            <a href="{{ route('jogos.visualizar', $item->id) }}" class="botao botao_principal botao_pequeno">Ver</a>
                            <a href="{{ route('jogos.editar', $item->id) }}" class="botao botao_secundario botao_pequeno">Editar</a>

                            @if ($item->status !== \App\Enums\StatusJogo::CONCLUIDO)
                                <form action="{{ route('jogos.concluir', $item->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="botao botao_sucesso botao_pequeno" title="Concluir">✓</button>
                                </form>
                            @endif

                            <form action="{{ route('jogos.deletar', $item->id) }}" method="POST" style="margin:0;" onsubmit="return confirmarExclusao(event);">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="botao botao_perigo botao_pequeno" title="Excluir">✕</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="poster_info">
                    <a href="{{ route('jogos.visualizar', $item->id) }}" class="poster_titulo" title="{{ $item->jogo->nome }}">
                        {{ $item->jogo->nome }}
                    </a>
                    <div class="poster_meta_linha">
                        @include('partials.estrelas', ['nota' => $item->nota])
                        @if (!empty($item->comentario))
                            <span title="{{ $item->comentario }}">@include('partials.icone', ['nome' => 'message', 'tamanho' => 14])</span>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection
