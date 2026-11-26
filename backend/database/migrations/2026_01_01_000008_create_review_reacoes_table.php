<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_reacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jogo_biblioteca_id')
                ->constrained('jogos_biblioteca')
                ->cascadeOnDelete();
            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->cascadeOnDelete();
            $table->string('tipo', 15);
            $table->timestamps();

            $table->unique(['jogo_biblioteca_id', 'usuario_id'], 'uk_review_reacao_usuario');
            $table->index(['jogo_biblioteca_id', 'tipo'], 'idx_review_reacao_tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_reacoes');
    }
};
