<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('competidores', function (Blueprint $table) {
        $table->id();
        // Chaves estrangeiras (relacionando com as tabelas existentes)
        $table->foreignId('competicao_id')->constrained('competicoes')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Aluno/Docente que está se inscrevendo
        
        // Dados adicionais específicos que competições mundiais exigem no ato da inscrição
        $table->string('apelido_capoeira')->nullable(); // Como o competidor é conhecido na roda
        $table->string('graduacao_atual');            // Ex: Aluno Formado, Corda Azul, etc.
        $table->string('academia_filial')->nullable(); // Caso pertença a uma filial específica
        $table->string('categoria_inscrita');         // Categoria escolhida (Ex: Absoluto, Juvenil)
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competidores');
    }
};
