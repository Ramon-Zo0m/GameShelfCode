@extends('layouts.app')

@section('titulo', 'Painel Administrativo — Moderação & Reports')

@section('conteudo')
<div class="barra_topo_biblioteca">
    <div>
        <h1 class="titulo_com_icone">
            @include('partials.icone', ['nome' => 'shield', 'tamanho' => 24])
            <span>PAINEL ADMINISTRATIVO — REPORTS</span>
        </h1>
        <span class="contador_resultados">
            Modere denúncias de reviews polêmicas/inadequadas e acompanhe reportes de bugs da comunidade.
        </span>
    </div>

    <a href="{{ route('explorar') }}" class="botao botao_secundario">Ver Vitrine Pública</a>
</div>

<section class="caixa">
    <div class="grade_estatisticas">
        <div class="card_stat card_stat_total">
            <span class="stat_titulo">TOTAL REPORTS</span>
            <span class="stat_valor">{{ $estatisticas['total'] }}</span>
        </div>
        <div class="card_stat card_stat_quero_jogar">
            <span class="stat_titulo">PENDENTES</span>
            <span class="stat_valor">{{ $estatisticas['pendentes'] }}</span>
        </div>
        <div class="card_stat card_stat_jogando">
            <span class="stat_titulo">EM ANÁLISE</span>
            <span class="stat_valor">{{ $estatisticas['em_analise'] }}</span>
        </div>
        <div class="card_stat card_stat_concluido">
            <span class="stat_titulo">RESOLVIDOS</span>
            <span class="stat_valor">{{ $estatisticas['resolvidos'] }}</span>
        </div>
        <div class="card_stat card_stat_abandonado">
            <span class="stat_titulo">DENÚNCIAS REVIEW</span>
            <span class="stat_valor">{{ $estatisticas['reviews'] }}</span>
        </div>
        <div class="card_stat card_stat_horas">
            <span class="stat_titulo">BUGS / SUGESTÕES</span>
            <span class="stat_valor">{{ $estatisticas['bugs'] }}</span>
        </div>
    </div>
</section>

<section class="barra_filtros">
    <form action="{{ route('admin.dashboard') }}" method="GET">
        <div class="linha_filtros" style="grid-template-columns: 1.5fr 1fr 1fr auto;">
            <div class="filtro_item">
                <label for="txtPesquisa">Buscar nos reports</label>
                <input
                    type="text"
                    id="txtPesquisa"
                    name="txtPesquisa"
                    value="{{ $filtros['pesquisa'] ?? '' }}"
                    placeholder="Motivo, descrição ou autor..."
                >
            </div>

            <div class="filtro_item">
                <label for="cbxTipo">Tipo</label>
                <select id="cbxTipo" name="cbxTipo">
                    <option value="">Todos</option>
                    <option value="review" {{ ($filtros['tipo'] ?? '') === 'review' ? 'selected' : '' }}>Denúncia de Review</option>
                    <option value="bug" {{ ($filtros['tipo'] ?? '') === 'bug' ? 'selected' : '' }}>Bug / Erro</option>
                    <option value="sugestao" {{ ($filtros['tipo'] ?? '') === 'sugestao' ? 'selected' : '' }}>Sugestão</option>
                </select>
            </div>

            <div class="filtro_item">
                <label for="cbxStatus">Status</label>
                <select id="cbxStatus" name="cbxStatus">
                    <option value="">Todos</option>
                    <option value="pendente" {{ ($filtros['status'] ?? '') === 'pendente' ? 'selected' : '' }}>Pendente</option>
                    <option value="em_analise" {{ ($filtros['status'] ?? '') === 'em_analise' ? 'selected' : '' }}>Em Análise</option>
                    <option value="resolvido" {{ ($filtros['status'] ?? '') === 'resolvido' ? 'selected' : '' }}>Resolvido</option>
                    <option value="rejeitado" {{ ($filtros['status'] ?? '') === 'rejeitado' ? 'selected' : '' }}>Rejeitado</option>
                </select>
            </div>

            <div class="filtro_acoes">
                <button type="submit" class="botao botao_sucesso">Filtrar</button>
                <a href="{{ route('admin.dashboard') }}" class="botao botao_secundario">Limpar</a>
            </div>
        </div>
    </form>
</section>

@if ($reports->isEmpty())
    <div class="estado_vazio">
        <div class="icone_vazio">@include('partials.icone', ['nome' => 'check-circle', 'tamanho' => 36])</div>
        <h3>Nenhum report encontrado</h3>
        <p>Não há denúncias ou reportes de bugs correspondentes a esse filtro.</p>
    </div>
@else
    <div class="lista_reports_admin">
        @foreach ($reports as $rep)
            <article class="report_admin_card">
                <div>
                    <div class="report_topo">
                        <span class="report_tipo_pill">{{ $rep->rotuloTipo() }}</span>
                        <span class="badge_report {{ $rep->classeCssStatus() }}">{{ $rep->rotuloStatus() }}</span>
                        <span style="font-size:0.78rem; color:var(--gs-texto-suave);">
                            #{{ $rep->id }} • {{ $rep->created_at?->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <h3 style="margin-bottom:6px;">{{ $rep->motivo }}</h3>
                    <p style="font-size:0.84rem; color:var(--gs-texto-suave); margin-bottom:8px;">
                        Enviado por <strong>{{ $rep->usuario->nome ?? 'Usuário' }}</strong>
                        ({{ $rep->usuario->email ?? '-' }})
                        @if ($rep->pagina_url)
                            • Local: <span>{{ $rep->pagina_url }}</span>
                        @endif
                    </p>
                    <p class="review_texto">{{ $rep->descricao }}</p>

                    @if ($rep->tipo === 'review' && $rep->jogoBiblioteca)
                        @php
                            $reviewAindaExiste = $rep->jogoBiblioteca->nota !== null || ! empty($rep->jogoBiblioteca->comentario);
                        @endphp
                        <div class="report_review_alvo">
                            <strong>
                                Review Denunciada — {{ $rep->jogoBiblioteca->jogo->nome ?? 'Jogo' }}
                                (por {{ $rep->jogoBiblioteca->usuario->nome ?? 'Autor' }} • Nota {{ $rep->jogoBiblioteca->nota ?? '-' }})
                            </strong>
                            @if ($reviewAindaExiste)
                                <p>"{{ $rep->jogoBiblioteca->comentario ?: 'Avaliou apenas com nota numérica.' }}"</p>
                            @else
                                <p><em>Esta review já foi removida e não aparece mais na comunidade.</em></p>
                            @endif
                        </div>
                    @endif
                </div>

                <form action="{{ route('admin.reports.atualizar', $rep->id) }}" method="POST" class="report_moderacao_form">
                    @csrf
                    @method('PATCH')

                    <div class="campo_grupo">
                        <label for="status_{{ $rep->id }}">Status da Moderação</label>
                        <select id="status_{{ $rep->id }}" name="cbxStatus" required>
                            <option value="pendente" {{ $rep->status === 'pendente' ? 'selected' : '' }}>Pendente</option>
                            <option value="em_analise" {{ $rep->status === 'em_analise' ? 'selected' : '' }}>Em Análise</option>
                            <option value="resolvido" {{ $rep->status === 'resolvido' ? 'selected' : '' }}>Resolvido</option>
                            <option value="rejeitado" {{ $rep->status === 'rejeitado' ? 'selected' : '' }}>Rejeitado</option>
                        </select>
                    </div>

                    <div class="campo_grupo">
                        <label for="resp_{{ $rep->id }}">Resposta / Parecer do Administrador</label>
                        <textarea
                            id="resp_{{ $rep->id }}"
                            name="txtRespostaAdmin"
                            rows="3"
                            placeholder="Registre a decisão da moderação..."
                        >{{ $rep->resposta_admin }}</textarea>
                    </div>

                    @if ($rep->tipo === 'review' && $rep->jogoBiblioteca && ($rep->jogoBiblioteca->nota !== null || ! empty($rep->jogoBiblioteca->comentario)))
                        <label class="chk_linha">
                            <input type="checkbox" name="chkRemoverComentario" value="1">
                            Remover esta review (apagar nota e comentário e notificar o autor)
                        </label>
                    @endif

                    <button type="submit" class="botao botao_principal botao_pequeno">
                        Salvar Moderação
                    </button>
                </form>
            </article>
        @endforeach
    </div>

    <div class="paginacao">
        {{ $reports->links() }}
    </div>
@endif
@endsection
