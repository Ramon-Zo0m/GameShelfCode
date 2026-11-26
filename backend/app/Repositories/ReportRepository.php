<?php

namespace App\Repositories;

use App\Models\Report;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ReportRepository
{
    public function salvar(array $dados): Report
    {
        return Report::create($dados);
    }

    public function listarTodos(array $filtros = [], int $porPagina = 15): LengthAwarePaginator
    {
        $query = Report::with(['usuario', 'jogoBiblioteca.jogo', 'jogoBiblioteca.usuario', 'admin']);

        if (! empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        if (! empty($filtros['status'])) {
            $query->where('status', $filtros['status']);
        }

        if (! empty($filtros['pesquisa'])) {
            $termo = trim($filtros['pesquisa']);
            $query->where(function ($q) use ($termo) {
                $q->where('motivo', 'like', "%{$termo}%")
                    ->orWhere('descricao', 'like', "%{$termo}%")
                    ->orWhereHas('usuario', fn ($uq) => $uq->where('nome', 'like', "%{$termo}%"));
            });
        }

        return $query->orderByRaw("CASE status WHEN 'pendente' THEN 1 WHEN 'em_analise' THEN 2 WHEN 'resolvido' THEN 3 ELSE 4 END")
            ->orderByDesc('created_at')
            ->paginate($porPagina)
            ->withQueryString();
    }

    public function listarPorUsuario(int $usuarioId): Collection
    {
        return Report::with(['jogoBiblioteca.jogo', 'admin'])
            ->where('usuario_id', $usuarioId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function buscarPorId(int $id): Report
    {
        return Report::with(['usuario', 'jogoBiblioteca.jogo', 'jogoBiblioteca.usuario', 'admin'])
            ->findOrFail($id);
    }

    public function atualizar(Report $report, array $dados): Report
    {
        $report->update($dados);

        return $report->fresh(['usuario', 'jogoBiblioteca.jogo', 'jogoBiblioteca.usuario', 'admin']);
    }

    public function buscarEstatisticas(): array
    {
        return [
            'total' => Report::count(),
            'pendentes' => Report::where('status', 'pendente')->count(),
            'em_analise' => Report::where('status', 'em_analise')->count(),
            'resolvidos' => Report::where('status', 'resolvido')->count(),
            'rejeitados' => Report::where('status', 'rejeitado')->count(),
            'reviews' => Report::where('tipo', 'review')->count(),
            'bugs' => Report::whereIn('tipo', ['bug', 'sugestao'])->count(),
        ];
    }
}
