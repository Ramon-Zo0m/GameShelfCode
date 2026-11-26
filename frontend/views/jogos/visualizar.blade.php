@extends('layouts.app')

@section('titulo', $item->jogo->nome)

@section('conteudo')
<section class="jogo_hero_card">
    <div class="jogo_hero_faixa">
        <div class="jogo_hero_faixa_img" style="background-image: url('{{ $item->jogo->capa ?: '/images/capa-padrao.svg' }}');"></div>
        <div class="jogo_hero_faixa_gradiente"></div>
    </div>

    <div class="jogo_hero_corpo">
        <div class="jogo_poster_detalhe">
            <img
                src="{{ $item->jogo->capa ?: '/images/capa-padrao.svg' }}"
                alt="{{ $item->jogo->nome }}"
                onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
            >
        </div>

        <div class="jogo_meta_principal">
            <h1>{{ $item->jogo->nome }}</h1>
            <div class="jogo_sub_meta">
                <span>{{ $item->jogo->ano_lancamento ?? '-' }}</span>
                <span>• {{ $item->jogo->desenvolvedora ?? 'Estúdio não informado' }}</span>
                <span>• {{ $item->jogo->genero->nome ?? 'Geral' }}</span>
                <span>• {{ $item->jogo->loja_origem ?? 'Manual' }}</span>
            </div>

            @if ($item->jogo->descricao)
                <p class="jogo_sinopse">{{ $item->jogo->descricao }}</p>
            @endif

            <div class="jogo_ficha_tecnica">
                <div><strong>Status:</strong> {{ $item->status->rotulo() }}</div>
                <div><strong>Plataforma:</strong> {{ $item->plataforma->nome ?? '-' }}</div>
                <div><strong>Horas Jogadas:</strong> {{ $item->horas_jogadas }}h</div>
                <div><strong>Sua Nota:</strong> {{ $item->nota !== null ? number_format($item->nota, 1, ',', '.') . '/10' : 'Não avaliado' }}</div>
                <div><strong>Início:</strong> {{ $item->data_inicio ? $item->data_inicio->format('d/m/Y') : '-' }}</div>
                <div><strong>Conclusão:</strong> {{ $item->data_conclusao ? $item->data_conclusao->format('d/m/Y') : '-' }}</div>
            </div>

            @if ($item->comentario)
                <div class="box_minha_review">
                    <strong>Sua Review</strong>
                    <p>{{ $item->comentario }}</p>
                </div>
            @endif
        </div>

        <aside class="jogo_painel_lateral">
            <div style="display:flex; flex-direction:column; gap:8px;">
                @if ($item->status !== \App\Enums\StatusJogo::CONCLUIDO)
                    <form action="{{ route('jogos.concluir', $item->id) }}" method="POST" style="margin:0;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" id="btnConcluir" class="botao botao_sucesso botao_largo">
                            ✓ Marcar como Concluído
                        </button>
                    </form>
                @endif
                <a href="{{ route('jogos.editar', $item->id) }}" class="botao botao_principal botao_largo">Editar Registro</a>
                <a href="{{ route('biblioteca') }}" class="botao botao_secundario botao_largo">Voltar à Estante</a>
            </div>

            <div style="border-top: 1px solid var(--gs-borda); padding-top: 12px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                    <span style="font-size:0.78rem; font-weight:700; text-transform:uppercase; color:var(--gs-texto-suave);">Comunidade</span>
                    @include('partials.estrelas', ['nota' => $estatisticasJogo['media_nota']])
                </div>
                <div style="font-size:0.8rem; color:var(--gs-texto-suave); margin-bottom:8px;">
                    {{ $estatisticasJogo['total_na_estante'] }} na estante • {{ $estatisticasJogo['total_reviews'] }} review(s)
                </div>

                <div class="histograma_notas">
                    @foreach ($estatisticasJogo['distribuicao'] as $faixa)
                        <div class="hist_coluna" title="{{ $faixa['rotulo'] }}: {{ $faixa['qtd'] }}">
                            <div class="hist_barra" style="height: {{ $faixa['altura'] }}%;"></div>
                            <span class="hist_rotulo">{{ $faixa['rotulo'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="caixa">
    <div class="titulo">
        <span>AVALIAR &amp; ESCREVER REVIEW</span>
    </div>
    <p class="subtitulo">Clique nas estrelas ou informe uma nota exata de 0.0 a 10.0 para publicar sua review.</p>

    <form action="{{ route('jogos.avaliar', $item->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="formulario_grid">
            <div class="campo_grupo">
                <label for="txtNota">Nota Pessoal (0.0 a 10.0) *</label>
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
                    value="{{ old('txtNota', $item->nota) }}"
                    required
                >
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtComentario">Sua Review</label>
                <textarea id="txtComentario" name="txtComentario" placeholder="O que achou da história, gameplay, trilha sonora...">{{ old('txtComentario', $item->comentario) }}</textarea>
            </div>
        </div>

        <div class="acoes_formulario">
            <button type="submit" id="btnAvaliar" name="btnAvaliar" class="botao botao_principal">
                Publicar Review
            </button>
        </div>
    </form>
</section>

<section>
    <div class="secao_cabecalho">
        <h2>Reviews da Comunidade para {{ $item->jogo->nome }} ({{ $reviewsJogo->count() }})</h2>
    </div>

    @if ($reviewsJogo->isEmpty())
        <div class="estado_vazio">
            <p>Nenhuma review publicada para este título ainda. Seja o primeiro!</p>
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
                            <span>• {{ $rev->horas_jogadas }}h</span>
                            <span>• {{ $rev->status->rotulo() }}</span>
                            @include('partials.acoes-review', ['rev' => $rev, 'jogoNome' => $item->jogo->nome])
                        </div>
                        <p class="review_texto">{{ $rev->comentario ?: 'Avaliou apenas com nota.' }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
