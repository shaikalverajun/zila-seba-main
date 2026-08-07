<?php

namespace App\Filament\Resources\HelicopterServices\Pages;

use App\Filament\Resources\HelicopterServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHelicopterServiceItem extends EditRecord
{
    protected static string $resource = HelicopterServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
