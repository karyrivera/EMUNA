<?php

namespace App\Filament\Resources\Avios\Pages;

use App\Filament\Resources\Avios\AvioResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAvio extends CreateRecord
{
    protected static string $resource = AvioResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
