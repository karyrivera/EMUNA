<?php

namespace App\Filament\Resources\Telas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TelaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('composicion'),
                TextEntry::make('color.nombre')
                    ->label('Color'),
                TextEntry::make('ancho'),
                TextEntry::make('precio'),
                TextEntry::make('proveedor.nombre')
                    ->label('Proveedor'),
                TextEntry::make('peso')
                    ->numeric(),
                TextEntry::make('rendimiento')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
