<?php

namespace App\Filament\Resources\HelicopterServices\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HelicopterServiceItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('সেবার শিরোনাম')
                ->placeholder('e.g. ইমার্জেন্সি মেডিকেল ট্রান্সপোর্ট')
                ->required()
                ->columnSpanFull(),

            Textarea::make('description')
                ->label('বিবরণ')
                ->placeholder('সেবার বিস্তারিত বিবরণ লিখুন...')
                ->rows(4)
                ->required()
                ->columnSpanFull(),

            FileUpload::make('image')
                ->label('সেবার ছবি')
                ->image()
                ->directory('helicopter-services')
                ->columnSpanFull(),

            Toggle::make('is_active')
                ->label('সক্রিয়')
                ->default(true)
                ->columnSpanFull(),
        ]);
    }
}
