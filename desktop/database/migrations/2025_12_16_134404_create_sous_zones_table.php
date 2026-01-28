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
        Schema::create('sous_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_zone')->constrained('zones')->onDelete('cascade');
            $table->string('nom');
            $table->string('type_espace');
            $table->decimal('surface_m2', 10, 2);
            $table->decimal('kc_class', 5, 2);
            $table->decimal('seuil_bas', 8, 2);
            $table->decimal('seuil_haut', 8, 2);
            $table->text('image')->nullable();
            $table->json('position')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sous_zones');
    }
};
