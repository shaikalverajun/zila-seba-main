<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\WithdrawRequest;
use App\Models\Donor;
use App\Models\MarketplacePost;
use App\Models\JobPost;
use Illuminate\Support\Facades\DB;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Dashboard';
    protected string $view = 'filament.pages.dashboard';

    public array $stats = [];
    public array $recentPosts = [];
    public array $recentWithdrawals = [];
    public array $salesTrend = [];
    public array $withdrawTrend = [];

    public function mount(): void
    {
        // 1. Core KPIs
        $totalSales = (float) OrderItem::whereHas('order', fn($q) =>
            $q->whereIn('payment_status', ['paid', 'completed'])
              ->orWhereIn('status', ['delivered', 'completed'])
        )->selectRaw('SUM(price * quantity) as total')->value('total') ?? 0.0;

        $payoutsSent = (float) WithdrawRequest::whereIn('status', ['approved', 'completed'])->sum('amount');
        $payoutsPending = (float) WithdrawRequest::where('status', 'pending')->sum('amount');
        
        $activeEscrow = max(0.0, $totalSales - $payoutsSent);

        // 2. Operational counts
        $totalProducts = Product::count();
        $pendingAds = MarketplacePost::where('status', 'pending')->count();
        $activeDonors = Donor::where('status', 'available')->count();
        $totalMerchants = User::where('user_type', 'merchant')->count();
        $activeJobs = JobPost::where('status', 'active')->count();

        $this->stats = [
            'total_sales'      => $totalSales,
            'payouts_sent'     => $payoutsSent,
            'payouts_pending'  => $payoutsPending,
            'active_escrow'    => $activeEscrow,
            'total_products'   => $totalProducts,
            'pending_ads'      => $pendingAds,
            'active_donors'    => $activeDonors,
            'total_merchants'  => $totalMerchants,
            'active_jobs'      => $activeJobs,
        ];

        // 3. Recent activity lists
        $this->recentPosts = MarketplacePost::with('user')->latest()->take(5)->get()->toArray();
        
        $this->recentWithdrawals = WithdrawRequest::with('merchant.user')->latest()->take(5)->get()->map(function($req) {
            return [
                'id'              => $req->id,
                'merchant_name'   => $req->merchant?->user?->name ?? 'Unknown',
                'amount'          => $req->amount,
                'payment_method'  => $req->payment_method,
                'payment_details' => $req->payment_details,
                'status'          => $req->status,
                'created_at'      => $req->created_at->format('d M Y, h:i A'),
            ];
        })->toArray();

        $driver = DB::connection()->getDriverName();
        $salesQuery = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereYear('orders.created_at', date('Y'))
            ->where(fn($query) => 
                $query->whereIn('orders.payment_status', ['paid', 'completed'])
                      ->orWhereIn('orders.status', ['delivered', 'completed'])
            );

        $withdrawQuery = WithdrawRequest::whereIn('status', ['approved', 'completed'])
            ->whereYear('created_at', date('Y'));

        if ($driver === 'sqlite') {
            $monthlySalesData = $salesQuery->selectRaw('strftime("%m", orders.created_at) as month, sum(order_items.price * order_items.quantity) as total')
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();
            $monthlyWithdrawData = $withdrawQuery->selectRaw('strftime("%m", created_at) as month, sum(amount) as total')
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();
        } else {
            $monthlySalesData = $salesQuery->selectRaw('MONTH(orders.created_at) as month, sum(order_items.price * order_items.quantity) as total')
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();
            $monthlyWithdrawData = $withdrawQuery->selectRaw('MONTH(created_at) as month, sum(amount) as total')
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();
        }

        $this->salesTrend = [];
        $this->withdrawTrend = [];
        for ($i = 1; $i <= 12; $i++) {
            $m = str_pad($i, 2, '0', STR_PAD_LEFT);
            
            $salesVal = 0.0;
            if (isset($monthlySalesData[$m])) {
                $salesVal = (float)$monthlySalesData[$m];
            } elseif (isset($monthlySalesData[$i])) {
                $salesVal = (float)$monthlySalesData[$i];
            }
            
            $withdrawVal = 0.0;
            if (isset($monthlyWithdrawData[$m])) {
                $withdrawVal = (float)$monthlyWithdrawData[$m];
            } elseif (isset($monthlyWithdrawData[$i])) {
                $withdrawVal = (float)$monthlyWithdrawData[$i];
            }
            
            $this->salesTrend[] = $salesVal;
            $this->withdrawTrend[] = $withdrawVal;
        }
    }
}
