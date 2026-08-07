<?php

namespace App\Filament\Resources;

use App\Models\ServiceEntry;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Schemas\Components\Section;

use App\Traits\ModeratesDistrict;

class ServiceEntryResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'SERVICE DIRECTORY';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-identification';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $count = ServiceEntry::where('status', 'pending')->count();
        return $count > 0 ? 'NEW ' . $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $count = ServiceEntry::where('status', 'pending')->count();
        return $count > 0 ? $count . ' Service Entry(s) awaiting review' : null;
    }

                    use ModeratesDistrict;
    
    

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Service Provider Details')
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required(),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Business/Service Name'),
                        Forms\Components\TextInput::make('contact_person')
                            ->required()
                            ->maxLength(255)
                            ->label('Provider Name'),
                        Forms\Components\TextInput::make('nid_number')
                            ->label('NID Number'),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->label('Email Address'),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->required(),
                        Forms\Components\TextInput::make('alt_phone')
                            ->tel(),
                        Forms\Components\TextInput::make('experience_years')
                            ->numeric()
                            ->label('Years of Experience'),
                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->directory('directory'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->default('pending')
                            ->required(),
                        Forms\Components\Toggle::make('is_verified')
                            ->default(false),
                    ])->columns(2),

                Section::make('Location & Features')
                    ->schema([
                        Forms\Components\Select::make('division_id')
                            ->relationship('division', 'name')
                            ->reactive()
                            ->afterStateUpdated(fn (callable $set) => $set('district_id', null)),
                        Forms\Components\Select::make('district_id')
                            ->relationship('district', 'name', fn ($get) => \App\Models\District::where('division_id', $get('division_id')))
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(fn (callable $set) => $set('upazila_id', null)),
                        Forms\Components\Select::make('upazila_id')
                            ->relationship('upazila', 'name', fn ($get) => \App\Models\Upazila::where('district_id', $get('district_id')))
                            ->required(),
                        Forms\Components\Textarea::make('address')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('description')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('has_emergency_service')
                            ->label('Emergency Services Available')
                            ->default(false),
                        Forms\Components\Toggle::make('is_24_7')
                            ->label('24/7 Services Available')
                            ->default(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->circular(),
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('category.name')->sortable(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('division.name')->label('Division'),
                Tables\Columns\TextColumn::make('district.name')->label('District'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ]),
                Tables\Columns\IconColumn::make('is_verified')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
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
            'index' => ServiceEntryResource\Pages\ListServiceEntries::route('/'),
            'create' => ServiceEntryResource\Pages\CreateServiceEntry::route('/create'),
            'edit' => ServiceEntryResource\Pages\EditServiceEntry::route('/{record}/edit'),
        ];
    }
}
