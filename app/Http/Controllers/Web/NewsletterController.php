<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $subscriber = NewsletterSubscriber::updateOrCreate(
            ['email' => $request->email],
            [
                'source'     => $request->input('source', 'krishi-barta'),
                'ip_address' => $request->ip(),
                'is_active'  => true,
            ]
        );

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'সফলভাবে সাবস্ক্রাইব হয়েছে!',
                'is_new'  => $subscriber->wasRecentlyCreated,
            ]);
        }

        return back()->with('success', 'সফলভাবে সাবস্ক্রাইব হয়েছে!');
    }
}
