<?php

namespace App\Services;

use App\Models\Usuario;
use App\Repositories\UsuarioRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AutenticacaoService
{
    public function __construct(
        private readonly UsuarioRepository $usuarioRepository
    ) {
    }

    public function cadastrar(array $dados): Usuario
    {
        $emailNormalizado = mb_strtolower(trim($dados['email']));

        $usuario = $this->usuarioRepository->salvar([
            'nome' => trim($dados['nome']),
            'email' => $emailNormalizado,
            'senha' => Hash::make($dados['senha']),
            'data_cadastro' => now()->toDateString(),
            'is_admin' => false,
        ]);

        Log::info('Novo usuário cadastrado no GameShelf.', [
            'usuario_id' => $usuario->id,
            'email' => $usuario->email,
        ]);

        Auth::login($usuario);

        return $usuario;
    }

    public function autenticar(string $email, string $senha): bool
    {
        $emailNormalizado = mb_strtolower(trim($email));
        $usuario = $this->usuarioRepository->buscarPorEmail($emailNormalizado);

        if (! $usuario || ! Hash::check($senha, $usuario->senha)) {
            Log::warning('Tentativa de login inválida.', [
                'email' => $emailNormalizado,
            ]);

            return false;
        }

        Auth::login($usuario);

        Log::info('Usuário autenticado com sucesso.', [
            'usuario_id' => $usuario->id,
            'email' => $usuario->email,
            'is_admin' => $usuario->ehAdmin(),
        ]);

        return true;
    }

    public function autenticarAdmin(string $email, string $senha): bool
    {
        $emailNormalizado = mb_strtolower(trim($email));
        $usuario = $this->usuarioRepository->buscarPorEmail($emailNormalizado);

        if (! $usuario || ! $usuario->ehAdmin() || ! Hash::check($senha, $usuario->senha)) {
            Log::warning('Tentativa de login administrativo negada.', [
                'email' => $emailNormalizado,
            ]);

            return false;
        }

        Auth::login($usuario);

        Log::info('Administrador autenticado com sucesso.', [
            'admin_id' => $usuario->id,
            'email' => $usuario->email,
        ]);

        return true;
    }

    public function encerrarSessao(): void
    {
        $usuarioId = Auth::id();
        Auth::logout();

        Log::info('Sessão encerrada pelo usuário.', [
            'usuario_id' => $usuarioId,
        ]);
    }
}
