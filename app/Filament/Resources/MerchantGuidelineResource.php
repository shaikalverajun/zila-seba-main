<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MerchantGuidelineResource\Pages;
use App\Models\MerchantGuideline;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class MerchantGuidelineResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'SYSTEM CONFIG';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-book-open';
    protected static ?int $navigationSort = 4;

    
    
    protected static ?string $navigationLabel = 'Merchant Guidelines';
    protected static ?string $modelLabel = 'Merchant Guideline';
    protected static ?string $pluralModelLabel = 'Merchant Guidelines';


    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                \Filament\Schemas\Components\Grid::make(1)
                    ->columnSpan(2)
                    ->schema([
                        Section::make('Guideline Content')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('icon')
                                    ->label('Icon Emoji / Word')
                                    ->placeholder('e.g. package, rocket, card, or heart')
                                    ->maxLength(255),
                                RichEditor::make('content')
                                    ->required()
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ]),

                \Filament\Schemas\Components\Grid::make(1)
                    ->columnSpan(1)
                    ->schema([
                        Section::make('Settings & Visibility')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                TextInput::make('sort_order')
                                    ->integer()
                                    ->default(0)
                                    ->required(),
                                Toggle::make('is_active')
                                    ->label('Active / Visible')
                                    ->default(true),
                            ])->columns(1),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('icon')
                    ->label('Icon')
                    ->alignCenter()
                    ->width('60px')
                    ->html()
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return '';
                        if (mb_strlen($state) <= 4 && preg_match('/[^\x00-\x7F]/', $state)) {
                            return "<span class='text-lg'>{$state}</span>";
                        }
                        $aliases = [
                            'package' => 'fa-solid fa-box',
                            'rocket' => 'fa-solid fa-rocket',
                            'card' => 'fa-regular fa-credit-card',
                            'credit-card' => 'fa-regular fa-credit-card',
                            'heart' => 'fa-regular fa-heart',
                        ];
                        $trimmed = trim($state);
                        if (isset($aliases[$trimmed])) {
                            $trimmed = $aliases[$trimmed];
                        }
                        $class = $trimmed;
                        if (!str_contains($class, ' ')) {
                            if (str_starts_with($class, 'fa-')) {
                                $class = "fa-solid {$class}";
                            } else {
                                $class = "fa-solid fa-{$class}";
                            }
                        }
                        return "<i class='{$class} text-emerald-500'></i>";
                    }),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Sort Order')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d M Y, h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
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
            'index' => Pages\ListMerchantGuidelines::route('/'),
            'create' => Pages\CreateMerchantGuideline::route('/create'),
            'edit' => Pages\EditMerchantGuideline::route('/{record}/edit'),
        ];
    }
}
