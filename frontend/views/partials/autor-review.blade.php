@if (auth()->check() && $autor)
    <a href="{{ route('perfis.visualizar', $autor->id) }}" class="autor_review_link" title="Ver perfil de {{ $autor->nome }}">
        <span class="avatar_usuario">{{ mb_strtoupper(mb_substr($autor->nome, 0, 1)) }}</span>
        <strong>{{ $autor->nome }}</strong>
    </a>
@else
    <span class="avatar_usuario">{{ mb_strtoupper(mb_substr($autor->nome ?? 'U', 0, 1)) }}</span>
    <strong>{{ $autor->nome ?? 'Usuário' }}</strong>
@endif
