<?php

namespace App\Filament\Resources\Maquileros\Pages;

use App\Filament\Resources\Maquileros\MaquileroResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMaquilero extends EditRecord
{
    protected static string $resource = MaquileroResource::class;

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
