<?php

namespace App\Filament\Resources\Tallas\Pages;

use App\Filament\Resources\Tallas\TallaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTalla extends ViewRecord
{
    protected static string $resource = TallaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
