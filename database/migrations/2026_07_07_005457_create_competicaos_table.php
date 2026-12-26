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
    Schema::create('competicoes', function (Blueprint $table) {
        $table->id();
        $table->string('nome');                // Ex: I Torneio de Jogos do Capoeirando
        $table->date('data_evento');           // Data da realização
        $table->string('local');               // Ginásio, quadra ou academia específica
        $table->string('categoria_peso_idade')->nullable(); // Ex: Infantil, Absoluto, Corda Verde
        $table->text('regras_observacoes')->nullable();     // Regulamento ou notas gerais
        $table->string('status')->default('Inscrições Abertas'); // Inscrições Abertas, Em Andamento, Finalizado
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competicoes');
    }
};
