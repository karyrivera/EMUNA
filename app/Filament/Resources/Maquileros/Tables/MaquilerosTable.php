<?php

namespace App\Filament\Resources\Maquileros\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaquilerosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->searchable(),
                TextColumn::make('capacidad_minima')
                    ->searchable(),
                TextColumn::make('capacidad_maxima')
                    ->searchable(),
                TextColumn::make('tiempo_estimado_entrega')
                    ->searchable(),
                TextColumn::make('tipo_mercancia')
                    ->searchable(),
                TextColumn::make('fecha_pedido')
                    ->searchable(),
                TextColumn::make('fecha_entrega')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                ->slideOver()
                ->icon('heroicon-o-pencil-square')
                ->iconButton()
                ->size('md')
                ->color('primary'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
