<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $userId = auth()->id();

        // Check if the user has already reviewed this product
        $existingReview = ProductReview::where('product_id', $product->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already submitted a review for this product.');
        }

        // Check if the user has a completed order containing this product
        // Note: For now, we allow any non-cancelled order, but ideally it should be "delivered" or "completed".
        // Checking if an OrderItem exists for this user and product in a valid order.
        $hasPurchased = OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->whereNotIn('status', ['cancelled', 'failed', 'returned']);
            })
            ->exists();

        if (!$hasPurchased) {
            return back()->with('error', 'Only customers who have purchased this product can submit a review.');
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        ProductReview::create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'rating' => $request->rating,
            'review_text' => $request->review_text,
            'image_path' => $imagePath,
            'is_verified_purchase' => true,
        ]);

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }
}
