@extends('layouts.app')

@section('titulo', 'Catálogo de Jogos')

@section('conteudo')
<div class="barra_topo_biblioteca">
    <div>
        <h1>CATÁLOGO REAL (PS5, STEAM &amp; EPIC)</h1>
        <span class="contador_resultados">
            Clique em qualquer pôster para ver ficha técnica, média e reviews da comunidade, ou adicione direto à estante.
        </span>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('jogos.criar') }}" class="botao botao_principal">
            + Buscar &amp; Adicionar Qualquer Jogo
        </a>
        <a href="{{ route('biblioteca') }}" class="botao botao_secundario">
            Minha Estante
        </a>
    </div>
</div>

<section class="barra_filtros">
    <form action="{{ route('catalogo.index') }}" method="GET">
        <div class="linha_filtros" style="grid-template-columns: 1.5fr 1fr 1fr auto;">
            <div class="filtro_item">
                <label for="txtPesquisa">Pesquisar no Catálogo</label>
                <input
                    type="text"
                    id="txtPesquisa"
                    name="txtPesquisa"
                    value="{{ $filtros['pesquisa'] ?? '' }}"
                    placeholder="Nome ou desenvolvedora..."
                >
            </div>

            <div class="filtro_item">
                <label for="cbxLoja">Loja / Plataforma</label>
                <select id="cbxLoja" name="cbxLoja">
                    <option value="">Todas (PS5, Steam, Epic)</option>
                    <option value="PlayStation 5" {{ ($filtros['loja_origem'] ?? '') === 'PlayStation 5' ? 'selected' : '' }}>PlayStation 5</option>
                    <option value="Steam" {{ ($filtros['loja_origem'] ?? '') === 'Steam' ? 'selected' : '' }}>Steam</option>
                    <option value="Epic Games" {{ ($filtros['loja_origem'] ?? '') === 'Epic Games' ? 'selected' : '' }}>Epic Games</option>
                </select>
            </div>

            <div class="filtro_item">
                <label for="cbxGenero">Gênero</label>
                <select id="cbxGenero" name="cbxGenero">
                    <option value="">Todos os gêneros</option>
                    @foreach ($generos as $genero)
                        <option value="{{ $genero->id }}" {{ ($filtros['genero_id'] ?? '') == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filtro_acoes">
                <button type="submit" class="botao botao_sucesso">Filtrar</button>
                <a href="{{ route('catalogo.index') }}" class="botao botao_secundario">Limpar</a>
            </div>
        </div>
    </form>
</section>

@if ($jogosCatalogo->isEmpty())
    <div class="estado_vazio">
        <div class="icone_vazio">@include('partials.icone', ['nome' => 'package', 'tamanho' => 36])</div>
        <h3>Nenhum jogo encontrado no catálogo</h3>
        <p>Use "+ Buscar &amp; Adicionar Qualquer Jogo" para pesquisar direto na Steam e Epic Games.</p>
        <a href="{{ route('jogos.criar') }}" class="botao botao_principal">+ Buscar &amp; Adicionar Jogo</a>
    </div>
@else
    <div class="grade_posteres">
        @foreach ($jogosCatalogo as $jogo)
            <article class="poster_card">
                <div class="poster_capa">
                    <img
                        src="{{ $jogo->capa ?: '/images/capa-padrao.svg' }}"
                        alt="{{ $jogo->nome }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
                    >
                    @if ($jogo->loja_origem)
                        <span class="badge_loja">{{ $jogo->loja_origem }}</span>
                    @endif
                    <div class="poster_overlay">
                        <div class="poster_overlay_meta">
                            {{ $jogo->genero->nome ?? '-' }} • {{ $jogo->ano_lancamento ?? '-' }}
                        </div>
                        <div class="poster_acoes">
                            <a href="{{ route('catalogo.visualizar', $jogo->id) }}" class="botao botao_secundario botao_pequeno">Reviews</a>
                            <a href="{{ route('jogos.criar', ['jogo_id' => $jogo->id]) }}" class="botao botao_principal botao_pequeno">+ Estante</a>
                        </div>
                    </div>
                </div>

                <div class="poster_info">
                    <a href="{{ route('catalogo.visualizar', $jogo->id) }}" class="poster_titulo" title="{{ $jogo->nome }}">
                        {{ $jogo->nome }}
                    </a>
                    <div class="poster_meta_linha">
                        <span>{{ $jogo->desenvolvedora ?? '-' }}</span>
                        <span>{{ $jogo->ano_lancamento ?? '' }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="paginacao">
        {{ $jogosCatalogo->links() }}
    </div>
@endif
@endsection
