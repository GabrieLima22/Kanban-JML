<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('projetos', function (Blueprint $table) {
            // Se já existir FK para 'usuarios', derruba
            $table->dropForeign(['id_usuario']); // nome pode variar; se preciso, use o nome exato da constraint

            // Opcional: garanta tipo certo
            // $table->unsignedBigInteger('id_usuario')->change();

            // Cria FK para users(id)
            $table->foreign('id_usuario')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::table('projetos', function (Blueprint $table) {
            $table->dropForeign(['id_usuario']);
            $table->foreign('id_usuario')->references('id')->on('usuarios')->onDelete('cascade');
        });
    }
};
