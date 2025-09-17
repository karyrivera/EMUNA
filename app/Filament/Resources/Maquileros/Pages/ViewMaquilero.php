<?php

namespace App\Filament\Resources\Maquileros\Pages;

use App\Filament\Resources\Maquileros\MaquileroResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMaquilero extends ViewRecord
{
    protected static string $resource = MaquileroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
