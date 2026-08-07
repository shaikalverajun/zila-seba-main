<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HelicopterBooking;

class HelicopterBookingPdfController extends Controller
{
    public function show(HelicopterBooking $booking)
    {
        // Admin-only access
        $user = auth()->user();
        if (!$user || $user->user_type !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        return view('helicopter.booking-pdf', compact('booking'));
    }
}
