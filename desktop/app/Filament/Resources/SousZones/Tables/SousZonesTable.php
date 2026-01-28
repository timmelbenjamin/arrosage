<?php

namespace App\Filament\Resources\SousZones\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class SousZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable(),

                TextColumn::make('zone.nom')
                    ->label('Zone')
                    ->searchable(),

                TextColumn::make('type_espace')
                    ->label('Type d\'espace'),

                TextColumn::make('surface_m2')
                    ->label('Surface (m²)'),

                ImageColumn::make('image')
                    ->label('Image'),

                TextColumn::make('position')
                    ->label('Position')
                    ->getStateUsing(fn ($record) => json_encode($record->position)),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
