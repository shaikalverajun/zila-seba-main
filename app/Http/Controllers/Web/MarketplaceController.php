<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\MarketplacePost;
use App\Models\MarketplaceCategory;
use App\Models\District;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = MarketplacePost::where('status', 'active')->with(['category', 'images', 'user', 'upazila.district']);

        if ($request->has('category')) {
            $query->whereIn('category_id', (array) $request->category);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        } elseif (!$request->filled('division_id') && session()->has('district_id')) {
            $query->where('district_id', session('district_id'));
        }

        if ($request->filled('upazila_id')) {
            $query->where('upazila_id', $request->upazila_id);
        }

        $posts = $query->latest()->paginate(12);
        
        $categories = MarketplaceCategory::withCount(['posts' => function($q) {
            $q->where('status', 'active');
        }])->get();

        $banners = \App\Models\Banner::where('is_active', true)
            ->where('page', 'marketplace')
            ->where('placement', 'hero')
            ->where(function($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });

        if (session()->has('district_id')) {
            $banners->where(function($q) {
                $q->where('district_id', session('district_id'))->orWhereNull('district_id');
            });
        }

        $banners = $banners->orderBy('sort_order', 'asc')->latest()->get();

        return view('marketplace.index', compact('posts', 'categories', 'banners'));
    }

    public function show($id)
    {
        $post = MarketplacePost::with(['category', 'images', 'user', 'upazila.district'])->findOrFail($id);
        
        $relatedPosts = MarketplacePost::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'active')
            ->take(4)
            ->get();

        return view('marketplace.show', compact('post', 'relatedPosts'));
    }

    public function create()
    {
        $categories = MarketplaceCategory::all();
        $divisions = \App\Models\Division::all();
        return view('marketplace.create', compact('categories', 'divisions'));
    }

    public function store(Request $request)
    {
        if ($request->has('images')) {
            $request->merge([
                'images' => array_filter($request->images)
            ]);
        }

        $validated = $request->validate([
            'category_id' => 'required',
            'new_category' => 'required_if:category_id,other|nullable|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:buy,sell,rent',
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->category_id !== 'other') {
            if (!\App\Models\MarketplaceCategory::where('id', $request->category_id)->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'category_id' => ['The selected category is invalid.']
                ]);
            }
        }

        if ($request->category_id === 'other' && $request->filled('new_category')) {
            $category = \App\Models\MarketplaceCategory::firstOrCreate([
                'name' => trim($request->new_category)
            ]);
            $categoryId = $category->id;
        } else {
            $categoryId = $validated['category_id'];
        }

        $post = MarketplacePost::create([
            'user_id' => auth()->id(),
            'category_id' => $categoryId,
            'division_id' => $validated['division_id'],
            'district_id' => $validated['district_id'],
            'upazila_id' => $validated['upazila_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'type' => $validated['type'],
            'status' => 'active'
        ]);

        if ($request->hasFile('images')) {
            $files = array_values(array_filter($request->file('images')));
            foreach ($files as $index => $image) {
                $path = $image->store('marketplace', 'public');
                \App\Models\MarketplaceImage::create([
                    'marketplace_post_id' => $post->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0
                ]);
            }
        }

        return redirect('/marketplace')->with('success', 'Ad posted successfully!');
    }

    public function myPosts()
    {
        $posts = MarketplacePost::where('user_id', auth()->id())
            ->with(['category', 'primaryImage'])
            ->latest()
            ->paginate(12);
        return view('marketplace.my-posts', compact('posts'));
    }

    public function edit(MarketplacePost $post)
    {
        if ($post->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);

        $categories = MarketplaceCategory::all();
        $divisions = \App\Models\Division::all();
        return view('marketplace.edit', compact('post', 'categories', 'divisions'));
    }

    public function update(Request $request, MarketplacePost $post)
    {
        if ($post->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);

        if ($request->has('images')) {
            $request->merge([
                'images' => array_filter($request->images)
            ]);
        }

        $validated = $request->validate([
            'category_id' => 'required',
            'new_category' => 'required_if:category_id,other|nullable|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:buy,sell,rent',
            'images' => 'nullable|array|max:3',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->category_id !== 'other') {
            if (!\App\Models\MarketplaceCategory::where('id', $request->category_id)->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'category_id' => ['The selected category is invalid.']
                ]);
            }
        }

        if ($request->category_id === 'other' && $request->filled('new_category')) {
            $category = \App\Models\MarketplaceCategory::firstOrCreate([
                'name' => trim($request->new_category)
            ]);
            $categoryId = $category->id;
        } else {
            $categoryId = $validated['category_id'];
        }

        // Delete requested images
        if ($request->has('deleted_images')) {
            foreach ($request->deleted_images as $imageId) {
                $oldImage = \App\Models\MarketplaceImage::where('marketplace_post_id', $post->id)->find($imageId);
                if ($oldImage) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($oldImage->image_path);
                    $oldImage->delete();
                }
            }
        }

        // Store new images
        if ($request->hasFile('images')) {
            $files = array_values(array_filter($request->file('images')));
            foreach ($files as $image) {
                $path = $image->store('marketplace', 'public');
                \App\Models\MarketplaceImage::create([
                    'marketplace_post_id' => $post->id,
                    'image_path' => $path,
                    'is_primary' => false
                ]);
            }
        }

        // Ensure we still have at least 1 image
        $remainingImages = $post->fresh()->images;
        if ($remainingImages->count() === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'images' => ['At least one image is required for your ad.']
            ]);
        }

        // Re-evaluate primary image
        foreach ($remainingImages as $index => $img) {
            $img->update([
                'is_primary' => $index === 0
            ]);
        }

        $post->update([
            'category_id' => $categoryId,
            'division_id' => $validated['division_id'],
            'district_id' => $validated['district_id'],
            'upazila_id' => $validated['upazila_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'type' => $validated['type'],
        ]);

        return redirect('/dashboard/ads')->with('success', 'Ad updated successfully!');
    }

    public function destroy(MarketplacePost $post)
    {
        if ($post->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);
        
        foreach ($post->images as $image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        }
        $post->delete();

        return redirect('/dashboard/ads')->with('success', 'Ad deleted successfully!');
    }
}
