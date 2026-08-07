<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\DeleteAction;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('print')
                ->label('Print Invoice')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url(fn (): string => route('orders.invoice', $this->record))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (auth()->check()) {
            $notifications = auth()->user()->unreadNotifications()
                ->where('type', \App\Notifications\OrderPlacedNotification::class)
                ->get()
                ->filter(fn ($n) => ($n->data['order_id'] ?? null) == $this->record->id);

            foreach ($notifications as $notification) {
                $notification->markAsRead();
            }
        }

        return $data;
    }
}
