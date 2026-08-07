<?php

namespace App\Filament\Resources;

use App\Models\Product;
use App\Models\District;
use App\Models\Upazila;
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

class ProductResource extends Resource
{
    protected static ?string $model = \App\Models\Product::class;
    protected static string|\UnitEnum|null $navigationGroup = 'MARKETPLACE & COMMERCE';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Group::make()->schema([
                    \Filament\Schemas\Components\Section::make('General Information')
                        ->description('Basic details about your product.')
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                            Forms\Components\TextInput::make('slug')
                                ->required()
                                ->unique(Product::class, 'slug', ignoreRecord: true),
                            Forms\Components\Select::make('category_id')
                                ->relationship('category', 'name')
                                ->required()
                                ->searchable()
                                ->preload(),
                            Forms\Components\RichEditor::make('description')
                                ->columnSpanFull(),
                        ])->columns(2),

                    \Filament\Schemas\Components\Section::make('Pricing & Unit Details')
                        ->schema([
                            Forms\Components\TextInput::make('base_price')
                                ->numeric()
                                ->required()
                                ->prefix('৳'),
                            Forms\Components\TextInput::make('discount_price')
                                ->numeric()
                                ->prefix('৳')
                                ->lte('base_price')
                                ->validationMessages([
                                    'lte' => 'Discount price must be less than or equal to the base price.',
                                ]),
                            Forms\Components\TextInput::make('unit_value')
                                ->numeric()
                                ->label('Unit Value')
                                ->placeholder('e.g., 2.5, 1, 500')
                                ->step(0.01),
                            Forms\Components\Select::make('unit_type')
                                ->options([
                                    'KG' => 'KG',
                                    'Gm' => 'Gm',
                                    'Packet' => 'Packet',
                                ])
                                ->label('Unit Type')
                                ->placeholder('Select unit type'),
                        ])->columns(2),

                    \Filament\Schemas\Components\Section::make('Location Setup')
                        ->description('Where is this product available from?')
                        ->schema([
                            Forms\Components\Select::make('division_id')
                                ->relationship('division', 'name')
                                ->live()
                                ->afterStateUpdated(function (callable $set) {
                                    $set('district_id', null);
                                    $set('upazila_id', null);
                                })
                                ->required()
                                ->searchable()
                                ->preload(),
                            Forms\Components\Select::make('district_id')
                                ->options(fn (callable $get) => District::where('division_id', $get('division_id'))->pluck('name', 'id'))
                                ->live()
                                ->afterStateUpdated(fn (callable $set) => $set('upazila_id', null))
                                ->required()
                                ->searchable()
                                ->preload(),
                            Forms\Components\Select::make('upazila_id')
                                ->options(fn (callable $get) => Upazila::where('district_id', $get('district_id'))->pluck('name', 'id'))
                                ->required()
                                ->searchable()
                                ->preload(),
                        ])->columns(3),

                    \Filament\Schemas\Components\Section::make('Delivery Options')
                        ->schema([
                            Forms\Components\Toggle::make('free_delivery')
                                ->label('Free Delivery')
                                ->live()
                                ->afterStateUpdated(fn ($state, callable $set) => $state ? $set('delivery_fee', null) : null)
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('delivery_fee')
                                ->label('Delivery Fee')
                                ->numeric()
                                ->nullable()
                                ->prefix('৳')
                                ->placeholder('Leave empty if free')
                                ->hidden(fn (callable $get) => $get('free_delivery')),
                            Forms\Components\TextInput::make('delivery_time')
                                ->placeholder('e.g. 2-3 Days')
                                ->maxLength(255),
                        ])->columns(2),
                        
                ])->columnSpan(['lg' => 2]),

                \Filament\Schemas\Components\Group::make()->schema([
                    \Filament\Schemas\Components\Section::make('Media')
                        ->schema([
                            Forms\Components\FileUpload::make('featured_image')
                                ->image()
                                ->disk('public')
                                ->directory('shop/featured')
                                ->required()
                                ->imageEditor(),
                                
                            Forms\Components\Repeater::make('images')
                                ->relationship('images')
                                ->schema([
                                    Forms\Components\FileUpload::make('image_path')
                                        ->label('Image')
                                        ->hiddenLabel()
                                        ->image()
                                        ->disk('public')
                                        ->directory('shop/gallery')
                                        ->required()
                                        ->imageEditor()
                                ])
                                ->maxItems(3)
                                ->addActionLabel('Add Gallery Image')
                                ->reorderable(true)
                                ->orderColumn('order')
                                ->grid(1)
                                ->helperText('Max 3 gallery images allowed.')
                        ]),

                    \Filament\Schemas\Components\Section::make('Status & Visibility')
                        ->schema([
                            Forms\Components\Toggle::make('is_active')
                                ->label('Active (Visible in shop)')
                                ->default(true),
                            Forms\Components\Toggle::make('in_stock')
                                ->label('In Stock')
                                ->default(true),
                            Forms\Components\Toggle::make('is_featured')
                                ->label('Featured Product'),
                            Forms\Components\Select::make('user_id')
                                ->relationship('owner', 'name', fn ($query) => $query->where('user_type', 'merchant'))
                                ->label('Merchant Owner')
                                ->placeholder('Select Merchant (Keep empty for system)')
                                ->hidden(fn () => auth()->user() && auth()->user()->user_type === 'merchant')
                                ->dehydrated(fn () => auth()->user() && auth()->user()->user_type !== 'merchant'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('featured_image')
                    ->label('Image')
                    ->circular()
                    ->defaultImageUrl('https://ui-avatars.com/api/?name=Product&color=FFFFFF&background=10B981'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => Str::limit(strip_tags($record->description), 40)),
                Tables\Columns\TextColumn::make('category.name')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('owner.shop_name')
                    ->label('Merchant')
                    ->searchable()
                    ->icon('heroicon-m-building-storefront')
                    ->default('System Store'),
                Tables\Columns\TextColumn::make('base_price')
                    ->money('BDT')
                    ->sortable()
                    ->weight('extrabold')
                    ->color('success'),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                EditAction::make()->button()->color('primary'),
                DeleteAction::make()->button()->color('danger'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No products listed')
            ->emptyStateDescription('Start by adding products to your Zila Hat inventory.')
            ->emptyStateIcon('heroicon-o-shopping-bag');
    }

    public static function getPages(): array
    {
        return [
            'index' => ProductResource\Pages\ListProducts::route('/'),
            'create' => ProductResource\Pages\CreateProduct::route('/create'),
            'edit' => ProductResource\Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        
        $user = auth()->user();
        if ($user && $user->hasRole('super_admin')) {
            return $query;
        }

        $panelId = \Filament\Facades\Filament::getCurrentPanel()?->getId();
        if ($panelId === 'merchant') {
            return $query->where('user_id', auth()->id());
        }
        
        return $query;
    }
}
