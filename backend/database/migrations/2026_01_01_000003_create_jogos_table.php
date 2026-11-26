<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jogos', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->index();
            $table->string('capa', 500)->nullable();
            $table->text('descricao')->nullable();
            $table->unsignedSmallInteger('ano_lancamento')->nullable();
            $table->string('desenvolvedora')->nullable();
            $table->foreignId('genero_id')->constrained('generos')->restrictOnDelete();
            $table->string('loja_origem', 60)->nullable();
            $table->string('fonte_externa', 40)->nullable();
            $table->string('external_id', 80)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jogos');
    }
};
