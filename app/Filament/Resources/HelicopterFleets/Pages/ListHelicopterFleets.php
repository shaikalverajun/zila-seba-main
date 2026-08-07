<?php

namespace App\Filament\Resources\HelicopterFleets\Pages;

use App\Filament\Resources\HelicopterFleetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHelicopterFleets extends ListRecords
{
    protected static string $resource = HelicopterFleetResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
