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
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->foreignId('arbitro_id')->nullable()->after('user_id')->constrained('arbitros')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sumulas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('arbitro_id');
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
