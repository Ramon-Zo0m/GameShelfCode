@extends('layouts.app')

@section('titulo', $jogo->nome)

@section('conteudo')
<section class="jogo_hero_card">
    <div class="jogo_hero_faixa">
        <div class="jogo_hero_faixa_img" style="background-image: url('{{ $jogo->capa ?: '/images/capa-padrao.svg' }}');"></div>
        <div class="jogo_hero_faixa_gradiente"></div>
    </div>

    <div class="jogo_hero_corpo">
        <div class="jogo_poster_detalhe">
            <img
                src="{{ $jogo->capa ?: '/images/capa-padrao.svg' }}"
                alt="{{ $jogo->nome }}"
                onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
            >
        </div>

        <div class="jogo_meta_principal">
            <h1>{{ $jogo->nome }}</h1>
            <div class="jogo_sub_meta">
                <span>{{ $jogo->ano_lancamento ?? '-' }}</span>
                <span>• {{ $jogo->desenvolvedora ?? 'Estúdio não informado' }}</span>
                <span>• {{ $jogo->genero->nome ?? 'Geral' }}</span>
                <span>• {{ $jogo->loja_origem ?? 'Catálogo' }}</span>
            </div>

            @if ($jogo->descricao)
                <p class="jogo_sinopse">{{ $jogo->descricao }}</p>
            @endif

            <div class="jogo_ficha_tecnica">
                <div><strong>Na estante de:</strong> {{ $estatisticasJogo['total_na_estante'] }} jogador(es)</div>
                <div><strong>Jogando agora:</strong> {{ $estatisticasJogo['jogando'] }}</div>
                <div><strong>Concluíram:</strong> {{ $estatisticasJogo['concluidos'] }}</div>
                <div><strong>Total de Reviews:</strong> {{ $estatisticasJogo['total_reviews'] }}</div>
            </div>
        </div>

        <aside class="jogo_painel_lateral">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:0.78rem; font-weight:700; text-transform:uppercase; color:var(--gs-texto-suave);">Média Geral</span>
                @include('partials.estrelas', ['nota' => $estatisticasJogo['media_nota']])
            </div>

            <div class="histograma_notas">
                @foreach ($estatisticasJogo['distribuicao'] as $faixa)
                    <div class="hist_coluna" title="{{ $faixa['rotulo'] }}: {{ $faixa['qtd'] }}">
                        <div class="hist_barra" style="height: {{ $faixa['altura'] }}%;"></div>
                        <span class="hist_rotulo">{{ $faixa['rotulo'] }}</span>
                    </div>
                @endforeach
            </div>

            @if ($itemUsuario)
                <a href="{{ route('jogos.visualizar', $itemUsuario->id) }}" class="botao botao_principal botao_largo">
                    ✓ Já na sua Estante (Ver / Avaliar)
                </a>
            @else
                <a href="{{ route('jogos.criar', ['jogo_id' => $jogo->id]) }}" class="botao botao_principal botao_largo">
                    + Adicionar à Minha Estante
                </a>
            @endif
            <a href="{{ route('catalogo.index') }}" class="botao botao_secundario botao_largo">Voltar ao Catálogo</a>
        </aside>
    </div>
</section>

<section>
    <div class="secao_cabecalho">
        <h2>Reviews dos Usuários ({{ $reviewsJogo->count() }})</h2>
        <a href="{{ route('reviews.index') }}">Ver todas as reviews →</a>
    </div>

    @if ($reviewsJogo->isEmpty())
        <div class="estado_vazio">
            <div class="icone_vazio">@include('partials.icone', ['nome' => 'message', 'tamanho' => 36])</div>
            <h3>Nenhuma review publicada ainda</h3>
            <p>Adicione este jogo à sua estante para publicar a primeira review!</p>
        </div>
    @else
        <div class="lista_reviews">
            @foreach ($reviewsJogo as $rev)
                <article class="review_card" style="grid-template-columns: 1fr;">
                    <div>
                        <div class="review_autor_linha">
                            @include('partials.autor-review', ['autor' => $rev->usuario])
                            @include('partials.estrelas', ['nota' => $rev->nota])
                            <span>• {{ $rev->plataforma->nome ?? '-' }}</span>
                            <span>• {{ $rev->horas_jogadas }}h jogadas</span>
                            <span>• {{ $rev->status->rotulo() }}</span>
                            @include('partials.acoes-review', ['rev' => $rev, 'jogoNome' => $jogo->nome])
                        </div>
                        <p class="review_texto">{{ $rev->comentario ?: 'Avaliou apenas com nota.' }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
