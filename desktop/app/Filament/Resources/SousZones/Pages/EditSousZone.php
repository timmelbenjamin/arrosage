<?php

namespace App\Filament\Resources\SousZones\Pages;

use App\Filament\Resources\SousZones\SousZoneResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSousZone extends EditRecord
{
    protected static string $resource = SousZoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
