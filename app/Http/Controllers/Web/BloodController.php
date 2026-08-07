<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\BloodRequest;
use App\Models\District;
use Illuminate\Http\Request;

class BloodController extends Controller
{
    public function index(Request $request)
    {
        $donorsQuery = Donor::with(['user', 'upazila.district'])
            ->where('status', 'available');

        if ($request->filled('blood_group')) {
            $donorsQuery->where('blood_group', $request->blood_group);
        }

        if ($request->filled('division_id')) {
            $donorsQuery->where(function ($q) use ($request) {
                $q->where('division_id', $request->division_id)
                  ->orWhereHas('upazila.district', function ($uq) use ($request) {
                      $uq->where('division_id', $request->division_id);
                  });
            });
        }

        if ($request->filled('district_id')) {
            $donorsQuery->where(function ($q) use ($request) {
                $q->where('district_id', $request->district_id)
                  ->orWhereHas('upazila', function ($uq) use ($request) {
                      $uq->where('district_id', $request->district_id);
                  });
            });
        } elseif (!$request->filled('division_id') && session()->has('district_id')) {
            $donorsQuery->where(function ($q) {
                $q->where('district_id', session('district_id'))
                  ->orWhereHas('upazila', function ($uq) {
                      $uq->where('district_id', session('district_id'));
                  });
            });
        }

        if ($request->filled('upazila_id')) {
            $donorsQuery->where('upazila_id', $request->upazila_id);
        }

        $donors = $donorsQuery->latest()->paginate(10, ['*'], 'donors');
        
        $bloodRequestsQuery = BloodRequest::with(['upazila.district'])
            ->where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('required_date')
                  ->orWhere('required_date', '>=', now()->toDateString());
            });

        if ($request->filled('division_id')) {
            $bloodRequestsQuery->where(function ($q) use ($request) {
                $q->where('division_id', $request->division_id)
                  ->orWhereHas('upazila.district', function ($uq) use ($request) {
                      $uq->where('division_id', $request->division_id);
                  });
            });
        }

        if ($request->filled('district_id')) {
            $bloodRequestsQuery->where(function ($q) use ($request) {
                $q->where('district_id', $request->district_id)
                  ->orWhereHas('upazila', function ($uq) use ($request) {
                      $uq->where('district_id', $request->district_id);
                  });
            });
        } elseif (!$request->filled('division_id') && session()->has('district_id')) {
            $bloodRequestsQuery->where(function ($q) {
                $q->where('district_id', session('district_id'))
                  ->orWhereHas('upazila', function ($uq) {
                      $uq->where('district_id', session('district_id'));
                  });
            });
        }

        if ($request->filled('upazila_id')) {
            $bloodRequestsQuery->where('upazila_id', $request->upazila_id);
        }

        if ($request->filled('blood_group')) {
            $bloodRequestsQuery->where('blood_group', $request->blood_group);
        }

        $bloodRequests = $bloodRequestsQuery->latest()->paginate(10, ['*'], 'requests');

        $totalDonors = Donor::where('status', 'available')->count();
        $totalRequests = BloodRequest::where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('required_date')
                  ->orWhere('required_date', '>=', now()->toDateString());
            })->count();

        $districts = District::all();

        return view('blood.index', compact('donors', 'bloodRequests', 'districts', 'totalDonors', 'totalRequests'));
    }

    public function create()
    {
        $activeRequest = BloodRequest::with(['upazila', 'district'])
            ->where('user_id', auth()->id())
            ->where('status', 'open')
            ->first();

        $divisions = \App\Models\Division::all();
        return view('blood.create', compact('divisions', 'activeRequest'));
    }

    public function store(Request $request)
    {
        if (BloodRequest::where('user_id', auth()->id())->where('status', 'open')->exists()) {
            return back()->with('error', 'You already have an active blood request. Please cancel or complete it before creating a new one.');
        }

        $validated = $request->validate([
            'blood_group' => 'required|string|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'hospital_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'urgency' => 'required|in:normal,critical',
            'required_date' => 'required|date',
            'required_time' => 'nullable',
            'blood_image' => 'nullable|image|max:2048',
        ]);

        BloodRequest::create([
            'user_id' => auth()->id(),
            'blood_group' => $validated['blood_group'],
            'division_id' => $validated['division_id'],
            'district_id' => $validated['district_id'],
            'upazila_id' => $validated['upazila_id'],
            'hospital_name' => $validated['hospital_name'],
            'contact_phone' => $validated['contact_phone'],
            'urgency' => $validated['urgency'],
            'required_date' => $validated['required_date'],
            'required_time' => $validated['required_time'] ?? null,
            'blood_image' => $request->hasFile('blood_image') ? $request->file('blood_image')->store('blood_requests', 'public') : null,
            'status' => 'open'
        ]);

        return redirect('/blood')->with('success', 'Blood request posted successfully!');
    }

    public function myRequests()
    {
        $requests = BloodRequest::where('user_id', auth()->id())
            ->with(['upazila.district'])
            ->latest()
            ->paginate(12);
        return view('blood.my-requests', compact('requests'));
    }

    public function markComplete($id)
    {
        $request = BloodRequest::where('user_id', auth()->id())->findOrFail($id);
        $request->update(['status' => 'fulfilled']);
        return back()->with('success', 'Blood request marked as completed!');
    }

    public function edit($id)
    {
        $activeRequest = BloodRequest::where('user_id', auth()->id())->findOrFail($id);
        $divisions = \App\Models\Division::all();
        $districts = \App\Models\District::where('division_id', $activeRequest->division_id)->get();
        $upazilas = \App\Models\Upazila::where('district_id', $activeRequest->district_id)->get();
        
        return view('blood.edit', compact('activeRequest', 'divisions', 'districts', 'upazilas'));
    }

    public function update(Request $request, $id)
    {
        $activeRequest = BloodRequest::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'blood_group' => 'required|string|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'hospital_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'urgency' => 'required|in:normal,critical',
            'required_date' => 'required|date',
            'required_time' => 'nullable',
            'blood_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('blood_image')) {
            $validated['blood_image'] = $request->file('blood_image')->store('blood_requests', 'public');
        }

        $activeRequest->update($validated);

        return redirect('/blood/request/create')->with('success', 'Blood request updated successfully!');
    }

    public function destroy($id)
    {
        $request = BloodRequest::where('user_id', auth()->id())->findOrFail($id);
        $request->update(['status' => 'cancelled']);
        return back()->with('success', 'Blood request removed successfully!');
    }

    public function becomeDonor()
    {
        $existingDonor = Donor::where('user_id', auth()->id())->first();
        $divisions = \App\Models\Division::all();

        // Pre-load districts/upazilas if editing existing donor
        $districts = $existingDonor && $existingDonor->division_id
            ? \App\Models\District::where('division_id', $existingDonor->division_id)->get()
            : collect();
        $upazilas = $existingDonor && $existingDonor->district_id
            ? \App\Models\Upazila::where('district_id', $existingDonor->district_id)->get()
            : collect();

        return view('blood.become-donor', compact('existingDonor', 'divisions', 'districts', 'upazilas'));
    }

    public function storeDonor(Request $request)
    {
        $validated = $request->validate([
            'blood_group' => 'required|string|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'gender' => 'required|in:male,female,other',
            'age' => 'required|integer|min:16|max:65',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'secondary_phone' => 'nullable|string|max:20',
            'last_donation_date' => 'nullable|date|before_or_equal:today',
            'is_phone_hidden' => 'nullable|boolean',
            'address' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'available';
        $validated['is_phone_hidden'] = $request->boolean('is_phone_hidden');

        Donor::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return redirect()->route('blood.index')->with('success', 'আপনি সফলভাবে ডোনার হিসেবে নিবন্ধিত হয়েছেন! ধন্যবাদ। 🎉');
    }
}
