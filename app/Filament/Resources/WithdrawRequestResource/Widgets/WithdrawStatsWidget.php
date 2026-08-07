<?php

namespace App\Filament\Resources\WithdrawRequestResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\WithdrawRequest;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class WithdrawStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        
        if ($user->user_type === 'merchant' && $user->merchant) {
            $merchant = $user->merchant;
            
            return [
                Stat::make('Available Balance', '৳' . number_format($merchant->available_balance, 2))
                    ->description('Funds ready to withdraw')
                    ->descriptionIcon('heroicon-m-banknotes')
                    ->color('success')
                    ->chart([7, 3, 4, 5, 6, 3, 5, 3]),
                
                Stat::make('Total Earnings', '৳' . number_format($merchant->total_earned, 2))
                    ->description('Lifetime earnings from orders')
                    ->descriptionIcon('heroicon-m-chart-bar-square')
                    ->color('primary'),
                    
                Stat::make('Pending Withdrawals', '৳' . number_format($merchant->pending_withdrawals, 2))
                    ->description('Waiting for admin approval')
                    ->descriptionIcon('heroicon-m-clock')
                    ->color('warning'),
                    
                Stat::make('Total Withdrawn', '৳' . number_format($merchant->total_withdrawn, 2))
                    ->description('Lifetime successfully withdrawn')
                    ->descriptionIcon('heroicon-m-check-badge')
                    ->color('info'),
            ];
        }

        // For Admin
        $totalPending = WithdrawRequest::where('status', 'pending')->sum('amount');
        $totalApproved = WithdrawRequest::whereIn('status', ['approved', 'completed'])->sum('amount');
        $totalPayoutsCount = WithdrawRequest::whereIn('status', ['approved', 'completed'])->count();
        
        return [
            Stat::make('Total Pending Payouts', '৳' . number_format($totalPending, 2))
                ->description('Requires your attention')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('danger')
                ->chart([2, 5, 10, 5, 12, 4, 15]),
                
            Stat::make('Total Paid Out', '৳' . number_format($totalApproved, 2))
                ->description('To all merchants')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
                
            Stat::make('Total Successful Transactions', number_format($totalPayoutsCount))
                ->description('Completed withdrawals')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('info'),
        ];
    }
}
