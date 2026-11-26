<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Plataforma extends Model
{
    use HasFactory;

    protected $table = 'plataformas';

    protected $fillable = [
        'nome',
        'fabricante',
    ];

    public function jogosBiblioteca(): HasMany
    {
        return $this->hasMany(JogoBiblioteca::class, 'plataforma_id');
    }
}
