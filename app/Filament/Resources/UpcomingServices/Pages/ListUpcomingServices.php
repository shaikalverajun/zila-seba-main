<?php

namespace App\Filament\Resources\UpcomingServices\Pages;

use App\Filament\Resources\UpcomingServices\UpcomingServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUpcomingServices extends ListRecords
{
    protected static string $resource = UpcomingServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
