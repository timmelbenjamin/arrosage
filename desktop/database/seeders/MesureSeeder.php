<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mesure;
use App\Models\Capteur;
use Carbon\Carbon;

class MesureSeeder extends Seeder
{
    public function run(): void
    {
        $capteurs = Capteur::all();

        $startDate = Carbon::now()->subDays(7);

        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);

            // Générer des mesures toutes les heures
            for ($hour = 0; $hour < 2; $hour++) {
                $timestamp = $date->copy()->setHour($hour)->setMinute(0)->setSecond(0);

                foreach ($capteurs as $capteur) {
                    Mesure::create([
                        'id_capteurs' => $capteur->id,
                        'temp_c' => rand(15, 30) + (rand(0, 99) / 100), // Température entre 15 et 30°C
                        'hr_pct' => rand(30, 80) + (rand(0, 99) / 100), // Humidité entre 30 et 80%
                    ]);
                }
            }
        }
    }
}
