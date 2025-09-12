<?php

namespace App\Filament\Resources\TipoProcesos\Pages;

use App\Filament\Resources\TipoProcesos\TipoProcesoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTipoProceso extends CreateRecord
{
    protected static string $resource = TipoProcesoResource::class;
     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
