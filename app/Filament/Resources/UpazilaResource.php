<?php

namespace App\Filament\Resources;

use App\Traits\ModeratesDistrict;

use App\Filament\Resources\Upazilas\Pages\CreateUpazila;
use App\Filament\Resources\Upazilas\Pages\EditUpazila;
use App\Filament\Resources\Upazilas\Pages\ListUpazilas;
use App\Filament\Resources\Upazilas\Schemas\UpazilaForm;
use App\Filament\Resources\Upazilas\Tables\UpazilasTable;
use App\Models\Upazila;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UpazilaResource extends Resource
{
    use ModeratesDistrict;

    protected static ?string $model = Upazila::class;

    protected static string|\UnitEnum|null $navigationGroup = 'LOCATION DATABASE';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-flag';
    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'উপজেলা';
    protected static ?string $modelLabel = 'উপজেলা';
    protected static ?string $pluralModelLabel = 'উপজেলাসমূহ';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return UpazilaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UpazilasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUpazilas::route('/'),
            'create' => CreateUpazila::route('/create'),
            'edit' => EditUpazila::route('/{record}/edit'),
        ];
    }
}
