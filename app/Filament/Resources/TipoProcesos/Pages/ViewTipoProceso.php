<?php

namespace App\Filament\Resources\TipoProcesos\Pages;

use App\Filament\Resources\TipoProcesos\TipoProcesoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTipoProceso extends ViewRecord
{
    protected static string $resource = TipoProcesoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
