<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\HelicopterBooking;
use Illuminate\Http\Request;

use App\Models\Helicopter;
use App\Models\HelicopterService;

class HelicopterBookingController extends Controller
{
    public function index()
    {
        // Self-healing seeding for Helicopters if empty
        if (Helicopter::count() === 0) {
            Helicopter::insert([
                [
                    'name' => 'Bell 407GX',
                    'image' => 'helicopter_bell.png',
                    'capacity' => '৬ জন',
                    'speed' => '২৪০ কিমি/ঘণ্টা',
                    'range' => '৩২৪ কিমি',
                    'price' => '৳ ১.১ লাখ',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Airbus H125',
                    'image' => 'helicopter_airbus.png',
                    'capacity' => '৫ জন',
                    'speed' => '২৮৭ কিমি/ঘণ্টা',
                    'range' => '৬৩০ কিমি',
                    'price' => '৳ ১.২ লাখ',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Agusta AW109',
                    'image' => 'helicopter_agusta.png',
                    'capacity' => '৬ জন',
                    'speed' => '২৮৫ কিমি/ঘণ্টা',
                    'range' => '৯৪৮ কিমি',
                    'price' => '৳ ১.৫ লাখ',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Robinson R66',
                    'image' => 'helicopter_robinson.png',
                    'capacity' => '৪ জন',
                    'speed' => '২২২ কিমি/ঘণ্টা',
                    'range' => '৬৪ কিমি',
                    'price' => '৳ ৯০,০০০',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        // Self-healing seeding for HelicopterServices if empty
        if (HelicopterService::count() === 0) {
            HelicopterService::insert([
                [
                    'title' => 'চার্টার ফ্লাইট',
                    'description' => 'ব্যক্তিগত বা বাণিজ্যিক ভ্রমণের জন্য চার্টার ফ্লাইট।',
                    'image' => 'helicopter_bell.png',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'ওয়েডিং ফ্লাইট',
                    'description' => 'আপনার বিশেষ দিনের জন্য আকাশপথে জমকালো আগমন।',
                    'image' => 'helicopter_airbus.png',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'কর্পোরেট ট্রাভেল',
                    'description' => 'ব্যবসায়িক ভ্রমণ ও VIP ট্রান্সপোর্ট সেবা।',
                    'image' => 'helicopter_agusta.png',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'এরিয়াল ফটোগ্রাফি',
                    'description' => 'ডকুমেন্টারি, ইভেন্ট ও ফিল্ম শ্যুটের জন্য এরিয়াল শ্যুট।',
                    'image' => 'helicopter_hero.png',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'ইমার্জেন্সি সার্ভিস',
                    'description' => 'জরুরি মেডিকেল ট্রান্সপোর্ট ও রেসকিউ সার্ভিস।',
                    'image' => 'helicopter_robinson.png',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        $activeHelicopters = Helicopter::where('is_active', true)->get();
        $activeServices = HelicopterService::where('is_active', true)->get();

        return view('services.helicopter-seba', [
            'fleets' => $activeHelicopters,
            'services' => $activeServices,
        ]);
    }
    public function bookingForm(Request $request)
    {
        $activeHelicopters = Helicopter::where('is_active', true)->get();
        $selectedModel = $request->query('model');

        return view('services.helicopter-booking', [
            'fleets' => $activeHelicopters,
            'selectedModel' => $selectedModel,
        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'trip_type'       => 'required|string|max:50',
            'pickup_location' => 'nullable|string|max:255',
            'destination'     => 'nullable|string|max:255',
            'current_location'=> 'nullable|string|max:255',
            'travel_date'     => 'nullable|string|max:50',
            'travel_time'     => 'nullable|string|max:50',
            'passengers'      => 'required|integer|min:1|max:20',
            'helicopter_type' => 'required|string|max:100',
            'purpose'         => 'required|string|max:100',
            'name'            => 'required|string|max:150',
            'email'           => 'nullable|email|max:200',
            'mobile'          => 'required|string|max:20',
            'special_request' => 'nullable|string|max:1000',
        ]);

        $booking = HelicopterBooking::create($validated);

        return response()->json([
            'success'    => true,
            'booking_id' => $booking->id,
            'message'    => 'বুকিং সফলভাবে সংরক্ষণ করা হয়েছে!',
        ]);
    }
}
