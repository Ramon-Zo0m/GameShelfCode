@extends('layouts.app')

@section('titulo', 'Explore Jogos e Reviews')

@section('conteudo')
<section class="hero_publico">
    <img src="/images/logo-gameshelf.png" alt="GameShelf" class="logo_hero_publico">
    <div>
        <h1>Organize sua estante. <span>Avalie</span> o que você joga.</h1>
        <p class="hero_sub">
            Acompanhe sua biblioteca de PlayStation 5, Steam, Epic Games e consoles retrô.
            Registre horas jogadas, notas em estrelas e descubra reviews da comunidade.
        </p>
        <div class="hero_acoes">
            @guest
                <a href="{{ route('cadastro') }}" class="botao botao_principal">
                    Criar Conta Gratuita
                </a>
                <a href="{{ route('login') }}" class="botao botao_secundario">
                    Entrar
                </a>
            @else
                <a href="{{ auth()->user()->ehAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="botao botao_principal">
                    {{ auth()->user()->ehAdmin() ? 'Ir para Moderação' : 'Ir para Minha Estante' }}
                </a>
                <a href="{{ route('catalogo.index') }}" class="botao botao_secundario">
                    Ver Catálogo Completo
                </a>
            @endguest
        </div>
    </div>

    <div class="hero_metricas">
        <div class="metrica_box">
            <strong>{{ $estatisticasGerais['total_jogos'] }}</strong>
            <span>Jogos no Catálogo</span>
        </div>
        <div class="metrica_box">
            <strong>{{ $estatisticasGerais['total_jogadores'] }}</strong>
            <span>Jogadores Ativos</span>
        </div>
        <div class="metrica_box">
            <strong>{{ $estatisticasGerais['total_reviews'] }}</strong>
            <span>Reviews Publicadas</span>
        </div>
        <div class="metrica_box">
            <strong>{{ $estatisticasGerais['total_horas'] }}h</strong>
            <span>Horas Registradas</span>
        </div>
    </div>
</section>

<section style="margin-bottom: 34px;">
    <div class="secao_cabecalho">
        <h2>Populares na Comunidade</h2>
        <a href="{{ route('catalogo.index') }}">Explorar todo o catálogo →</a>
    </div>

    <div class="grade_posteres">
        @foreach ($jogosPopulares as $jogo)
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
                            {{ $jogo->genero->nome ?? '-' }} • {{ $jogo->jogos_biblioteca_count ?? 0 }} estante(s)
                        </div>
                        <div class="poster_acoes">
                            <a href="{{ route('catalogo.visualizar', $jogo->id) }}" class="botao botao_principal botao_pequeno botao_largo">
                                Ver Reviews
                            </a>
                        </div>
                    </div>
                </div>

                <div class="poster_info">
                    <a href="{{ route('catalogo.visualizar', $jogo->id) }}" class="poster_titulo" title="{{ $jogo->nome }}">
                        {{ $jogo->nome }}
                    </a>
                    <div class="poster_meta_linha">
                        @include('partials.estrelas', ['nota' => $jogo->jogos_biblioteca_avg_nota])
                        <span>{{ $jogo->ano_lancamento ?? '' }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section style="margin-bottom: 24px;">
    <div class="secao_cabecalho">
        <h2>Reviews Recentes da Comunidade</h2>
        <a href="{{ route('reviews.index') }}">Ver todas as reviews →</a>
    </div>

    @if ($reviewsRecentes->isEmpty())
        <div class="estado_vazio">
            <p>Ainda não há reviews publicadas.</p>
        </div>
    @else
        <div class="lista_reviews">
            @foreach ($reviewsRecentes as $rev)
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
                            @include('partials.acoes-review', ['rev' => $rev])
                        </div>

                        <p class="review_texto">{{ $rev->comentario }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<section class="grade_recursos_publico">
    <div class="recurso_item">
        <div class="recurso_icone">@include('partials.icone', ['nome' => 'library', 'tamanho' => 26])</div>
        <h3>Estante Pessoal Isolada</h3>
        <p>Organize seus títulos em Quero Jogar, Jogando, Concluído e Abandonado.</p>
    </div>
    <div class="recurso_item">
        <div class="recurso_icone">@include('partials.icone', ['nome' => 'star', 'tamanho' => 26])</div>
        <h3>Notas &amp; Reviews</h3>
        <p>Avalie com estrelas, registre suas impressões e leia análises de outros jogadores.</p>
    </div>
    <div class="recurso_item">
        <div class="recurso_icone">@include('partials.icone', ['nome' => 'gamepad', 'tamanho' => 26])</div>
        <h3>Temas de Consoles</h3>
        <p>Personalize o visual entre GameShelf Escuro, PS2, Game Boy, NES, SNES e Mega Drive.</p>
    </div>
    <div class="recurso_item">
        <div class="recurso_icone">@include('partials.icone', ['nome' => 'shield', 'tamanho' => 26])</div>
        <h3>Comunidade Moderada</h3>
        <p>Reporte reviews inadequadas ou bugs diretamente para o painel administrativo.</p>
    </div>
</section>
@endsection
