<?php

namespace Database\Factories;

use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class ZoneFactory extends Factory
{
    protected $model = Zone::class;

    public function definition(): array
    {
        // Base coordinates around Strasbourg (48.817, 7.783)
        $baseLat = 48.817;
        $baseLng = 7.783;

        // Offset up to 10 km (approx 0.09 lat, 0.14 lng)
        $latOffset = $this->faker->randomFloat(4, -0.09, 0.09);
        $lngOffset = $this->faker->randomFloat(4, -0.14, 0.14);

        $lat1 = $baseLat + $latOffset;
        $lng1 = $baseLng + $lngOffset;
        $lat2 = $lat1;
        $lng2 = $lng1 - 0.001; // small variation
        $lat3 = $lat1 - 0.001;
        $lng3 = $lng2;
        $lat4 = $lat3;
        $lng4 = $lng1;

        return [
            'nom' => $this->faker->word(),
            'position' => [
                [$lat1, $lng1],
                [$lat2, $lng2],
                [$lat3, $lng3],
                [$lat4, $lng4],
            ],
        ];
    }
}
