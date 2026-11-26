<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->cascadeOnDelete();
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();
            $table->string('jogo_nome', 255);
            $table->string('tipo', 40)->default('review_removida');
            $table->string('titulo', 160);
            $table->text('motivo');
            $table->text('trecho_review')->nullable();
            $table->timestamp('lida_em')->nullable();
            $table->timestamps();

            $table->index(['usuario_id', 'lida_em'], 'idx_notificacoes_usuario_lida');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificacoes');
    }
};
