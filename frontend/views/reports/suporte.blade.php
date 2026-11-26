@extends('layouts.app')

@section('titulo', 'Suporte & Reportar Bugs')

@section('conteudo')
<div class="barra_topo_biblioteca">
    <div>
        <h1>SUPORTE &amp; REPORTAR PROBLEMAS</h1>
        <span class="contador_resultados">
            Encontrou um bug, erro visual ou quer sugerir melhorias? Envie direto para a moderação.
        </span>
    </div>

    <a href="{{ route('dashboard') }}" class="botao botao_secundario">Voltar ao Início</a>
</div>

<section class="caixa">
    <div class="titulo">
        <span class="titulo_com_icone">@include('partials.icone', ['nome' => 'bug', 'tamanho' => 18]) NOVO REPORTE DE BUG OU SUGESTÃO</span>
    </div>

    <form action="{{ route('reports.bug.salvar') }}" method="POST">
        @csrf

        <div class="formulario_grid">
            <div class="campo_grupo">
                <label for="cbxTipo">Tipo do Reporte *</label>
                <select id="cbxTipo" name="cbxTipo" required>
                    <option value="bug" {{ old('cbxTipo', 'bug') === 'bug' ? 'selected' : '' }}>Bug / Erro Técnico</option>
                    <option value="sugestao" {{ old('cbxTipo') === 'sugestao' ? 'selected' : '' }}>Sugestão / Melhoria</option>
                </select>
            </div>

            <div class="campo_grupo">
                <label for="cbxMotivo">Categoria / Assunto *</label>
                <input
                    type="text"
                    id="cbxMotivo"
                    name="cbxMotivo"
                    value="{{ old('cbxMotivo') }}"
                    placeholder="Ex: Erro ao filtrar jogos, problema de layout..."
                    required
                >
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtPaginaUrl">Página ou Funcionalidade Afetada (opcional)</label>
                <input
                    type="text"
                    id="txtPaginaUrl"
                    name="txtPaginaUrl"
                    value="{{ old('txtPaginaUrl') }}"
                    placeholder="Ex: Catálogo, Minha Estante, Página do Jogo"
                >
            </div>

            <div class="campo_grupo coluna_cheia">
                <label for="txtDescricao">Descrição Detalhada *</label>
                <textarea
                    id="txtDescricao"
                    name="txtDescricao"
                    placeholder="Explique o que aconteceu, em qual tema/tela estava e como reproduzir o problema..."
                    required
                >{{ old('txtDescricao') }}</textarea>
            </div>
        </div>

        <div class="acoes_formulario">
            <button type="submit" id="btnEnviarBug" class="botao botao_principal">
                Enviar Reporte
            </button>
        </div>
    </form>
</section>

<section class="caixa">
    <div class="titulo">
        <span>MEUS REPORTES ENVIADOS ({{ $meusReports->count() }})</span>
    </div>

    @if ($meusReports->isEmpty())
        <p class="subtitulo" style="margin-bottom:0;">Você ainda não enviou nenhum reporte.</p>
    @else
        <div class="lista_reviews">
            @foreach ($meusReports as $rep)
                <article class="review_card" style="grid-template-columns: 1fr;">
                    <div>
                        <div class="report_topo" style="display:flex; flex-wrap:wrap; align-items:center; gap:8px; margin-bottom:8px;">
                            <span class="badge_report {{ $rep->classeCssStatus() }}">{{ $rep->rotuloStatus() }}</span>
                            <strong>{{ $rep->rotuloTipo() }}: {{ $rep->motivo }}</strong>
                            @if ($rep->pagina_url)
                                <span style="font-size:0.8rem; color:var(--gs-texto-suave);">({{ $rep->pagina_url }})</span>
                            @endif
                            <span style="margin-left:auto; font-size:0.78rem; color:var(--gs-texto-suave);">
                                {{ $rep->created_at?->format('d/m/Y H:i') }}
                            </span>
                        </div>

                        <p class="review_texto">{{ $rep->descricao }}</p>

                        @if ($rep->resposta_admin)
                            <div style="margin-top:10px; padding:10px 12px; border-left:3px solid var(--gs-primaria); background:var(--gs-bg-secundario); border-radius:4px;">
                                <strong style="font-size:0.78rem; color:var(--gs-primaria);">Resposta da Moderação:</strong>
                                <p style="font-size:0.88rem; margin-top:3px;">{{ $rep->resposta_admin }}</p>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
