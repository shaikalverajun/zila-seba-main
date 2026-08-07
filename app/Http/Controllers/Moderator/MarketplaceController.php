<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MarketplacePost;
use Illuminate\Support\Facades\Auth;

class MarketplaceController extends Controller
{
    public function index()
    {
        $districtId = Auth::user()->district_id;
        $posts = MarketplacePost::whereHas('upazila', fn($q) => $q->where('district_id', $districtId))
            ->with(['user', 'category'])
            ->latest()
            ->paginate(15);

        return view('moderator.marketplace.index', compact('posts'));
    }

    public function edit(MarketplacePost $marketplace)
    {
        if ($marketplace->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        return view('moderator.marketplace.edit', ['post' => $marketplace]);
    }

    public function update(Request $request, MarketplacePost $marketplace)
    {
        if ($marketplace->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,active,sold,rejected',
        ]);

        $marketplace->update($validated);

        return redirect()->route('moderator.marketplace.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(MarketplacePost $marketplace)
    {
        if ($marketplace->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $marketplace->delete();

        return redirect()->route('moderator.marketplace.index')->with('success', 'Post deleted.');
    }
}
