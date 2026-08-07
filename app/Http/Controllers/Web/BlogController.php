<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Notice;
use App\Models\Page;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function posts(Request $request)
    {
        $query = BlogPost::where('status', 'published')->with(['category', 'district']);
        
        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        } elseif (!$request->filled('division_id') && session()->has('district_id')) {
            $query->where('district_id', session('district_id'));
        }

        $posts = $query->latest()->paginate(12);
        return view('blog.index', compact('posts'));
    }

    public function post($slug)
    {
        $post = BlogPost::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('blog.show', compact('post'));
    }

    public function notices(Request $request)
    {
        // 1. National Notices (Full Bangladesh) - where division_id is null
        $nationalQuery = Notice::whereNull('division_id')->with('noticeCategory');
        if ($request->filled('category')) {
            $nationalQuery->whereHas('noticeCategory', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        $nationalNotices = $nationalQuery->latest()->take(10)->get();

        // 2. Local Notices - where division_id is not null
        $localQuery = Notice::whereNotNull('division_id')->with(['division', 'district', 'upazila', 'noticeCategory']);
        
        if ($request->filled('division_id')) {
            $localQuery->where('division_id', $request->division_id);
        }

        if ($request->filled('district_id')) {
            $localQuery->where('district_id', $request->district_id);
        } elseif (session()->has('district_id')) {
            $localQuery->where('district_id', session('district_id'));
        }

        if ($request->filled('upazila_id')) {
            $localQuery->where('upazila_id', $request->upazila_id);
        }

        if ($request->filled('category')) {
            $localQuery->whereHas('noticeCategory', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $notices = $localQuery->latest()->paginate(15);
        
        $categories = \App\Models\NoticeCategory::orderBy('name')->get();
        
        $selectedDivision = $request->filled('division_id') ? \App\Models\Division::find($request->division_id) : null;
        $selectedDistrict = $request->filled('district_id') ? \App\Models\District::find($request->district_id) : (\App\Models\District::find(session('district_id')) ?? null);
        $selectedUpazila = $request->filled('upazila_id') ? \App\Models\Upazila::find($request->upazila_id) : null;

        return view('notices.index', compact(
            'notices',
            'nationalNotices',
            'categories',
            'selectedDivision',
            'selectedDistrict',
            'selectedUpazila'
        ));
    }

    public function page(Request $request, $slug)
    {
        $page = Page::where('slug', $slug)->where('status', 'published')->firstOrFail();
        
        if ($slug === 'faq') {
            $query = \App\Models\Faq::latest();
            
            if ($request->filled('q')) {
                $query->where(function($q) use ($request) {
                    $q->where('question', 'like', '%' . $request->q . '%')
                      ->orWhere('answer', 'like', '%' . $request->q . '%');
                });
            }
            
            if ($request->filled('category') && $request->category !== 'all') {
                $query->where('category', $request->category);
            }
            
            $faqs = $query->get();
            $categories = \App\Models\Faq::select('category')->distinct()->pluck('category');
            
            return view('pages.faq', compact('page', 'faqs', 'categories'));
        }
        
        if ($slug === 'about-us') {
            $partners = json_decode(\App\Models\Setting::get('about_us_partners', '[]'), true) ?: [];
            $directors = json_decode(\App\Models\Setting::get('about_us_directors', '[]'), true) ?: [];
            return view('pages.about-us', compact('page', 'partners', 'directors'));
        }
        
        if ($slug === 'app-download') {
            return view('pages.app-download', compact('page'));
        }
        
        return view('pages.show', compact('page'));
    }
}
