<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetDistrictContext
{
    public function handle(Request $request, Closure $next): Response
    {
        // If it's the first visit and no district is set, and not on the location selector page
        if (!$request->session()->has('district_id') && 
            !$request->is('select-location*') && 
            !$request->is('api/*') && 
            !$request->is('admin*')) {
            // We could redirect to a location selector, but for now we'll just allow it
            // and show a "Select Location" popup on the frontend
        }

        return $next($request);
    }
}
