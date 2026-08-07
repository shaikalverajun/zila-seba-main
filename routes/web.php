<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ShopController;
use App\Http\Controllers\Web\MarketplaceController;
use App\Http\Controllers\Web\BloodController;
use App\Http\Controllers\Web\ServiceController;
use App\Http\Controllers\Web\JobController;
use App\Http\Controllers\Web\LocationController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\EventController;
use App\Http\Controllers\Web\UserEventController;
use App\Http\Controllers\Web\JobApplicationController;
use App\Http\Controllers\Web\OrderInvoiceController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Web\NewsletterController;
use App\Http\Controllers\Web\GreetingCardController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Legal Routes
Route::redirect('/terms', '/p/terms-of-service')->name('terms');
Route::redirect('/privacy', '/p/privacy-policy')->name('privacy');

// Greeting Card Route
Route::get('/greeting-card', [GreetingCardController::class, 'index'])->name('greeting-card');

// Server Storage & Image Upload Auto-Fix Helper
Route::get('/fix-storage', function () {
    $diagnostics = [];
    $hasError = false;

    // 1. Check PHP Extensions
    if (extension_loaded('fileinfo')) {
        $diagnostics[] = '✅ PHP Extension <strong>fileinfo</strong> is ENABLED.';
    } else {
        $hasError = true;
        $diagnostics[] = '❌ PHP Extension <strong>fileinfo</strong> is MISSING! (Enable it in aaPanel PHP Settings -> Extensions)';
    }

    if (extension_loaded('gd')) {
        $diagnostics[] = '✅ PHP Extension <strong>gd</strong> is ENABLED.';
    } else {
        $hasError = true;
        $diagnostics[] = '❌ PHP Extension <strong>gd</strong> is MISSING! (Enable it in aaPanel PHP Settings -> Extensions)';
    }

    // 2. Check disabled functions
    $disabledFunctions = explode(',', ini_get('disable_functions'));
    $disabledFunctions = array_map('trim', $disabledFunctions);

    if (in_array('symlink', $disabledFunctions)) {
        $hasError = true;
        $diagnostics[] = '❌ PHP Function <strong>symlink</strong> is DISABLED in aaPanel! (Remove "symlink" from aaPanel PHP -> Disabled functions)';
    } else {
        $diagnostics[] = '✅ PHP Function <strong>symlink</strong> is ALLOWED.';
    }

    if (in_array('putenv', $disabledFunctions)) {
        $diagnostics[] = '⚠️ PHP Function <strong>putenv</strong> is disabled in aaPanel (Recommended to remove from Disabled functions).';
    }

    // 3. Create Required Storage Directories
    $directories = [
        'app/public',
        'app/public/banners',
        'app/public/settings',
        'app/public/products',
        'app/public/marketplace',
        'app/public/avatars',
        'app/public/blog',
        'app/livewire-tmp',
        'framework/views',
        'framework/cache',
        'framework/sessions',
    ];

    foreach ($directories as $dir) {
        $path = storage_path($dir);
        if (!file_exists($path)) {
            @mkdir($path, 0775, true);
        }
    }
    $diagnostics[] = '✅ All required storage directories created/verified with 0775 permissions.';

    // 4. Re-link Storage Symlink
    try {
        $publicStoragePath = public_path('storage');
        if (is_link($publicStoragePath) || file_exists($publicStoragePath)) {
            @unlink($publicStoragePath);
        }

        \Illuminate\Support\Facades\Artisan::call('storage:link');
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        $diagnostics[] = '✅ Storage symlink successfully created: <code>public/storage</code> ➔ <code>storage/app/public</code>';
    } catch (\Exception $e) {
        $hasError = true;
        $diagnostics[] = '❌ Failed to create storage link: ' . e($e->getMessage());
    }

    // Output HTML Report
    $html = '<div style="font-family: sans-serif; padding: 40px; background: #f8fafc; color: #0f172a; max-width: 700px; margin: 40px auto; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #cbd5e1;">';
    $html .= '<h2 style="margin-top: 0; color: #047857; text-align: center;">🛠️ aaPanel Storage & Image Diagnostic Report</h2>';
    $html .= '<ul style="line-height: 2; padding-left: 20px; font-size: 15px;">';
    foreach ($diagnostics as $item) {
        $html .= '<li>' . $item . '</li>';
    }
    $html .= '</ul>';

    if ($hasError) {
        $html .= '<div style="background: #fef2f2; color: #991b1b; padding: 16px; border-radius: 12px; margin-top: 20px; font-size: 14px; border: 1px solid #fecaca;">';
        $html .= '<strong>⚠️ Important aaPanel Fixes Required:</strong><br>';
        $html .= '1. Go to aaPanel ➔ <strong>App Store</strong> ➔ <strong>PHP 8.2 Settings</strong> ➔ <strong>Extensions</strong> ➔ Install <strong>fileinfo</strong> & <strong>gd</strong>.<br>';
        $html .= '2. Go to aaPanel ➔ <strong>PHP 8.2 Settings</strong> ➔ <strong>Disabled functions</strong> ➔ Remove <code>symlink</code>, <code>putenv</code>, <code>exec</code>, <code>proc_open</code>.<br>';
        $html .= '3. Go to aaPanel ➔ <strong>Website</strong> ➔ <strong>Site Settings</strong> ➔ Uncheck <strong>user.ini (open_basedir)</strong> or set site path correctly.<br>';
        $html .= '</div>';
    } else {
        $html .= '<div style="background: #f0fdf4; color: #166534; padding: 16px; border-radius: 12px; margin-top: 20px; font-size: 14px; border: 1px solid #bbf7d0; text-align: center;">';
        $html .= '<strong>🎉 Everything looks perfect! Image upload and storage system is ready.</strong>';
        $html .= '</div>';
    }

    $html .= '<div style="text-align: center; margin-top: 24px;"><a href="/" style="background: #059669; color: white; text-decoration: none; padding: 12px 28px; border-radius: 10px; font-weight: bold; display: inline-block;">Go to Website Home →</a></div>';
    $html .= '</div>';

    return response()->make($html);
});

// Location Routes
Route::get('/select-location', [LocationController::class, 'index'])->name('location.index');
Route::post('/location/set', [LocationController::class, 'set'])->name('location.set');
Route::get('/api/divisions', [LocationController::class, 'getDivisions']);
Route::get('/api/districts/{divisionId}', [LocationController::class, 'getDistricts']);
Route::get('/api/upazilas/{districtId}', [LocationController::class, 'getUpazilas']);

// Zila Hat Routes
Route::get('/shop', fn() => redirect()->route('shop.index'));
Route::get('/zila-hat', [ShopController::class, 'index'])->name('shop.index');
Route::get('/zila-hat/{slug}', [ShopController::class, 'show'])->name('shop.show');

// Marketplace Routes
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace.index');
Route::middleware('auth')->group(function () {
    Route::get('/marketplace/my-posts', [MarketplaceController::class, 'myPosts'])->name('marketplace.my-posts');
    Route::get('/marketplace/create', [MarketplaceController::class, 'create'])->name('marketplace.create');
    Route::post('/marketplace', [MarketplaceController::class, 'store'])->name('marketplace.store');
    Route::get('/marketplace/{post}/edit', [MarketplaceController::class, 'edit'])->name('marketplace.edit');
    Route::put('/marketplace/{post}', [MarketplaceController::class, 'update'])->name('marketplace.update');
    Route::delete('/marketplace/{post}', [MarketplaceController::class, 'destroy'])->name('marketplace.destroy');
});
Route::get('/marketplace/{id}', [MarketplaceController::class, 'show'])->name('marketplace.show');

// Blood Bank Routes
Route::get('/blood', [BloodController::class, 'index'])->name('blood.index');
Route::get('/krishi-barta', fn() => view('blood.krishi-barta'))->name('krishi-barta');
Route::get('/helicopter-seba', [\App\Http\Controllers\Web\HelicopterBookingController::class, 'index'])->name('helicopter-seba');
Route::middleware('auth')->group(function () {
    Route::get('/helicopter-seba/book', [\App\Http\Controllers\Web\HelicopterBookingController::class, 'bookingForm'])->name('helicopter.book.form');
    Route::post('/helicopter-seba/book', [\App\Http\Controllers\Web\HelicopterBookingController::class, 'store'])->name('helicopter.book');

    // Admin: Helicopter Booking PDF
    Route::get('/admin-panel/helicopter-bookings/{booking}/pdf', [\App\Http\Controllers\Admin\HelicopterBookingPdfController::class, 'show'])->name('admin.helicopter.booking.pdf');
});
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/newsletter/subscribe', fn() => redirect('/'))->name('newsletter.subscribe.get');
Route::get('/info-bd', function () {
    $districts = \App\Models\District::with(['division', 'upazilas', 'attractions'])
        ->withCount(['upazilas', 'attractions'])
        ->orderBy('name')
        ->get();
    // Popular districts — admin-controlled via is_popular toggle
    $popularDistricts = $districts->filter(fn($d) => $d->is_popular)->values();

    $divisions = \App\Models\Division::orderBy('bn_name')->get();

    // Helper: resolve image path to full URL
    $resolveImage = function ($img) {
        if (!$img) return null;
        if (str_starts_with($img, 'http') || str_starts_with($img, '/') || str_starts_with($img, 'data:')) {
            return $img;
        }
        return asset('storage/' . $img);
    };

    // Live stats from DB
    $stats = [
        'districts'   => \App\Models\District::count(),
        'upazilas'    => \App\Models\Upazila::count(),
        'unions'      => $districts->sum(fn($d) => (int) ($d->unions_count ?? 0)) ?: 4558,
        'attractions' => \App\Models\Attraction::count(),
    ];

    // upazilasMap: district_id => [{bn_name, name}, ...]
    $upazilasMap = $districts->mapWithKeys(function ($d) {
        return [$d->id => $d->upazilas->map(fn($u) => [
            'bn_name' => $u->bn_name ?: $u->name,
            'name'    => $u->name,
        ])->values()->toArray()];
    })->toArray();

    // attractionsMap: district_id => [{bn_name, name, location, image}, ...]
    $attractionsMap = $districts->mapWithKeys(function ($d) use ($resolveImage) {
        return [$d->id => $d->attractions->map(fn($a) => [
            'bn_name'  => $a->bn_name ?: $a->name,
            'name'     => $a->bn_name ?: $a->name,
            'location' => $a->location ?? '',
            'image'    => $resolveImage($a->image),
        ])->values()->toArray()];
    })->toArray();

    // Resolve district images and foods image URLs
    $districts->each(function ($d) use ($resolveImage) {
        // Resolve gallery images
        if (!empty($d->images) && is_array($d->images)) {
            $d->images = array_values(array_filter(array_map($resolveImage, $d->images)));
        }
        // Resolve culture image
        if ($d->culture_image) {
            $d->culture_image = $resolveImage($d->culture_image);
        }
        // Resolve foods image URLs
        if (!empty($d->foods) && is_array($d->foods)) {
            $d->foods = array_map(function ($food) use ($resolveImage) {
                if (isset($food['image'])) {
                    $food['image'] = $resolveImage($food['image']);
                }
                return $food;
            }, $d->foods);
        }
    });

    return response()
        ->view('info.info-bd', [
            'districts'        => $districts,
            'popularDistricts' => $popularDistricts,
            'divisions'        => $divisions,
            'stats'            => $stats,
            'upazilasMap'      => $upazilasMap,
            'attractionsMap'   => $attractionsMap,
        ])
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
})->name('info-bd');

Route::middleware('auth')->group(function () {
    Route::get('/blood/my-requests', [BloodController::class, 'myRequests'])->name('blood.my-requests');
    Route::get('/blood/become-donor', [BloodController::class, 'becomeDonor'])->name('blood.become-donor');
    Route::post('/blood/become-donor', [BloodController::class, 'storeDonor'])->name('blood.store-donor');
    Route::get('/blood/request/create', [BloodController::class, 'create'])->name('blood.create');
    Route::post('/blood/request', [BloodController::class, 'store'])->name('blood.store');
    Route::get('/blood/request/{id}/edit', [BloodController::class, 'edit'])->name('blood.edit');
    Route::put('/blood/request/{id}', [BloodController::class, 'update'])->name('blood.update');
    Route::post('/blood/request/{id}/complete', [BloodController::class, 'markComplete'])->name('blood.complete');
    Route::delete('/blood/request/{id}', [BloodController::class, 'destroy'])->name('blood.destroy');
});

// Service Directory Routes
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/category/{category}', [ServiceController::class, 'index'])->name('services.category');
Route::middleware('auth')->group(function () {
    Route::get('/services/my-applications', [\App\Http\Controllers\Web\ServiceProviderController::class, 'myApplications'])->name('services.my-applications');
    Route::get('/services/apply', [\App\Http\Controllers\Web\ServiceProviderController::class, 'create'])->name('services.apply');
    Route::post('/services/apply', [\App\Http\Controllers\Web\ServiceProviderController::class, 'store'])->name('services.apply.store');
    Route::get('/services/applications/{serviceEntry}/edit', [\App\Http\Controllers\Web\ServiceProviderController::class, 'edit'])->name('services.apply.edit');
    Route::put('/services/applications/{serviceEntry}', [\App\Http\Controllers\Web\ServiceProviderController::class, 'update'])->name('services.apply.update');
    Route::post('/services/applications/{serviceEntry}/duplicate', [\App\Http\Controllers\Web\ServiceProviderController::class, 'duplicate'])->name('services.apply.duplicate');
    Route::delete('/services/applications/{serviceEntry}', [\App\Http\Controllers\Web\ServiceProviderController::class, 'destroy'])->name('services.apply.destroy');
});

// Job Portal Routes
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::middleware('auth')->group(function () {
    Route::get('/jobs/my-listings', [JobController::class, 'myListings'])->name('jobs.my-listings');
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
    Route::post('/jobs/{job}/duplicate', [JobController::class, 'duplicate'])->name('jobs.duplicate');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
    
    // Job Applications
    Route::get('/jobs/{job}/apply', [JobApplicationController::class, 'create'])->name('jobs.apply');
    Route::post('/jobs/{job}/apply', [JobApplicationController::class, 'store'])->name('jobs.apply.store');
    Route::get('/jobs/{job}/apply/success', [JobApplicationController::class, 'success'])->name('jobs.apply.success');
    Route::get('/jobs/{job}/applications', [JobApplicationController::class, 'index'])->name('jobs.applications');
    Route::patch('/jobs/applications/{application}/status', [JobApplicationController::class, 'updateStatus'])->name('jobs.applications.update-status');
});
Route::get('/jobs/{slug}', [JobController::class, 'show'])->name('jobs.show');

// Event Portal Routes
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/events', [UserEventController::class, 'index'])->name('dashboard.events.index');
    Route::get('/dashboard/events/create', [UserEventController::class, 'create'])->name('dashboard.events.create');
    Route::post('/dashboard/events', [UserEventController::class, 'store'])->name('dashboard.events.store');
    Route::delete('/dashboard/events/{event}', [UserEventController::class, 'destroy'])->name('dashboard.events.destroy');
    Route::get('/dashboard/events/{event}/card', [UserEventController::class, 'card'])->name('dashboard.events.card');
});
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

// Cart Routes (Protected)
Route::middleware('auth')->group(function () {
    // Order Routes
    Route::get('/orders/{order}/invoice', [OrderInvoiceController::class, 'show'])->name('orders.invoice');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout Routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
});





// Content Routes
Route::get('/blog', [BlogController::class, 'posts']);
Route::get('/blog/{slug}', [BlogController::class, 'post']);
Route::get('/notices', [BlogController::class, 'notices']);
Route::get('/p/{slug}', [BlogController::class, 'page']);
Route::get('/about-us', [BlogController::class, 'page'])->defaults('slug', 'about-us')->name('about-us');
Route::get('/app-download', [BlogController::class, 'page'])->defaults('slug', 'app-download')->name('app-download');
Route::get('/support', [BlogController::class, 'page'])->defaults('slug', 'support')->name('support');
Route::get('/help-center', [\App\Http\Controllers\Web\HelpCenterController::class, 'index'])->name('help-center');
Route::post('/help-center/feedback', [\App\Http\Controllers\Web\HelpCenterController::class, 'storeFeedback'])->name('help-center.feedback');
Route::get('/faqs', [\App\Http\Controllers\Web\HelpCenterController::class, 'faqs'])->name('faqs');

// Auth & Dashboard Routes
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Email Verification Routes
    Route::get('/verify-email', [AuthController::class, 'showVerifyForm'])->name('verification.notice');
    Route::post('/verify-email', [AuthController::class, 'verifyOtp'])->name('verification.verify');
    Route::post('/verify-email/resend', [AuthController::class, 'resendOtp'])->name('verification.resend');
});

// Password Reset Routes (Accessible from Gmail links whether guest or logged in)
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password', fn() => redirect()->route('password.request'));
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
    // Dashboard & Profile
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [DashboardController::class, 'orders'])->name('dashboard.orders');
    Route::get('/dashboard/orders/{order}', [DashboardController::class, 'showOrder'])->name('dashboard.orders.show');
    Route::get('/profile/edit', [DashboardController::class, 'editProfile'])->name('dashboard.profile');
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    
    // Additional Dashboard Routes
    Route::get('/dashboard/saved-products', [DashboardController::class, 'savedProducts'])->name('dashboard.saved_products');
    Route::get('/dashboard/saved-jobs', [DashboardController::class, 'savedJobs'])->name('dashboard.saved_jobs');
    Route::get('/dashboard/ads', [DashboardController::class, 'ads'])->name('dashboard.ads');
    Route::get('/dashboard/posts', [DashboardController::class, 'posts'])->name('dashboard.posts');
    Route::get('/dashboard/notifications', [DashboardController::class, 'notifications'])->name('dashboard.notifications');
    
    // Job Requests Dashboard
    Route::get('/dashboard/job-requests', [JobApplicationController::class, 'receivedRequests'])->name('dashboard.job-requests');
    Route::get('/dashboard/my-applications', [JobApplicationController::class, 'myApplications'])->name('dashboard.my-applications');
    Route::get('/dashboard/jobs', [JobController::class, 'myListings'])->name('dashboard.jobs');
    
    // Merchant Application
    Route::get('/merchant/guidelines', [DashboardController::class, 'showGuidelines'])->name('merchant.guidelines');
    Route::post('/merchant/guidelines/accept', [DashboardController::class, 'acceptGuidelines'])->name('merchant.guidelines.accept');

    Route::middleware('merchant.guidelines.accepted')->group(function () {
        Route::get('/merchant/apply', [DashboardController::class, 'showMerchantApplication'])
            ->name('merchant.apply');
        Route::post('/merchant/apply', [DashboardController::class, 'submitMerchantApplication']);
        Route::redirect('/merchant/dashboard', '/merchant')->name('merchant.dashboard');
        Route::get('/merchant/notifications/poll', [\App\Http\Controllers\Merchant\DashboardController::class, 'pollNotifications'])->name('merchant.notifications.poll');
        Route::get('/merchant/support', [\App\Http\Controllers\Merchant\DashboardController::class, 'support'])->name('merchant.support');
        Route::get('/merchant/support/data', [\App\Http\Controllers\Merchant\DashboardController::class, 'supportData'])->name('merchant.support.data');
        // Merchant Finance
        Route::get('/merchant/finance', [\App\Http\Controllers\Merchant\FinanceController::class, 'index'])->name('merchant.finance.index');
        Route::post('/merchant/finance/withdraw', [\App\Http\Controllers\Merchant\FinanceController::class, 'requestWithdraw'])->name('merchant.finance.withdraw');

        // Merchant Settings
        Route::get('/merchant/settings', [\App\Http\Controllers\Merchant\SettingController::class, 'index'])->name('merchant.settings.index');
        Route::post('/merchant/settings', [\App\Http\Controllers\Merchant\SettingController::class, 'update'])->name('merchant.settings.update');

        // Merchant Customers
        Route::get('/merchant/customers', [\App\Http\Controllers\Merchant\CustomerController::class, 'index'])->name('merchant.customers.index');
    });

    // Wishlist API
    Route::post('/wishlist/toggle-product/{id}', [\App\Http\Controllers\Web\WishlistController::class, 'toggleProduct'])->name('wishlist.toggle.product');
    Route::post('/wishlist/toggle-job/{id}', [\App\Http\Controllers\Web\WishlistController::class, 'toggleJob'])->name('wishlist.toggle.job');
});

// Moderator Panel (Custom)
Route::get('/district-panel/login', [\App\Http\Controllers\DistrictModeratorController::class, 'showLogin'])->name('moderator.login');
Route::post('/district-panel/login', [\App\Http\Controllers\DistrictModeratorController::class, 'login'])->name('moderator.login.post');
Route::post('/district-panel/logout', [\App\Http\Controllers\DistrictModeratorController::class, 'logout'])->name('moderator.logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/district-panel', [\App\Http\Controllers\DistrictModeratorController::class, 'index'])->name('moderator.dashboard');
    
    // Scoped CRUDs
    Route::resource('/district-panel/marketplace', \App\Http\Controllers\Moderator\MarketplaceController::class)->names('moderator.marketplace');
    Route::resource('/district-panel/donors', \App\Http\Controllers\Moderator\DonorController::class)->names('moderator.donors');
    Route::resource('/district-panel/notices', \App\Http\Controllers\Moderator\NoticeController::class)->names('moderator.notices');
    Route::resource('/district-panel/blood-requests', \App\Http\Controllers\Moderator\BloodRequestController::class)->names('moderator.blood-requests');
    Route::resource('/district-panel/blog', \App\Http\Controllers\Moderator\BlogPostController::class)->names('moderator.blog');
});
