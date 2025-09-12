<?php

namespace App\Filament\Resources\Telas\Pages;

use App\Filament\Resources\Telas\TelaResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTela extends EditRecord
{
    protected static string $resource = TelaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
    protected function getRedirectURL(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
