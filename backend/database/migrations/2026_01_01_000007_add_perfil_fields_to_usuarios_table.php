<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->text('biografia')->nullable()->after('data_cadastro');
            $table->foreignId('jogo_favorito_id')
                ->nullable()
                ->after('biografia')
                ->constrained('jogos')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign(['jogo_favorito_id']);
            $table->dropColumn(['jogo_favorito_id', 'biografia']);
        });
    }
};
