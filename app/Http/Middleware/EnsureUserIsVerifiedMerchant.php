<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsVerifiedMerchant
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // If the user is fully verified merchant, let them through
        if ($user->user_type === 'merchant' && $user->is_verified_merchant) {
            return $next($request);
        }

        // Otherwise check their application status
        $application = \App\Models\Merchant::where('user_id', $user->id)->first();

        if ($application) {
            if ($application->verification_status === 'pending') {
                return redirect()->route('merchant.apply')->with('error', 'Your merchant application is under review. Approval may take up to 72 hours.');
            } elseif ($application->verification_status === 'rejected') {
                return redirect()->route('merchant.apply')->with('error', 'Your merchant application was rejected. Please review and update your information.');
            }
        }

        // If no application exists, redirect to apply
        return redirect()->route('merchant.apply')->with('error', 'Please apply to become a merchant first.');
    }
}
