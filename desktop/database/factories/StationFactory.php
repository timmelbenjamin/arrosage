<?php

namespace Database\Factories;

use App\Models\Station;
use App\Models\SousZone;
use App\Models\Capteur;
use Illuminate\Database\Eloquent\Factories\Factory;

class StationFactory extends Factory
{
    protected $model = Station::class;

    public function definition(): array
    {
        // Base coordinates around Strasbourg (48.817, 7.783)
        $baseLat = 48.817;
        $baseLng = 7.783;

        // Offset up to 10 km (approx 0.09 lat, 0.14 lng)
        $latOffset = $this->faker->randomFloat(4, -0.09, 0.09);
        $lngOffset = $this->faker->randomFloat(4, -0.14, 0.14);

        $lat = $baseLat + $latOffset;
        $lng = $baseLng + $lngOffset;

        return [
            'nom' => $this->faker->word(),
            'sous_zones_id' => SousZone::factory(),
            'id_capteur' => $this->faker->optional(0.7)->randomElement(Capteur::pluck('id')->toArray()),
            'lat' => $lat,
            'long' => $lng,
            'type' => $this->faker->randomElement(['Goutte-à-goutte', 'Aspersseur', 'Micro-asperseur']),
            'debit' => $this->faker->randomFloat(2, 0, 100),
            'uniformite' => $this->faker->randomFloat(2, 0, 100),
            'RU_mm' => $this->faker->randomFloat(2, 0, 50),
        ];
    }
}
