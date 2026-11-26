<?php

namespace App\Repositories;

use App\Models\Jogo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class JogoRepository
{
    public function listarTodos(): Collection
    {
        return Jogo::with('genero')->orderBy('nome')->get();
    }

    public function listarCatalogo(array $filtros = [], int $porPagina = 16): LengthAwarePaginator
    {
        $query = Jogo::with('genero');

        if (! empty($filtros['pesquisa'])) {
            $termo = trim($filtros['pesquisa']);
            $query->where(function ($q) use ($termo) {
                $q->where('nome', 'like', "%{$termo}%")
                    ->orWhere('desenvolvedora', 'like', "%{$termo}%");
            });
        }

        if (! empty($filtros['genero_id'])) {
            $query->where('genero_id', (int) $filtros['genero_id']);
        }

        if (! empty($filtros['loja_origem'])) {
            $query->where('loja_origem', $filtros['loja_origem']);
        }

        return $query->orderBy('nome')->paginate($porPagina)->withQueryString();
    }

    public function buscarParaSelecao(?string $termo = null, ?string $loja = null, int $limite = 12): Collection
    {
        $query = Jogo::with('genero');

        if ($termo !== null && trim($termo) !== '') {
            $busca = trim($termo);
            $query->where(function ($q) use ($busca) {
                $q->where('nome', 'like', "%{$busca}%")
                    ->orWhere('desenvolvedora', 'like', "%{$busca}%");
            });
        }

        if ($loja !== null && trim($loja) !== '') {
            $query->where('loja_origem', trim($loja));
        }

        return $query->orderBy('nome')->limit($limite)->get();
    }

    public function listarPopulares(int $limite = 8): Collection
    {
        return Jogo::with('genero')
            ->withCount('jogosBiblioteca')
            ->withAvg('jogosBiblioteca', 'nota')
            ->orderByDesc('jogos_biblioteca_count')
            ->orderByDesc('jogos_biblioteca_avg_nota')
            ->orderBy('nome')
            ->limit($limite)
            ->get();
    }

    public function buscarPorId(int $id): ?Jogo
    {
        return Jogo::with('genero')->find($id);
    }

    public function buscarPorNome(string $nome): ?Jogo
    {
        return Jogo::whereRaw('LOWER(nome) = ?', [mb_strtolower(trim($nome))])->first();
    }

    public function buscarPorFonteEIdExterno(string $fonte, string $externalId): ?Jogo
    {
        return Jogo::where('fonte_externa', $fonte)
            ->where('external_id', $externalId)
            ->first();
    }

    public function salvar(array $dados): Jogo
    {
        return Jogo::create($dados);
    }

    public function atualizar(Jogo $jogo, array $dados): Jogo
    {
        $jogo->update($dados);

        return $jogo->fresh(['genero']);
    }
}
