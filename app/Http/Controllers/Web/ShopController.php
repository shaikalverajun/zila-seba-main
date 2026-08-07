<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with(['category', 'variants']);

        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->whereIn('slug', (array)$request->category);
            });
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by Merchant's location
        if ($request->filled('division_id') || $request->filled('district_id') || $request->filled('upazila_id') || session()->has('district_id')) {
            $query->whereHas('owner.merchant', function($q) use ($request) {
                if ($request->filled('division_id')) {
                    $q->where('division_id', $request->division_id);
                }
                if ($request->filled('district_id')) {
                    $q->where('district_id', $request->district_id);
                } elseif (!$request->filled('division_id') && session()->has('district_id')) {
                    $q->where('district_id', session('district_id'));
                }
                if ($request->filled('upazila_id')) {
                    $q->where('upazila_id', $request->upazila_id);
                }
            });
        }

        $products = $query->latest()->paginate(12);
        $categories = ProductCategory::all();

        $banners = \App\Models\Banner::where('is_active', true)
            ->where('page', 'zila-hat')
            ->where('placement', 'hero')
            ->where(function($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->orderBy('sort_order')
            ->get();

        return view('shop.index', compact('products', 'categories', 'banners'));
    }

    public function show($slug)
    {
        // 1. Try finding product by slug
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'images', 'district', 'upazila', 'owner.merchant'])
            ->first();

        if ($product) {
            $relatedProducts = Product::where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->where('is_active', true)
                ->take(4)
                ->get();

            return view('shop.show', compact('product', 'relatedProducts'));
        }

        // 2. If not a product, check if it is a Category slug (e.g. /zila-hat/mach)
        $category = ProductCategory::where('slug', $slug)->first();
        if ($category) {
            return redirect()->route('shop.index', ['category' => [$slug]]);
        }

        abort(404);
    }
}
