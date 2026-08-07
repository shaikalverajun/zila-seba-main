<?php

namespace App\Filament\Resources\ServiceEntryResource\Pages;

use App\Filament\Resources\ServiceEntryResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListServiceEntries extends ListRecords
{
    protected static string $resource = ServiceEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
