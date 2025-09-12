<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Filament\Infolists\Components\TextEntry;

use Filament\Tables\Columns\ImageColumn;
use Filament\Schemas\Schema;

class ClienteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('no_proveedor'),
                TextEntry::make('comprador'),
                ImageColumn::make('logo')
                    ->size(50)
                    ->label('Nombre'),
                TextEntry::make('etiquetas'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
