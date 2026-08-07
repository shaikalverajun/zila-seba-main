<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    protected string $view = 'filament.widgets.welcome';
    protected static ?int $sort = -2;
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $platformGrowth = \App\Models\User::where('created_at', '>=', now()->subDays(30))->count();
        $totalUsers = \App\Models\User::count();
        $growthPercentage = $totalUsers > 0 ? round(($platformGrowth / $totalUsers) * 100, 1) : 0;
        
        return [
            'growthPercentage' => $growthPercentage,
            'systemStatus' => 'All Systems Operational',
        ];
    }
}
