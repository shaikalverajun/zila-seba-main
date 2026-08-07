<?php

namespace App\Filament\Resources\UpcomingServices\Pages;

use App\Filament\Resources\UpcomingServices\UpcomingServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUpcomingService extends EditRecord
{
    protected static string $resource = UpcomingServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
