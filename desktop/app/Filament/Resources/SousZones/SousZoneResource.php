<?php

namespace App\Filament\Resources\SousZones;

use App\Filament\Resources\SousZones\Pages\CreateSousZone;
use App\Filament\Resources\SousZones\Pages\EditSousZone;
use App\Filament\Resources\SousZones\Pages\ListSousZones;
use App\Filament\Resources\SousZones\Pages\ViewSousZone;
use App\Filament\Resources\SousZones\Schemas\SousZonesForm;
use App\Filament\Resources\SousZones\Tables\SousZonesTable;
use App\Models\SousZone;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SousZoneResource extends Resource
{
    protected static ?string $model = SousZone::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return SousZonesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SousZonesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSousZones::route('/'),
            'create' => CreateSousZone::route('/create'),
            'view' => ViewSousZone::route('/{record}'),
            'edit' => EditSousZone::route('/{record}/edit'),
        ];
    }
}
