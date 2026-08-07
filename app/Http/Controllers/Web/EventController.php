<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Setting;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['category', 'upazila.district'])
            ->where('status', 'approved');

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location_address', 'like', "%{$search}%");
            });
        }

        // Category
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Location Filters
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

        // Date Filters
        if ($request->filled('date')) {
            $query->where('event_date', $request->date);
        }
        if ($request->filled('start_date')) {
            $query->where('event_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('event_date', '<=', $request->end_date);
        }

        // Sorting
        $sort = $request->input('sort', 'popular');
        if ($sort === 'date_asc') {
            $query->orderBy('event_date', 'asc');
        } elseif ($sort === 'date_desc') {
            $query->orderBy('event_date', 'desc');
        } else {
            $query->orderBy('event_date', 'asc')->orderBy('event_time', 'asc');
        }

        $events = $query->paginate(12);
        $categories = EventCategory::withCount(['events' => function ($q) {
            $q->where('status', 'approved');
        }])->get();

        $eventsCount = Setting::get('stats_total_events') ?: Event::where('status', 'approved')->count();
        $categoriesCount = Setting::get('stats_total_categories') ?: $categories->count();
        $districtsCount = Setting::get('stats_total_districts') ?: \App\Models\District::count();

        return view('events.index', compact(
            'events', 
            'categories', 
            'eventsCount', 
            'categoriesCount', 
            'districtsCount'
        ));
    }

    public function show($slug)
    {
        $event = Event::with(['category', 'user', 'upazila.district'])
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        $relatedEvents = Event::where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->where('status', 'approved')
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();

        return view('events.show', compact('event', 'relatedEvents'));
    }
}
