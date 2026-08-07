<?php

namespace App\Filament\Resources\MerchantGuidelineAcceptances\Pages;

use App\Filament\Resources\MerchantGuidelineAcceptances\MerchantGuidelineAcceptanceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMerchantGuidelineAcceptances extends ManageRecords
{
    protected static string $resource = MerchantGuidelineAcceptanceResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
