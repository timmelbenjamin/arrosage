<?php

namespace App\Filament\Resources\SousZones\Pages;

use App\Filament\Resources\SousZones\SousZoneResource;
use App\Filament\Widgets\MapDetailWidget;
use App\Filament\Widgets\LastMeasurementsTable;
use App\Filament\Widgets\TempHumidityChart;
use App\Filament\Widgets\WaterLevelChart;
use App\Filament\Widgets\SousZoneDecisionsTable;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSousZone extends ViewRecord
{
    protected static string $resource = SousZoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->label('Modifier la sous-zone')
                ->color('primary')
                ->icon('heroicon-m-pencil-square'),
            DeleteAction::make()
                ->icon('heroicon-m-trash'),
        ];
    }

    /**
     * Liste des widgets à afficher en haut de page
     */
    protected function getHeaderWidgets(): array
    {
        return [
            MapDetailWidget::class,
            LastMeasurementsTable::class,
            TempHumidityChart::class,
            WaterLevelChart::class,
            SousZoneDecisionsTable::class,
        ];
    }

    /**
     * Envoie automatiquement le 'record' à tous les widgets déclarés ci-dessus
     */
    protected function getHeaderWidgetsData(): array
    {
        return [
            'record' => $this->getRecord(),
        ];
    }

    /**
     * Définit la grille des widgets (2 colonnes)
     */
    public function getColumns(): int | string | array
    {
        return 2;
    }
}
