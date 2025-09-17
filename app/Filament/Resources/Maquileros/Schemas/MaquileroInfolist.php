<?php

namespace App\Filament\Resources\Maquileros\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MaquileroInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('capacidad_minima'),
                TextEntry::make('capacidad_maxima'),
                TextEntry::make('tiempo_estimado_entrega'),
                TextEntry::make('tipo_mercancia'),
                TextEntry::make('fecha_pedido'),
                TextEntry::make('fecha_entrega'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
