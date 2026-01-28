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
        Schema::table('capteurs', function (Blueprint $table) {
            $table->foreignId('id_sous_zone')->constrained('sous_zones')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('capteurs', function (Blueprint $table) {
            $table->dropForeign(['id_sous_zone']);
            $table->dropColumn('id_sous_zone');
        });
    }
};
