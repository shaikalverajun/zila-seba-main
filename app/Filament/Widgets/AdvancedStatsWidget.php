<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\User;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\ServiceEntry;
use App\Models\JobPost;
use App\Models\Donor;
use App\Models\Event;
use App\Models\District;

class AdvancedStatsWidget extends Widget
{
    protected string $view = 'filament.widgets.advanced-stats';
    protected static ?int $sort = -1;
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $totalRevenue = Order::where(fn($query) => 
            $query->whereIn('payment_status', ['paid', 'completed'])
                  ->orWhereIn('status', ['delivered', 'completed'])
        )->sum('total_amount');
        
        return [
            'stats' => [
                [
                    'label' => 'Total Users',
                    'value' => User::count(),
                    'icon' => 'heroicon-o-users',
                    'color' => 'from-blue-500 to-indigo-600',
                    'text_color' => 'text-blue-600',
                    'bg_color' => 'bg-blue-50',
                    'trend' => '+12.5%',
                    'trend_up' => true,
                ],
                [
                    'label' => 'Total Merchants',
                    'value' => Merchant::count(),
                    'icon' => 'heroicon-o-building-storefront',
                    'color' => 'from-emerald-400 to-teal-500',
                    'text_color' => 'text-teal-600',
                    'bg_color' => 'bg-teal-50',
                    'trend' => '+5.2%',
                    'trend_up' => true,
                ],
                [
                    'label' => 'Total Services',
                    'value' => ServiceEntry::count(),
                    'icon' => 'heroicon-o-briefcase',
                    'color' => 'from-purple-500 to-fuchsia-600',
                    'text_color' => 'text-fuchsia-600',
                    'bg_color' => 'bg-fuchsia-50',
                    'trend' => '+8.1%',
                    'trend_up' => true,
                ],
                [
                    'label' => 'Total Orders',
                    'value' => Order::count(),
                    'icon' => 'heroicon-o-shopping-bag',
                    'color' => 'from-amber-400 to-orange-500',
                    'text_color' => 'text-orange-600',
                    'bg_color' => 'bg-orange-50',
                    'trend' => '+24.5%',
                    'trend_up' => true,
                ],
                [
                    'label' => 'Total Revenue',
                    'value' => '৳ ' . number_format($totalRevenue, 2),
                    'icon' => 'heroicon-o-currency-dollar',
                    'color' => 'from-rose-400 to-red-500',
                    'text_color' => 'text-rose-600',
                    'bg_color' => 'bg-rose-50',
                    'trend' => '+18.2%',
                    'trend_up' => true,
                ],
                [
                    'label' => 'Job Posts',
                    'value' => JobPost::count(),
                    'icon' => 'heroicon-o-academic-cap',
                    'color' => 'from-cyan-400 to-sky-500',
                    'text_color' => 'text-cyan-600',
                    'bg_color' => 'bg-cyan-50',
                    'trend' => '+10.4%',
                    'trend_up' => true,
                ],
                [
                    'label' => 'Blood Donors',
                    'value' => Donor::count(),
                    'icon' => 'heroicon-o-heart',
                    'color' => 'from-red-500 to-rose-600',
                    'text_color' => 'text-red-600',
                    'bg_color' => 'bg-red-50',
                    'trend' => '+15.3%',
                    'trend_up' => true,
                ],
                [
                    'label' => 'Events',
                    'value' => Event::count(),
                    'icon' => 'heroicon-o-calendar-days',
                    'color' => 'from-violet-400 to-purple-500',
                    'text_color' => 'text-violet-600',
                    'bg_color' => 'bg-violet-50',
                    'trend' => '+3.2%',
                    'trend_up' => true,
                ],
                [
                    'label' => 'Pending Approvals',
                    'value' => Merchant::where('verification_status', 'pending')->count() + ServiceEntry::where('status', 'pending')->count(),
                    'icon' => 'heroicon-o-clock',
                    'color' => 'from-gray-500 to-slate-600',
                    'text_color' => 'text-slate-600',
                    'bg_color' => 'bg-slate-50',
                    'trend' => '-2.4%',
                    'trend_up' => false,
                ],
                [
                    'label' => 'Active Districts',
                    'value' => District::count(),
                    'icon' => 'heroicon-o-map-pin',
                    'color' => 'from-lime-400 to-green-500',
                    'text_color' => 'text-lime-600',
                    'bg_color' => 'bg-lime-50',
                    'trend' => '+0.0%',
                    'trend_up' => true,
                ],
            ]
        ];
    }
}
