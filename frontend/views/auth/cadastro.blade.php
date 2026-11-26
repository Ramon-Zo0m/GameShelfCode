@extends('layouts.app')

@section('titulo', 'Cadastrar-se')

@section('conteudo')
<section class="auth_wrapper">
    <div class="auth_card">
        <div class="auth_cabecalho">
            <img src="/images/logo-gameshelf.png" alt="GameShelf" class="logo_auth_card">
            <h1>Criar Conta</h1>
            <p>Cada usuário possui uma biblioteca pessoal e isolada.</p>
        </div>

        @if ($errors->any())
            <div class="alerta alerta_erro">
                <div>
                    @foreach ($errors->all() as $erro)
                        <div class="alerta_linha">@include('partials.icone', ['nome' => 'alert-triangle', 'tamanho' => 15]) <span>{{ $erro }}</span></div>
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('cadastro.enviar') }}" method="POST" onsubmit="return validarFormularioAutenticacao(this);">
            @csrf

            <div class="campo_grupo" style="margin-bottom: 14px;">
                <label for="txtNome">Nome Completo</label>
                <input
                    type="text"
                    id="txtNome"
                    name="txtNome"
                    value="{{ old('txtNome') }}"
                    placeholder="Ex: Ramon Silva"
                    required
                >
            </div>

            <div class="campo_grupo" style="margin-bottom: 14px;">
                <label for="txtEmail">E-mail</label>
                <input
                    type="email"
                    id="txtEmail"
                    name="txtEmail"
                    value="{{ old('txtEmail') }}"
                    placeholder="seuemail@exemplo.com"
                    required
                >
            </div>

            <div class="campo_grupo" style="margin-bottom: 14px;">
                <label for="txtSenha">Senha</label>
                <input
                    type="password"
                    id="txtSenha"
                    name="txtSenha"
                    placeholder="Mínimo de 6 caracteres"
                    required
                >
            </div>

            <div class="campo_grupo" style="margin-bottom: 18px;">
                <label for="txtConfirmarSenha">Confirmar Senha</label>
                <input
                    type="password"
                    id="txtConfirmarSenha"
                    name="txtConfirmarSenha"
                    placeholder="Repita a senha"
                    required
                >
            </div>

            <button type="submit" id="btnCadastrar" name="btnCadastrar" class="botao botao_principal botao_largo">
                Criar Minha Biblioteca
            </button>
        </form>

        <div class="auth_rodape">
            Já possui conta? <a href="{{ route('login') }}"><strong>Realizar Login</strong></a>
        </div>
    </div>
</section>
@endsection
