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
        return [
            'id_sous_zone' => SousZone::factory(),
            'deviceName' => $this->faker->unique()->word() . '_' . $this->faker->randomNumber(3),
            'bat' => $this->faker->randomFloat(2, 2.5, 4.2),
            'latitude' => $this->faker->latitude(48.8, 48.9),
            'longitude' => $this->faker->longitude(7.7, 7.8),
        ];
    }
}
