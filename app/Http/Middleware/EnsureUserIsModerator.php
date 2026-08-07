<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsModerator
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('moderator.login');
        }

        $user = Auth::user();

        if ($user->user_type === 'moderator' && $user->district_id) {
            // Enforce custom 5-minute (300 seconds) inactivity timeout specifically for moderators
            $now = now()->timestamp;
            $lastActivity = session('moderator_last_activity');

            if ($lastActivity && ($now - $lastActivity > 300)) {
                Auth::logout();
                session()->forget('moderator_last_activity');
                return redirect()->route('moderator.login')->with('error', 'Your session has expired due to inactivity. Please log in again.');
            }

            session(['moderator_last_activity' => $now]);
            return $next($request);
        }

        Auth::logout();
        return redirect()->route('moderator.login')->with('error', 'Unauthorized access. Only district moderators can access this panel.');
    }
}
