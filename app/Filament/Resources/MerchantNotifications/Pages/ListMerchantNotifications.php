<?php

namespace App\Filament\Resources\MerchantNotifications\Pages;

use App\Filament\Resources\MerchantNotificationResource;
use Filament\Resources\Pages\ListRecords;

class ListMerchantNotifications extends ListRecords
{
    protected static string $resource = MerchantNotificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make(),
        ];
    }
}
