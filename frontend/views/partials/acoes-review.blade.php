@php
    $likes = (int) ($rev->likes_count ?? 0);
    $dislikes = (int) ($rev->dislikes_count ?? 0);
    $minhaReacao = auth()->check() ? $rev->reacaoDoUsuario((int) auth()->id()) : null;
    $jogoTitulo = $jogoNome ?? ($rev->jogo->nome ?? 'Jogo');
    $autorTitulo = $autorNome ?? ($rev->usuario->nome ?? 'Usuário');
    $exibirReportar = $mostrarReportar ?? true;
@endphp

<div class="review_acoes_direita" data-review-acoes="{{ $rev->id }}">
    @auth
        <button
            type="button"
            class="btn_reacao_review btn_curtir {{ $minhaReacao === 'like' ? 'ativo' : '' }}"
            data-review-id="{{ $rev->id }}"
            data-tipo="like"
            data-url="{{ route('reviews.reagir', $rev->id) }}"
            aria-pressed="{{ $minhaReacao === 'like' ? 'true' : 'false' }}"
            title="Curtir review"
        >
            @include('partials.icone', ['nome' => 'thumbs-up', 'tamanho' => 13])
            <span class="reacao_qtd">{{ $likes }}</span>
        </button>

        <button
            type="button"
            class="btn_reacao_review btn_descurtir {{ $minhaReacao === 'dislike' ? 'ativo' : '' }}"
            data-review-id="{{ $rev->id }}"
            data-tipo="dislike"
            data-url="{{ route('reviews.reagir', $rev->id) }}"
            aria-pressed="{{ $minhaReacao === 'dislike' ? 'true' : 'false' }}"
            title="Descurtir review"
        >
            @include('partials.icone', ['nome' => 'thumbs-down', 'tamanho' => 13])
            <span class="reacao_qtd">{{ $dislikes }}</span>
        </button>

        @if (auth()->user()->ehAdmin())
            <button
                type="button"
                class="btn_remover_review_admin"
                data-remover-url="{{ route('admin.reviews.remover', $rev->id) }}"
                data-review-jogo="{{ $jogoTitulo }}"
                data-review-autor="{{ $autorTitulo }}"
                title="Remover review diretamente"
            >
                @include('partials.icone', ['nome' => 'trash', 'tamanho' => 13])
                <span>Remover</span>
            </button>
        @elseif ($exibirReportar)
            <button
                type="button"
                class="btn_reportar_review"
                data-review-id="{{ $rev->id }}"
                data-review-jogo="{{ $jogoTitulo }}"
                data-review-autor="{{ $autorTitulo }}"
            >
                @include('partials.icone', ['nome' => 'flag', 'tamanho' => 13])
                <span>Reportar</span>
            </button>
        @endif
    @else
        <a
            href="{{ route('login') }}"
            class="btn_reacao_review btn_curtir"
            title="Entre para curtir esta review"
        >
            @include('partials.icone', ['nome' => 'thumbs-up', 'tamanho' => 13])
            <span class="reacao_qtd">{{ $likes }}</span>
        </a>

        <a
            href="{{ route('login') }}"
            class="btn_reacao_review btn_descurtir"
            title="Entre para descurtir esta review"
        >
            @include('partials.icone', ['nome' => 'thumbs-down', 'tamanho' => 13])
            <span class="reacao_qtd">{{ $dislikes }}</span>
        </a>
    @endauth
</div>
