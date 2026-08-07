<?php

namespace App\Filament\Resources\HelicopterFleets\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HelicopterFleetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('হেলিকপ্টারের নাম')
                    ->placeholder('e.g. Bell 206 JetRanger')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('capacity')
                    ->label('যাত্রী ধারণ ক্ষমতা')
                    ->placeholder('e.g. ৬ জন')
                    ->required(),

                TextInput::make('speed')
                    ->label('সর্বোচ্চ গতি')
                    ->placeholder('e.g. ২৫০ কিমি/ঘন্টা')
                    ->required(),

                TextInput::make('range')
                    ->label('পরিসীমা (কিমি)')
                    ->placeholder('e.g. ৭৫০ কিমি')
                    ->required(),

                TextInput::make('price')
                    ->label('প্রতি ঘন্টার ভাড়া')
                    ->placeholder('e.g. ৳ ৮৫,০০০')
                    ->required(),

                FileUpload::make('image')
                    ->label('হেলিকপ্টারের ছবি')
                    ->image()
                    ->directory('helicopters')
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('সক্রিয়')
                    ->default(true)
                    ->columnSpanFull(),
            ]),
        ]);
    }
}
