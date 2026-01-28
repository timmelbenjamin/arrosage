<?php

namespace App\Filament\Resources\Capteurs\Pages;

use App\Filament\Resources\Capteurs\CapteursResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCapteurs extends ListRecords
{
    protected static string $resource = CapteursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
