<?php

namespace App\Repositories;

use App\Models\Usuario;

class UsuarioRepository
{
    public function buscarPorId(int $id): ?Usuario
    {
        return Usuario::with('jogoFavorito.genero')->find($id);
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        return Usuario::where('email', mb_strtolower(trim($email)))->first();
    }

    public function salvar(array $dados): Usuario
    {
        return Usuario::create($dados);
    }

    public function atualizarPerfil(int $usuarioId, array $dados): Usuario
    {
        $usuario = Usuario::findOrFail($usuarioId);
        $usuario->update($dados);

        return $usuario->fresh(['jogoFavorito.genero']);
    }
}
