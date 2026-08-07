<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $productIds = Product::where('user_id', $userId)->pluck('id');
        
        $orderIds = OrderItem::whereIn('product_id', $productIds)->pluck('order_id')->unique();
        
        $unreadOrderIds = Auth::user()->unreadNotifications()
            ->where('type', \App\Notifications\OrderPlacedNotification::class)
            ->get()
            ->pluck('data.order_id')
            ->toArray();

        // Base queries for statistics (always merchant-scoped)
        $allMerchantOrders = Order::whereIn('id', $orderIds)->with(['items' => function($query) use ($productIds) {
            $query->whereIn('product_id', $productIds);
        }])->get();
        
        $stats = [
            'total' => $allMerchantOrders->count(),
            'pending' => $allMerchantOrders->where('status', 'pending')->count(),
            'confirmed' => $allMerchantOrders->where('status', 'confirmed')->count(),
            'delivered' => $allMerchantOrders->where('status', 'delivered')->count(),
            'revenue' => $allMerchantOrders->filter(function($order) {
                return $order->payment_status === 'paid' || $order->status === 'delivered';
            })->sum(function($order) {
                return $order->items->sum(function($item) {
                    return $item->price * $item->quantity;
                });
            })
        ];
        
        // Query builder for filters & search
        $query = Order::whereIn('id', $orderIds)
            ->with(['items' => function($query) use ($productIds) {
                $query->whereIn('product_id', $productIds)->with('product');
            }, 'user']);
            
        // 1. Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        // 2. Status
        if ($request->filled('status')) {
            if ($request->status === 'new') {
                $query->whereIn('id', $unreadOrderIds);
            } else {
                $query->where('status', $request->status);
            }
        }
        
        // 3. Payment Status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        
        // 4. Date Range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // 5. Sorting
        $sortBy = $request->get('sort_by', 'latest');
        
        // Always push unread/new orders to the top first, unless sorting by oldest
        if (!empty($unreadOrderIds) && $sortBy !== 'oldest') {
            $unreadIdsString = implode(',', array_map('intval', $unreadOrderIds));
            $query->orderByRaw("CASE WHEN id IN ({$unreadIdsString}) THEN 0 ELSE 1 END");
        }

        if ($sortBy === 'latest') {
            $query->latest();
        } elseif ($sortBy === 'oldest') {
            $query->oldest();
        } elseif ($sortBy === 'amount_high') {
            $query->orderBy('total_amount', 'desc');
        } elseif ($sortBy === 'amount_low') {
            $query->orderBy('total_amount', 'asc');
        } else {
            $query->latest();
        }
        
        $orders = $query->paginate(15)->withQueryString();
            
        return view('merchant.orders.index', compact('orders', 'unreadOrderIds', 'stats'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);
        
        // Ensure the order has items belonging to this merchant
        $userId = Auth::id();
        $productIds = Product::where('user_id', $userId)->pluck('id');
        $hasItems = OrderItem::where('order_id', $order->id)
            ->whereIn('product_id', $productIds)
            ->exists();
            
        if (!$hasItems) {
            abort(403);
        }

        $currentStatus = $order->status;
        $newStatus = $request->status;

        // Enforce strict order status flow rules
        if ($currentStatus === 'delivered' || $currentStatus === 'cancelled') {
            return back()->with('error', 'Cannot update status of a completed or cancelled order.');
        }

        if ($currentStatus === 'pending' && !in_array($newStatus, ['confirmed', 'cancelled'])) {
            return back()->with('error', 'Pending orders can only be transitioned to Confirmed or Cancelled.');
        }

        if ($currentStatus === 'confirmed' && !in_array($newStatus, ['shipped', 'cancelled'])) {
            return back()->with('error', 'Confirmed orders can only be transitioned to Shipped or Cancelled.');
        }

        if ($currentStatus === 'shipped' && $newStatus !== 'delivered') {
            return back()->with('error', 'Shipped orders can only be transitioned to Delivered.');
        }

        $order->update(['status' => $newStatus]);
        
        // Mark corresponding notification as read on confirm or cancel
        if (in_array($newStatus, ['confirmed', 'cancelled'])) {
            $notifications = Auth::user()->unreadNotifications()
                ->where('type', \App\Notifications\OrderPlacedNotification::class)
                ->get()
                ->filter(fn ($n) => ($n->data['order_id'] ?? null) == $order->id);

            foreach ($notifications as $notification) {
                $notification->markAsRead();
            }
        }
        
        return back()->with('success', 'Order status updated successfully to ' . ucfirst($newStatus) . '.');
    }

    public function destroy(Order $order)
    {
        // For security, a merchant should probably only cancel or hide the order, not delete it entirely if it involves other merchants.
        // For simplicity, we'll allow status change to cancelled if it only belongs to them.
        $userId = Auth::id();
        $productIds = Product::where('user_id', $userId)->pluck('id');
        $hasItems = OrderItem::where('order_id', $order->id)
            ->whereIn('product_id', $productIds)
            ->exists();
            
        if (!$hasItems) {
            abort(403);
        }

        $order->update(['status' => 'cancelled']);
        
        $notifications = Auth::user()->unreadNotifications()
            ->where('type', \App\Notifications\OrderPlacedNotification::class)
            ->get()
            ->filter(fn ($n) => ($n->data['order_id'] ?? null) == $order->id);

        foreach ($notifications as $notification) {
            $notification->markAsRead();
        }
        
        return back()->with('success', 'Order cancelled successfully.');
    }

    public function printInvoice(Order $order)
    {
        $userId = Auth::id();
        $productIds = Product::where('user_id', $userId)->pluck('id');
        $hasItems = OrderItem::where('order_id', $order->id)
            ->whereIn('product_id', $productIds)
            ->exists();
            
        if (!$hasItems && Auth::user()->user_type !== 'admin') {
            abort(403);
        }

        $order->load(['items.product', 'items.variant']);
        
        return view('checkout.success', compact('order'));
    }

    public function showDetails(Order $order)
    {
        $userId = Auth::id();
        $productIds = Product::where('user_id', $userId)->pluck('id');
        
        $hasItems = OrderItem::where('order_id', $order->id)
            ->whereIn('product_id', $productIds)
            ->exists();
            
        if (!$hasItems) {
            abort(403);
        }

        $order->load(['items' => function($query) use ($productIds) {
            $query->whereIn('product_id', $productIds)->with('product');
        }, 'user']);

        $itemsData = [];
        foreach ($order->items as $item) {
            $itemsData[] = [
                'name' => optional($item->product)->name ?? 'N/A',
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->price * $item->quantity,
            ];
        }

        return response()->json([
            'id' => $order->id,
            'formatted_id' => '#ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
            'customer_name' => optional($order->user)->name ?? 'Unknown',
            'customer_phone' => $order->phone,
            'shipping_address' => $order->shipping_address,
            'payment_method' => strtoupper($order->payment_method),
            'payment_status' => ucfirst($order->payment_status),
            'status' => ucfirst($order->status),
            'status_raw' => $order->status,
            'notes' => $order->notes,
            'created_at' => $order->created_at->format('d M, Y h:i A'),
            'total_amount' => $order->items->sum(fn($i) => $i->price * $i->quantity),
            'items' => $itemsData,
        ]);
    }

    public function markRead(Order $order)
    {
        $user = Auth::user();
        
        $notifications = $user->unreadNotifications()
            ->where('type', \App\Notifications\OrderPlacedNotification::class)
            ->get()
            ->filter(fn ($n) => ($n->data['order_id'] ?? null) == $order->id);

        foreach ($notifications as $notification) {
            $notification->markAsRead();
        }

        $unreadCount = $user->unreadNotifications()
            ->where('type', \App\Notifications\OrderPlacedNotification::class)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount
        ]);
    }
}
