<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArquivoToVivenciasTable extends Migration
{
    public function up()
    {
        Schema::table('vivencias', function (Blueprint $table) {
            // Adiciona o campo para armazenar o caminho do arquivo local
            $table->string('arquivo_path')->nullable()->after('link_externo');
        });
    }

    public function down()
    {
        Schema::table('vivencias', function (Blueprint $table) {
            $table->dropColumn('arquivo_path');
        });
    }
}