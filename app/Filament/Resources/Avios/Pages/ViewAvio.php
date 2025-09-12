<?php

namespace App\Filament\Resources\Avios\Pages;

use App\Filament\Resources\Avios\AvioResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAvio extends ViewRecord
{
    protected static string $resource = AvioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
