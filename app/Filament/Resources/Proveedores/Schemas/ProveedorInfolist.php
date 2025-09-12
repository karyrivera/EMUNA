<?php

namespace App\Filament\Resources\Proveedores\Schemas;
use Filament\Infolists;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions;



class ProveedorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Infolists\Components\TextEntry::make('nombre')
                ->label('Nombre')
                ->columnSpanFull(),
        
               
            ]);
    }
}
