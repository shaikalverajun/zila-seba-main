<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Setting;

use App\Models\Feedback;
use Illuminate\Http\Request;

class HelpCenterController extends Controller
{
    public function index()
    {
        // Pull all FAQs from DB, grouped by category
        $faqs = Faq::orderBy('category')->orderBy('id')->get();
        $groupedFaqs = $faqs->groupBy('category');

        // Support contact info from settings
        $support = [
            'whatsapp'  => Setting::get('support_whatsapp_number'),
            'phone'     => Setting::get('support_phone_number') ?: Setting::get('support_phone'),
            'email'     => Setting::get('support_email_address') ?: Setting::get('support_email'),
            'schedule'  => Setting::get('support_schedule', 'Saturday – Thursday: 9 AM – 6 PM'),
            'status'    => Setting::get('support_status', 'online'),
            'response'  => Setting::get('support_response_time', 'Replies in 5 mins'),
            'facebook'  => Setting::get('support_facebook_url') ?: Setting::get('social_facebook'),
            'messenger' => Setting::get('support_messenger_url'),
            'telegram'  => Setting::get('support_telegram_url'),
        ];

        $siteName = Setting::get('site_name', 'Zila Seba BD');

        return view('pages.help-center', compact('groupedFaqs', 'support', 'siteName'));
    }

    public function storeFeedback(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'nullable|email|max:255',
            'phone'         => 'required|string|max:20',
            'feedback_type' => 'required|string|max:255',
            'division'      => 'required|string|max:255',
            'subject'       => 'required|string|max:255',
            'message'       => 'required|string',
            'terms'         => 'required|accepted',
        ]);

        Feedback::create(collect($validated)->except('terms')->toArray());

        return redirect()->back()->with('success', 'আপনার মূল্যবান মতামত সফলভাবে গ্রহণ করা হয়েছে। ধন্যবাদ!');
    }

    public function faqs()
    {
        $faqs = Faq::orderBy('category')->orderBy('id')->get();
        $groupedFaqs = $faqs->groupBy('category');
        $siteName = Setting::get('site_name', 'Zila Seba BD');
        return view('pages.faqs', compact('groupedFaqs', 'siteName'));
    }
}
