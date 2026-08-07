<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Resources\Events\Schemas\EventForm;
use App\Filament\Resources\Events\Tables\EventsTable;
use App\Models\Event;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'COMMUNITY CORNER';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar';
    protected static ?int $navigationSort = 5;

                    protected static ?string $model = Event::class;

            
    public static function getNavigationBadge(): ?string
    {
        $query = Event::where('status', 'pending');
        $user = auth()->user();
        if ($user && $user->user_type === 'moderator' && $user->district_id) {
            $query->where('district_id', $user->district_id);
        }
        $count = $query->count();
        return $count > 0 ? 'NEW ' . $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $query = Event::where('status', 'pending');
        $user = auth()->user();
        if ($user && $user->user_type === 'moderator' && $user->district_id) {
            $query->where('district_id', $user->district_id);
        }
        $count = $query->count();
        return $count > 0 ? $count . ' Event(s) pending approval' : null;
    }

    public static function form(Schema $schema): Schema
    {
        return EventForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventsTable::configure($table);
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
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}
