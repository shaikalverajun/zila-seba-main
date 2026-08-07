<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserEventController extends Controller
{
    public function index()
    {
        $events = Event::where('user_id', auth()->id())->latest()->paginate(10);
        return view('dashboard.events.index', compact('events'));
    }

    public function create()
    {
        $categories = EventCategory::all();
        $divisions = \App\Models\Division::all();
        return view('dashboard.events.create', compact('categories', 'divisions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|string',
            'new_category_name' => 'required_if:category_id,new|nullable|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'event_time' => 'required',
            'banner_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'location_address' => 'required|string',
            'map_embed_code' => 'nullable|string',
            'organizer_name' => 'required|string',
            'organizer_phone' => 'nullable|string',
            'organizer_email' => 'nullable|email',
            'ticket_registration_link' => 'nullable|url',
            'gallery' => 'nullable|array|max:3',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'schedule' => 'nullable|array',
            'schedule.*.time' => 'required_with:schedule|string',
            'schedule.*.title' => 'required_with:schedule|string',
        ]);

        $bannerPath = $request->file('banner_image')->store('events/banners', 'public');
        
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $galleryPaths[] = $image->store('events/gallery', 'public');
            }
        }

        $slug = Str::slug($validated['title']) . '-' . uniqid();

        $categoryId = $validated['category_id'];
        if ($categoryId === 'new') {
            $newCategoryName = trim($request->new_category_name);
            $catSlug = Str::slug($newCategoryName);
            
            $category = EventCategory::where('slug', $catSlug)->orWhere('name', 'like', $newCategoryName)->first();
            if (!$category) {
                $category = EventCategory::create([
                    'name' => $newCategoryName,
                    'slug' => $catSlug,
                ]);
            }
            $categoryId = $category->id;
        } else {
            $exists = EventCategory::where('id', $categoryId)->exists();
            if (!$exists) {
                return back()->withErrors(['category_id' => 'The selected category is invalid.'])->withInput();
            }
        }

        Event::create([
            'user_id' => auth()->id(),
            'category_id' => $categoryId,
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'banner_image' => $bannerPath,
            'event_date' => $validated['event_date'],
            'event_time' => $validated['event_time'],
            'division_id' => $validated['division_id'],
            'district_id' => $validated['district_id'],
            'upazila_id' => $validated['upazila_id'],
            'location_address' => $validated['location_address'],
            'map_embed_code' => $validated['map_embed_code'],
            'organizer_name' => $validated['organizer_name'],
            'organizer_phone' => $validated['organizer_phone'],
            'organizer_email' => $validated['organizer_email'],
            'ticket_registration_link' => $validated['ticket_registration_link'],
            'gallery' => $galleryPaths,
            'schedule' => $validated['schedule'] ?? null,
            'status' => 'pending', // Defaulting to pending for admin approval
        ]);

        return redirect()->route('dashboard.events.index')->with('success', 'Event published successfully!');
    }

    public function destroy(Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403);
        }
        $event->delete();
        return back()->with('success', 'Event deleted successfully.');
    }

    public function card(Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($event->status !== 'approved') {
            return back()->with('error', 'Card is only available for approved events.');
        }

        return view('dashboard.events.card', compact('event'));
    }
}
