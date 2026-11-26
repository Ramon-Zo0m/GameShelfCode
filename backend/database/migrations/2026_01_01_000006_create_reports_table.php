<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->foreignId('jogo_biblioteca_id')->nullable()->constrained('jogos_biblioteca')->nullOnDelete();
            $table->string('tipo', 30);
            $table->string('motivo', 120);
            $table->text('descricao');
            $table->string('pagina_url', 255)->nullable();
            $table->string('status', 25)->default('pendente');
            $table->text('resposta_admin')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamp('resolvido_em')->nullable();
            $table->timestamps();

            $table->index(['tipo', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
