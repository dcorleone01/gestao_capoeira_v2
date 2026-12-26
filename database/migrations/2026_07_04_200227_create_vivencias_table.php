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
    Schema::create('vivencias', function (Blueprint $table) {
        $table->id();
        $table->string('titulo');
        $table->string('tipo_midia'); // Video, Audio, Texto, PDF
        $table->string('categoria');  // Toques e Cantigas, Golpes, etc.
        $table->string('link_externo')->nullable();
        $table->string('publico_alvo')->default('Todos'); // Todos, Docentes, Alunos
        $table->text('conteudo_texto')->nullable();
        $table->boolean('status')->default(true); // 1 = Ativo, 0 = Inativo
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vivencias');
    }
};
