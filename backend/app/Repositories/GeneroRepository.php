<?php

namespace App\Repositories;

use App\Models\Genero;
use Illuminate\Database\Eloquent\Collection;

class GeneroRepository
{
    public function listarTodos(): Collection
    {
        return Genero::orderBy('nome')->get();
    }

    public function buscarPorId(int $id): ?Genero
    {
        return Genero::find($id);
    }

    public function buscarOuCriarPorNome(string $nome, ?string $descricao = null): Genero
    {
        $nomeLimpo = trim($nome);

        $existente = Genero::whereRaw('LOWER(nome) = ?', [mb_strtolower($nomeLimpo)])->first();
        if ($existente) {
            return $existente;
        }

        return Genero::create([
            'nome' => $nomeLimpo,
            'descricao' => $descricao ?? "Jogos do gênero {$nomeLimpo}.",
        ]);
    }
}
