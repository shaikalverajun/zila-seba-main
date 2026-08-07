<?php

namespace App\Filament\Resources\MarketplaceImages\Pages;

use App\Filament\Resources\MarketplaceImageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMarketplaceImage extends EditRecord
{
    protected static string $resource = MarketplaceImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
