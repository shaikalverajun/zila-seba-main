<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderInvoiceController extends Controller
{
    public function show(Order $order)
    {
        // Ensure user is authorized to view this invoice
        if (!auth()->check()) {
            abort(403);
        }

        $user = auth()->user();
        
        // Let admins see all, merchants see orders with their products, users see their own orders
        if ($user->user_type !== 'admin' && $order->user_id !== $user->id) {
            if ($user->user_type === 'merchant') {
                $hasMerchantProducts = $order->items()->whereHas('product', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->exists();

                if (!$hasMerchantProducts) {
                    abort(403, 'Unauthorized to view this invoice.');
                }
            } else {
                abort(403, 'Unauthorized to view this invoice.');
            }
        }

        $order->load(['user', 'items.product.owner.merchant', 'items.variant']);

        return view('orders.invoice', compact('order'));
    }
}
