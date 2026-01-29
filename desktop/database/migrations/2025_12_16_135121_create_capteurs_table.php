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
        Schema::create('capteurs', function (Blueprint $table) {
            // Identifiant unique (ex: 54)
            $table->id();

            // Nom technique du capteur (ex: Dragino_LSE01...)
            $table->string('deviceName')->unique();

            // Tension batterie (ex: 3.28)
            $table->decimal('bat', 5, 2)->nullable();

            // Données de mesures
            $table->decimal('temp', 5, 2)->nullable(); // Température du sol
            $table->decimal('hum', 5, 2)->nullable();  // Humidité du sol
            $table->decimal('conduct', 8, 2)->nullable(); // Conductivité

            // Géolocalisation précise (ex: 48.81638000)
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);

            // Horodatage du relevé capteur
            $table->timestamp('time')->nullable();

            // Timestamps Laravel (created_at, updated_at)
            $table->timestamps();

            // Liaison avec la zone (ex: 25)
            $table->unsignedBigInteger('id_sous_zone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capteurs');
    }
};
