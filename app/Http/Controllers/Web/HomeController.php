<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Product;
use App\Models\BlogPost;
use App\Models\Notice;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\District;
use App\Models\ServiceEntry;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)
            ->where('page', 'home')
            ->where('placement', 'hero')
            ->where(function($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });

        if (session()->has('district_id')) {
            $banners->where(function($q) {
                $q->where('district_id', session('district_id'))->orWhereNull('district_id');
            });
        }

        $banners = $banners->latest()->get();
        $serviceCategories = ServiceCategory::take(8)->get();
        
        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        $latestNotices = Notice::latest()->take(5)->get();
        
        $recentBlogPosts = BlogPost::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        $settings = \App\Models\Setting::pluck('value', 'key');

        // Real stats for hero section
        $totalUsers = User::count();
        $totalDistricts = District::count();
        $totalServices = ServiceEntry::where('status', 'approved')->count();

        return view('home', compact(
            'banners', 
            'serviceCategories', 
            'featuredProducts', 
            'latestNotices', 
            'recentBlogPosts',
            'settings',
            'totalUsers',
            'totalDistricts',
            'totalServices'
        ));
    }
}
