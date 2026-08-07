<?php

namespace App\Filament\Resources\HelicopterServices\Pages;

use App\Filament\Resources\HelicopterServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHelicopterServiceItems extends ListRecords
{
    protected static string $resource = HelicopterServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
