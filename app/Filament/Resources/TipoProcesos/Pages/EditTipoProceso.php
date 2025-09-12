<?php

namespace App\Filament\Resources\TipoProcesos\Pages;

use App\Filament\Resources\TipoProcesos\TipoProcesoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTipoProceso extends EditRecord
{
    protected static string $resource = TipoProcesoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
