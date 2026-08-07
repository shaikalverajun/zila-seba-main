<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\MarketplaceController;
use App\Http\Controllers\Api\BloodController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\FaqController;

Route::prefix('v1')->group(function () {
    // Auth Routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/user', [AuthController::class, 'user']);
        Route::post('/auth/profile/update', [AuthController::class, 'updateProfile']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // Authenticated Marketplace
        Route::post('/marketplace/posts', [MarketplaceController::class, 'store']);
        Route::get('/marketplace/my-posts', [MarketplaceController::class, 'myPosts']);

        // Authenticated Blood
        Route::post('/blood-requests', [BloodController::class, 'storeBloodRequest']);
        Route::post('/donors/register', [BloodController::class, 'registerDonor']);

        // Authenticated Shop
        Route::post('/shop/checkout', [ShopController::class, 'checkout']);
        Route::get('/shop/my-orders', [ShopController::class, 'myOrders']);
    });

    // Public Locations
    Route::get('/divisions', [LocationController::class, 'divisions']);
    Route::get('/districts', [LocationController::class, 'districts']);
    Route::get('/upazilas', [LocationController::class, 'upazilas']);

    // Public Marketplace
    Route::get('/marketplace/posts', [MarketplaceController::class, 'index']);
    Route::get('/marketplace/posts/{id}', [MarketplaceController::class, 'show']);

    // Public Blood & Health
    Route::get('/donors/search', [BloodController::class, 'searchDonors']);
    Route::get('/blood-requests', [BloodController::class, 'bloodRequests']);

    // Public Shop
    Route::get('/shop/products', [ShopController::class, 'index']);
    Route::get('/shop/products/{slug}', [ShopController::class, 'show']);
    Route::get('/shop/categories', [ShopController::class, 'categories']);

    // Public Blog & Information
    Route::get('/blog/posts', [BlogController::class, 'posts']);
    Route::get('/blog/posts/{slug}', [BlogController::class, 'post']);
    Route::get('/notices', [BlogController::class, 'notices']);
    Route::get('/pages/{slug}', [BlogController::class, 'page']);

    // Public Jobs
    Route::get('/jobs', [\App\Http\Controllers\Api\JobController::class, 'index']);
    Route::get('/jobs/categories', [\App\Http\Controllers\Api\JobController::class, 'categories']);
    Route::get('/jobs/{slug}', [\App\Http\Controllers\Api\JobController::class, 'show']);

    // Public Services
    Route::get('/services/categories', function() {
        return response()->json(['status' => 'success', 'data' => \App\Models\ServiceCategory::all()]);
    });
    Route::get('/services/entries', function(Request $request) {
        $query = \App\Models\ServiceEntry::with(['category', 'district', 'upazila']);
        if ($request->has('category_id')) $query->where('category_id', $request->category_id);
        if ($request->has('district_id')) $query->where('district_id', $request->district_id);
        return response()->json(['status' => 'success', 'data' => $query->paginate(20)]);
    });

    // Settings & Content
    Route::get('/settings', [SettingsController::class, 'index']);
    Route::get('/banners', [BannerController::class, 'index']);
    Route::get('/faqs', [FaqController::class, 'index']);
});
