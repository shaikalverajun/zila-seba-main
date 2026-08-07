<?php

namespace App\Filament\Resources\ServiceEntryResource\Pages;

use App\Filament\Resources\ServiceEntryResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\DeleteAction;

class EditServiceEntry extends EditRecord
{
    protected static string $resource = ServiceEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
