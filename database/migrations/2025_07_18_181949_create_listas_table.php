<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listas', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->unsignedBigInteger('projeto_id');
            $table->integer('ordem')->default(0);
            $table->integer('posicao')->default(0);
            // escolha um dos dois:
            // $table->timestamps();                 // padrão Laravel
            $table->timestamp('criado_em')->useCurrent(); // se quiser manter seu campo
        });

        Schema::table('listas', function (Blueprint $table) {
            $table->foreign('projeto_id')
                  ->references('id')->on('projetos')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listas');
    }
};
