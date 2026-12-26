<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the required columns to the inscricoes table.
     *
     * The table was created empty by the earlier migration
     * (2026_07_19_204348_create_inscricoes_table). This migration
     * adds the competicao_id and user_id columns.
     */
    public function up(): void
    {
        if (! Schema::hasTable('inscricoes')) {
            Schema::create('inscricoes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('competicao_id')->constrained('competicoes')->onDelete('cascade');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('inscricoes', function (Blueprint $table) {
            if (! Schema::hasColumn('inscricoes', 'competicao_id')) {
                $table->foreignId('competicao_id')->constrained('competicoes')->onDelete('cascade');
            }

            if (! Schema::hasColumn('inscricoes', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inscricoes', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Competicao::class);
            $table->dropColumn(['competicao_id', 'user_id']);
        });
    }
};
