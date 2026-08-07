<?php

namespace App\Filament\Resources\Banners\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Banner')
                    ->disk('public')
                    ->square()
                    ->size(50)
                    ->extraAttributes(['class' => 'rounded-xl overflow-hidden shadow-sm']),
                
                TextColumn::make('title')
                    ->label('Banner Info')
                    ->weight('semibold')
                    ->description(fn ($record) => $record->subtitle)
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('page')
                    ->label('Page')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn ($state) => ucfirst(str_replace('-', ' ', $state)))
                    ->sortable(),
                
                TextColumn::make('placement')
                    ->label('Placement')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->sortable(),
                
                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('expires_at')
                    ->label('Expiry')
                    ->date()
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-o-calendar')
                    ->formatStateUsing(fn ($state) => $state ? $state->format('M d, Y') : 'No Expiry')
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('division_id')
                    ->relationship('division', 'name'),
                \Filament\Tables\Filters\SelectFilter::make('district_id')
                    ->relationship('district', 'name'),
                \Filament\Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueLabel('Active Banners')
                    ->falseLabel('Inactive Banners'),
            ])
            ->reorderable('sort_order')
            ->recordActions([
                \Filament\Actions\ViewAction::make()->iconButton()->tooltip('View Banner'),
                EditAction::make()->iconButton()->tooltip('Edit Banner'),
                \Filament\Actions\DeleteAction::make()->iconButton()->tooltip('Delete Banner'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No banners found')
            ->emptyStateDescription('Start creating beautiful banners for your local district to engage users.')
            ->emptyStateIcon('heroicon-o-photo');
    }
}
