@extends('layouts.app')

@section('titulo', 'Reviews da Comunidade')

@section('conteudo')
<div class="barra_topo_biblioteca">
    <div>
        <h1>REVIEWS DA COMUNIDADE</h1>
        <span class="contador_resultados">
            Opiniões, notas e experiências reais registradas pelos jogadores do GameShelf.
        </span>
    </div>

    @auth
        @if (auth()->user()->ehAdmin())
            <a href="{{ route('admin.dashboard') }}" class="botao botao_principal">
                Painel de Moderação
            </a>
        @else
            <a href="{{ route('biblioteca') }}" class="botao botao_principal">
                Avaliar Meus Jogos
            </a>
        @endif
    @else
        <a href="{{ route('login') }}" class="botao botao_principal">
            Entrar para Avaliar
        </a>
    @endauth
</div>

<section class="barra_filtros">
    <form action="{{ route('reviews.index') }}" method="GET">
        <div class="linha_filtros" style="grid-template-columns: 1.5fr 1fr 1fr auto;">
            <div class="filtro_item">
                <label for="txtPesquisa">Buscar reviews por jogo</label>
                <input
                    type="text"
                    id="txtPesquisa"
                    name="txtPesquisa"
                    value="{{ $filtros['pesquisa'] ?? '' }}"
                    placeholder="Digite o nome do jogo (ex: Elden Ring, Alan Wake 2)..."
                >
            </div>

            <div class="filtro_item">
                <label for="cbxLoja">Loja</label>
                <select id="cbxLoja" name="cbxLoja">
                    <option value="">Todas (PS5, Steam, Epic)</option>
                    <option value="PlayStation 5" {{ ($filtros['loja_origem'] ?? '') === 'PlayStation 5' ? 'selected' : '' }}>PlayStation 5</option>
                    <option value="Steam" {{ ($filtros['loja_origem'] ?? '') === 'Steam' ? 'selected' : '' }}>Steam</option>
                    <option value="Epic Games" {{ ($filtros['loja_origem'] ?? '') === 'Epic Games' ? 'selected' : '' }}>Epic Games</option>
                </select>
            </div>

            <div class="filtro_item">
                <label for="cbxNota">Nota Mínima</label>
                <select id="cbxNota" name="cbxNota">
                    <option value="">Qualquer nota</option>
                    <option value="9" {{ ($filtros['nota'] ?? '') == '9' ? 'selected' : '' }}>9.0 ou mais</option>
                    <option value="8" {{ ($filtros['nota'] ?? '') == '8' ? 'selected' : '' }}>8.0 ou mais</option>
                    <option value="7" {{ ($filtros['nota'] ?? '') == '7' ? 'selected' : '' }}>7.0 ou mais</option>
                </select>
            </div>

            <div class="filtro_acoes">
                <button type="submit" class="botao botao_sucesso">Filtrar</button>
                <a href="{{ route('reviews.index') }}" class="botao botao_secundario">Limpar</a>
            </div>
        </div>
    </form>
</section>

@if ($reviews->isEmpty())
    <div class="estado_vazio">
        <div class="icone_vazio">@include('partials.icone', ['nome' => 'message', 'tamanho' => 36])</div>
        <h3>Nenhuma review encontrada</h3>
        <p>Tente limpar os filtros ou publique sua primeira review na sua estante.</p>
    </div>
@else
    <div class="lista_reviews">
        @foreach ($reviews as $rev)
            <article class="review_card">
                <a href="{{ route('catalogo.visualizar', $rev->jogo_id) }}" class="review_poster">
                    <img
                        src="{{ $rev->jogo->capa ?: '/images/capa-padrao.svg' }}"
                        alt="{{ $rev->jogo->nome }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
                    >
                </a>

                <div>
                    <div class="review_topo">
                        <a href="{{ route('catalogo.visualizar', $rev->jogo_id) }}" class="review_jogo_titulo">
                            {{ $rev->jogo->nome }}
                        </a>
                        @if ($rev->jogo->ano_lancamento)
                            <span class="review_ano">{{ $rev->jogo->ano_lancamento }}</span>
                        @endif
                    </div>

                    <div class="review_autor_linha">
                        @include('partials.autor-review', ['autor' => $rev->usuario])
                        @include('partials.estrelas', ['nota' => $rev->nota])
                        <span>• {{ $rev->plataforma->nome ?? '-' }}</span>
                        <span>• {{ $rev->horas_jogadas }}h jogadas</span>
                        <span>• {{ $rev->status->rotulo() }}</span>
                        @include('partials.acoes-review', ['rev' => $rev])
                    </div>

                    <p class="review_texto">{{ $rev->comentario ?: 'Avaliou apenas com nota numérica.' }}</p>
                </div>
            </article>
        @endforeach
    </div>

    <div class="paginacao">
        {{ $reviews->links() }}
    </div>
@endif
@endsection
