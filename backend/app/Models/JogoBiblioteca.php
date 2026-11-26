<?php

namespace App\Models;

use App\Enums\StatusJogo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;

class JogoBiblioteca extends Model
{
    use HasFactory;

    protected $table = 'jogos_biblioteca';

    protected $fillable = [
        'usuario_id',
        'jogo_id',
        'plataforma_id',
        'status',
        'nota',
        'horas_jogadas',
        'comentario',
        'data_inicio',
        'data_conclusao',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusJogo::class,
            'nota' => 'float',
            'horas_jogadas' => 'integer',
            'data_inicio' => 'date',
            'data_conclusao' => 'date',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function jogo(): BelongsTo
    {
        return $this->belongsTo(Jogo::class, 'jogo_id');
    }

    public function plataforma(): BelongsTo
    {
        return $this->belongsTo(Plataforma::class, 'plataforma_id');
    }

    public function reacoes(): HasMany
    {
        return $this->hasMany(ReviewReacao::class, 'jogo_biblioteca_id');
    }

    public function reacaoDoUsuario(?int $usuarioId): ?string
    {
        if (! $usuarioId) {
            return null;
        }

        if ($this->relationLoaded('reacoes')) {
            $reacao = $this->reacoes->firstWhere('usuario_id', $usuarioId);

            return $reacao?->tipo;
        }

        return $this->reacoes()
            ->where('usuario_id', $usuarioId)
            ->value('tipo');
    }

    public function concluir(): void
    {
        $this->status = StatusJogo::CONCLUIDO;
        $this->data_conclusao = $this->data_conclusao ?? now()->toDateString();
        $this->save();
    }

    public function avaliar(float $nota, string $texto): void
    {
        if ($nota < 0.0 || $nota > 10.0) {
            throw new InvalidArgumentException('A nota deve estar entre 0.0 e 10.0.');
        }

        $this->nota = round($nota, 1);
        $this->comentario = trim($texto);
        $this->save();
    }
}
