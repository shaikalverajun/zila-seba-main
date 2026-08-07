<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $productIds = Product::where('user_id', $userId)->pluck('id');
        
        $orderIds = OrderItem::whereIn('product_id', $productIds)->pluck('order_id')->unique();
        
        $customerIds = Order::whereIn('id', $orderIds)->pluck('user_id')->unique();
        
        // Include stats for each customer (how many orders they made from this merchant)
        $customers = User::whereIn('id', $customerIds)->paginate(15);
        
        // Attach basic stats manually for simplicity
        foreach ($customers as $customer) {
            $customerOrders = Order::whereIn('id', $orderIds)->where('user_id', $customer->id)->get();
            $customer->total_orders = $customerOrders->count();
            
            $customerTotalSpent = 0;
            foreach ($customerOrders as $order) {
                $items = OrderItem::where('order_id', $order->id)->whereIn('product_id', $productIds)->get();
                foreach($items as $item) {
                    $customerTotalSpent += $item->price * $item->quantity;
                }
            }
            $customer->total_spent = $customerTotalSpent;
        }

        return view('merchant.customers.index', compact('customers'));
    }
}
