<?php

namespace App\Filament\Resources\Tallas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;



class TallaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
