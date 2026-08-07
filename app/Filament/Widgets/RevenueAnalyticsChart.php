<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;

class RevenueAnalyticsChart extends ChartWidget
{
    protected ?string $heading = 'Revenue Analytics (Last 30 Days)';
    protected ?string $description = 'Daily platform earnings overview';
    protected static ?int $sort = 1;

    protected function getData(): array
    {
        $data = Order::selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->where(fn($query) => 
                $query->whereIn('payment_status', ['paid', 'completed'])
                      ->orWhereIn('status', ['delivered', 'completed'])
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->pluck('total', 'date')
            ->toArray();
            
        $dates = [];
        $totals = [];
        for ($i = 30; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dates[] = $date;
            $totals[] = $data[$date] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Revenue (BDT)',
                    'data' => $totals,
                    'fill' => true,
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'borderColor' => 'rgb(16, 185, 129)',
                    'tension' => 0.4,
                    'borderWidth' => 3,
                    'pointBackgroundColor' => 'rgba(255, 255, 255, 1)',
                    'pointBorderColor' => 'rgb(16, 185, 129)',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                ],
            ],
            'labels' => $dates,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(200, 200, 200, 0.1)',
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
