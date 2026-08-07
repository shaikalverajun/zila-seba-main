<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('profile_image')
                    ->label('Avatar')
                    ->circular()
                    ->defaultImageUrl('https://ui-avatars.com/api/?name=User&color=FFFFFF&background=059669'),
                
                TextColumn::make('name')
                    ->label('User Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->email),
                
                TextColumn::make('user_type')
                    ->badge()
                    ->icon(fn (string $state): string => match ($state) {
                        'admin' => 'heroicon-m-shield-check',
                        'moderator' => 'heroicon-m-eye',
                        'merchant' => 'heroicon-m-building-storefront',
                        'customer' => 'heroicon-m-user',
                        default => 'heroicon-m-user',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'moderator' => 'warning',
                        'merchant' => 'success',
                        'customer' => 'info',
                        default => 'gray',
                    }),
                    
                IconColumn::make('is_verified_merchant')
                    ->label('Verified')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                    
                TextColumn::make('phone')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Phone number copied')
                    ->icon('heroicon-m-phone'),
                    
                TextColumn::make('district.name')
                    ->label('Location')
                    ->icon('heroicon-m-map-pin')
                    ->sortable()
                    ->toggleable(),
                    
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Add specific filters here if needed
            ])
            ->recordActions([
                EditAction::make()->button()->color('primary'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No users found')
            ->emptyStateDescription('Start by creating a new user or adjusting your search filters.')
            ->emptyStateIcon('heroicon-o-users');
    }
}
