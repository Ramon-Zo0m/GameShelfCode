<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="/images/logo-estante.png">
    <title>@yield('titulo', 'GameShelf') — Estante &amp; Reviews de Jogos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Nunito:wght@600;700;800&family=Orbitron:wght@600;800&family=Press+Start+2P&family=Rajdhani:wght@600;700&family=VT323&display=swap" rel="stylesheet">
    @vite(['scss/app.scss', 'js/app.js'])
</head>
<body class="tema-padrao">
    <script>
        (function () {
            const temas = ['tema-padrao', 'tema-ps2', 'tema-gameboy', 'tema-nintendo', 'tema-snes', 'tema-megadrive'];
            const salvo = localStorage.getItem('gameshelf_tema');
            if (salvo && temas.includes(salvo)) {
                document.body.classList.remove(...temas);
                document.body.classList.add(salvo);
            }
        })();
    </script>

    <header class="cabecalho">
        <div class="cabecalho_interno">
            <div class="marca_area">
                <div class="logotipo">
                    <a href="{{ auth()->check() ? (auth()->user()->ehAdmin() ? route('admin.dashboard') : route('dashboard')) : route('inicio') }}">
                        <img src="/images/logo-estante.png" alt="GameShelf" class="logo_estante_nav">
                        <span class="marca_texto">Game<span>Shelf</span></span>
                    </a>
                </div>
                <span class="badge_console_led">BATTERY</span>
            </div>

            <div class="sub_cabecalho">
                <nav class="menu" aria-label="Navegação principal">
                    @auth
                        @if (auth()->user()->ehAdmin())
                            <div class="item_menu">
                                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'ativo' : '' }}">Painel de Moderação</a>
                            </div>
                            <div class="item_menu">
                                <a href="{{ route('explorar') }}" class="{{ request()->routeIs('explorar') ? 'ativo' : '' }}">Explorar</a>
                            </div>
                            <div class="item_menu">
                                <a href="{{ route('catalogo.index') }}" class="{{ request()->routeIs('catalogo.*') ? 'ativo' : '' }}">Catálogo</a>
                            </div>
                            <div class="item_menu">
                                <a href="{{ route('reviews.index') }}" class="{{ request()->routeIs('reviews.index') ? 'ativo' : '' }}">Reviews</a>
                            </div>
                        @else
                            <div class="item_menu">
                                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'ativo' : '' }}">Início</a>
                            </div>
                            <div class="item_menu">
                                <a href="{{ route('biblioteca') }}" class="{{ request()->routeIs('biblioteca') ? 'ativo' : '' }}">Estante</a>
                            </div>
                            <div class="item_menu">
                                <a href="{{ route('reviews.index') }}" class="{{ request()->routeIs('reviews.index') ? 'ativo' : '' }}">Reviews</a>
                            </div>
                            <div class="item_menu">
                                <a href="{{ route('catalogo.index') }}" class="{{ request()->routeIs('catalogo.*') ? 'ativo' : '' }}">Catálogo</a>
                            </div>
                        @endif
                    @else
                        <div class="item_menu">
                            <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio', 'explorar') ? 'ativo' : '' }}">Explorar</a>
                        </div>
                        <div class="item_menu">
                            <a href="{{ route('catalogo.index') }}" class="{{ request()->routeIs('catalogo.*') ? 'ativo' : '' }}">Catálogo</a>
                        </div>
                        <div class="item_menu">
                            <a href="{{ route('reviews.index') }}" class="{{ request()->routeIs('reviews.index') ? 'ativo' : '' }}">Reviews</a>
                        </div>
                        <div class="item_menu">
                            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'ativo' : '' }}">Entrar</a>
                        </div>
                        <div class="item_menu">
                            <a href="{{ route('cadastro') }}" class="{{ request()->routeIs('cadastro') ? 'ativo' : '' }}">Cadastrar</a>
                        </div>
                    @endauth
                </nav>

                @auth
                    <button
                        type="button"
                        id="btnAbrirGavetaNotificacoes"
                        class="botao_notificacao_topo"
                        aria-expanded="false"
                        aria-controls="gavetaNotificacoes"
                        aria-label="Abrir notificações"
                        title="Notificações"
                    >
                        @include('partials.icone', ['nome' => 'bell', 'tamanho' => 18])
                        @if (($notificacoesNaoLidasCount ?? 0) > 0)
                            <span class="notificacao_badge">{{ $notificacoesNaoLidasCount }}</span>
                        @endif
                    </button>

                    <button
                        type="button"
                        id="btnAbrirGavetaPerfil"
                        class="botao_perfil_topo"
                        aria-expanded="false"
                        aria-controls="gavetaPerfil"
                        aria-label="Abrir menu do perfil"
                        title="{{ auth()->user()->nome }}"
                    >
                        <span class="perfil_icone_circulo">{{ mb_strtoupper(mb_substr(auth()->user()->nome, 0, 2)) }}</span>
                    </button>
                @else
                    <button
                        type="button"
                        id="btnAbrirGavetaTema"
                        class="botao_tema_topo"
                        aria-expanded="false"
                        aria-controls="gavetaTema"
                    >
                        @include('partials.icone', ['nome' => 'palette', 'tamanho' => 15])
                        <span>Tema</span>
                    </button>
                @endauth
            </div>
        </div>
    </header>

    <div id="gavetaTemaOverlay" class="gaveta_tema_overlay" aria-hidden="true"></div>

    @auth
        <aside id="gavetaPerfil" class="gaveta_tema gaveta_perfil" aria-hidden="true" aria-label="Menu do perfil">
            <div class="gaveta_tema_cabecalho">
                <div class="gaveta_perfil_usuario">
                    <span class="perfil_icone_circulo">{{ mb_strtoupper(mb_substr(auth()->user()->nome, 0, 2)) }}</span>
                    <div>
                        <h2>{{ auth()->user()->nome }}</h2>
                        <span>{{ auth()->user()->email }}</span>
                    </div>
                </div>
                <button type="button" id="btnFecharGavetaPerfil" class="btn_fechar_gaveta" aria-label="Fechar menu do perfil">
                    @include('partials.icone', ['nome' => 'x', 'tamanho' => 16])
                </button>
            </div>

            <nav class="gaveta_perfil_lista" aria-label="Opções do perfil">
                <a href="{{ route('perfis.visualizar', auth()->id()) }}" class="gaveta_opcao_item {{ request()->routeIs('perfis.visualizar') && (int) request()->route('id') === (int) auth()->id() ? 'ativo' : '' }}">
                    <span class="gaveta_opcao_conteudo">
                        @include('partials.icone', ['nome' => 'user', 'tamanho' => 18])
                        <span>
                            <strong>Meu Perfil</strong>
                            <small>Ver estante, bio e jogo favorito</small>
                        </span>
                    </span>
                    <span class="gaveta_seta" aria-hidden="true">@include('partials.icone', ['nome' => 'chevron-right', 'tamanho' => 16])</span>
                </a>

                <a href="{{ route('perfil.configuracoes') }}" class="gaveta_opcao_item {{ request()->routeIs('perfil.configuracoes') ? 'ativo' : '' }}">
                    <span class="gaveta_opcao_conteudo">
                        @include('partials.icone', ['nome' => 'settings', 'tamanho' => 18])
                        <span>
                            <strong>Configurar Perfil</strong>
                            <small>Biografia e jogo favorito</small>
                        </span>
                    </span>
                    <span class="gaveta_seta" aria-hidden="true">@include('partials.icone', ['nome' => 'chevron-right', 'tamanho' => 16])</span>
                </a>

                <button
                    type="button"
                    id="btnAbrirGavetaNotificacoesMenu"
                    class="gaveta_opcao_item"
                >
                    <span class="gaveta_opcao_conteudo">
                        @include('partials.icone', ['nome' => 'bell', 'tamanho' => 18])
                        <span>
                            <strong>Notificações</strong>
                            <small>
                                {{ ($notificacoesNaoLidasCount ?? 0) > 0 ? $notificacoesNaoLidasCount . ' aviso(s) não lido(s)' : 'Avisos da moderação' }}
                            </small>
                        </span>
                    </span>
                    <span class="gaveta_seta" aria-hidden="true">@include('partials.icone', ['nome' => 'chevron-right', 'tamanho' => 16])</span>
                </button>

                <button
                    type="button"
                    id="btnAbrirGavetaTema"
                    class="gaveta_opcao_item"
                    aria-expanded="false"
                    aria-controls="gavetaTema"
                >
                    <span class="gaveta_opcao_conteudo">
                        @include('partials.icone', ['nome' => 'palette', 'tamanho' => 18])
                        <span>
                            <strong>Tema</strong>
                            <small id="temaAtualRotulo">GameShelf Escuro</small>
                        </span>
                    </span>
                    <span class="gaveta_seta" aria-hidden="true">@include('partials.icone', ['nome' => 'chevron-right', 'tamanho' => 16])</span>
                </button>

                @if (auth()->user()->ehAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="gaveta_opcao_item {{ request()->routeIs('admin.*') ? 'ativo' : '' }}">
                        <span class="gaveta_opcao_conteudo">
                            @include('partials.icone', ['nome' => 'shield', 'tamanho' => 18])
                            <span>
                                <strong>Painel de Moderação</strong>
                                <small>Denúncias e bugs</small>
                            </span>
                        </span>
                        <span class="gaveta_seta" aria-hidden="true">@include('partials.icone', ['nome' => 'chevron-right', 'tamanho' => 16])</span>
                    </a>
                @else
                    <a href="{{ route('reports.criar') }}" class="gaveta_opcao_item {{ request()->routeIs('reports.*') ? 'ativo' : '' }}">
                        <span class="gaveta_opcao_conteudo">
                            @include('partials.icone', ['nome' => 'life-buoy', 'tamanho' => 18])
                            <span>
                                <strong>Suporte</strong>
                                <small>Reportar bugs ou dúvidas</small>
                            </span>
                        </span>
                        <span class="gaveta_seta" aria-hidden="true">@include('partials.icone', ['nome' => 'chevron-right', 'tamanho' => 16])</span>
                    </a>
                @endif
            </nav>

            <form action="{{ route('logout') }}" method="POST" class="gaveta_perfil_rodape">
                @csrf
                <button type="submit" id="btnSair" name="btnSair" class="gaveta_opcao_item gaveta_opcao_sair">
                    <span class="gaveta_opcao_conteudo">
                        @include('partials.icone', ['nome' => 'log-out', 'tamanho' => 18])
                        <span>
                            <strong>Sair</strong>
                            <small>Encerrar sessão</small>
                        </span>
                    </span>
                </button>
            </form>
        </aside>

        <aside id="gavetaNotificacoes" class="gaveta_tema gaveta_notificacoes" aria-hidden="true" aria-label="Notificações">
            <div class="gaveta_tema_cabecalho">
                <div class="gaveta_tema_titulo_grupo">
                    <button type="button" id="btnVoltarGavetaPerfilNotif" class="btn_voltar_gaveta" aria-label="Voltar ao menu do perfil" title="Voltar ao perfil">
                        @include('partials.icone', ['nome' => 'arrow-left', 'tamanho' => 16])
                    </button>
                    <h2>Notificações</h2>
                </div>
                <button type="button" id="btnFecharGavetaNotificacoes" class="btn_fechar_gaveta" aria-label="Fechar notificações">
                    @include('partials.icone', ['nome' => 'x', 'tamanho' => 16])
                </button>
            </div>

            @if (($notificacoesNaoLidasCount ?? 0) > 0)
                <form action="{{ route('notificacoes.ler_todas') }}" method="POST" style="margin:0;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="botao botao_secundario botao_pequeno botao_largo">
                        Marcar todas como lidas ({{ $notificacoesNaoLidasCount }})
                    </button>
                </form>
            @endif

            @if (($notificacoesUsuario ?? collect())->isEmpty())
                <div class="estado_vazio" style="padding: 24px 14px;">
                    <div class="icone_vazio">@include('partials.icone', ['nome' => 'bell', 'tamanho' => 28])</div>
                    <h3>Nenhuma notificação</h3>
                    <p style="margin-bottom:0;">Avisos sobre moderação das suas reviews aparecerão aqui com o motivo detalhado.</p>
                </div>
            @else
                <div class="notificacao_lista">
                    @foreach ($notificacoesUsuario as $notif)
                        <article class="notificacao_item {{ $notif->foiLida() ? '' : 'nao_lida' }}">
                            <div class="notificacao_topo">
                                <strong>{{ $notif->titulo }}</strong>
                                <span>{{ $notif->created_at?->format('d/m H:i') }}</span>
                            </div>
                            <div class="notificacao_jogo">Jogo: <strong>{{ $notif->jogo_nome }}</strong></div>
                            <div class="notificacao_motivo_box">
                                <strong>Motivo:</strong> {{ $notif->motivo }}
                            </div>
                            @if ($notif->trecho_review)
                                <p class="notificacao_trecho">"{{ $notif->trecho_review }}"</p>
                            @endif
                            @if (! $notif->foiLida())
                                <form action="{{ route('notificacoes.lida', $notif->id) }}" method="POST" style="margin-top:8px;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="botao botao_secundario botao_pequeno">Marcar como lida</button>
                                </form>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </aside>
    @endauth

    <aside id="gavetaTema" class="gaveta_tema" aria-hidden="true" aria-label="Escolher tema de console">
        <div class="gaveta_tema_cabecalho">
            <div class="gaveta_tema_titulo_grupo">
                @auth
                    <button type="button" id="btnVoltarGavetaPerfil" class="btn_voltar_gaveta" aria-label="Voltar ao menu do perfil" title="Voltar ao perfil">
                        @include('partials.icone', ['nome' => 'arrow-left', 'tamanho' => 16])
                    </button>
                @endauth
                <h2>Temas de Consoles</h2>
            </div>
            <button type="button" id="btnFecharGavetaTema" class="btn_fechar_gaveta" aria-label="Fechar gaveta">
                @include('partials.icone', ['nome' => 'x', 'tamanho' => 16])
            </button>
        </div>
        <p class="gaveta_tema_sub">
            Personalize o visual do GameShelf com paletas inspiradas em consoles clássicos.
        </p>

        <div class="gaveta_tema_lista">
            <button type="button" class="tema_opcao_card ativo" data-tema="tema-padrao">
                <div class="tema_opcao_info">
                    <strong>GameShelf Escuro</strong>
                    <span>Visual padrão cinematográfico</span>
                </div>
                <span class="tema_amostras" aria-hidden="true">
                    <i style="background:#14181c;"></i>
                    <i style="background:#00e054;"></i>
                    <i style="background:#ff8000;"></i>
                </span>
            </button>

            <button type="button" class="tema_opcao_card" data-tema="tema-ps2">
                <div class="tema_opcao_info">
                    <strong>PlayStation 2</strong>
                    <span>BIOS azul-cobalto e brilho ciano</span>
                </div>
                <span class="tema_amostras" aria-hidden="true">
                    <i style="background:#01040d;"></i>
                    <i style="background:#0ea5e9;"></i>
                    <i style="background:#67e8f9;"></i>
                </span>
            </button>

            <button type="button" class="tema_opcao_card" data-tema="tema-gameboy">
                <div class="tema_opcao_info">
                    <strong>Game Boy (DMG-01)</strong>
                    <span>LCD verde-oliva e botões magenta</span>
                </div>
                <span class="tema_amostras" aria-hidden="true">
                    <i style="background:#9bbc0f;"></i>
                    <i style="background:#0f380f;"></i>
                    <i style="background:#8b1d41;"></i>
                </span>
            </button>

            <button type="button" class="tema_opcao_card" data-tema="tema-nintendo">
                <div class="tema_opcao_info">
                    <strong>Nintendo (NES)</strong>
                    <span>Control Deck cinza, preto e vermelho</span>
                </div>
                <span class="tema_amostras" aria-hidden="true">
                    <i style="background:#dcdcdc;"></i>
                    <i style="background:#222222;"></i>
                    <i style="background:#e60012;"></i>
                </span>
            </button>

            <button type="button" class="tema_opcao_card" data-tema="tema-snes">
                <div class="tema_opcao_info">
                    <strong>Super Nintendo (SNES)</strong>
                    <span>Cinza clássico, roxo lavanda e ABXY</span>
                </div>
                <span class="tema_amostras" aria-hidden="true">
                    <i style="background:#d4d1dc;"></i>
                    <i style="background:#524392;"></i>
                    <i style="background:#eab308;"></i>
                </span>
            </button>

            <button type="button" class="tema_opcao_card" data-tema="tema-megadrive">
                <div class="tema_opcao_info">
                    <strong>Mega Drive / Genesis</strong>
                    <span>Preto 16-bit, grid azul e vermelho</span>
                </div>
                <span class="tema_amostras" aria-hidden="true">
                    <i style="background:#07080c;"></i>
                    <i style="background:#1d4ed8;"></i>
                    <i style="background:#e11d48;"></i>
                </span>
            </button>
        </div>
    </aside>

    <main>
        <div class="principal">
            @if (session('sucesso'))
                <div class="alerta alerta_sucesso" role="status">
                    <span class="alerta_linha">@include('partials.icone', ['nome' => 'check-circle', 'tamanho' => 16]) <span>{{ session('sucesso') }}</span></span>
                </div>
            @endif

            @if (session('erro'))
                <div class="alerta alerta_erro" role="alert">
                    <span class="alerta_linha">@include('partials.icone', ['nome' => 'alert-triangle', 'tamanho' => 16]) <span>{{ session('erro') }}</span></span>
                </div>
            @endif

            @if ($errors->any() && !request()->routeIs('login') && !request()->routeIs('cadastro'))
                <div class="alerta alerta_erro" role="alert">
                    <div>
                        <strong>Por favor, corrija os seguintes erros:</strong>
                        <ul>
                            @foreach ($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('conteudo')
        </div>
    </main>

    @if (auth()->check() && ! auth()->user()->ehAdmin())
        <div id="modalReportReview" class="modal_report_overlay" aria-hidden="true">
            <div class="modal_report_box" role="dialog" aria-modal="true" aria-labelledby="tituloModalReport">
                <div class="modal_report_header">
                    <h2 id="tituloModalReport" class="titulo_com_icone">
                        @include('partials.icone', ['nome' => 'flag', 'tamanho' => 18])
                        <span>Denunciar Review</span>
                    </h2>
                    <button type="button" id="btnFecharModalReport" class="btn_fechar_gaveta" aria-label="Fechar modal">
                        @include('partials.icone', ['nome' => 'x', 'tamanho' => 16])
                    </button>
                </div>

                <div id="previewModalReport" class="modal_review_preview"></div>

                <form id="formReportReview" action="#" method="POST">
                    @csrf
                    <div class="campo_grupo" style="margin-bottom: 12px;">
                        <label for="cbxMotivoReport">Motivo da Denúncia *</label>
                        <select id="cbxMotivoReport" name="cbxMotivo" required>
                            <option value="Conteúdo inadequado ou ofensivo">Conteúdo inadequado ou ofensivo</option>
                            <option value="Spoiler sem aviso">Spoiler sem aviso</option>
                            <option value="Discurso de ódio / assédio">Discurso de ódio / assédio</option>
                            <option value="Spam ou propaganda">Spam ou propaganda</option>
                            <option value="Review falsa ou fora de contexto">Review falsa ou fora de contexto</option>
                        </select>
                    </div>

                    <div class="campo_grupo" style="margin-bottom: 16px;">
                        <label for="txtDescricaoReport">Detalhes para a Moderação *</label>
                        <textarea
                            id="txtDescricaoReport"
                            name="txtDescricao"
                            rows="3"
                            placeholder="Explique por que esta review é inadequada ou polêmica..."
                            required
                        ></textarea>
                    </div>

                    <div style="display:flex; gap:10px; justify-content:flex-end;">
                        <button type="button" id="btnCancelarModalReport" class="botao botao_secundario">Cancelar</button>
                        <button type="submit" class="botao botao_perigo">Enviar Denúncia</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if (auth()->check() && auth()->user()->ehAdmin())
        <div id="modalRemoverReviewAdmin" class="modal_report_overlay" aria-hidden="true">
            <div class="modal_report_box" role="dialog" aria-modal="true" aria-labelledby="tituloModalRemoverAdmin">
                <div class="modal_report_header">
                    <h2 id="tituloModalRemoverAdmin" class="titulo_com_icone">
                        @include('partials.icone', ['nome' => 'trash', 'tamanho' => 18])
                        <span>Remover Review</span>
                    </h2>
                    <button type="button" id="btnFecharModalRemoverAdmin" class="btn_fechar_gaveta" aria-label="Fechar modal">
                        @include('partials.icone', ['nome' => 'x', 'tamanho' => 16])
                    </button>
                </div>

                <div id="previewModalRemoverAdmin" class="modal_review_preview"></div>

                <form id="formRemoverReviewAdmin" action="#" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="campo_grupo" style="margin-bottom: 12px;">
                        <label for="cbxMotivoRemocao">Motivo da Exclusão *</label>
                        <select id="cbxMotivoRemocao" name="cbxMotivoRemocao" required>
                            <option value="Conteúdo inadequado ou ofensivo">Conteúdo inadequado ou ofensivo</option>
                            <option value="Discurso de ódio ou assédio">Discurso de ódio ou assédio</option>
                            <option value="Spoiler sem aviso">Spoiler sem aviso</option>
                            <option value="Spam ou propaganda">Spam ou propaganda</option>
                            <option value="Violação das diretrizes da comunidade">Violação das diretrizes da comunidade</option>
                        </select>
                    </div>

                    <div class="campo_grupo" style="margin-bottom: 16px;">
                        <label for="txtDetalhesRemocao">Observação para o autor (opcional)</label>
                        <textarea
                            id="txtDetalhesRemocao"
                            name="txtDetalhesRemocao"
                            rows="3"
                            placeholder="Explique ao jogador o motivo pelo qual a review foi removida..."
                        ></textarea>
                    </div>

                    <div style="display:flex; gap:10px; justify-content:flex-end;">
                        <button type="button" id="btnCancelarModalRemoverAdmin" class="botao botao_secundario">Cancelar</button>
                        <button type="submit" class="botao botao_perigo">Confirmar Remoção</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <footer class="rodape">
        <div class="cont_rodape">
            <div class="rodape_marca">
                <img src="/images/logo-gameshelf.png" alt="GameShelf" class="logo_rodape">
                <span>GameShelf &copy; {{ date('Y') }} — Sua estante virtual de jogos</span>
            </div>
            <span>Todos os direitos reservados.</span>
        </div>
    </footer>
</body>
</html>
