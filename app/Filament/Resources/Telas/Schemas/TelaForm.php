<?php

namespace App\Filament\Resources\Telas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class TelaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->label('Nombre de la Tela')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Ejemplo: Algodón, Lino, etc...'),
                TextInput::make('composicion')
                    ->label('Composición')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Ejemplo: 100% Algodón, 50% Algodón 50% Poliéster, etc...'),
                Select::make('color_id')
                    ->label('Color')
                    ->relationship('color', 'nombre')
                    ->required(),
                TextInput::make('ancho')
                    ->label('Ancho')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Ejemplo: 150 cm, 200 cm, etc...'),
                TextInput::make('precio')
                    ->label('Precio')
                    ->required()    
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01)
                    ->placeholder('Ejemplo: 10.50, 20.00, etc...'),
                Select::make('proveedor_id')
                    ->label('Proveedor')
                    ->searchable()
                    ->preload()
                    ->relationship('proveedor', 'nombre')
                    ->required(),
                TextInput::make('peso')
                    ->label('Peso')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01)
                    ->placeholder('Ejemplo: 150, 200, etc...'),
                TextInput::make('rendimiento')
                    ->label('Rendimiento')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01)
                    ->placeholder('Ejemplo: 5, 10, etc...'),    

            ]);
    }
}