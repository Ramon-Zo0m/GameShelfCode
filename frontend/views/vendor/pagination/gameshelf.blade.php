@if ($paginator->hasPages())
    <nav class="gs_paginacao" role="navigation" aria-label="Navegação de páginas">
        <div class="gs_paginacao_info">
            Mostrando <strong>{{ $paginator->firstItem() ?? 0 }}</strong> a <strong>{{ $paginator->lastItem() ?? 0 }}</strong> de <strong>{{ $paginator->total() }}</strong> registros
        </div>

        <ul class="gs_paginacao_lista">
            @if ($paginator->onFirstPage())
                <li class="desabilitado" aria-disabled="true">
                    <span>&laquo; Anterior</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Anterior</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="desabilitado" aria-disabled="true"><span>{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="ativo" aria-current="page"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">Próxima &raquo;</a>
                </li>
            @else
                <li class="desabilitado" aria-disabled="true">
                    <span>Próxima &raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
