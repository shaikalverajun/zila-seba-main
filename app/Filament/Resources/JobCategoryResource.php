<?php

namespace App\Filament\Resources;

use App\Models\JobCategory;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use BackedEnum;
use Illuminate\Support\Str;

class JobCategoryResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'JOB PORTAL';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-folder-open';
    protected static ?int $navigationSort = 2;

                    
    

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
            TextInput::make('bn_name')->label('Bangla Name'),
            TextInput::make('slug')->required()->unique(JobCategory::class, 'slug', ignoreRecord: true),
            TextInput::make('icon')->placeholder('heroicon-o-briefcase'),
            \Filament\Forms\Components\FileUpload::make('image')
                ->image()
                ->disk('public')
                ->directory('job-categories'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->sortable()->searchable(),
            TextColumn::make('bn_name')->label('Bangla Name'),
            TextColumn::make('slug'),
            TextColumn::make('jobs_count')->counts('jobs')->label('Total Jobs'),
        ])
        ->actions([
            \Filament\Actions\EditAction::make(),
            \Filament\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            \Filament\Actions\BulkActionGroup::make([
                \Filament\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\JobCategoryResource\Pages\ManageJobCategories::route('/'),
        ];
    }
}
