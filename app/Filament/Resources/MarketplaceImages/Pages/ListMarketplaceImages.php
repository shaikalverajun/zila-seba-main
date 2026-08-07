<?php

namespace App\Filament\Resources\MarketplaceImages\Pages;

use App\Filament\Resources\MarketplaceImageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMarketplaceImages extends ListRecords
{
    protected static string $resource = MarketplaceImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
