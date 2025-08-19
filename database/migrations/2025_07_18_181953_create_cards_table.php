<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 255);
            $table->text('descricao')->nullable();
            $table->integer('posicao')->default(0);
            $table->timestamp('criado_em')->useCurrent();
            $table->unsignedBigInteger('lista_id');
            $table->integer('ordem')->default(0);
            $table->boolean('concluido')->default(false);
            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();

            $table->foreign('lista_id')->references('id')->on('listas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
