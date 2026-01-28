<?php

namespace App\Filament\Resources\SousZones\Pages;

use App\Filament\Resources\SousZones\SousZoneResource;
use App\Filament\Widgets\LastMeasurementsTable;
use App\Filament\Widgets\MapDetailWidget;
use App\Filament\Widgets\SousZoneDecisionsTable;
use App\Filament\Widgets\TempHumidityChart;
use App\Filament\Widgets\WaterLevelChart;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSousZone extends ViewRecord
{
    protected static string $resource = SousZoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Ajoute le bouton Modifier
            EditAction::make()
                ->label('Modifier la sous-zone')
                ->color('primary')
                ->icon('heroicon-m-pencil-square'),

            // Ajoute le bouton Supprimer
            DeleteAction::make()
                ->icon('heroicon-m-trash'),
        ];
    }
    public function getHeaderWidgets(): array
    {
        return [
            // On utilise ::make() pour injecter le record actuel dans chaque widget
            MapDetailWidget::make([
                'record' => $this->getRecord(),
            ]),
            LastMeasurementsTable::make([
                'record' => $this->getRecord(),
            ]),
            TempHumidityChart::make([
                'record' => $this->getRecord(),
            ]),
            WaterLevelChart::make([
                'record' => $this->getRecord(),
            ]),
            SousZoneDecisionsTable::make([
            'record' => $this->getRecord(),
            ]),
        ];
    }

    public function getColumns(): int | string | array
    {
        return 2;
    }
}
