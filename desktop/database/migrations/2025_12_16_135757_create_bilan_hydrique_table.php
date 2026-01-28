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
        Schema::create('bilan_hydrique', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sous_zones_id')->constrained('sous_zones')->onDelete('cascade');
            $table->foreignId('stations_id')->constrained('stations')->onDelete('cascade');
            $table->timestamp('timestamp');
            $table->decimal('etc_mm', 4, 2);
            $table->decimal('pluie_eff_mm', 4, 2);
            $table->decimal('stock_mm', 5, 2);
            $table->string('decision');
            $table->decimal('volume', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bilan_hydrique');
    }
};
