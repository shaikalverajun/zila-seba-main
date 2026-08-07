<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketplacePost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = MarketplacePost::with(['category', 'images', 'user'])
            ->where('status', 'active');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('upazila_id')) {
            $query->where('upazila_id', $request->upazila_id);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return response()->json(['status' => 'success', 'data' => $query->latest()->paginate(15)]);
    }

    public function show($id)
    {
        $post = MarketplacePost::with(['category', 'images', 'user'])->findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $post]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:marketplace_categories,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'type' => 'required|in:buy,sell,rent',
            'is_negotiable' => 'required|boolean',
        ]);

        $post = MarketplacePost::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'upazila_id' => $request->upazila_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'type' => $request->type,
            'is_negotiable' => $request->is_negotiable,
            'status' => 'pending',
        ]);

        return response()->json(['status' => 'success', 'data' => $post, 'message' => 'Post submitted for review.'], 201);
    }

    public function myPosts()
    {
        $posts = MarketplacePost::where('user_id', Auth::id())->latest()->get();
        return response()->json(['status' => 'success', 'data' => $posts]);
    }
}
