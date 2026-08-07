<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('banner_image')
                    ->label('Banner')
                    ->circular(),
                TextColumn::make('title')
                    ->label('Event Details')
                    ->description(fn ($record) => $record->category?->name)
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->status === 'pending') {
                            return new \Illuminate\Support\HtmlString("
                                <div class='flex items-center gap-2'>
                                    <span class='font-bold text-slate-850'>{$state}</span>
                                    <span class='px-1.5 py-0.5 text-[9px] bg-red-500 text-white rounded font-black tracking-wider uppercase'>New</span>
                                </div>
                            ");
                        }
                        return $state;
                    }),
                TextColumn::make('user.name')
                    ->label('Host')
                    ->description(fn ($record) => $record->user?->email)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('event_date')
                    ->label('Event Schedule')
                    ->date('d M Y')
                    ->description(fn ($record) => $record->event_time ? \Carbon\Carbon::parse($record->event_time)->format('h:i A') : null)
                    ->sortable(),
                TextColumn::make('location_address')
                    ->label('Location')
                    ->description(fn ($record) => implode(', ', array_filter([$record->upazila?->name, $record->district?->name])))
                    ->searchable()
                    ->wrap(),
                TextColumn::make('organizer_name')
                    ->label('Organizer')
                    ->description(fn ($record) => implode(' | ', array_filter([$record->organizer_phone, $record->organizer_email])))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Request Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Processed Date')
                    ->formatStateUsing(fn ($state, $record) => ($record->status !== 'pending' && $state) ? \Carbon\Carbon::parse($state)->format('d M Y, h:i A') : '—')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('event_id_code')
                    ->label('Event ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ticket_registration_link')
                    ->label('Ticket Link')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),
                SelectFilter::make('district_id')
                    ->label('District')
                    ->relationship('district', 'name'),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(function ($record) {
                        $districtCode = $record->district ? strtoupper(substr($record->district->name, 0, 3)) : 'UNK';
                        $year = date('Y');
                        $serial = str_pad($record->id, 5, '0', STR_PAD_LEFT);
                        $eventId = "ZS-{$districtCode}-EVT-{$year}-{$serial}";

                        $url = url('/events/' . $record->slug);

                        // Use free QR code API (no ext-gd required)
                        $qrCode = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($url);

                        $record->update([
                            'status'        => 'approved',
                            'event_id_code' => $eventId,
                            'qr_code_path'  => $qrCode,
                        ]);

                        // Send Email
                        if ($record->user && $record->user->email) {
                            \Illuminate\Support\Facades\Mail::to($record->user->email)->send(new \App\Mail\EventApprovedMail($record));
                        }
                    })
                    ->requiresConfirmation(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

