export function validarFormularioAutenticacao(form) {
    const erros = [];
    const nome = form.querySelector('[name="txtNome"]');
    const email = form.querySelector('[name="txtEmail"]');
    const senha = form.querySelector('[name="txtSenha"]');
    const confirmar = form.querySelector('[name="txtConfirmarSenha"]');

    if (nome && nome.value.trim().length < 2) {
        erros.push('- O nome deve ter pelo menos 2 caracteres.');
    }

    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        erros.push('- Informe um endereço de e-mail válido.');
    }

    if (senha && senha.value.length < 6) {
        erros.push('- A senha deve ter no mínimo 6 caracteres.');
    }

    if (confirmar && senha && confirmar.value !== senha.value) {
        erros.push('- A confirmação de senha não confere.');
    }

    if (erros.length > 0) {
        alert('Verifique os campos:\n' + erros.join('\n'));
        return false;
    }

    return true;
}

export function validarFormularioJogo(form) {
    const erros = [];
    const nome = form.querySelector('[name="txtNome"]');
    const genero = form.querySelector('[name="cbxGenero"]');
    const plataforma = form.querySelector('[name="cbxPlataforma"]');
    const nota = form.querySelector('[name="txtNota"]');
    const horas = form.querySelector('[name="txtHoras"]');

    if (!nome || nome.value.trim() === '') {
        erros.push('- O nome do jogo é obrigatório.');
    }

    if (genero && genero.value === '') {
        erros.push('- Selecione um gênero.');
    }

    if (plataforma && plataforma.value === '') {
        erros.push('- Selecione uma plataforma.');
    }

    if (nota && nota.value !== '') {
        const valorNota = parseFloat(nota.value);
        if (Number.isNaN(valorNota) || valorNota < 0 || valorNota > 10) {
            erros.push('- A nota pessoal deve estar entre 0 e 10.');
        }
    }

    if (horas && horas.value !== '') {
        const valorHoras = parseInt(horas.value, 10);
        if (Number.isNaN(valorHoras) || valorHoras < 0) {
            erros.push('- As horas jogadas devem ser maiores ou iguais a zero.');
        }
    }

    if (erros.length > 0) {
        alert('Corrija os seguintes campos:\n' + erros.join('\n'));
        return false;
    }

    return true;
}

window.validarFormularioAutenticacao = validarFormularioAutenticacao;
window.validarFormularioJogo = validarFormularioJogo;
