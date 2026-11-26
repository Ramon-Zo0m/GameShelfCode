@extends('layouts.app')

@section('titulo', 'Configurações do Perfil')

@section('conteudo')
<div class="barra_topo_biblioteca">
    <div>
        <h1>Configurações do Perfil</h1>
        <p class="contador_resultados">
            Personalize sua biografia e destaque o seu jogo favorito no GameShelf.
        </p>
    </div>

    <a href="{{ route('perfis.visualizar', $usuario->id) }}" class="botao botao_secundario">
        ← Voltar ao Meu Perfil
    </a>
</div>

<div class="config_perfil_layout">
    <section class="caixa">
        <form action="{{ route('perfil.salvar') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="campo_grupo" style="margin-bottom: 16px;">
                <label for="txtNome">Nome de Exibição</label>
                <input
                    type="text"
                    id="txtNome"
                    name="txtNome"
                    value="{{ old('txtNome', $usuario->nome) }}"
                    maxlength="120"
                    placeholder="Seu nome no GameShelf"
                >
            </div>

            <div class="campo_grupo" style="margin-bottom: 16px;">
                <label for="txtBiografia">Biografia do Perfil</label>
                <textarea
                    id="txtBiografia"
                    name="txtBiografia"
                    rows="4"
                    maxlength="500"
                    placeholder="Conte um pouco sobre seus gêneros favoritos, plataformas que joga ou o que busca na sua estante..."
                >{{ old('txtBiografia', $usuario->biografia) }}</textarea>
                <div class="texto_ajuda" style="display:flex; justify-content:space-between; gap:10px;">
                    <span>Aparecerá no topo do seu perfil público e no seu painel inicial.</span>
                    <span id="contadorBiografia">0 / 500</span>
                </div>
            </div>

            <div class="campo_grupo" style="margin-bottom: 20px;">
                <label for="cbxJogoFavorito">Jogo Favorito em Destaque</label>
                <select id="cbxJogoFavorito" name="cbxJogoFavorito">
                    <option
                        value=""
                        data-capa=""
                        data-nome=""
                        data-meta=""
                    >
                        -- Nenhum jogo destacado --
                    </option>

                    @if ($opcoesFavorito['estante']->isNotEmpty())
                        <optgroup label="Jogos da Sua Estante">
                            @foreach ($opcoesFavorito['estante'] as $item)
                                @php
                                    $jogo = $item->jogo;
                                    $meta = trim(($jogo->ano_lancamento ?? '') . ($jogo->genero ? ' • ' . $jogo->genero->nome : ''));
                                @endphp
                                <option
                                    value="{{ $jogo->id }}"
                                    data-capa="{{ $jogo->capa ?: '/images/capa-padrao.svg' }}"
                                    data-nome="{{ $jogo->nome }}"
                                    data-meta="{{ $meta }}"
                                    {{ (string) old('cbxJogoFavorito', $usuario->jogo_favorito_id) === (string) $jogo->id ? 'selected' : '' }}
                                >
                                    {{ $jogo->nome }} ({{ $item->status->rotulo() }})
                                </option>
                            @endforeach
                        </optgroup>
                    @endif

                    @if ($opcoesFavorito['catalogo']->isNotEmpty())
                        <optgroup label="Outros Jogos do Catálogo">
                            @foreach ($opcoesFavorito['catalogo'] as $jogo)
                                @php
                                    $meta = trim(($jogo->ano_lancamento ?? '') . ($jogo->genero ? ' • ' . $jogo->genero->nome : ''));
                                @endphp
                                <option
                                    value="{{ $jogo->id }}"
                                    data-capa="{{ $jogo->capa ?: '/images/capa-padrao.svg' }}"
                                    data-nome="{{ $jogo->nome }}"
                                    data-meta="{{ $meta }}"
                                    {{ (string) old('cbxJogoFavorito', $usuario->jogo_favorito_id) === (string) $jogo->id ? 'selected' : '' }}
                                >
                                    {{ $jogo->nome }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
                <span class="texto_ajuda">
                    Escolha qualquer jogo da sua estante ou do catálogo geral para exibir como destaque principal.
                </span>
            </div>

            <div class="acoes_formulario">
                <button type="submit" class="botao botao_principal">Salvar Configurações</button>
                <a href="{{ route('perfis.visualizar', $usuario->id) }}" class="botao botao_secundario">Cancelar</a>
            </div>
        </form>
    </section>

    <aside id="previewPerfilConfig" class="caixa preview_perfil_card">
        <div class="secao_cabecalho" style="margin-bottom: 14px;">
            <h2>Pré-visualização do Perfil</h2>
        </div>

        <div class="preview_perfil_topo">
            <div class="perfil_avatar_mini" id="previewAvatarIniciais">
                {{ mb_strtoupper(mb_substr(old('txtNome', $usuario->nome), 0, 2)) }}
            </div>
            <div>
                <h3 id="previewNomePerfil">{{ old('txtNome', $usuario->nome) }}</h3>
                <p class="preview_data">
                    Membro desde {{ $usuario->data_cadastro ? \Illuminate\Support\Carbon::parse($usuario->data_cadastro)->format('d/m/Y') : '-' }}
                </p>
            </div>
        </div>

        <p id="previewBioTexto" class="preview_bio_texto">
            {{ old('txtBiografia', $usuario->biografia) ?: 'Sua biografia aparecerá aqui para outros jogadores.' }}
        </p>

        <div id="previewFavoritoMini" class="preview_favorito_mini" style="{{ old('cbxJogoFavorito', $usuario->jogo_favorito_id) ? '' : 'display:none;' }}">
            <img
                id="previewFavoritoCapa"
                src="{{ $usuario->jogoFavorito?->capa ?: '/images/capa-padrao.svg' }}"
                alt="Jogo favorito"
                onerror="this.onerror=null;this.src='/images/capa-padrao.svg';"
            >
            <div>
                <span class="badge_favorito">★ Jogo Favorito</span>
                <strong id="previewFavoritoNome">{{ $usuario->jogoFavorito?->nome }}</strong>
                <span id="previewFavoritoMeta" class="preview_favorito_meta">
                    {{ trim(($usuario->jogoFavorito?->ano_lancamento ?? '') . ($usuario->jogoFavorito?->genero ? ' • ' . $usuario->jogoFavorito->genero->nome : '')) }}
                </span>
            </div>
        </div>

        <p id="previewFavoritoVazio" class="texto_ajuda" style="{{ old('cbxJogoFavorito', $usuario->jogo_favorito_id) ? 'display:none;' : '' }}">
            Nenhum jogo favorito selecionado ainda.
        </p>
    </aside>
</div>
@endsection
