<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                // ===== LEFT COLUMN: Main Content =====
                Grid::make(1)->columnSpan(1)->schema([

                    Section::make('Event Basic Details')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            TextInput::make('title')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null)
                                ->columnSpan(1),
                            TextInput::make('slug')
                                ->required()
                                ->unique(\App\Models\Event::class, 'slug', ignoreRecord: true)
                                ->columnSpan(1),
                            Select::make('category_id')
                                ->relationship('category', 'name')
                                ->required()
                                ->columnSpanFull(),
                            Textarea::make('description')
                                ->required()
                                ->rows(5)
                                ->columnSpanFull(),
                        ])->columns(2),

                    Section::make('Event Schedule')
                        ->icon('heroicon-o-calendar')
                        ->schema([
                            DatePicker::make('event_date')
                                ->label('Event Date')
                                ->required(),
                            TimePicker::make('event_time')
                                ->label('Event Time')
                                ->required(),
                            \Filament\Forms\Components\Repeater::make('schedule')
                                ->label('Event Schedule Items')
                                ->schema([
                                    TextInput::make('time')
                                        ->label('Time Range')
                                        ->placeholder('e.g. 10:00 AM - 11:30 AM')
                                        ->required(),
                                    TextInput::make('title')
                                        ->label('Session Title')
                                        ->placeholder('e.g. Opening Ceremony')
                                        ->required(),
                                ])
                                ->columns(2)
                                ->columnSpanFull()
                                ->defaultItems(0)
                                ->addActionLabel('Add Schedule Item'),
                        ])->columns(2),

                    Section::make('Venue & Location')
                        ->icon('heroicon-o-map-pin')
                        ->schema([
                            Select::make('division_id')
                                ->relationship('division', 'name')
                                ->preload()
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(fn ($set) => $set('district_id', null)),
                            Select::make('district_id')
                                ->relationship('district', 'name', fn (\Illuminate\Database\Eloquent\Builder $query, $get) => $query->where('division_id', $get('division_id')))
                                ->preload()
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(fn ($set) => $set('upazila_id', null)),
                            Select::make('upazila_id')
                                ->relationship('upazila', 'name', fn (\Illuminate\Database\Eloquent\Builder $query, $get) => $query->where('district_id', $get('district_id')))
                                ->preload()
                                ->searchable()
                                ->columnSpanFull(),
                            TextInput::make('location_address')
                                ->required()
                                ->columnSpanFull(),
                            Textarea::make('map_embed_code')
                                ->label('Google Map URL or Embed Code')
                                ->helperText('Paste a Google Maps Share URL (e.g., https://maps.app.goo.gl/...) or the HTML iframe embed code.')
                                ->columnSpanFull(),
                        ])->columns(2),

                    Section::make('Organizer & Ticket Registration')
                        ->icon('heroicon-o-phone')
                        ->schema([
                            TextInput::make('organizer_name')
                                ->required(),
                            TextInput::make('organizer_phone')
                                ->tel(),
                            TextInput::make('organizer_email')
                                ->email(),
                            TextInput::make('ticket_registration_link')
                                ->url(),
                        ])->columns(2),

                    Section::make('Media & Gallery')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            FileUpload::make('banner_image')
                                ->label('Event Banner Image')
                                ->image()
                                ->disk('public')
                                ->directory('events/banners')
                                ->imageEditor()
                                ->required()
                                ->columnSpan(1),
                            FileUpload::make('gallery')
                                ->label('Event Gallery')
                                ->multiple()
                                ->maxFiles(3)
                                ->image()
                                ->disk('public')
                                ->directory('events/gallery')
                                ->columnSpan(1),
                        ])->columns(2),

                ]),

                // ===== RIGHT COLUMN: Sidebar =====
                Grid::make(1)->columnSpan(1)->schema([

                    Section::make('Status & Settings')
                        ->icon('heroicon-o-check-badge')
                        ->schema([
                            Select::make('status')
                                ->options([
                                    'pending'  => 'Pending',
                                    'approved' => 'Approved',
                                    'rejected' => 'Rejected',
                                ])
                                ->required()
                                ->default('pending'),
                            Select::make('user_id')
                                ->label('Event Host (User)')
                                ->relationship('user', 'name')
                                ->required()
                                ->searchable()
                                ->preload(),
                            TextInput::make('event_id_code')
                                ->label('Event ID Code')
                                ->disabled()
                                ->dehydrated(false)
                                ->visibleOn('edit'),
                        ])->columns(1),

                    Section::make('QR Code')
                        ->icon('heroicon-o-qr-code')
                        ->visibleOn('edit')
                        ->schema([
                            Placeholder::make('qr_code_preview')
                                ->label('QR Code Preview')
                                ->content(fn ($record) => $record && $record->qr_code_path
                                    ? new \Illuminate\Support\HtmlString("<div class='flex flex-col items-center justify-center p-4 bg-white border border-slate-200 rounded-xl shadow-sm'><img src='data:image/svg+xml;base64,{$record->qr_code_path}' class='w-36 h-36' /><span class='text-[10px] text-gray-400 font-bold mt-2 uppercase tracking-wider'>Entry Code: {$record->event_id_code}</span></div>")
                                    : new \Illuminate\Support\HtmlString('<p class="text-sm text-gray-400 italic">QR code will appear after the event is saved.</p>')),
                        ]),

                ]),

            ]);
    }
}
