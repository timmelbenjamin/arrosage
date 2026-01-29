<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Console\Command;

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
    $lat = 48.8122;
    $lon = 7.7887;
    $apiKey = config('services.openweather.key');

    $response = Http::withoutVerifying()->get("https://api.openweathermap.org/data/3.0/onecall", [
        'lat' => $lat,
        'lon' => $lon,
        'appid' => $apiKey,
        'units' => 'metric',
        'exclude' => 'minutely,alerts', // On exclut ce qu'on n'utilise pas
        'lang' => 'fr'
    ]);

    if ($response->successful()) {
        $data = $response->json();

        // 1. STOCKER LA MÉTÉO ACTUELLE (comme avant)
        $current = $data['current'];
        $this->storeWeather($current, ($data['hourly'][0]['pop'] ?? 0), true);

        // 2. STOCKER LES PRÉVISIONS (les 7 prochains jours)
        foreach ($data['daily'] as $day) {
            $this->storeWeather($day, ($day['pop'] ?? 0), false);
        }

        $this->info('Météo actuelle et prévisions sur 7 jours mises à jour !');
    }
}

/**
 * Fonction pour enregistrer ou mettre à jour en BDD
 */
private function storeWeather($data, $pop, $isCurrent)
{
    $date = \Carbon\Carbon::createFromTimestamp($data['dt'])->format('Y-m-d H:00:00');

    // Extraction sécurisée de la pluie
    $rainAmount = 0;
    if (isset($data['rain'])) {
        // Si c'est un nombre direct (cas du daily)
        if (is_numeric($data['rain'])) {
            $rainAmount = $data['rain'];
        }
        // Si c'est un tableau ['1h' => X] (cas du current)
        elseif (is_array($data['rain']) && isset($data['rain']['1h'])) {
            $rainAmount = $data['rain']['1h'];
        }
    }

    DB::table('meteo_previsions')->updateOrInsert(
        ['timestamp' => $date],
        [
            't_c'         => $data['temp']['day'] ?? $data['temp'],
            'hr_pct'      => $data['humidity'],
            'vent_ms'     => $data['wind_speed'],
            'pluie_mm'    => $rainAmount, // On envoie maintenant un nombre propre
            'proba_pluie' => $pop * 100,
            'updated_at'  => now(),
            'created_at'  => now(),
        ]
    );
}
}
