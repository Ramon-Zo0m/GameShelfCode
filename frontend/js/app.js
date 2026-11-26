import './bootstrap';
import './validacao';

const TEMAS_DISPONIVEIS = [
    'tema-padrao',
    'tema-ps2',
    'tema-gameboy',
    'tema-nintendo',
    'tema-snes',
    'tema-megadrive',
];

const CHAVE_TEMA = 'gameshelf_tema';

const ROTULOS_TEMAS = {
    'tema-padrao': 'GameShelf Escuro',
    'tema-ps2': 'PlayStation 2',
    'tema-gameboy': 'Game Boy (DMG-01)',
    'tema-nintendo': 'Nintendo (NES)',
    'tema-snes': 'Super Nintendo (SNES)',
    'tema-megadrive': 'Mega Drive / Genesis',
};

window.aplicarTemaConsole = function (tema) {
    const temaValido = TEMAS_DISPONIVEIS.includes(tema) ? tema : 'tema-padrao';
    document.body.classList.remove(...TEMAS_DISPONIVEIS);
    document.body.classList.add(temaValido);
    localStorage.setItem(CHAVE_TEMA, temaValido);

    document.querySelectorAll('.tema_opcao_card').forEach((card) => {
        card.classList.toggle('ativo', card.dataset.tema === temaValido);
    });

    const rotuloTema = document.getElementById('temaAtualRotulo');
    if (rotuloTema) {
        rotuloTema.textContent = ROTULOS_TEMAS[temaValido] || 'GameShelf Escuro';
    }
};

function inicializarGavetaTemas() {
    const btnAbrirPerfil = document.getElementById('btnAbrirGavetaPerfil');
    const btnFecharPerfil = document.getElementById('btnFecharGavetaPerfil');
    const btnVoltarPerfil = document.getElementById('btnVoltarGavetaPerfil');
    const btnVoltarPerfilNotif = document.getElementById('btnVoltarGavetaPerfilNotif');
    const gavetaPerfil = document.getElementById('gavetaPerfil');

    const btnAbrirTema = document.getElementById('btnAbrirGavetaTema');
    const btnFecharTema = document.getElementById('btnFecharGavetaTema');
    const gavetaTema = document.getElementById('gavetaTema');

    const btnAbrirNotif = document.getElementById('btnAbrirGavetaNotificacoes');
    const btnAbrirNotifMenu = document.getElementById('btnAbrirGavetaNotificacoesMenu');
    const btnFecharNotif = document.getElementById('btnFecharGavetaNotificacoes');
    const gavetaNotif = document.getElementById('gavetaNotificacoes');

    const overlay = document.getElementById('gavetaTemaOverlay');

    if (!overlay || (!gavetaTema && !gavetaPerfil && !gavetaNotif)) {
        return;
    }

    const definirEstado = (gaveta, trigger, aberto) => {
        if (!gaveta) return;
        gaveta.classList.toggle('aberta', aberto);
        gaveta.setAttribute('aria-hidden', aberto ? 'false' : 'true');
        if (trigger) {
            trigger.setAttribute('aria-expanded', aberto ? 'true' : 'false');
        }
    };

    const fecharTudo = () => {
        definirEstado(gavetaPerfil, btnAbrirPerfil, false);
        definirEstado(gavetaTema, btnAbrirTema, false);
        definirEstado(gavetaNotif, btnAbrirNotif, false);
        overlay.classList.remove('aberta');
        overlay.setAttribute('aria-hidden', 'true');
    };

    const abrirPerfil = () => {
        if (!gavetaPerfil) return;
        definirEstado(gavetaTema, btnAbrirTema, false);
        definirEstado(gavetaNotif, btnAbrirNotif, false);
        definirEstado(gavetaPerfil, btnAbrirPerfil, true);
        overlay.classList.add('aberta');
        overlay.setAttribute('aria-hidden', 'false');
    };

    const abrirTema = () => {
        if (!gavetaTema) return;
        definirEstado(gavetaPerfil, btnAbrirPerfil, false);
        definirEstado(gavetaNotif, btnAbrirNotif, false);
        definirEstado(gavetaTema, btnAbrirTema, true);
        overlay.classList.add('aberta');
        overlay.setAttribute('aria-hidden', 'false');
    };

    const abrirNotificacoes = () => {
        if (!gavetaNotif) return;
        definirEstado(gavetaPerfil, btnAbrirPerfil, false);
        definirEstado(gavetaTema, btnAbrirTema, false);
        definirEstado(gavetaNotif, btnAbrirNotif, true);
        overlay.classList.add('aberta');
        overlay.setAttribute('aria-hidden', 'false');
    };

    if (btnAbrirPerfil && gavetaPerfil) {
        btnAbrirPerfil.addEventListener('click', () => {
            if (gavetaPerfil.classList.contains('aberta')) {
                fecharTudo();
            } else {
                abrirPerfil();
            }
        });
    }

    if (btnFecharPerfil) {
        btnFecharPerfil.addEventListener('click', fecharTudo);
    }

    if (btnAbrirTema && gavetaTema) {
        btnAbrirTema.addEventListener('click', () => {
            if (gavetaTema.classList.contains('aberta')) {
                fecharTudo();
            } else {
                abrirTema();
            }
        });
    }

    if (btnAbrirNotif && gavetaNotif) {
        btnAbrirNotif.addEventListener('click', () => {
            if (gavetaNotif.classList.contains('aberta')) {
                fecharTudo();
            } else {
                abrirNotificacoes();
            }
        });
    }

    if (btnAbrirNotifMenu && gavetaNotif) {
        btnAbrirNotifMenu.addEventListener('click', abrirNotificacoes);
    }

    if (btnVoltarPerfil) {
        btnVoltarPerfil.addEventListener('click', abrirPerfil);
    }

    if (btnVoltarPerfilNotif) {
        btnVoltarPerfilNotif.addEventListener('click', abrirPerfil);
    }

    if (btnFecharTema) {
        btnFecharTema.addEventListener('click', fecharTudo);
    }

    if (btnFecharNotif) {
        btnFecharNotif.addEventListener('click', fecharTudo);
    }

    overlay.addEventListener('click', fecharTudo);

    document.addEventListener('keydown', (e) => {
        const algumaAberta = (gavetaPerfil && gavetaPerfil.classList.contains('aberta'))
            || (gavetaTema && gavetaTema.classList.contains('aberta'))
            || (gavetaNotif && gavetaNotif.classList.contains('aberta'));
        if (e.key === 'Escape' && algumaAberta) {
            fecharTudo();
        }
    });

    document.querySelectorAll('.tema_opcao_card').forEach((card) => {
        card.addEventListener('click', () => {
            window.aplicarTemaConsole(card.dataset.tema);
            fecharTudo();
        });
    });
}

window.confirmarExclusao = function (event) {
    if (!confirm('Deseja realmente excluir este jogo da sua biblioteca pessoal?')) {
        if (event) {
            event.preventDefault();
        }
        return false;
    }
    return true;
};

window.atualizarPreviewCapa = function () {
    const inputCapa = document.getElementById('txtCapa');
    const imgPreview = document.getElementById('imgPreviewCapa');

    if (!inputCapa || !imgPreview) {
        return;
    }

    const url = inputCapa.value.trim();
    imgPreview.src = url !== '' ? url : '/images/capa-padrao.svg';
};

function escaparHtml(texto) {
    return String(texto ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function inicializarSeletorEstrelas() {
    const container = document.getElementById('seletorEstrelas');
    const inputNota = document.getElementById('txtNota');
    if (!container || !inputNota) {
        return;
    }

    const botoes = container.querySelectorAll('.estrela_btn');

    const atualizarVisual = (notaAtual) => {
        const estrelasPreenchidas = Math.round((parseFloat(notaAtual) || 0) / 2);
        botoes.forEach((b) => {
            const val = parseInt(b.dataset.estrela, 10);
            b.classList.toggle('ativa', val <= estrelasPreenchidas);
        });
    };

    atualizarVisual(inputNota.value);

    botoes.forEach((btn) => {
        btn.addEventListener('click', () => {
            const estrelas = parseInt(btn.dataset.estrela, 10);
            const notaEquivalente = (estrelas * 2).toFixed(1);
            inputNota.value = notaEquivalente;
            atualizarVisual(notaEquivalente);
        });
    });

    inputNota.addEventListener('input', () => atualizarVisual(inputNota.value));
}

function preencherFormularioComJogo(dados) {
    const mapa = {
        cbxJogoCatalogo: dados.jogo_id || '',
        txtNome: dados.nome || '',
        txtCapa: dados.capa || '',
        txtDescricao: dados.descricao || '',
        txtAnoLancamento: dados.ano_lancamento || '',
        txtDesenvolvedora: dados.desenvolvedora || '',
        cbxGenero: dados.genero_id || '',
        txtLojaOrigem: dados.loja_origem || '',
        txtFonteExterna: dados.fonte_externa || '',
        txtExternalId: dados.external_id || '',
    };

    Object.entries(mapa).forEach(([id, valor]) => {
        const el = document.getElementById(id);
        if (el) {
            el.value = valor;
        }
    });

    const selectPlataforma = document.getElementById('cbxPlataforma');
    if (selectPlataforma && dados.plataforma_sugerida_id) {
        selectPlataforma.value = String(dados.plataforma_sugerida_id);
    }

    const cardResumo = document.getElementById('cardJogoSelecionado');
    if (cardResumo) {
        cardResumo.style.display = '';
    }

    const setTexto = (id, texto) => {
        const el = document.getElementById(id);
        if (el) {
            el.textContent = texto;
        }
    };

    setTexto('tituloJogoSelecionado', dados.nome || 'Jogo selecionado');
    setTexto('devJogoSelecionado', dados.desenvolvedora || 'Estúdio não informado');
    setTexto('descJogoSelecionado', dados.descricao || 'Sinopse indisponível para este título.');
    setTexto('badgeLojaSelecionada', dados.loja_origem || 'Catálogo');
    setTexto('badgeGeneroSelecionado', dados.genero_nome || 'Geral');
    setTexto('badgeAnoSelecionado', dados.ano_lancamento || '-');

    window.atualizarPreviewCapa();
}

function inicializarBuscaUnificadaJogos() {
    const inputBusca = document.getElementById('txtBuscaJogo');
    const grade = document.getElementById('gradeSelecaoJogos');
    const statusEl = document.getElementById('statusBuscaJogo');
    const pillsLoja = document.querySelectorAll('.loja_pill');
    const btnModoManual = document.getElementById('btnModoManual');
    const blocoTecnico = document.getElementById('blocoDadosTecnicosJogo');

    if (!inputBusca || !grade) {
        return;
    }

    let lojaAtiva = '';
    let timer = null;

    if (btnModoManual && blocoTecnico) {
        btnModoManual.addEventListener('click', () => {
            const oculto = blocoTecnico.style.display === 'none';
            blocoTecnico.style.display = oculto ? 'grid' : 'none';
        });
    }

    const vincularClicksCards = () => {
        grade.querySelectorAll('.card_selecao_jogo').forEach((card) => {
            card.addEventListener('click', async () => {
                grade.querySelectorAll('.card_selecao_jogo').forEach((c) => c.classList.remove('selecionado'));
                card.classList.add('selecionado');

                const dadosIniciais = {
                    jogo_id: card.dataset.jogoId || null,
                    nome: card.dataset.nome || '',
                    capa: card.dataset.capa || '',
                    descricao: card.dataset.descricao || '',
                    ano_lancamento: card.dataset.ano || '',
                    desenvolvedora: card.dataset.desenvolvedora || '',
                    genero_id: card.dataset.generoId || '',
                    genero_nome: card.dataset.generoNome || 'Ação',
                    loja_origem: card.dataset.loja || '',
                    fonte_externa: card.dataset.fonte || '',
                    external_id: card.dataset.externalId || '',
                    plataforma_sugerida_id: card.dataset.plataformaId || '',
                };

                preencherFormularioComJogo(dadosIniciais);

                if (!dadosIniciais.jogo_id && dadosIniciais.external_id) {
                    statusEl.textContent = `Carregando detalhes completos de "${dadosIniciais.nome}"...`;
                    try {
                        const params = new URLSearchParams({
                            fonte_externa: dadosIniciais.fonte_externa,
                            external_id: dadosIniciais.external_id,
                            nome: dadosIniciais.nome,
                            capa: dadosIniciais.capa,
                            descricao: dadosIniciais.descricao,
                            ano_lancamento: dadosIniciais.ano_lancamento,
                            desenvolvedora: dadosIniciais.desenvolvedora,
                            genero_nome: dadosIniciais.genero_nome,
                            loja_origem: dadosIniciais.loja_origem,
                        });
                        const resp = await fetch(`/jogos/detalhes-busca?${params.toString()}`, {
                            headers: { Accept: 'application/json' },
                        });
                        const completos = await resp.json();
                        preencherFormularioComJogo(completos);
                        statusEl.textContent = `Dados de "${completos.nome}" preenchidos automaticamente! Escolha status/nota e salve.`;
                    } catch (e) {
                        statusEl.textContent = `"${dadosIniciais.nome}" selecionado. Preencha seu status e salve.`;
                    }
                } else {
                    statusEl.textContent = `"${dadosIniciais.nome}" selecionado com capa, descrição e plataforma sugerida!`;
                }

                if (blocoTecnico) {
                    blocoTecnico.style.display = 'none';
                }
            });
        });
    };

    const executarBusca = async () => {
        const termo = inputBusca.value.trim();
        statusEl.textContent = 'Buscando jogos no catálogo e lojas online...';

        try {
            const url = `/jogos/buscar?q=${encodeURIComponent(termo)}&loja=${encodeURIComponent(lojaAtiva)}`;
            const resp = await fetch(url, { headers: { Accept: 'application/json' } });
            const json = await resp.json();
            const lista = json.resultados || [];

            if (lista.length === 0) {
                grade.innerHTML = '';
                statusEl.textContent = 'Nenhum título encontrado. Clique em "Preencher / Editar Manualmente" para cadastrar.';
                return;
            }

            statusEl.textContent = `${lista.length} jogo(s) encontrado(s). Clique em um card para preencher automaticamente.`;
            grade.innerHTML = lista
                .map((j) => {
                    const capa = j.capa || '/images/capa-padrao.svg';
                    return `
                        <button
                            type="button"
                            class="card_selecao_jogo"
                            data-jogo-id="${escaparHtml(j.jogo_id || '')}"
                            data-nome="${escaparHtml(j.nome)}"
                            data-capa="${escaparHtml(j.capa || '')}"
                            data-descricao="${escaparHtml(j.descricao || '')}"
                            data-ano="${escaparHtml(j.ano_lancamento || '')}"
                            data-desenvolvedora="${escaparHtml(j.desenvolvedora || '')}"
                            data-genero-id="${escaparHtml(j.genero_id || '')}"
                            data-genero-nome="${escaparHtml(j.genero_nome || 'Ação')}"
                            data-loja="${escaparHtml(j.loja_origem || '')}"
                            data-fonte="${escaparHtml(j.fonte_externa || '')}"
                            data-external-id="${escaparHtml(j.external_id || '')}"
                            data-plataforma-id="${escaparHtml(j.plataforma_sugerida_id || '')}"
                        >
                            <div class="sel_capa">
                                <img src="${escaparHtml(capa)}" alt="${escaparHtml(j.nome)}" loading="lazy" onerror="this.onerror=null;this.src='/images/capa-padrao.svg';">
                                <span class="sel_loja">${escaparHtml(j.loja_origem || 'Catálogo')}</span>
                            </div>
                            <div class="sel_info">
                                <span class="sel_titulo" title="${escaparHtml(j.nome)}">${escaparHtml(j.nome)}</span>
                                <span class="sel_sub">${escaparHtml(j.ano_lancamento || '-')} • ${escaparHtml(j.genero_nome || 'Geral')}</span>
                            </div>
                        </button>
                    `;
                })
                .join('');

            vincularClicksCards();
        } catch (e) {
            statusEl.textContent = 'Erro ao buscar jogos. Tente novamente.';
        }
    };

    vincularClicksCards();

    inputBusca.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(executarBusca, 320);
    });

    pillsLoja.forEach((pill) => {
        pill.addEventListener('click', () => {
            pillsLoja.forEach((p) => p.classList.remove('ativo'));
            pill.classList.add('ativo');
            lojaAtiva = pill.dataset.loja || '';
            executarBusca();
        });
    });
}

function inicializarModalReportReview() {
    const modal = document.getElementById('modalReportReview');
    const form = document.getElementById('formReportReview');
    const preview = document.getElementById('previewModalReport');
    const btnFechar = document.getElementById('btnFecharModalReport');
    const btnCancelar = document.getElementById('btnCancelarModalReport');

    if (!modal || !form) {
        return;
    }

    const fechar = () => {
        modal.classList.remove('aberto');
        modal.setAttribute('aria-hidden', 'true');
    };

    document.querySelectorAll('.btn_reportar_review').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.reviewId;
            const jogo = btn.dataset.reviewJogo || 'Jogo';
            const autor = btn.dataset.reviewAutor || 'Usuário';

            form.action = `/reports/review/${id}`;
            if (preview) {
                preview.textContent = `Review de "${autor}" sobre "${jogo}"`;
            }

            modal.classList.add('aberto');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    if (btnFechar) btnFechar.addEventListener('click', fechar);
    if (btnCancelar) btnCancelar.addEventListener('click', fechar);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) fechar();
    });
}

function inicializarModalRemoverReviewAdmin() {
    const modal = document.getElementById('modalRemoverReviewAdmin');
    const form = document.getElementById('formRemoverReviewAdmin');
    const preview = document.getElementById('previewModalRemoverAdmin');
    const btnFechar = document.getElementById('btnFecharModalRemoverAdmin');
    const btnCancelar = document.getElementById('btnCancelarModalRemoverAdmin');

    if (!modal || !form) {
        return;
    }

    const fechar = () => {
        modal.classList.remove('aberto');
        modal.setAttribute('aria-hidden', 'true');
    };

    document.querySelectorAll('button.btn_remover_review_admin').forEach((btn) => {
        btn.addEventListener('click', () => {
            const url = btn.dataset.removerUrl;
            const jogo = btn.dataset.reviewJogo || 'Jogo';
            const autor = btn.dataset.reviewAutor || 'Usuário';

            if (!url) return;
            form.action = url;
            if (preview) {
                preview.textContent = `Review de "${autor}" sobre "${jogo}"`;
            }

            modal.classList.add('aberto');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    if (btnFechar) btnFechar.addEventListener('click', fechar);
    if (btnCancelar) btnCancelar.addEventListener('click', fechar);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) fechar();
    });
}

function inicializarConfiguracaoPerfil() {
    const inputNome = document.getElementById('txtNome');
    const inputBio = document.getElementById('txtBiografia');
    const selectFav = document.getElementById('cbxJogoFavorito');
    const contadorBio = document.getElementById('contadorBiografia');
    const previewNome = document.getElementById('previewNomePerfil');
    const previewAvatar = document.getElementById('previewAvatarIniciais');
    const previewBio = document.getElementById('previewBioTexto');
    const previewFavBox = document.getElementById('previewFavoritoMini');
    const previewFavVazio = document.getElementById('previewFavoritoVazio');
    const previewFavCapa = document.getElementById('previewFavoritoCapa');
    const previewFavNome = document.getElementById('previewFavoritoNome');
    const previewFavMeta = document.getElementById('previewFavoritoMeta');

    if (!inputBio && !selectFav && !inputNome) {
        return;
    }

    const atualizarBio = () => {
        if (!inputBio) return;
        const texto = inputBio.value;
        if (contadorBio) {
            contadorBio.textContent = `${texto.length} / 500`;
        }
        if (previewBio) {
            previewBio.textContent = texto.trim() !== ''
                ? texto.trim()
                : 'Sua biografia aparecerá aqui para outros jogadores.';
        }
    };

    const atualizarNome = () => {
        if (!inputNome) return;
        const nome = inputNome.value.trim();
        if (previewNome && nome !== '') {
            previewNome.textContent = nome;
        }
        if (previewAvatar && nome !== '') {
            previewAvatar.textContent = nome.slice(0, 2).toUpperCase();
        }
    };

    const atualizarFavorito = () => {
        if (!selectFav || !previewFavBox) return;
        const opt = selectFav.options[selectFav.selectedIndex];
        const temValor = opt && opt.value !== '';

        if (!temValor) {
            previewFavBox.style.display = 'none';
            if (previewFavVazio) previewFavVazio.style.display = 'block';
            return;
        }

        if (previewFavCapa) {
            previewFavCapa.src = opt.dataset.capa || '/images/capa-padrao.svg';
        }
        if (previewFavNome) {
            previewFavNome.textContent = opt.dataset.nome || opt.textContent.trim();
        }
        if (previewFavMeta) {
            previewFavMeta.textContent = opt.dataset.meta || '';
        }

        previewFavBox.style.display = 'flex';
        if (previewFavVazio) previewFavVazio.style.display = 'none';
    };

    if (inputBio) {
        inputBio.addEventListener('input', atualizarBio);
        atualizarBio();
    }

    if (inputNome) {
        inputNome.addEventListener('input', atualizarNome);
        atualizarNome();
    }

    if (selectFav) {
        selectFav.addEventListener('change', atualizarFavorito);
        atualizarFavorito();
    }
}

function inicializarReacoesReview() {
    const botoes = document.querySelectorAll('button.btn_reacao_review');
    if (botoes.length === 0) {
        return;
    }

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

    botoes.forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.dataset.url;
            const tipo = btn.dataset.tipo;
            const reviewId = btn.dataset.reviewId;

            if (!url || !tipo || !reviewId) {
                return;
            }

            btn.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ tipo }),
                });

                if (response.status === 419) {
                    window.location.reload();
                    return;
                }

                if (!response.ok) {
                    return;
                }

                const data = await response.json();

                document.querySelectorAll(`[data-review-acoes="${reviewId}"]`).forEach((box) => {
                    const btnCurtir = box.querySelector('.btn_curtir');
                    const btnDescurtir = box.querySelector('.btn_descurtir');

                    if (btnCurtir) {
                        const qtd = btnCurtir.querySelector('.reacao_qtd');
                        if (qtd) qtd.textContent = data.likes ?? 0;
                        const ativo = data.minha_reacao === 'like';
                        btnCurtir.classList.toggle('ativo', ativo);
                        btnCurtir.setAttribute('aria-pressed', ativo ? 'true' : 'false');
                    }

                    if (btnDescurtir) {
                        const qtd = btnDescurtir.querySelector('.reacao_qtd');
                        if (qtd) qtd.textContent = data.dislikes ?? 0;
                        const ativo = data.minha_reacao === 'dislike';
                        btnDescurtir.classList.toggle('ativo', ativo);
                        btnDescurtir.setAttribute('aria-pressed', ativo ? 'true' : 'false');
                    }
                });
            } finally {
                btn.disabled = false;
            }
        });
    });
}

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const temaSalvo = localStorage.getItem(CHAVE_TEMA) || 'tema-padrao';
    window.aplicarTemaConsole(temaSalvo);

    inicializarGavetaTemas();
    inicializarModalReportReview();
    inicializarModalRemoverReviewAdmin();
    inicializarConfiguracaoPerfil();
    inicializarReacoesReview();

    const inputCapa = document.getElementById('txtCapa');
    if (inputCapa) {
        inputCapa.addEventListener('input', window.atualizarPreviewCapa);
    }

    inicializarSeletorEstrelas();
    inicializarBuscaUnificadaJogos();
});
