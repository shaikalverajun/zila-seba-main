<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\WithdrawRequest;
use Illuminate\Support\Facades\Auth;

class MerchantDashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Merchant Dashboard';
    protected static ?string $navigationLabel = 'Dashboard';
    protected string $view = 'filament.pages.merchant-dashboard';

    public function getHeading(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return '';
    }

    public array $stats = [];
    public array $recentOrders = [];
    public array $recentWithdrawals = [];
    public array $notifications = [];

    public static function canAccess(): bool
    {
        $user = Auth::user();
        return $user && ($user->user_type === 'merchant' || $user->hasAnyRole(['merchant', 'martchen']));
    }

    public function mount(): void
    {
        $user = Auth::user();
        $merchant = $user?->merchant;

        // Fetch active admin notifications
        $this->notifications = \App\Models\MerchantNotification::where('is_active', true)
            ->latest()
            ->get()
            ->map(fn($n) => [
                'id'         => $n->id,
                'title'      => $n->title,
                'content'    => $n->content,
                'type'       => $n->type,
                'created_at' => $n->created_at->diffForHumans(),
            ])
            ->toArray();

        $productIds = Product::where('user_id', $user->id)->pluck('id');

        // 1. Calculate merchant-scoped statistics
        $totalEarned = (float) OrderItem::whereIn('product_id', $productIds)
            ->whereHas('order', fn($q) =>
                $q->whereIn('payment_status', ['paid', 'completed'])
                  ->orWhereIn('status', ['delivered', 'completed'])
            )
            ->selectRaw('SUM(price * quantity) as total')
            ->value('total') ?? 0.0;

        $payoutsSent = $merchant ? (float) $merchant->withdrawRequests()->whereIn('status', ['approved', 'completed'])->sum('amount') : 0.0;
        $payoutsPending = $merchant ? (float) $merchant->withdrawRequests()->where('status', 'pending')->sum('amount') : 0.0;
        $availableBalance = max(0.0, $totalEarned - $payoutsSent - $payoutsPending);

        $totalProducts = Product::where('user_id', $user->id)->count();
        $totalOrders = Order::whereHas('items.product', fn($q) => $q->where('user_id', $user->id))->count();

        $this->stats = [
            'total_sales'      => $totalEarned,
            'payouts_sent'     => $payoutsSent,
            'payouts_pending'  => $payoutsPending,
            'active_escrow'    => $availableBalance, // available to request
            'total_products'   => $totalProducts,
            'total_orders'     => $totalOrders,
            'shop_name'        => $merchant?->shop_name ?? $user->shop_name ?? 'Your Store',
        ];

        // 2. Recent orders containing this merchant's products
        $this->recentOrders = Order::with(['user', 'items.product'])
            ->whereHas('items.product', fn($q) => $q->where('user_id', $user->id))
            ->latest()
            ->take(5)
            ->get()
            ->map(function($order) use ($user) {
                // Calculate order total specific to this merchant's products
                $merchantTotal = (float) $order->items()
                    ->whereHas('product', fn($q) => $q->where('user_id', $user->id))
                    ->selectRaw('SUM(price * quantity) as total')
                    ->value('total') ?? 0.0;

                return [
                    'id'            => $order->id,
                    'customer_name' => $order->user?->name ?? 'Guest Customer',
                    'amount'        => $merchantTotal,
                    'status'        => $order->status,
                    'created_at'    => $order->created_at->format('d M Y, h:i A'),
                ];
            })->toArray();

        // 3. Recent withdrawals submitted by this merchant
        $this->recentWithdrawals = $merchant ? $merchant->withdrawRequests()
            ->latest()
            ->take(5)
            ->get()
            ->map(function($req) {
                return [
                    'id'              => $req->id,
                    'amount'          => $req->amount,
                    'payment_method'  => $req->payment_method,
                    'payment_details' => $req->payment_details,
                    'status'          => $req->status,
                    'created_at'      => $req->created_at->format('d M Y, h:i A'),
                ];
            })->toArray() : [];
    }
}
