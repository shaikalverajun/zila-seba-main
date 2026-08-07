<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        if ($request->variant_id === 'null' || $request->variant_id === '') {
            $request->merge(['variant_id' => null]);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = $request->variant_id ? ProductVariant::find($request->variant_id) : null;
        
        $price = $variant ? $variant->price : ($product->discount_price && $product->discount_price < $product->base_price ? $product->discount_price : $product->base_price);
        $name = $product->name . ($variant ? " ({$variant->name})" : "");
        $cartKey = $product->id . ($variant ? "-{$variant->id}" : "");

        $cart = session()->get('cart', []);

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'variant_id' => $request->variant_id,
                'name' => $name,
                'price' => $price,
                'quantity' => $request->quantity,
                'image' => $product->featured_image,
                'free_delivery' => (bool)$product->free_delivery,
                'delivery_fee' => $product->delivery_fee
            ];
        }

        session()->put('cart', $cart);

        if ($request->has('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function remove($key)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Item removed.');
    }
}
