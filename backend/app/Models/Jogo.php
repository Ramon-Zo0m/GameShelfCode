<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jogo extends Model
{
    use HasFactory;

    protected $table = 'jogos';

    protected $fillable = [
        'nome',
        'capa',
        'descricao',
        'ano_lancamento',
        'desenvolvedora',
        'genero_id',
        'loja_origem',
        'fonte_externa',
        'external_id',
    ];

    protected function casts(): array
    {
        return [
            'ano_lancamento' => 'integer',
        ];
    }

    public function genero(): BelongsTo
    {
        return $this->belongsTo(Genero::class, 'genero_id');
    }

    public function jogosBiblioteca(): HasMany
    {
        return $this->hasMany(JogoBiblioteca::class, 'jogo_id');
    }
}
