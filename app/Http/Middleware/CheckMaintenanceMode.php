<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next)
    {
        if (Setting::get('maintenance_mode', false)) {
            // Check if there's an end time set and if it has already passed (Auto Reopen System)
            $endTime = Setting::get('maintenance_end_time');
            if ($endTime) {
                try {
                    $endTimeParsed = \Carbon\Carbon::parse($endTime);
                    if (now()->greaterThanOrEqualTo($endTimeParsed)) {
                        // Deactivate maintenance mode and proceed
                        Setting::set('maintenance_mode', false);
                        return $next($request);
                    }
                } catch (\Exception $e) {
                    // Fail-safe: if parsing fails, continue showing the maintenance page
                }
            }

            // Check if user is a Super Admin / Admin
            $user = Auth::user();
            $isAdmin = $user && ($user->hasRole('super_admin') || $user->user_type === 'admin');

            // Allow admins to pass through
            // Also allow accessing the admin panel, login/logout, and health check routes
            if ($isAdmin || 
                $request->is('admin*') || 
                $request->is('livewire*') || 
                $request->is('login') || 
                $request->is('logout') || 
                $request->is('up')
            ) {
                return $next($request);
            }

            // Return JSON for API/AJAX requests
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json([
                    'message' => 'System is currently undergoing maintenance. Please try again later.'
                ], 503);
            }

            // Return custom maintenance page for web requests
            return response()->view('errors.maintenance', [], 503);
        }

        return $next($request);
    }
}
