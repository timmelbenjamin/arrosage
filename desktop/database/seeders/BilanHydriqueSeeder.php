<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BilanHydrique;
use App\Models\SousZone;
use App\Models\Station;
use Carbon\Carbon;

class BilanHydriqueSeeder extends Seeder
{
    public function run(): void
    {
        $sousZones = SousZone::all();
        $stations = Station::all();


        $startDate = Carbon::now()->subDays(7);

        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);

            foreach ($sousZones as $sousZone) {
                foreach ($stations as $station) {
                    BilanHydrique::create([
                        'sous_zones_id' => $sousZone->id,
                        'stations_id' => $station->id,
                        'timestamp' => $date,
                        'etc_mm' => rand(1, 10) + (rand(0, 99) / 100), // ETC entre 1 et 10 mm
                        'pluie_eff_mm' => rand(0, 5) + (rand(0, 99) / 100), // Pluie efficace entre 0 et 5 mm
                        'stock_mm' => rand(50, 200) + (rand(0, 99) / 100), // Stock entre 50 et 200 mm
                        'decision' => ['arrosage', 'pas_arrosage'][rand(0, 1)], // Décision aléatoire
                        'volume' => rand(0, 100) + (rand(0, 99) / 100), // Volume entre 0 et 100 L
                    ]);
                }
            }
        }
    }
}
