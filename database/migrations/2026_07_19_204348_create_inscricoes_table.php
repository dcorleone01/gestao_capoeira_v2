<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * NOTE: This migration is intentionally a no-op because the
     * inscricoes table is fully created in
     * 2026_08_04_211453_create_inscricaos_table.php with the
     * correct columns. Keeping this file avoids breaking the
     * migration batch history.
     */
    public function up(): void
    {
        // Table created in the later migration with proper columns.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Nothing to roll back here.
    }
};
