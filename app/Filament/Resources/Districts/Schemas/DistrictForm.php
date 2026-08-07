<?php

namespace App\Filament\Resources\Districts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DistrictForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('সাধারণ তথ্য (Basic Information)')
                    ->collapsible()
                    ->schema([
                        Select::make('division_id')
                            ->relationship('division', 'bn_name')
                            ->label('বিভাগ (Division)')
                            ->required()
                            ->preload()
                            ->searchable(),
                        TextInput::make('name')
                            ->label('English Name')
                            ->required(),
                        TextInput::make('bn_name')
                            ->label('বাংলা নাম')
                            ->required(),
                        TextInput::make('established')
                            ->label('স্থাপিত সাল (Established Year)')
                            ->placeholder('e.g. ১৭৭২ সাল'),
                        TextInput::make('zip')
                            ->label('পোস্টাল কোড / ডাক কোড (ZIP Code)')
                            ->placeholder('e.g. ১২০০'),
                        TextInput::make('url')
                            ->url()
                            ->label('অফিসিয়াল ওয়েবসাইট লিংক (Website URL)'),
                        TextInput::make('lat')
                            ->label('অক্ষাংশ (Latitude)')
                            ->placeholder('e.g. ২৩.৬৮৫০'),
                        TextInput::make('lon')
                            ->label('দ্রাঘিমাংশ (Longitude)')
                            ->placeholder('e.g. ৯০.৩৫৬৩'),
                    ])->columns(2),

                Section::make('পরিসংখ্যান ও বিবরণ (Stats & Description)')
                    ->collapsible()
                    ->schema([
                        TextInput::make('area')
                            ->label('জেলার আয়তন (Area)')
                            ->placeholder('e.g. ১,৪৬৩.৬০ বর্গ কিমি'),
                        TextInput::make('population')
                            ->label('জনসংখ্যা (Population)')
                            ->placeholder('e.g. ৪৪,০৭,২৭৬ জন (২০২২)'),
                        TextInput::make('unions_count')
                            ->label('ইউনিয়নের সংখ্যা (Unions Count)')
                            ->placeholder('e.g. ৭৮'),
                        TextInput::make('dc')
                            ->label('জেলা প্রশাসক (DC Name)'),
                        Textarea::make('description')
                            ->label('জেলার বিবরণ (Description)')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])->columns(4),

                Section::make('ইতিহাস, ঐতিহ্য ও গ্যালারি (History & Media)')
                    ->collapsible()
                    ->schema([
                        Textarea::make('culture_text')
                            ->label('ইতিহাস ও ঐতিহ্য বিবরণ (History & Culture Text)')
                            ->rows(4)
                            ->columnSpanFull(),
                        FileUpload::make('culture_image')
                            ->label('ইতিহাস/ঐতিহ্য ছবি (History/Culture Image)')
                            ->image()
                            ->directory('districts')
                            ->columnSpanFull(),
                        FileUpload::make('images')
                            ->label('জেলার ছবি গ্যালারি (Gallery Images)')
                            ->multiple()
                            ->image()
                            ->directory('districts')
                            ->columnSpanFull(),
                    ]),

                Section::make('ঐতিহ্যবাহী খাবার (Traditional Foods)')
                    ->collapsible()
                    ->schema([
                        Repeater::make('foods')
                            ->label('খাবারের তালিকা')
                            ->schema([
                                TextInput::make('name')
                                    ->label('খাবারের নাম')
                                    ->required(),
                                TextInput::make('rating')
                                    ->label('রেটিং')
                                    ->default('৪.৮')
                                    ->required(),
                                FileUpload::make('image')
                                    ->label('ছবি')
                                    ->image()
                                    ->directory('foods'),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
