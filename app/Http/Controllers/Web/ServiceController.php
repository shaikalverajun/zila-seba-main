<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ServiceEntry;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

use App\Models\District;

class ServiceController extends Controller
{
    public function index(Request $request, $category = null)
    {
        $categories = ServiceCategory::withCount(['entries' => function ($q) {
            $q->where('status', 'approved');
        }])->get();
        $divisions = \App\Models\Division::all();
        $districts = District::all();
        $upcomingServices = \App\Models\UpcomingService::where('is_active', true)->orderBy('sort_order')->get();
        
        $query = ServiceEntry::where('status', 'approved')->with(['category', 'district', 'upazila']);

        $categorySlug = $category ?? $request->category;

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        } elseif ($categorySlug) {
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($request->filled('query')) {
            $search = $request->input('query');
            $isCategoryName = false;
            
            if ($request->filled('category_id')) {
                $selectedCat = ServiceCategory::find($request->category_id);
                if ($selectedCat) {
                    $categoryData = [
                        'doctor' => 'স্বাস্থ্য সেবা',
                        'ambulance' => 'জরুরি সেবা',
                        'electrician' => 'ইলেকট্রিশিয়ান',
                        'plumbing' => 'প্লাম্বিং',
                        'maid' => 'গৃহকর্মী',
                        'technician' => 'টেকনিশিয়ান',
                        'lawyer' => 'আইন সেবা',
                    ];
                    $mappedName = $categoryData[$selectedCat->slug] ?? $selectedCat->name;
                    if (
                        strtolower($selectedCat->name) === strtolower($search) || 
                        strtolower($selectedCat->slug) === strtolower($search) ||
                        $mappedName === $search
                    ) {
                        $isCategoryName = true;
                    }
                }
            }

            if (!$isCategoryName) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('category', function($catQ) use ($search) {
                          $catQ->where('name', 'like', "%{$search}%")
                               ->orWhere('slug', 'like', "%{$search}%");
                      });
                });
            }
        }

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        } elseif (!$request->filled('division_id') && session()->has('district_id')) {
            $query->where('district_id', session('district_id'));
        }

        if ($request->filled('upazila_id')) {
            $query->where('upazila_id', $request->upazila_id);
        }

        $entries = $query->latest()->paginate(12);
        if ($categorySlug && isset($categorySlug)) {
            $currentCategory = ServiceCategory::where('slug', $categorySlug)->first();
            return view('services.category', compact('categories', 'entries', 'divisions', 'districts', 'categorySlug', 'currentCategory', 'upcomingServices'));
        }
        return view('services.index', compact('categories', 'entries', 'divisions', 'districts', 'categorySlug', 'upcomingServices'));
    }
}
