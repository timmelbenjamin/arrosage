<?php

namespace App\Filament\Resources\Stations\Schemas;

use App\Models\Capteur;
use App\Models\SousZone;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StationsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),

                Select::make('sous_zones_id')
                    ->label('Sous-zone')
                    ->options(SousZone::pluck('nom', 'id'))
                    ->required()
                    ->searchable(),

                TextInput::make('lat')
                    ->label('Latitude')
                    ->required()
                    ->numeric()
                    ->step(0.0000001),

                TextInput::make('long')
                    ->label('Longitude')
                    ->required()
                    ->numeric()
                    ->step(0.0000001),

                TextInput::make('type')
                    ->label('Type')
                    ->required()
                    ->maxLength(255),

                TextInput::make('debit')
                    ->label('Débit')
                    ->required()
                    ->numeric()
                    ->step(0.01),

                TextInput::make('uniformite')
                    ->label('Uniformité')
                    ->required()
                    ->numeric()
                    ->step(0.01),

                TextInput::make('RU_mm')
                    ->label('RU (mm)')
                    ->required()
                    ->numeric()
                    ->step(0.01),

                Select::make('id_capteur')
                    ->label('Capteur')
                    ->options(Capteur::pluck('deviceName', 'id'))
                    ->searchable()
                    ->placeholder('Sélectionner un capteur'),
            ]);
    }
}
