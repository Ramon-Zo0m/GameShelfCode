<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jogos_biblioteca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->foreignId('jogo_id')->constrained('jogos')->cascadeOnDelete();
            $table->foreignId('plataforma_id')->constrained('plataformas')->restrictOnDelete();
            $table->unsignedTinyInteger('status')->default(1);
            $table->decimal('nota', 3, 1)->nullable();
            $table->unsignedInteger('horas_jogadas')->default(0);
            $table->text('comentario')->nullable();
            $table->date('data_inicio')->nullable();
            $table->date('data_conclusao')->nullable();
            $table->timestamps();

            $table->unique(['usuario_id', 'jogo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jogos_biblioteca');
    }
};
