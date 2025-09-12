<?php

namespace App\Filament\Resources\Avios\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AvioInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('proveedor.nombre')
                    ->label('Proveedor'),
                TextEntry::make('precio'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
