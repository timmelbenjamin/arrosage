<?php

namespace App\Filament\Resources\SousZones\Pages;

use App\Filament\Resources\SousZones\SousZoneResource;
use App\Filament\Widgets\LastMeasurementsTable;
use App\Filament\Widgets\TempHumidityChart;
use App\Filament\Widgets\WaterLevelChart;
use App\Filament\Widgets\WeatherChart;
use Filament\Resources\Pages\ViewRecord;

class ViewSousZone extends ViewRecord
{
    protected static string $resource = SousZoneResource::class;

    /**
     * On définit les widgets de l'en-tête en leur passant explicitement
     * l'enregistrement de la sous-zone actuelle.
     */
    public function getHeaderWidgets(): array
    {
        return [
            // On utilise ::make() pour injecter le record actuel dans chaque widget
            LastMeasurementsTable::make([
                'record' => $this->getRecord(),
            ]),
            TempHumidityChart::make([
                'record' => $this->getRecord(),
            ]),
            WaterLevelChart::make([
                'record' => $this->getRecord(),
            ]),
            WeatherChart::make([
                'record' => $this->getRecord(),
            ]),
        ];
    }

    public function getColumns(): int | string | array
    {
        return 2;
    }
}
