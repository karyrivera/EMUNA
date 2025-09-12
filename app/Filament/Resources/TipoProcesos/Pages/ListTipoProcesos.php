<?php

namespace App\Filament\Resources\TipoProcesos\Pages;

use App\Filament\Resources\TipoProcesos\TipoProcesoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTipoProcesos extends ListRecords
{
    protected static string $resource = TipoProcesoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
