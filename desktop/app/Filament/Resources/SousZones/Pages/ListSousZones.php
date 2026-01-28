<?php

namespace App\Filament\Resources\SousZones\Pages;

use App\Filament\Resources\SousZones\SousZoneResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSousZones extends ListRecords
{
    protected static string $resource = SousZoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
