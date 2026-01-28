<?php

namespace Database\Factories;

use App\Models\Capteur;
use App\Models\SousZone;
use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

class CapteurFactory extends Factory
{
    protected $model = Capteur::class;

    public function definition(): array
    {
        // Base coordinates around Strasbourg (48.817, 7.783)
        $baseLat = 48.817;
        $baseLng = 7.783;

        // Small offset for capteurs (up to 1 km)
        $latOffset = $this->faker->randomFloat(4, -0.009, 0.009);
        $lngOffset = $this->faker->randomFloat(4, -0.014, 0.014);

        $lat = $baseLat + $latOffset;
        $lng = $baseLng + $lngOffset;

        return [
            'id_sous_zone' => SousZone::factory(),
            'nom' => $this->faker->word(),
            'bat' => $this->faker->randomFloat(2, 0, 100),
            'lat' => $lat,
            'long' => $lng,
        ];
    }
}
