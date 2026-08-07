<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class SmartInsightsWidget extends Widget
{
    protected string $view = 'filament.widgets.smart-insights';
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'healthScore' => 96,
            'insights' => [
                [
                    'type' => 'success',
                    'message' => 'Platform user growth is up 12% this week.',
                    'icon' => 'heroicon-o-arrow-trending-up',
                    'color' => 'text-emerald-500',
                    'bg' => 'bg-emerald-50',
                ],
                [
                    'type' => 'warning',
                    'message' => 'There are 3 pending merchant approvals requiring attention.',
                    'icon' => 'heroicon-o-exclamation-triangle',
                    'color' => 'text-amber-500',
                    'bg' => 'bg-amber-50',
                ],
                [
                    'type' => 'info',
                    'message' => 'Dhaka district has the highest service activity today.',
                    'icon' => 'heroicon-o-light-bulb',
                    'color' => 'text-blue-500',
                    'bg' => 'bg-blue-50',
                ],
            ]
        ];
    }
}
