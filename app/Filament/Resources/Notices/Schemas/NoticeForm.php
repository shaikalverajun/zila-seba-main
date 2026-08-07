<?php

namespace App\Filament\Resources\Notices\Schemas;

use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NoticeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Notice Details')
                    ->description('Enter the main content of the notice.')
                    ->schema([
                        TextInput::make('title')
                            ->required(),
                        Select::make('notice_category_id')
                            ->relationship('noticeCategory', 'name')
                            ->label('Category')
                            ->preload()
                            ->searchable()
                            ->required(),
                        FileUpload::make('banner_image')
                            ->image()
                            ->directory('notices')
                            ->columnSpanFull(),
                        Textarea::make('content')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull(),
                        Toggle::make('is_important')
                            ->label('Mark as Important (গুরুত্বপূর্ণ)')
                            ->default(false),
                    ])->columns(2),

                Section::make('Target Scope (Location)')
                    ->description('Specify where this notice should be displayed. If it is for Full Bangladesh, check the toggle below.')
                    ->schema([
                        Toggle::make('is_national')
                            ->label('সারা বাংলাদেশ (Full Bangladesh / National)')
                            ->default(true)
                            ->reactive()
                            ->afterStateHydrated(function ($set, $state, $record) {
                                if ($record) {
                                    $set('is_national', is_null($record->division_id));
                                }
                            })
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $set('division_id', null);
                                    $set('district_id', null);
                                    $set('upazila_id', null);
                                }
                            })
                            ->columnSpanFull(),

                        Select::make('division_id')
                            ->relationship('division', 'name')
                            ->reactive()
                            ->afterStateUpdated(fn (callable $set) => $set('district_id', null))
                            ->hidden(fn ($get) => $get('is_national'))
                            ->required(fn ($get) => !$get('is_national')),

                        Select::make('district_id')
                            ->relationship('district', 'name', fn ($get) => District::where('division_id', $get('division_id')))
                            ->reactive()
                            ->afterStateUpdated(fn (callable $set) => $set('upazila_id', null))
                            ->hidden(fn ($get) => $get('is_national'))
                            ->required(fn ($get) => !$get('is_national') && $get('division_id')),

                        Select::make('upazila_id')
                            ->relationship('upazila', 'name', fn ($get) => Upazila::where('district_id', $get('district_id')))
                            ->hidden(fn ($get) => $get('is_national')),
                    ])->columns(3),
            ]);
    }
}
