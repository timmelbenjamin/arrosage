<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\MeteoPrevision;
use Carbon\Carbon;

class WeatherChart extends Widget
{
    protected string $view = 'filament.widgets.weather-chart';

    // Permet au widget de prendre toute la largeur si besoin
    protected int | string | array $columnSpan = 'full';

    protected static bool $isDiscovered = false;

    protected function getViewData(): array
{
    // On récupère les 7 prochains jours (aujourd'hui inclus)
    $forecastsData = MeteoPrevision::where('timestamp', '>=', now()->startOfDay())
        ->orderBy('timestamp', 'asc')
        ->limit(8) // Aujourd'hui + 7 jours
        ->get();

    $forecasts = $forecastsData->map(function ($item) {
        // Logique d'icône basée sur les seuils que tu as définis
        $condition = 'sunny';
        if ($item->proba_pluie > 50 || $item->pluie_mm > 2) $condition = 'rainy';
        elseif ($item->proba_pluie > 20) $condition = 'cloudy';

        return [
            'date' => Carbon::parse($item->timestamp),
            'temp' => round($item->t_c, 1),
            'rain' => round($item->pluie_mm, 1),
            'proba' => round($item->proba_pluie),
            'wind' => round($item->vent_ms, 1),
            'humidity' => $item->hr_pct,
            'condition' => $condition,
        ];
    });

    return [
        'forecasts' => $forecasts,
    ];
}
}
