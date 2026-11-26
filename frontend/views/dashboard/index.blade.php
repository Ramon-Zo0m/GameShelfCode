@extends('layouts.app')

@section('titulo', 'Início & Dashboard')

@section('conteudo')
@php
    $notifsNaoLidas = ($notificacoesUsuario ?? collect())->whereNull('lida_em');
@endphp

@if ($notifsNaoLidas->isNotEmpty())
    <section class="banner_notificacoes_dashboard" aria-label="Notificações da moderação">
        <div class="banner_notif_cabecalho">
            <div class="titulo_com_icone">
                @include('partials.icone', ['nome' => 'bell', 'tamanho' => 18])
                <h2>Avisos da Moderação ({{ $notifsNaoLidas->count() }})</h2>
            </div>

            <form action="{{ route('notificacoes.ler_todas') }}" method="POST" style="margin:0;">
                @csrf
                @method('PATCH')
                <button type="submit" class="botao botao_secundario botao_pequeno">Marcar todas como lidas</button>
            </form>
        </div>

        <div class="notificacao_lista">
            @foreach ($notifsNaoLidas as $notif)
                <article class="notificacao_item nao_lida">
                    <div class="notificacao_topo">
                        <strong>{{ $notif->titulo }}</strong>
                        <span>{{ $notif->created_at?->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="notificacao_jogo">Jogo: <strong>{{ $notif->jogo_nome }}</strong></div>
                    <div class="notificacao_motivo_box">
                        <strong>Motivo:</strong> {{ $notif->motivo }}
                    </div>
                    @if ($notif->trecho_review)
                        <p class="notificacao_trecho">"{{ $notif->trecho_review }}"</p>
                    @endif
                    <form action="{{ route('notificacoes.lida', $notif->id) }}" method="POST" style="margin-top:8px;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="botao botao_secundario botao_pequeno">Entendi (marcar como lida)</button>
                    </form>
                </article>
            @endforeach
        </div>
    </section>
@endif

<section class="perfil_banner">
    <div>
        <div class="perfil_topo">
            <div class="perfil_identidade">
                <div class="perfil_avatar">
                    {{ mb_strtoupper(mb_substr($usuario->nome, 0, 2)) }}
                </div>
                <div>
                    <h1>{{ $usuario->nome }}</h1>
                    <p class="{{ ! empty($usuario->biografia) ? 'perfil_biografia' : '' }}">
                        {{ $usuario->biografia ?: 'Diário pessoal de jogos, horas dedicadas e avaliações.' }}
                    </p>
                </div>
            </div>

            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('perfis.visualizar', $usuario->id) }}" class="botao botao_secundario botao_pequeno">
                    Meu Perfil
                </a>
                <a href="{{ route('perfil.configuracoes') }}" class="botao botao_secundario botao_pequeno">
                    @include('partials.icone', ['nome' => 'settings', 'tamanho' => 14]) Configurar Perfil
                </a>
                <a href="{{ route('catalogo.index') }}" class="botao botao_secundario botao_pequeno">
                    @include('partials.icone', ['nome' => 'globe', 'tamanho' => 14]) Catálogo PS5 / Steam / Epic
                </a>
                <a href="{{ route('jogos.criar') }}" class="botao botao_principal botao_pequeno">
                    + Registrar Jogo
                </a>
            </div>
        </div>

        <div class="grade_estatisticas">
            <div class="card_stat card_stat_total">
                <span class="stat_titulo">JOGOS</span>
                <span class="stat_valor">{{ $estatisticas['total'] }}</span>
            </div>
            <div class="card_stat card_stat_jogando">
                <span class="stat_titulo">JOGANDO</span>
                <span class="stat_valor">{{ $estatisticas['jogando'] }}</span>
            </div>
            <div class="card_stat card_stat_concluido">
                <span class="stat_titulo">CONCLUÍDOS</span>
                <span class="stat_valor">{{ $estatisticas['concluidos'] }}</span>
            </div>
            <div class="card_stat card_stat_quero_jogar">
                <span class="stat_titulo">QUERO JOGAR</span>
                <span class="stat_valor">{{ $estatisticas['quero_jogar'] }}</span>
            </div>
            <div class="card_stat card_stat_abandonado">
                <span class="stat_titulo">ABANDONADOS</span>
                <span class="stat_valor">{{ $estatisticas['abandonados'] }}</span>
            </div>
            <div class="card_stat card_stat_horas">
                <span class="stat_titulo">HORAS</span>
                <span class="stat_valor">{{ $estatisticas['total_horas'] }}h</span>
            </div>
            <div class="card_stat card_stat_total">
                <span class="stat_titulo">MÉDIA</span>
                <span class="stat_valor">{{ $estatisticas['media_nota'] !== null ? number_format($estatisticas['media_nota'], 1, ',', '.') : '-' }}</span>
            </div>
        </div>
    </div>

    <div class="perfil_histograma_box">
        <div class="hist_titulo">Distribuição das suas Notas</div>
        <div class="histograma_notas">
            @foreach ($distribuicaoNotas as $faixa)
                <div class="hist_coluna" title="{{ $faixa['rotulo'] }}: {{ $faixa['qtd'] }} jogo(s)">
                    <div class="hist_barra" style="height: {{ $faixa['altura'] }}%;"></div>
                    <span class="hist_rotulo">{{ $faixa['rotulo'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if ($usuario->jogoFavorito)
    @include('partials.jogo-favorito-card', [
        'jogoFavorito' => $usuario->jogoFavorito,
        'registroFavorito' => $registroFavorito,
        'donoNome' => $usuario->nome,
    ])
@endif

<section style="margin-bottom: 34px;">
    <div class="secao_cabecalho">
        <h2>Atividade Recente na Sua Estante</h2>
        <a href="{{ route('biblioteca') }}">Ver toda a estante →</a>
    </div>

    @if ($ultimosJogos->isEmpty())
        <div class="estado_vazio">
            <div class="icone_vazio">@include('partials.icone', ['nome' => 'gamepad', 'tamanho' => 36])</div>
            <h3>Sua estante ainda está vazia</h3>
            <p>Explore o catálogo real de PS5, Steam e Epic Games para começar seu diário.</p>
            <a href="{{ route('catalogo.index') }}" class="botao botao_principal">Explorar Catálogo</a>
        </div>
    @else
        <div class="grade_posteres">
            @foreach ($ultimosJogos as $item)
                <article class="poster_card">
                    <div class="poster_capa">
                        <img
                            src="{{ $item->jogo->capa ?: '/images/capa-padrao.svg' }}"
                            alt="{{ $item->jogo->nome }}"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
                        >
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
                                <span title="Possui review">@include('partials.icone', ['nome' => 'message', 'tamanho' => 14])</span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<section>
    <div class="secao_cabecalho">
        <h2>Reviews Recentes da Comunidade</h2>
        <a href="{{ route('reviews.index') }}">Ver todas as reviews →</a>
    </div>

    @if ($reviewsRecentes->isEmpty())
        <div class="estado_vazio">
            <p>Ainda não há reviews publicadas. Avalie um jogo na sua estante!</p>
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
@endsection
