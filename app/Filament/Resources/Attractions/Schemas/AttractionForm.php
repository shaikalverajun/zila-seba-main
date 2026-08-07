<?php

namespace App\Filament\Resources\Attractions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AttractionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('সাধারণ তথ্য (Basic Information)')
                    ->schema([
                        Select::make('district_id')
                            ->relationship('district', 'name')
                            ->required()
                            ->preload()
                            ->searchable()
                            ->label('District (জেলা)'),
                        TextInput::make('name')
                            ->label('স্থানীয় স্থানের নাম (English)')
                            ->required(),
                        TextInput::make('bn_name')
                            ->label('স্থানীয় স্থানের নাম (Bangla)'),
                        TextInput::make('location')
                            ->label('অবস্থান/ঠিকানা (Location/Address, e.g. গোয়াইনঘাট)'),
                    ])->columns(2),

                Section::make('ভৌগোলিক অবস্থান ও অন্যান্য (Geographical Coordinates & Description)')
                    ->schema([
                        TextInput::make('latitude')
                            ->numeric()
                            ->label('Latitude (অক্ষাংশ)'),
                        TextInput::make('longitude')
                            ->numeric()
                            ->label('Longitude (দ্রাঘিমাংশ)'),
                        Textarea::make('description')
                            ->label('বর্ণনা (Description)')
                            ->rows(4)
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('স্থানীয় স্থানের ছবি (Image)')
                            ->image()
                            ->directory('attractions')
                            ->disk('public')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
