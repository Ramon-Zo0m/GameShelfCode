@php
    $registro = $registroFavorito ?? null;
    $dono = $donoNome ?? null;
@endphp

<section class="jogo_favorito_destaque" aria-label="Jogo favorito em destaque">
    <a href="{{ route('catalogo.visualizar', $jogoFavorito->id) }}" class="jogo_favorito_capa">
        <img
            src="{{ $jogoFavorito->capa ?: '/images/capa-padrao.svg' }}"
            alt="{{ $jogoFavorito->nome }}"
            loading="lazy"
            onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
        >
    </a>

    <div class="jogo_favorito_info">
        <div class="jogo_favorito_badge_linha">
            <span class="badge_favorito">★ Jogo Favorito</span>
            @if ($dono)
                <span class="favorito_dono_meta">Destaque de {{ $dono }}</span>
            @endif
        </div>

        <h3>
            <a href="{{ route('catalogo.visualizar', $jogoFavorito->id) }}">
                {{ $jogoFavorito->nome }}
            </a>
        </h3>

        <div class="jogo_favorito_meta">
            @if ($jogoFavorito->ano_lancamento)
                <span>{{ $jogoFavorito->ano_lancamento }}</span>
            @endif
            @if ($jogoFavorito->genero)
                <span>• {{ $jogoFavorito->genero->nome }}</span>
            @endif
            @if ($jogoFavorito->desenvolvedora)
                <span>• {{ $jogoFavorito->desenvolvedora }}</span>
            @endif
        </div>

        @if ($registro)
            <div class="jogo_favorito_registro">
                @include('partials.estrelas', ['nota' => $registro->nota])
                <span>• {{ $registro->status->rotulo() }}</span>
                <span>• {{ $registro->horas_jogadas }}h jogadas</span>
            </div>
        @endif

        @php
            $textoDestaque = ($registro && ! empty($registro->comentario))
                ? $registro->comentario
                : $jogoFavorito->descricao;
        @endphp

        @if (! empty($textoDestaque))
            <p class="jogo_favorito_texto">{{ \Illuminate\Support\Str::limit($textoDestaque, 200) }}</p>
        @endif
    </div>

    <div class="jogo_favorito_acao">
        <a href="{{ route('catalogo.visualizar', $jogoFavorito->id) }}" class="botao botao_secundario botao_pequeno">
            Ver Jogo
        </a>
    </div>
</section>
