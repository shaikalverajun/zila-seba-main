<?php

namespace App\Filament\Resources\UpcomingServices;

use App\Filament\Resources\UpcomingServices\Pages\CreateUpcomingService;
use App\Filament\Resources\UpcomingServices\Pages\EditUpcomingService;
use App\Filament\Resources\UpcomingServices\Pages\ListUpcomingServices;
use App\Filament\Resources\UpcomingServices\Schemas\UpcomingServiceForm;
use App\Filament\Resources\UpcomingServices\Tables\UpcomingServicesTable;
use App\Models\UpcomingService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UpcomingServiceResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'SYSTEM CONFIG';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';
    protected static ?int $navigationSort = 5;

                    protected static ?string $model = UpcomingService::class;

            
    public static function form(Schema $schema): Schema
    {
        return UpcomingServiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UpcomingServicesTable::configure($table);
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
            'index' => ListUpcomingServices::route('/'),
            'create' => CreateUpcomingService::route('/create'),
            'edit' => EditUpcomingService::route('/{record}/edit'),
        ];
    }
}
