<?php

namespace App\Repositories;

use App\Models\Plataforma;
use Illuminate\Database\Eloquent\Collection;

class PlataformaRepository
{
    public function listarTodos(): Collection
    {
        return Plataforma::orderBy('nome')->get();
    }

    public function buscarPorId(int $id): ?Plataforma
    {
        return Plataforma::find($id);
    }

    public function buscarPorNome(string $nome): ?Plataforma
    {
        return Plataforma::whereRaw('LOWER(nome) = ?', [mb_strtolower(trim($nome))])->first();
    }
}
