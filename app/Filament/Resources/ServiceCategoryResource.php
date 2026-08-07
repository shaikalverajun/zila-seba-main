<?php

namespace App\Filament\Resources;

use App\Models\ServiceCategory;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class ServiceCategoryResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'SERVICE DIRECTORY';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-swatch';
    protected static ?int $navigationSort = 2;

                    
    

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, \Filament\Schemas\Components\Utilities\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ServiceCategory::class, 'slug', ignoreRecord: true),
                Forms\Components\TextInput::make('icon')
                    ->label('Heroicon Name')
                    ->placeholder('e.g. heroicon-o-user'),
                Forms\Components\FileUpload::make('icon_image')
                    ->image()
                    ->disk('public')
                    ->directory('services'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('slug'),
                Tables\Columns\TextColumn::make('entries_count')->counts('entries')->label('Entries'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ServiceCategoryResource\Pages\ListServiceCategories::route('/'),
        ];
    }
}
