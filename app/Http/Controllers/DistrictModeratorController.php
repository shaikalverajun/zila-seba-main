<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MarketplacePost;
use App\Models\Donor;
use App\Models\BloodRequest;
use App\Models\Notice;
use Illuminate\Support\Facades\Auth;

class DistrictModeratorController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->user_type !== 'moderator' || !$user->district_id) {
            Auth::logout();
            return redirect()->route('moderator.login')->withErrors(['email' => 'Unauthorized access. Only moderators can access this panel.']);
        }

        $districtId = $user->district_id;

        $stats = [
            'pending_posts' => MarketplacePost::whereHas('upazila', fn($q) => $q->where('district_id', $districtId))->where('status', 'pending')->count(),
            'active_donors' => Donor::whereHas('upazila', fn($q) => $q->where('district_id', $districtId))->where('status', 'available')->count(),
            'open_requests' => BloodRequest::whereHas('upazila', fn($q) => $q->where('district_id', $districtId))->where('status', 'open')->count(),
            'notices' => Notice::where('district_id', $districtId)->count(),
        ];

        $recentPosts = MarketplacePost::with(['user', 'category'])
            ->whereHas('upazila', fn($q) => $q->where('district_id', $districtId))
            ->latest()
            ->limit(5)
            ->get();

        return view('moderator.dashboard', compact('stats', 'recentPosts', 'user'));
    }

    public function showLogin()
    {
        if (Auth::check() && Auth::user()->user_type === 'moderator') {
            return redirect()->route('moderator.dashboard');
        }
        return view('moderator.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $user = Auth::user();
            
            if ($user->user_type === 'moderator' && $user->district_id) {
                $request->session()->regenerate();
                return redirect()->intended('/district-panel');
            }

            Auth::logout();
            return back()->withErrors([
                'email' => 'Unauthorized access. Only district moderators can login here.',
            ]);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('moderator.login');
    }
}
