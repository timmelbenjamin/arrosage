<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MeteoPrevision;
use Carbon\Carbon;

class MeteoPrevisionSeeder extends Seeder
{
    public function run(): void
    {
        $startDate = Carbon::now()->addDay(); // Commencer à partir de demain

        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);

            MeteoPrevision::create([
                'timestamp' => $date,
                't_c' => rand(10, 25) + (rand(0, 99) / 100), // Température entre 10 et 25°C
                'hr_pct' => rand(40, 90) + (rand(0, 99) / 100), // Humidité entre 40 et 90%
                'vent_ms' => rand(0, 10) + (rand(0, 99) / 100), // Vent entre 0 et 10 m/s
                'pluie_mm' => rand(0, 5) + (rand(0, 99) / 100), // Pluie entre 0 et 5 mm
                'proba_pluie' => rand(0, 100) + (rand(0, 99) / 100), // Probabilité entre 0 et 100%
            ]);
        }
    }
}
