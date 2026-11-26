<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'data_cadastro',
        'biografia',
        'jogo_favorito_id',
        'is_admin',
    ];

    protected $hidden = [
        'senha',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'data_cadastro' => 'date',
            'is_admin' => 'boolean',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->senha;
    }

    public function getAuthPasswordName(): string
    {
        return 'senha';
    }

    public function ehAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function jogoFavorito(): BelongsTo
    {
        return $this->belongsTo(Jogo::class, 'jogo_favorito_id');
    }

    public function jogosBiblioteca(): HasMany
    {
        return $this->hasMany(JogoBiblioteca::class, 'usuario_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'usuario_id');
    }

    public function reviewReacoes(): HasMany
    {
        return $this->hasMany(ReviewReacao::class, 'usuario_id');
    }

    public function notificacoes(): HasMany
    {
        return $this->hasMany(Notificacao::class, 'usuario_id')
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function getDataCadastroAttribute($valor)
    {
        return $valor;
    }
}
