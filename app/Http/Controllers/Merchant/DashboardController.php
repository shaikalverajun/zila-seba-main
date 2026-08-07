<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\MerchantGuideline;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        
        // Products owned by this merchant
        $productIds = Product::where('user_id', $userId)->pluck('id');
        
        // Items in orders belonging to this merchant
        $merchantOrderItems = OrderItem::whereIn('product_id', $productIds)
            ->with('order')
            ->get();
            
        // Calculate Total Sales (only counting paid/completed orders or delivered/completed orders)
        $totalSales = $merchantOrderItems->filter(function($item) {
            return in_array($item->order->payment_status, ['paid', 'completed']) || in_array($item->order->status, ['delivered', 'completed']);
        })->sum(function($item) {
            return $item->price * $item->quantity;
        });
        
        // Unique orders
        $orderIds = $merchantOrderItems->pluck('order_id')->unique();
        $totalOrders = $orderIds->count();
        
        $pendingOrders = Order::whereIn('id', $orderIds)
            ->where('status', 'pending')
            ->count();
            
        $deliveredOrders = Order::whereIn('id', $orderIds)
            ->where('status', 'delivered')
            ->count();
            
        // Monthly Sales (current year)
        $driver = DB::connection()->getDriverName();
        $merchantSalesQuery = OrderItem::whereIn('product_id', $productIds)
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where(fn($q) =>
                $q->whereIn('orders.payment_status', ['paid', 'completed'])
                  ->orWhereIn('orders.status', ['delivered', 'completed'])
            )
            ->whereYear('orders.created_at', date('Y'));

        if ($driver === 'sqlite') {
            $monthlySalesData = $merchantSalesQuery->selectRaw('strftime("%m", orders.created_at) as month, sum(order_items.price * order_items.quantity) as total')
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();
        } else {
            $monthlySalesData = $merchantSalesQuery->selectRaw('MONTH(orders.created_at) as month, sum(order_items.price * order_items.quantity) as total')
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();
        }
            
        // Initialize 12 months with 0
        $monthlySales = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthStr = str_pad($i, 2, '0', STR_PAD_LEFT);
            
            $val = 0;
            if (isset($monthlySalesData[$monthStr])) {
                $val = $monthlySalesData[$monthStr];
            } elseif (isset($monthlySalesData[$i])) {
                $val = $monthlySalesData[$i];
            }
            $monthlySales[] = $val;
        }

        // Recent order items for this merchant
        $recentOrders = OrderItem::whereIn('product_id', $productIds)
            ->with(['order', 'product'])
            ->latest()
            ->take(5)
            ->get();

        $unreadOrderIds = Auth::user()->unreadNotifications()
            ->where('type', \App\Notifications\OrderPlacedNotification::class)
            ->get()
            ->pluck('data.order_id')
            ->toArray();

        return view('merchant.dashboard', compact(
            'totalSales', 
            'totalOrders', 
            'pendingOrders', 
            'deliveredOrders', 
            'monthlySales',
            'recentOrders',
            'unreadOrderIds'
        ));
    }

    public function pollNotifications()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'unread_count' => 0,
                'notifications' => []
            ]);
        }

        try {
            $unreadNotifications = $user->unreadNotifications()
                ->where('type', \App\Notifications\OrderPlacedNotification::class)
                ->get();
                
            $data = [];
            foreach ($unreadNotifications as $notification) {
                $raw = $notification->data;
                $notifData = is_array($raw) ? $raw : (json_decode($raw, true) ?? []);
                
                $orderId = $notifData['order_id'] ?? null;
                $order = $orderId ? Order::find($orderId) : null;

                $customerName = 'Guest Customer';
                if ($order) {
                    if ($order->user && !empty($order->user->name)) {
                        $customerName = $order->user->name;
                    } elseif (!empty($order->name)) {
                        $customerName = $order->name;
                    }
                }

                $data[] = [
                    'id' => $notification->id,
                    'order_id' => $orderId,
                    'title' => $notifData['title'] ?? 'New Order',
                    'message' => $notifData['message'] ?? 'You have received a new order.',
                    'amount' => $notifData['amount'] ?? ($order ? $order->total_amount : 0),
                    'customer_name' => $customerName,
                    'customer_phone' => $order ? ($order->phone ?? '') : '',
                    'created_at' => $notification->created_at ? $notification->created_at->diffForHumans() : 'Just now',
                ];
            }
            
            return response()->json([
                'unread_count' => count($data),
                'notifications' => $data
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'unread_count' => 0,
                'notifications' => [],
                'error' => $e->getMessage()
            ], 200);
        }
    }

    public function support()
    {
        return view('merchant.support');
    }

    public function supportData()
    {
        $settings = [
            'support_status'            => Setting::get('support_status', 'online'),
            'support_response_time'     => Setting::get('support_response_time', 'Replies in 5 mins'),
            'support_schedule'          => Setting::get('support_schedule', 'Sat - Thu: 9 AM - 6 PM'),
            'support_whatsapp_number'   => Setting::get('support_whatsapp_number', '8801700000000'),
            'support_whatsapp_btn_text' => Setting::get('support_whatsapp_btn_text', 'Start WhatsApp Chat'),
            'support_phone_number'      => Setting::get('support_phone_number', '8801700000000'),
            'support_phone_btn_text'    => Setting::get('support_phone_btn_text', 'Call Hotline Now'),
            'support_email_address'     => Setting::get('support_email_address', 'support@zilaseba.com'),
            'support_email_btn_text'    => Setting::get('support_email_btn_text', 'Send Support Email'),
            'support_facebook_url'      => Setting::get('support_facebook_url'),
            'support_messenger_url'     => Setting::get('support_messenger_url'),
            'support_instagram_url'     => Setting::get('support_instagram_url'),
            'support_youtube_url'       => Setting::get('support_youtube_url'),
            'support_telegram_url'      => Setting::get('support_telegram_url'),
        ];

        $guidelines = MerchantGuideline::active()->ordered()->get();

        return response()->json([
            'settings'   => $settings,
            'guidelines' => $guidelines,
        ]);
    }
}
