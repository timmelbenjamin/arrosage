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
        Schema::table('meteo_previsions', function (Blueprint $table) {
            $table->decimal('et0', 5, 2)->nullable()->after('pluie_mm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meteo_previsions', function (Blueprint $table) {
            //
        });
    }
};
