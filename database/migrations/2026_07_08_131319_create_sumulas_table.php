<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sumulas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competicao_id')->constrained('competicoes')->onDelete('cascade');
            $table->string('categoria'); // ex: absoluto, gunga, viola
            $table->string('fase');      // ex: semifinal, final
            $table->string('volta');     // ex: Jogo #04 - Volta A
            
            // Dados do Capoeirista 1
            $table->integer('c1_id'); // ID do aluno
            $table->decimal('c1_tecnica', 3, 1);
            $table->decimal('c1_ritmo', 3, 1);
            $table->decimal('c1_uniforme', 3, 1);
            $table->decimal('c1_media', 3, 2); // Calculado no backend

            // Dados do Capoeirista 2
            $table->integer('c2_id'); // ID do aluno
            $table->decimal('c2_tecnica', 3, 1);
            $table->decimal('c2_ritmo', 3, 1);
            $table->decimal('c2_uniforme', 3, 1);
            $table->decimal('c2_media', 3, 2); // Calculado no backend

            $table->text('observacoes_arbitro')->nullable();
            $table->foreignId('user_id')->constrained('users'); // Árbitro que assinou
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sumulas');
    }
};