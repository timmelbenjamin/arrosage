<?php

namespace Database\Factories;

use App\Models\SousZone;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class SousZoneFactory extends Factory
{
    protected $model = SousZone::class;

    public function definition(): array
    {
        // Base coordinates around Strasbourg (48.817, 7.783)
        $baseLat = 48.817;
        $baseLng = 7.783;

        // Smaller offset for sous-zones (up to 5 km)
        $latOffset = $this->faker->randomFloat(4, -0.045, 0.045);
        $lngOffset = $this->faker->randomFloat(4, -0.07, 0.07);

        $lat1 = $baseLat + $latOffset;
        $lng1 = $baseLng + $lngOffset;
        $lat2 = $lat1;
        $lng2 = $lng1 - 0.0005; // small variation
        $lat3 = $lat1 - 0.0005;
        $lng3 = $lng2;
        $lat4 = $lat3;
        $lng4 = $lng1;

        return [
            'id_zone' => Zone::inRandomOrder()->first()->id ?? Zone::factory(),
            'nom' => $this->faker->word(),
            'type_espace' => $this->faker->randomElement(['jardin', 'pelouse', 'potager', 'terrasse']),
            'surface_m2' => $this->faker->randomFloat(2, 10, 1000),
            'kc_class' => $this->faker->randomFloat(2, 0.1, 1.5),
            'seuil_bas' => $this->faker->randomFloat(2, 10, 50),
            'seuil_haut' => $this->faker->randomFloat(2, 50, 100),
            'image' => $this->faker->imageUrl(),
            'position' => [
                [$lat1, $lng1],
                [$lat2, $lng2],
                [$lat3, $lng3],
                [$lat4, $lng4],
            ],
        ];
    }
}
