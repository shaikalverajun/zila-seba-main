<?php

namespace App\Filament\Resources;

use App\Models\Attribute;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class AttributeResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'MARKETPLACE & COMMERCE';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-adjustments-horizontal';
    protected static ?int $navigationSort = 3;

    
    

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->placeholder('e.g. Color, Size'),
                Forms\Components\Repeater::make('values')
                    ->relationship('values')
                    ->schema([
                        Forms\Components\TextInput::make('value')
                            ->required()
                            ->placeholder('e.g. Red, XL'),
                    ])
                    ->columnSpanFull()
                    ->grid(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('values_count')->counts('values')->label('Options'),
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
            'index' => AttributeResource\Pages\ListAttributes::route('/'),
        ];
    }
}
