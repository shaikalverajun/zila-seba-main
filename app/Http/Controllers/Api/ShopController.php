<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->with(['category', 'variants'])
            ->latest()
            ->paginate(12);

        return response()->json($products);
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'variants'])
            ->firstOrFail();

        return response()->json($product);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
            'payment_method' => 'required|string|in:cod',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $totalAmount = 0;
                $orderItems = [];

                foreach ($request->items as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    $variant = null;
                    $price = $product->base_price;

                    if (isset($item['variant_id'])) {
                        $variant = $product->variants()->findOrFail($item['variant_id']);
                        $price = $variant->price;
                    }

                    $totalAmount += $price * $item['quantity'];
                    $orderItems[] = [
                        'product_id' => $product->id,
                        'variant_id' => $variant ? $variant->id : null,
                        'quantity' => $item['quantity'],
                        'price' => $price,
                    ];
                }

                $order = Order::create([
                    'user_id' => Auth::id() ?? 1, // Fallback for dev if not authed
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'shipping_address' => $request->shipping_address,
                    'phone' => $request->phone,
                    'payment_method' => $request->payment_method,
                ]);

                foreach ($orderItems as $itemData) {
                    $itemData['order_id'] = $order->id;
                    OrderItem::create($itemData);
                }

                return response()->json([
                    'message' => 'Order placed successfully.',
                    'order_id' => $order->id,
                    'total' => $totalAmount
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json(['error' => 'Checkout failed: ' . $e->getMessage()], 500);
        }
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.product')->latest()->get();
        return response()->json(['status' => 'success', 'data' => $orders]);
    }

    public function categories()
    {
        $categories = \App\Models\ProductCategory::all();
        return response()->json(['status' => 'success', 'data' => $categories]);
    }
}
