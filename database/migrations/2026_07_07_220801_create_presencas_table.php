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
    Schema::create('presencas', function (Blueprint $table) {
        $table->id();
        // Vincula a chamada ao diário de aula correspondente
        $table->foreignId('diario_aula_id')->constrained('diario_aulas')->onDelete('cascade');
        // Vincula ao aluno que está recebendo a presença/falta
        $table->foreignId('aluno_id')->constrained('alunos')->onDelete('cascade');
        
        // Define o status: 'P' para Presença, 'F' para Falta
        $table->char('status', 1)->default('P'); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presencas');
    }
};
