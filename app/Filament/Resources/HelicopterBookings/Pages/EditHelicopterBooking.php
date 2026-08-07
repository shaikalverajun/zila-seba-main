<?php

namespace App\Filament\Resources\HelicopterBookings\Pages;

use App\Filament\Resources\HelicopterBookingResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHelicopterBooking extends EditRecord
{
    protected static string $resource = HelicopterBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPdf')
                ->label('PDF ডাউনলোড')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->url(fn () => route('admin.helicopter.booking.pdf', $this->record))
                ->openUrlInNewTab(),

            DeleteAction::make(),
        ];
    }
}

