@extends('layouts.app')

@section('titulo', 'Entrar')

@section('conteudo')
<section class="auth_wrapper">
    <div class="auth_card">
        <div class="auth_cabecalho">
            <img src="/images/logo-gameshelf.png" alt="GameShelf" class="logo_auth_card">
            <h1>Entrar no GameShelf</h1>
            <p>Acesse sua estante virtual pessoal e acompanhe seu progresso.</p>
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

        <form action="{{ route('login.enviar') }}" method="POST" onsubmit="return validarFormularioAutenticacao(this);">
            @csrf

            <div class="campo_grupo" style="margin-bottom: 14px;">
                <label for="txtEmail">E-mail</label>
                <input
                    type="email"
                    id="txtEmail"
                    name="txtEmail"
                    value="{{ old('txtEmail') }}"
                    placeholder="seuemail@exemplo.com"
                    required
                    autofocus
                >
            </div>

            <div class="campo_grupo" style="margin-bottom: 18px;">
                <label for="txtSenha">Senha</label>
                <input
                    type="password"
                    id="txtSenha"
                    name="txtSenha"
                    placeholder="Digite sua senha"
                    required
                >
            </div>

            <button type="submit" id="btnEntrar" name="btnEntrar" class="botao botao_principal botao_largo">
                Entrar na Estante
            </button>
        </form>

        <div class="auth_rodape">
            Ainda não tem conta? <a href="{{ route('cadastro') }}"><strong>Cadastrar-se</strong></a>
        </div>
    </div>
</section>
@endsection
