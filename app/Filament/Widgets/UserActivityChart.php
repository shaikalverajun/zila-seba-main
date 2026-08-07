<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\User;

class UserActivityChart extends ChartWidget
{
    protected ?string $heading = 'User Roles Distribution';
    protected ?string $description = 'Overview of registered users by role (Click segments to manage)';
    protected static ?int $sort = 1;

    protected function getData(): array
    {
        $adminCount = User::where('user_type', 'admin')->count();
        $merchantCount = User::where('user_type', 'merchant')->count();
        $userCount = User::where('user_type', 'user')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Users',
                    'data' => [$adminCount, $merchantCount, $userCount],
                    'backgroundColor' => [
                        '#f43f5e', // Rose
                        '#10b981', // Emerald
                        '#3b82f6', // Blue
                        '#8b5cf6', // Violet
                    ],
                    'borderColor' => 'transparent',
                    'borderWidth' => 4,
                    'hoverOffset' => 10,
                ],
            ],
            'labels' => ['Admins', 'Merchants', 'Regular Users'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '65%',
            'plugins' => [
                'legend' => [
                    'position' => 'right',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 20,
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
