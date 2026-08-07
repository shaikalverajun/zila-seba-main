<?php

namespace App\Filament\Resources\MerchantNotifications\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;

class MerchantNotificationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('শিরোনাম (Title)')
                    ->searchable(),
                TextColumn::make('type')
                    ->label('ধরন (Type)')
                    ->badge()
                    ->colors([
                        'info'    => 'info',
                        'success' => 'success',
                        'warning' => 'warning',
                        'danger'  => 'danger',
                    ]),
                IconColumn::make('is_active')
                    ->label('সক্রিয় (Active)')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('তৈরি হয়েছে (Created At)')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\TernaryFilter::make('is_active')
                    ->label('সক্রিয়তার স্ট্যাটাস'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
