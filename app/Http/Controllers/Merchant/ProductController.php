<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('user_id', Auth::id())
            ->with('category')
            ->latest()
            ->paginate(15);

        return view('merchant.products.index', compact('products'));
    }

    public function create()
    {
        if (!Auth::user()->is_verified_merchant) {
            return redirect()->route('merchant.dashboard')->with('error', 'Your merchant account is not verified yet.');
        }

        $categories = ProductCategory::all();
        return view('merchant.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'category_id' => 'required|exists:product_categories,id',
            'base_price' => 'required|numeric',
            'featured_image' => 'nullable|image|max:2048',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'category_id' => $request->category_id,
            'base_price' => $request->base_price,
            'description' => $request->description,
            'user_id' => Auth::id(),
            'is_active' => true,
        ]);

        if ($request->hasFile('featured_image')) {
            $product->update([
                'featured_image' => $request->file('featured_image')->store('shop', 'public')
            ]);
        }

        return redirect()->route('merchant.products.index')->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = ProductCategory::all();
        return view('merchant.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|max:255',
            'category_id' => 'required|exists:product_categories,id',
            'base_price' => 'required|numeric',
        ]);

        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'base_price' => $request->base_price,
            'description' => $request->description,
        ]);

        if ($request->hasFile('featured_image')) {
            $product->update([
                'featured_image' => $request->file('featured_image')->store('shop', 'public')
            ]);
        }

        return redirect()->route('merchant.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $product->delete();

        return redirect()->route('merchant.products.index')->with('success', 'Product deleted.');
    }
}
