@extends('layouts.app')

@section('titulo', 'Perfil de ' . $perfilUsuario->nome)

@section('conteudo')
<section class="perfil_banner">
    <div>
        <div class="perfil_topo">
            <div class="perfil_identidade">
                <div class="perfil_avatar">
                    {{ mb_strtoupper(mb_substr($perfilUsuario->nome, 0, 2)) }}
                </div>
                <div>
                    <h1>{{ $perfilUsuario->nome }}</h1>
                    <p>
                        Membro desde {{ $perfilUsuario->data_cadastro ? \Illuminate\Support\Carbon::parse($perfilUsuario->data_cadastro)->format('d/m/Y') : '-' }}
                    </p>
                    @if (! empty($perfilUsuario->biografia))
                        <p class="perfil_biografia">{{ $perfilUsuario->biografia }}</p>
                    @elseif (auth()->id() === $perfilUsuario->id)
                        <p class="perfil_biografia_vazia">
                            <a href="{{ route('perfil.configuracoes') }}">Adicionar uma biografia e destacar jogo favorito →</a>
                        </p>
                    @endif
                </div>
            </div>

            @if (auth()->id() === $perfilUsuario->id)
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="{{ route('perfil.configuracoes') }}" class="botao botao_principal botao_pequeno">
                        @include('partials.icone', ['nome' => 'settings', 'tamanho' => 14]) Configurar Perfil
                    </a>
                    @if (! auth()->user()->ehAdmin())
                        <a href="{{ route('biblioteca') }}" class="botao botao_secundario botao_pequeno">
                            Gerenciar Minha Estante
                        </a>
                    @endif
                </div>
            @else
                <a href="{{ route('reviews.index') }}" class="botao botao_secundario botao_pequeno">
                    Voltar às Reviews
                </a>
            @endif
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
        <div class="hist_titulo">Distribuição de Notas</div>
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

@if ($perfilUsuario->jogoFavorito)
    @include('partials.jogo-favorito-card', [
        'jogoFavorito' => $perfilUsuario->jogoFavorito,
        'registroFavorito' => $registroFavorito,
        'donoNome' => $perfilUsuario->nome,
    ])
@endif

<section style="margin-bottom: 34px;">
    <div class="secao_cabecalho secao_cabecalho_pesquisa">
        <h2>Estante de {{ $perfilUsuario->nome }} ({{ $jogosBiblioteca->count() }})</h2>

        <form action="{{ route('perfis.visualizar', $perfilUsuario->id) }}" method="GET" class="perfil_busca_form">
            <input
                type="text"
                id="txtPesquisaPerfil"
                name="txtPesquisa"
                value="{{ $pesquisa }}"
                placeholder="Pesquisar jogo no perfil..."
                aria-label="Pesquisar jogo no perfil"
            >
            <button type="submit" class="botao botao_principal botao_pequeno">Buscar</button>
            @if ($pesquisa !== '')
                <a href="{{ route('perfis.visualizar', $perfilUsuario->id) }}" class="botao botao_secundario botao_pequeno">Limpar</a>
            @endif
        </form>
    </div>

    @if ($jogosBiblioteca->isEmpty())
        <div class="estado_vazio">
            @if ($pesquisa !== '')
                <p>Nenhum jogo encontrado para "{{ $pesquisa }}" na estante de {{ $perfilUsuario->nome }}.</p>
                <a href="{{ route('perfis.visualizar', $perfilUsuario->id) }}" class="botao botao_secundario botao_pequeno" style="margin-top: 10px;">
                    Ver toda a estante
                </a>
            @else
                <p>Este jogador ainda não adicionou títulos à estante.</p>
            @endif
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
                        <span class="badge_status {{ $item->status->classeCss() }}">
                            {{ $item->status->rotulo() }}
                        </span>
                        <div class="poster_overlay">
                            <div class="poster_overlay_meta">
                                {{ $item->plataforma->nome ?? '-' }} • {{ $item->horas_jogadas }}h
                            </div>
                            <div class="poster_acoes">
                                <a href="{{ route('catalogo.visualizar', $item->jogo_id) }}" class="botao botao_principal botao_pequeno botao_largo">
                                    Ver Jogo
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="poster_info">
                        <a href="{{ route('catalogo.visualizar', $item->jogo_id) }}" class="poster_titulo" title="{{ $item->jogo->nome }}">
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
        <h2>Reviews de {{ $perfilUsuario->nome }} ({{ $reviewsUsuario->count() }})</h2>
    </div>

    @if ($reviewsUsuario->isEmpty())
        <div class="estado_vazio">
            <p>Este jogador ainda não publicou reviews escritas.</p>
        </div>
    @else
        <div class="lista_reviews">
            @foreach ($reviewsUsuario as $rev)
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
                            @include('partials.estrelas', ['nota' => $rev->nota])
                            <span>• {{ $rev->plataforma->nome ?? '-' }}</span>
                            <span>• {{ $rev->horas_jogadas }}h jogadas</span>
                            <span>• {{ $rev->status->rotulo() }}</span>
                            @include('partials.acoes-review', [
                                'rev' => $rev,
                                'autorNome' => $perfilUsuario->nome,
                                'mostrarReportar' => auth()->id() !== $perfilUsuario->id,
                            ])
                        </div>

                        <p class="review_texto">{{ $rev->comentario ?: 'Avaliou apenas com nota numérica.' }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
