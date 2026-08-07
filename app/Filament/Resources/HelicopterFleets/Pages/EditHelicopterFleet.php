<?php

namespace App\Filament\Resources\HelicopterFleets\Pages;

use App\Filament\Resources\HelicopterFleetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHelicopterFleet extends EditRecord
{
    protected static string $resource = HelicopterFleetResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
