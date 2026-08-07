<?php

namespace App\Filament\Resources\Merchants\Pages;

use App\Filament\Resources\MerchantResource;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListMerchants extends ListRecords
{
    protected static string $resource = MerchantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            //
        ];
    }

    public function getTabs(): array
    {
        $user = auth()->user();
        $baseQuery = \App\Models\Merchant::query();
        if ($user && $user->user_type === 'moderator' && $user->district_id) {
            $baseQuery->where('district_id', $user->district_id);
        }

        return [
            'all' => Tab::make('All'),

            'pending' => Tab::make('Pending Review')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('verification_status', 'pending'))
                ->badge((clone $baseQuery)->where('verification_status', 'pending')->count())
                ->badgeColor('warning'),

            'verified' => Tab::make('Verified')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('verification_status', 'verified'))
                ->badge((clone $baseQuery)->where('verification_status', 'verified')->count())
                ->badgeColor('success'),

            'rejected' => Tab::make('Rejected')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('verification_status', 'rejected'))
                ->badge((clone $baseQuery)->where('verification_status', 'rejected')->count())
                ->badgeColor('danger'),
        ];
    }
}
