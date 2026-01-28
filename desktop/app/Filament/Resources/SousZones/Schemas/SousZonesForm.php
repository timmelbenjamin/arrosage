<?php

namespace App\Filament\Resources\SousZones\Schemas;

use App\Models\Zone;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class SousZonesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_zone')
                    ->label('Zone')
                    ->options(Zone::pluck('nom', 'id'))
                    ->required()
                    ->searchable(),

                TextInput::make('nom')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),

                TextInput::make('type_espace')
                    ->label('Type d\'espace')
                    ->required()
                    ->maxLength(255),

                TextInput::make('surface_m2')
                    ->label('Surface (m²)')
                    ->required()
                    ->numeric()
                    ->step(0.01),

                TextInput::make('kc_class')
                    ->label('Classe KC')
                    ->required()
                    ->numeric()
                    ->step(0.01),

                TextInput::make('seuil_bas')
                    ->label('Seuil bas')
                    ->required()
                    ->numeric()
                    ->step(0.01),

                TextInput::make('seuil_haut')
                    ->label('Seuil haut')
                    ->required()
                    ->numeric()
                    ->step(0.01),

                FileUpload::make('image')
                    ->label('Image')
                    ->image()
                    ->directory('sous-zones'),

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
