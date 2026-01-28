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
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->foreignId('sous_zones_id')->constrained('sous_zones')->onDelete('cascade');
            $table->decimal('lat', 10, 7);
            $table->decimal('long', 10, 7);
            $table->string('type');
            $table->decimal('debit', 10, 2);
            $table->decimal('uniformite', 5, 2);
            $table->decimal('RU_mm', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
