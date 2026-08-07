<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class GreetingCardController extends Controller
{
    public function index()
    {
        $enabled = filter_var(Setting::get('greeting_card_enabled', '0'), FILTER_VALIDATE_BOOLEAN);

        if (!$enabled) {
            abort(404);
        }

        $settings = [
            'title'          => Setting::get('greeting_card_title', 'আপনার শুভেচ্ছা কার্ড তৈরি করুন'),
            'subtitle'       => Setting::get('greeting_card_subtitle', 'ছবি আপলোড করুন এবং আপনার নাম দিন'),
            'occasion'       => Setting::get('greeting_card_occasion', 'শুভেচ্ছা'),
            'overlay_text'   => Setting::get('greeting_card_overlay_text', 'জেলা সেবার পক্ষ থেকে শুভেচ্ছা'),
            'frame_image'    => Setting::get('greeting_card_frame_image')
                ? Storage::url(Setting::get('greeting_card_frame_image'))
                : asset('images/zila_seba_greeting_frame.png') . '?v=6',
            'logo'           => Setting::get('site_logo')
                ? Storage::url(Setting::get('site_logo'))
                : null,
            'site_name'      => Setting::get('site_name', 'Zila Seba BD'),
        ];

        return view('pages.greeting-card', compact('settings'));
    }
}
