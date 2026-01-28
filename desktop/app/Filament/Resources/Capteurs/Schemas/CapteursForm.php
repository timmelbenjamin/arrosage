<?php

namespace App\Filament\Resources\Capteurs\Schemas;

use App\Models\Station;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CapteursForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),

                Select::make('station_id')
                    ->label('Station')
                    ->options(Station::pluck('nom', 'id'))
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

                TextInput::make('bat')
                    ->label('Batterie')
                    ->required()
                    ->maxLength(255),

            ]);
    }
}
