<?php

namespace App\Filament\Resources\Capteurs\Schemas;

use App\Models\SousZone;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CapteursForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('deviceName')
                    ->label('Nom du capteur')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Select::make('id_sous_zone')
                    ->label('Sous-zone')
                    ->options(SousZone::pluck('nom', 'id'))
                    ->required()
                    ->searchable(),

                TextInput::make('latitude')
                    ->label('Latitude')
                    ->required()
                    ->numeric()
                    ->step(0.00000001),

                TextInput::make('longitude')
                    ->label('Longitude')
                    ->required()
                    ->numeric()
                    ->step(0.00000001),

                TextInput::make('bat')
                    ->label('Niveau batterie')
                    ->required()
                    ->numeric()
                    ->step(0.01),

                TextInput::make('temp')
                    ->label('Température')
                    ->numeric()
                    ->step(0.01),

                TextInput::make('hum')
                    ->label('Humidité')
                    ->numeric()
                    ->step(0.01),

                TextInput::make('conduct')
                    ->label('Conductivité')
                    ->numeric()
                    ->step(0.01),

                \Filament\Forms\Components\DateTimePicker::make('time')
                    ->label('Horodatage'),

            ]);
    }
}
