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
        Schema::create('meteo_previsions', function (Blueprint $table) {
            $table->id();
            $table->timestamp('timestamp');
            $table->decimal('t_c', 4, 2);
            $table->decimal('hr_pct', 4, 2);
            $table->decimal('vent_ms', 3, 1);
            $table->decimal('pluie_mm', 4, 2);
            $table->integer('proba_pluie');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meteo_previsions');
    }
};
