<?php

namespace App\Http\Controllers;

use App\Services\AutenticacaoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutenticacaoController extends Controller
{
    public function __construct(
        private readonly AutenticacaoService $autenticacaoService
    ) {
    }

    public function formularioLogin()
    {
        if (Auth::check()) {
            return Auth::user()->ehAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function autenticar(Request $request)
    {
        $dados = $request->validate([
            'txtEmail' => 'required|email',
            'txtSenha' => 'required|string',
        ], [
            'txtEmail.required' => 'Informe o e-mail.',
            'txtEmail.email' => 'Informe um e-mail válido.',
            'txtSenha.required' => 'Informe a senha.',
        ]);

        if ($this->autenticacaoService->autenticar($dados['txtEmail'], $dados['txtSenha'])) {
            $request->session()->regenerate();

            if (Auth::user()?->ehAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'erro' => 'E-mail ou senha inválidos.',
        ])->withInput($request->only('txtEmail'));
    }

    public function formularioCadastro()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.cadastro');
    }

    public function cadastrar(Request $request)
    {
        $dados = $request->validate([
            'txtNome' => 'required|string|max:255',
            'txtEmail' => 'required|email|max:255|unique:usuarios,email',
            'txtSenha' => 'required|string|min:6|same:txtConfirmarSenha',
            'txtConfirmarSenha' => 'required|string',
        ], [
            'txtNome.required' => 'Informe o nome completo.',
            'txtEmail.required' => 'Informe o e-mail.',
            'txtEmail.email' => 'Informe um e-mail válido.',
            'txtEmail.unique' => 'Este e-mail já está cadastrado.',
            'txtSenha.required' => 'Informe a senha.',
            'txtSenha.min' => 'A senha deve ter no mínimo 6 caracteres.',
            'txtSenha.same' => 'As senhas não conferem.',
            'txtConfirmarSenha.required' => 'Confirme a senha.',
        ]);

        $this->autenticacaoService->cadastrar([
            'nome' => $dados['txtNome'],
            'email' => $dados['txtEmail'],
            'senha' => $dados['txtSenha'],
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('sucesso', 'Cadastro realizado com sucesso! Bem-vindo ao GameShelf.');
    }

    public function logout(Request $request)
    {
        $this->autenticacaoService->encerrarSessao();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('inicio')
            ->with('sucesso', 'Você saiu da sua conta com sucesso.');
    }
}
