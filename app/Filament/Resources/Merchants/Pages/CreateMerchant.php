<?php

namespace App\Filament\Resources\Merchants\Pages;

use App\Filament\Resources\MerchantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMerchant extends CreateRecord
{
    protected static string $resource = MerchantResource::class;

    public function getMaxContentWidth(): string|\Filament\Support\Enums\Width|null
    {
        return 'full';
    }

    protected function hasStickyFormActions(): bool
    {
        return true;
    }
}
