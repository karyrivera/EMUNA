<?php

namespace App\Filament\Resources\Proveedores\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class ProveedorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->label('Nombre del Proveedor')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Proveedor S.A. de C.V.'),
                TextInput::make('tipo_proveedor')
                    ->label('Tipo de Proveedor')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Textil, Accesorios, etc.'),
            ]);
    }
}
