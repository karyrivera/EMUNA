<?php

namespace App\Filament\Resources\Telas\Pages;

use App\Filament\Resources\Telas\TelaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTela extends ViewRecord
{
    protected static string $resource = TelaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
