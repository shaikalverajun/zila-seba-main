<?php

namespace App\Filament\Resources\HelicopterBookings\Pages;

use App\Filament\Resources\HelicopterBookingResource;
use Filament\Resources\Pages\ListRecords;

class ListHelicopterBookings extends ListRecords
{
    protected static string $resource = HelicopterBookingResource::class;

    protected function getHeaderActions(): array
    {
        return []; // No manual create — bookings come from frontend
    }
}
