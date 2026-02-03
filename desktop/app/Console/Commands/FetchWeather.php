<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use Exception;

class FetchWeather extends Command
{
    /**
     * Le nom et la signature de la commande.
     */
    protected $signature = 'app:fetch-weather';

    /**
     * La description de la commande.
     */
    protected $description = 'Récupère les prévisions météo depuis Open-Meteo et les enregistre en base.';

    /**
     * Exécution de la commande.
     */
    public function handle()
    {
        $this->info("Récupération des données météo...");

        try {

        DB::table('meteo_previsions')->truncate();
            $response = Http::withoutVerifying()->get("https://api.open-meteo.com/v1/forecast", [
                'latitude'  => 48.8122,
                'longitude' => 2.3522,
                'daily'     => implode(',', [
                    'temperature_2m_max',
                    'relative_humidity_2m_mean',
                    'wind_speed_10m_max',
                    'precipitation_sum',
                    'precipitation_probability_max',
                    'et0_fao_evapotranspiration'
                ]),
                'timezone'  => 'auto',
            ]);

            if ($response->failed()) {
                $this->error("Erreur lors de l'appel à l'API : " . $response->status());
                return Command::FAILURE;
            }

            $data = $response->json();

            if (!isset($data['daily'])) {
                $this->error("L'API n'a pas renvoyé de données 'daily'.");
                return Command::FAILURE;
            }

            foreach ($data['daily']['time'] as $index => $date) {
                $timestamp = $date . ' 03:50:00';

                DB::table('meteo_previsions')->updateOrInsert(
                    ['timestamp' => $timestamp],
                    [
                        't_c'         => $data['daily']['temperature_2m_max'][$index] ?? 0,
                        'hr_pct'      => $data['daily']['relative_humidity_2m_mean'][$index] ?? 0,
                        'vent_ms'     => $data['daily']['wind_speed_10m_max'][$index] ?? 0,
                        'pluie_mm'    => $data['daily']['precipitation_sum'][$index] ?? 0,
                        'et0'         => $data['daily']['et0_fao_evapotranspiration'][$index] ?? 0,
                        'proba_pluie' => $data['daily']['precipitation_probability_max'][$index] ?? 0,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]
                );
            }

            $this->info("Données météo mises à jour avec succès.");
            return Command::SUCCESS;

        } catch (Exception $e) {
            $this->error("Une exception est survenue : " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
