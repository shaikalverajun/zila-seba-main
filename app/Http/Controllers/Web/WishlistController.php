<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggleProduct(Request $request, $id)
    {
        $user = auth()->user();
        
        if ($user->savedProducts()->where('product_id', $id)->exists()) {
            $user->savedProducts()->detach($id);
            $isSaved = false;
        } else {
            $user->savedProducts()->attach($id);
            $isSaved = true;
        }

        return response()->json([
            'success' => true,
            'is_saved' => $isSaved,
            'message' => $isSaved ? 'Product saved to your wishlist!' : 'Product removed from your wishlist.'
        ]);
    }

    public function toggleJob(Request $request, $id)
    {
        $user = auth()->user();
        
        if ($user->savedJobs()->where('job_post_id', $id)->exists()) {
            $user->savedJobs()->detach($id);
            $isSaved = false;
        } else {
            $user->savedJobs()->attach($id);
            $isSaved = true;
        }

        return response()->json([
            'success' => true,
            'is_saved' => $isSaved,
            'message' => $isSaved ? 'Job saved to your wishlist!' : 'Job removed from your wishlist.'
        ]);
    }
}
