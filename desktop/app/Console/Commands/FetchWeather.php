<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Capteur;

class FetchWeather extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-weather';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $capteurs = Capteur::all();

        if ($capteurs->isEmpty()) {
            $this->error("Aucun capteur trouvé dans la base de données.");
            return;
        }

        foreach ($capteurs as $capteur) {
            $this->info("Récupération des données météo pour le capteur {$capteur->nom} (lat: {$capteur->lat}, long: {$capteur->long})");

            $response = Http::withoutVerifying()->get("https://api.open-meteo.com/v1/forecast", [
                'latitude' => $capteur->latitude,
                'longitude' => $capteur->longitude,
                'daily' => [
                    'temperature_2m_max',
                    'relative_humidity_2m_mean',
                    'wind_speed_10m_max',
                    'precipitation_sum',
                    'precipitation_probability_max',
                    'et0_fao_evapotranspiration'
                ],
                'timezone' => 'auto',
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (!isset($data['daily'])) {
                    $this->error("L'API n'a pas renvoyé de données 'daily' pour le capteur {$capteur->deviceName}.");
                    continue;
                }

                foreach ($data['daily']['time'] as $index => $date) {
                    DB::table('meteo_previsions')->updateOrInsert(
                        ['timestamp' => $date . ' 00:00:00'],
                        [
                            't_c'         => $data['daily']['temperature_2m_max'][$index] ?? 0,
                            'hr_pct'      => $data['daily']['relative_humidity_2m_mean'][$index] ?? 0,
                            'vent_ms'     => $data['daily']['wind_speed_10m_max'][$index] ?? 0,
                            'pluie_mm'    => $data['daily']['precipitation_sum'][$index] ?? 0,
                            'et0'         => $data['daily']['et0_fao_evapotranspiration'][$index] ?? 0,
                            'proba_pluie' => $data['daily']['precipitation_probability_max'][$index] ?? 0,
                            'updated_at'  => now(),
                            'created_at'  => now(),
                        ]
                    );
                }
                $this->info("Mise à jour réussie pour le capteur {$capteur->deviceName} !");
            } else {
                $this->error("Erreur de connexion pour le capteur {$capteur->deviceName} : " . $response->status());
            }
        }
    }
}
