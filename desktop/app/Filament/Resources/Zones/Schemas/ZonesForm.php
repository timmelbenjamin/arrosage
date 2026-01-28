<?php

namespace App\Filament\Resources\Zones\Schemas;


use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class ZonesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('image')
                    ->label('Image')
                    ->image()
                    ->directory('zones'),

                Repeater::make('position')
                    ->label('Coordonnées (Latitude, Longitude)')
                    ->schema([
                        TextInput::make('0')
                            ->hiddenLabel() // Cache le label "Latitude" pour gagner de la place
                            ->placeholder('Latitude')
                            ->required()
                            ->numeric(),
                        TextInput::make('1')
                            ->hiddenLabel() // Cache le label "Longitude"
                            ->placeholder('Longitude')
                            ->required()
                            ->numeric(),
                    ])
                    ->columns(2) // Force l'affichage sur une seule ligne (Gaucje / Droite)
                    ->addActionLabel('Ajouter un point')

                    // --- La logique technique pour le format [[lat, lng]] ---
                    ->afterStateHydrated(fn ($component, $state) => $component->state($state ?? []))
                    ->dehydrateStateUsing(fn ($state) => array_map('array_values', $state))
                ]);
    }
}
