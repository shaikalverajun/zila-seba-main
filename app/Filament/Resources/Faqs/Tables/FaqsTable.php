<?php

namespace App\Filament\Resources\Faqs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')
                    ->label('Question')
                    ->searchable()
                    ->limit(80)
                    ->wrap(),
                TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'general'     => 'Getting Started',
                        'marketplace' => 'Orders & Delivery',
                        'payments'    => 'Payments & Payouts',
                        'merchant'    => 'Merchant Account',
                        'blood'       => 'Safety & Trust',
                        'account'     => 'Account Settings',
                        default       => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match($state) {
                        'general'     => 'success',
                        'marketplace' => 'info',
                        'payments'    => 'warning',
                        'merchant'    => 'primary',
                        'blood'       => 'danger',
                        'account'     => 'gray',
                        default       => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('category')
            ->striped();
    }
}
