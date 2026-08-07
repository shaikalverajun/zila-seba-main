<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RedirectIfMerchantGuidelinesNotAccepted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user) {
            $latestVersion = \App\Models\MerchantGuidelineVersion::orderBy('version', 'desc')->first();
            if ($latestVersion) {
                $latestAcceptance = \App\Models\MerchantGuidelineAcceptance::where('user_id', $user->id)
                    ->where('status', 'accepted')
                    ->orderBy('version', 'desc')
                    ->first();

                $needsToAccept = false;
                if (!$latestAcceptance) {
                    $needsToAccept = true;
                } else {
                    $needsToAccept = \App\Models\MerchantGuidelineVersion::where('version', '>', $latestAcceptance->version)
                        ->where('require_reacceptance', true)
                        ->exists();
                }

                if ($needsToAccept) {
                    return redirect()->route('merchant.guidelines');
                }
            }
        }

        return $next($request);
    }
}
