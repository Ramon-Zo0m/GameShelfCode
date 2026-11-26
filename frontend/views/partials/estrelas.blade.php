@php
    $notaValor = isset($nota) && $nota !== null ? (float) $nota : null;
    $estrelasCheias = $notaValor !== null ? (int) floor($notaValor / 2) : 0;
    $meiaEstrela = $notaValor !== null && (($notaValor / 2) - $estrelasCheias) >= 0.4;
@endphp

@if ($notaValor !== null)
    <span class="estrelas_box" title="Nota {{ number_format($notaValor, 1, ',', '.') }} / 10">
        <span class="estrelas_simbolos" aria-hidden="true">{{ str_repeat('★', $estrelasCheias) }}{{ $meiaEstrela ? '½' : '' }}</span>
        <span class="estrelas_nota">{{ number_format($notaValor, 1, ',', '.') }}</span>
    </span>
@else
    <span class="estrelas_box">
        <span class="estrelas_nota">Sem nota</span>
    </span>
@endif
