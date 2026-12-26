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
        Schema::table('sumulas', function (Blueprint $table) {
            // Adiciona a coluna jogo_id. 
            // Usamos 'after' para posicionar a coluna após 'competicao_id'
            $table->unsignedBigInteger('jogo_id')->nullable()->after('competicao_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sumulas', function (Blueprint $table) {
            $table->dropColumn('jogo_id');
        });
    }
};