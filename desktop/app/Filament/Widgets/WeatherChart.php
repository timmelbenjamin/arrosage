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
        $data = MeteoPrevision::where('timestamp', '>=', now()->startOfDay())
            ->where('timestamp', '<=', now()->addDays(7)->endOfDay())
            ->orderBy('timestamp', 'asc')
            ->get()
            // On groupe par jour pour calculer les moyennes quotidiennes
            ->groupBy(fn($item) => $item->timestamp->format('Y-m-d'));

        $forecasts = [];

        foreach ($data as $date => $dayItems) {
            $avgTemp = $dayItems->avg('t_c');
            $totalRain = $dayItems->sum('pluie_mm');
            $avgProba = $dayItems->avg('proba_pluie');

            // Logique d'icône simplifiée
            $condition = 'sunny';
            if ($avgProba > 50 || $totalRain > 2) $condition = 'rainy';
            elseif ($avgProba > 20) $condition = 'cloudy';

            $forecasts[] = [
                'date' => Carbon::parse($date),
                'temp' => round($avgTemp, 1),
                'rain' => round($totalRain, 1),
                'condition' => $condition,
            ];
        }

        return [
            'forecasts' => $forecasts,
        ];
    }
}
