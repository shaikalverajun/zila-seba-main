<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = \App\Models\Order::where('user_id', $user->id)->latest()->take(5)->get();
        $marketplacePosts = \App\Models\MarketplacePost::where('user_id', $user->id)->with('primaryImage')->latest()->take(5)->get();
        $bloodRequests = \App\Models\BloodRequest::where('user_id', $user->id)->latest()->take(5)->get();
        $jobPosts = \App\Models\JobPost::where('user_id', $user->id)->latest()->take(5)->get();
        
        $stats = [
            'total_orders' => \App\Models\Order::where('user_id', $user->id)->count(),
            'active_ads' => \App\Models\MarketplacePost::where('user_id', $user->id)->where('status', 'active')->count(),
            'blood_requests' => \App\Models\BloodRequest::where('user_id', $user->id)->count(),
            'total_spent' => \App\Models\Order::where('user_id', $user->id)->where('payment_status', 'paid')->sum('total_amount'),
            'job_applications' => \App\Models\JobApplication::where('user_id', $user->id)->count(),
            'pending_requests' => \App\Models\BloodRequest::where('user_id', $user->id)->where('status', 'pending')->count(),
            'saved_items' => $user->savedProducts()->count() + $user->savedJobs()->count(),
        ];

        $recentActivities = collect();
        foreach($orders as $order) {
            $recentActivities->push((object)[
                'type' => 'order', 'title' => 'Placed Order #' . $order->id, 'date' => $order->created_at, 'icon' => 'fa-shopping-bag', 'color' => 'blue'
            ]);
        }
        foreach($marketplacePosts as $post) {
            $recentActivities->push((object)[
                'type' => 'ad', 'title' => 'Posted Ad: ' . $post->title, 'date' => $post->created_at, 'icon' => 'fa-bullhorn', 'color' => 'indigo'
            ]);
        }
        $myJobApplications = \App\Models\JobApplication::with('jobPost')->where('user_id', $user->id)->latest()->take(5)->get();
        foreach($myJobApplications as $app) {
            $recentActivities->push((object)[
                'type' => 'job_app', 'title' => 'Applied for ' . ($app->jobPost ? $app->jobPost->title : 'Job'), 'date' => $app->created_at, 'icon' => 'fa-briefcase', 'color' => 'teal'
            ]);
        }
        foreach($bloodRequests as $blood) {
            $recentActivities->push((object)[
                'type' => 'blood', 'title' => 'Requested Blood: ' . $blood->blood_group, 'date' => $blood->created_at, 'icon' => 'fa-tint', 'color' => 'rose'
            ]);
        }
        $recentActivities = $recentActivities->sortByDesc('date')->take(6);

        return view('dashboard.index', compact('user', 'orders', 'marketplacePosts', 'bloodRequests', 'jobPosts', 'stats', 'recentActivities'));
    }

    public function showOrder(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product', 'items.variant']);
        return view('dashboard.orders-show', compact('order'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        $divisions = \App\Models\Division::all();
        $districts = \App\Models\District::all();
        return view('dashboard.profile', compact('user', 'divisions', 'districts'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
        ];

        $hasBloodGroup = $request->has('blood_group');
        $hasAvailability = $request->has('is_available_for_donation');

        if ($hasBloodGroup) {
            $rules['blood_group'] = 'nullable|string|in:A+,A-,B+,B-,O+,O-,AB+,AB-';
        }
        if ($hasAvailability) {
            $rules['is_available_for_donation'] = 'nullable|boolean';
        }

        $validated = $request->validate($rules);

        if ($hasAvailability) {
            $isAvailable = $request->has('is_available_for_donation');
            
            // Prevent enabling donation without selecting blood group
            $bg = $validated['blood_group'] ?? $user->blood_group;
            if ($isAvailable && empty($bg)) {
                return back()->withErrors(['blood_group' => 'আপনি যদি রক্ত দিতে চান, তাহলে রক্ত গ্রুপ নির্বাচন করা আবশ্যক।'])->withInput();
            }
            $validated['is_available_for_donation'] = $isAvailable;
        }

        $user->update($validated);

        // Sync with Donor record for Blood Bank searches if they are already registered as a donor
        $donor = \App\Models\Donor::where('user_id', $user->id)->first();
        if ($donor) {
            $donorData = [
                'division_id' => $validated['division_id'],
                'district_id' => $validated['district_id'],
                'upazila_id' => $validated['upazila_id'],
            ];
            if ($hasBloodGroup) {
                $donorData['blood_group'] = $validated['blood_group'];
            }
            if ($hasAvailability) {
                $donorData['status'] = $isAvailable ? 'available' : 'unavailable';
            }
            $donor->update($donorData);
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    public function showMerchantApplication()
    {
        $user = Auth::user();
        $existingMerchant = \App\Models\Merchant::where('user_id', $user->id)->first();
        $divisions = \App\Models\Division::all();
        $categories = \App\Models\ProductCategory::all();
        return view('dashboard.merchant-apply', compact('user', 'divisions', 'categories', 'existingMerchant'));
    }

    public function submitMerchantApplication(Request $request)
    {
        $user = auth()->user();
        if (\App\Models\Merchant::where('user_id', $user->id)->exists()) {
            return redirect()->route('dashboard')->with('error', 'You have already applied for a merchant profile.');
        }

        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'shop_email' => 'nullable|email|max:255',
            'product_category_id' => 'required_without:suggested_category|nullable|exists:product_categories,id',
            'suggested_category' => 'required_without:product_category_id|nullable|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'shop_address' => 'required|string',
            'owner_name' => 'required|string|max:255',
            'shop_phone' => 'required|string|max:20',
            'owner_email' => 'nullable|email|max:255',
            'nid_number' => 'required|string|unique:merchants,nid_number',
            'nid_front_image' => 'required|file|mimes:jpg,jpeg,png|max:5120',
            'nid_back_image' => 'required|file|mimes:jpg,jpeg,png|max:5120',
            'trade_license' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'payment_method' => 'nullable|string|in:Bkash,Nagad,Bank',
            'payment_account_number' => 'nullable|string|max:255',
            'payment_account_name' => 'nullable|string|max:255',
            'shop_description' => 'nullable|string',
        ]);

        $tradePath = $request->hasFile('trade_license') ? $request->file('trade_license')->store('trade_licenses', 'public') : null;
        $nidFrontPath = $request->file('nid_front_image')->store('nid_images', 'public');
        $nidBackPath = $request->file('nid_back_image')->store('nid_images', 'public');

        $merchant = \App\Models\Merchant::create([
            'user_id' => auth()->id(),
            'shop_name' => $validated['shop_name'],
            'shop_email' => $validated['shop_email'] ?? null,
            'product_category_id' => $validated['product_category_id'] ?? null,
            'suggested_category' => $validated['suggested_category'] ?? null,
            'division_id' => $validated['division_id'],
            'district_id' => $validated['district_id'],
            'upazila_id' => $validated['upazila_id'],
            'shop_address' => $validated['shop_address'],
            'owner_name' => $validated['owner_name'],
            'shop_phone' => $validated['shop_phone'],
            'owner_email' => $validated['owner_email'] ?? null,
            'nid_number' => $validated['nid_number'],
            'nid_front_image' => $nidFrontPath,
            'nid_back_image' => $nidBackPath,
            'trade_license_path' => $tradePath,
            'payment_method' => $validated['payment_method'] ?? null,
            'payment_account_number' => $validated['payment_account_number'] ?? null,
            'payment_account_name' => $validated['payment_account_name'] ?? null,
            'shop_description' => $validated['shop_description'] ?? null,
            'verification_status' => 'pending'
        ]);

        // Send application received confirmation email
        try {
            $recipientEmail = $merchant->shop_email ?: $merchant->owner_email ?: auth()->user()->email;
            \Illuminate\Support\Facades\Mail::to($recipientEmail)->send(new \App\Mail\MerchantApplicationReceivedMail($merchant));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('MerchantApplicationReceivedMail failed: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('success', 'Merchant application submitted successfully! We will review it soon.');
    }



    public function orders()
    {
        $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->paginate(10);
        return view('dashboard.orders', compact('orders'));
    }

    public function savedProducts()
    {
        $products = auth()->user()->savedProducts()->latest()->paginate(12);
        return view('dashboard.saved-products', compact('products'));
    }

    public function savedJobs()
    {
        $jobs = auth()->user()->savedJobs()->latest()->paginate(10);
        return view('dashboard.saved-jobs', compact('jobs'));
    }

    public function ads()
    {
        $ads = \App\Models\MarketplacePost::where('user_id', auth()->id())
            ->with(['primaryImage', 'category', 'upazila', 'district'])
            ->latest()
            ->paginate(10);
        return view('dashboard.ads', compact('ads'));
    }

    public function posts()
    {
        $posts = \App\Models\BlogPost::where('user_id', auth()->id())->latest()->paginate(10);
        return view('dashboard.posts', compact('posts'));
    }

    public function notifications()
    {
        $user = auth()->user();
        $notifications = $user->notifications()->latest()->paginate(15);
        $user->unreadNotifications->markAsRead();
        return view('dashboard.notifications', compact('notifications'));
    }

    public function showGuidelines()
    {
        $latestVersion = \App\Models\MerchantGuidelineVersion::orderBy('version', 'desc')->first();
        $faqs = \App\Models\Faq::where('category', 'merchant')->orderBy('id', 'asc')->get();
        return view('pages.merchant-guidelines', compact('latestVersion', 'faqs'));
    }

    public function acceptGuidelines(Request $request)
    {
        $request->validate([
            'agree' => 'required|accepted',
        ]);

        $latestVersion = \App\Models\MerchantGuidelineVersion::orderBy('version', 'desc')->first();
        if ($latestVersion) {
            \App\Models\MerchantGuidelineAcceptance::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'version' => $latestVersion->version,
                ],
                [
                    'status' => 'accepted',
                    'accepted_date' => now()->toDateString(),
                    'accepted_time' => now()->toTimeString(),
                    'ip_address' => $request->ip(),
                ]
            );
        }

        return redirect()->route('merchant.apply')->with('success', 'Guidelines accepted successfully! You can now apply.');
    }
}
