<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabela de Categorias
        Schema::create('comp_categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->integer('ano_base')->nullable();
            $table->string('sexo')->nullable();
            $table->string('graduacao_minima')->nullable();
            $table->string('graduacao_maxima')->nullable();
            $table->timestamps();
        });

        // 2. Tabela de Atletas do Módulo
        Schema::create('comp_atletas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->date('data_nascimento')->nullable();
            $table->string('graduacao')->nullable();
            $table->string('cts_origem'); // Importante para a regra do Art. 26 (evitar mesma entidade)
            $table->timestamps();
        });

        // 3. Tabela de Inscrições
        Schema::create('comp_inscricoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atleta_id')->constrained('comp_atletas')->onDelete('cascade');
            $table->foreignId('categoria_id')->constrained('comp_categorias')->onDelete('cascade');
            $table->timestamps();
        });

        // 4. Tabela de Confrontos (Gerados pelo Sorteio)
        Schema::create('comp_confrontos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('comp_categorias')->onDelete('cascade');
            $table->foreignId('c1_id')->constrained('comp_atletas')->onDelete('cascade');
            $table->foreignId('c2_id')->constrained('comp_atletas')->onDelete('cascade');
            $table->string('fase')->default('Eliminatória');
            $table->timestamps();
        });

        // 5. Tabela de Súmulas (Notas de Arbitragem - Art. 28)
        Schema::create('comp_sumulas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('confronto_id')->constrained('comp_confrontos')->onDelete('cascade');
            $table->unsignedBigInteger('arbitro_id'); // Referência ao usuário logado (árbitro)
            $table->integer('volta'); // 1ª ou 2ª Volta (Art. 25)
            $table->decimal('harmonia', 4, 2);
            $table->decimal('tecnica', 4, 2);
            $table->decimal('volume_jogo', 4, 2);
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comp_sumulas');
        Schema::dropIfExists('comp_confrontos');
        Schema::dropIfExists('comp_inscricoes');
        Schema::dropIfExists('comp_atletas');
        Schema::dropIfExists('comp_categorias');
    }
};