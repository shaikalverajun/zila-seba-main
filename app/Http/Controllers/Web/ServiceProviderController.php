<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\Division;
use App\Models\District;
use App\Models\ServiceEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceProviderController extends Controller
{
    public function myApplications()
    {
        $applications = ServiceEntry::where('user_id', auth()->id())
            ->with(['category', 'district'])
            ->latest()
            ->paginate(12);
        return view('services.my-applications', compact('applications'));
    }

    public function create()
    {
        $categories = ServiceCategory::all();
        $divisions = Division::all();
        $districts = District::all();
        
        return view('services.apply', compact('categories', 'divisions', 'districts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required',
            'new_category_name' => 'nullable|required_if:category_id,other|string|max:255|unique:service_categories,name',
            'description' => 'required|string',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'address' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'experience_years' => 'required|integer|min:0',
            'nid_number' => 'required|string|max:50',
            'has_emergency_service' => 'nullable|boolean',
            'is_24_7' => 'nullable|boolean',
            'terms_accepted' => 'accepted',
        ]);

        if ($validated['category_id'] === 'other') {
            $newCategory = ServiceCategory::create([
                'name' => $validated['new_category_name'],
                'slug' => \Illuminate\Support\Str::slug($validated['new_category_name']),
            ]);
            $validated['category_id'] = $newCategory->id;
        } else {
            $request->validate(['category_id' => 'exists:service_categories,id']);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('directory', 'public');
        }

        $validated['status'] = 'pending';
        $validated['is_verified'] = false;
        $validated['has_emergency_service'] = $request->has('has_emergency_service');
        $validated['is_24_7'] = $request->has('is_24_7');
        $validated['user_id'] = auth()->id();

        unset($validated['terms_accepted']);
        unset($validated['new_category_name']);

        ServiceEntry::create($validated);

        return redirect()->route('services.my-applications')->with('success', 'আপনার আবেদনটি গ্রহণ করা হয়েছে। (Pending 24-72 Hours)');
    }

    public function edit(ServiceEntry $serviceEntry)
    {
        if ($serviceEntry->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);
        if ($serviceEntry->status === 'approved') {
            return redirect()->route('services.my-applications')->with('error', 'Approved applications cannot be edited.');
        }

        $categories = ServiceCategory::all();
        $divisions = Division::all();
        $districts = District::all();
        return view('services.edit-application', compact('serviceEntry', 'categories', 'divisions', 'districts'));
    }

    public function update(Request $request, ServiceEntry $serviceEntry)
    {
        if ($serviceEntry->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);
        if ($serviceEntry->status === 'approved') {
            return redirect()->route('services.my-applications')->with('error', 'Approved applications cannot be edited.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required',
            'new_category_name' => 'nullable|required_if:category_id,other|string|max:255|unique:service_categories,name',
            'description' => 'required|string',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'address' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'experience_years' => 'required|integer|min:0',
            'nid_number' => 'required|string|max:50',
            'has_emergency_service' => 'nullable|boolean',
            'is_24_7' => 'nullable|boolean',
        ]);

        if ($validated['category_id'] === 'other') {
            $newCategory = ServiceCategory::create([
                'name' => $validated['new_category_name'],
                'slug' => \Illuminate\Support\Str::slug($validated['new_category_name']),
            ]);
            $validated['category_id'] = $newCategory->id;
        } else {
            $request->validate(['category_id' => 'exists:service_categories,id']);
        }

        unset($validated['new_category_name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('directory', 'public');
        }

        $validated['status'] = 'pending'; // Reset status to pending after edit
        $validated['has_emergency_service'] = $request->has('has_emergency_service');
        $validated['is_24_7'] = $request->has('is_24_7');

        $serviceEntry->update($validated);

        return redirect()->route('services.my-applications')->with('success', 'আবেদন আপডেট করা হয়েছে। (Pending Review)');
    }

    public function duplicate(ServiceEntry $serviceEntry)
    {
        if ($serviceEntry->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);

        $newEntry = $serviceEntry->replicate();
        $newEntry->name = $newEntry->name . ' (Copy)';
        $newEntry->status = 'pending';
        $newEntry->is_verified = false;
        $newEntry->save();

        return redirect()->route('services.my-applications')->with('success', 'Application duplicated successfully. You can now edit it.');
    }

    public function destroy(ServiceEntry $serviceEntry)
    {
        if ($serviceEntry->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);
        $serviceEntry->delete();
        return redirect()->route('services.my-applications')->with('success', 'Application deleted successfully.');
    }
}
