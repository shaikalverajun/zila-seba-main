<?php

namespace App\Filament\Resources\MerchantNotifications\Pages;

use App\Filament\Resources\MerchantNotificationResource;
use Filament\Resources\Pages\EditRecord;

class EditMerchantNotification extends EditRecord
{
    protected static string $resource = MerchantNotificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\DeleteAction::make(),
        ];
    }
}
