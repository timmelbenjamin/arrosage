<?php

namespace App\Filament\Resources\Capteurs;

use App\Filament\Resources\Capteurs\Pages\CreateCapteur;
use App\Filament\Resources\Capteurs\Pages\EditCapteur;
use App\Filament\Resources\Capteurs\Pages\ListCapteurs;
use App\Filament\Resources\Capteurs\Schemas\CapteursForm;
use App\Filament\Resources\Capteurs\Tables\CapteursTable;
use App\Models\Capteur;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CapteursResource extends Resource
{
    protected static ?string $model = Capteur::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'deviceName';

    public static function form(Schema $schema): Schema
    {
        return CapteursForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CapteursTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCapteurs::route('/'),
            'create' => CreateCapteur::route('/create'),
            'edit' => EditCapteur::route('/{record}/edit'),
        ];
    }
}
