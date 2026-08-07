<?php

namespace App\Filament\Resources\MerchantGuidelineResource\Pages;

use App\Filament\Resources\MerchantGuidelineResource;
use Filament\Resources\Pages\EditRecord;

class EditMerchantGuideline extends EditRecord
{
    protected static string $resource = MerchantGuidelineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
