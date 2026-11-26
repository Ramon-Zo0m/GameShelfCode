<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewReacao extends Model
{
    public const TIPO_LIKE = 'like';
    public const TIPO_DISLIKE = 'dislike';

    protected $table = 'review_reacoes';

    protected $fillable = [
        'jogo_biblioteca_id',
        'usuario_id',
        'tipo',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(JogoBiblioteca::class, 'jogo_biblioteca_id');
    }
}
