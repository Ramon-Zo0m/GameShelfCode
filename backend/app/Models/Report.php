<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';

    protected $fillable = [
        'usuario_id',
        'jogo_biblioteca_id',
        'tipo',
        'motivo',
        'descricao',
        'pagina_url',
        'status',
        'resposta_admin',
        'admin_id',
        'resolvido_em',
    ];

    protected function casts(): array
    {
        return [
            'resolvido_em' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function jogoBiblioteca(): BelongsTo
    {
        return $this->belongsTo(JogoBiblioteca::class, 'jogo_biblioteca_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'admin_id');
    }

    public function rotuloTipo(): string
    {
        return match ($this->tipo) {
            'review' => 'Denúncia de Review',
            'bug' => 'Bug / Problema',
            'sugestao' => 'Sugestão',
            default => ucfirst($this->tipo),
        };
    }

    public function rotuloStatus(): string
    {
        return match ($this->status) {
            'pendente' => 'Pendente',
            'em_analise' => 'Em Análise',
            'resolvido' => 'Resolvido',
            'rejeitado' => 'Rejeitado',
            default => ucfirst($this->status),
        };
    }

    public function classeCssStatus(): string
    {
        return match ($this->status) {
            'pendente' => 'badge_report_pendente',
            'em_analise' => 'badge_report_analise',
            'resolvido' => 'badge_report_resolvido',
            'rejeitado' => 'badge_report_rejeitado',
            default => 'badge_report_pendente',
        };
    }
}
