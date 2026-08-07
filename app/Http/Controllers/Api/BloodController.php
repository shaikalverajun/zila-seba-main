<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodController extends Controller
{
    public function searchDonors(Request $request)
    {
        $query = Donor::with(['user', 'upazila'])
            ->where('status', 'available');

        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }

        if ($request->filled('upazila_id')) {
            $query->where('upazila_id', $request->upazila_id);
        }

        return response()->json(['status' => 'success', 'data' => $query->paginate(20)]);
    }

    public function bloodRequests()
    {
        $requests = BloodRequest::with(['upazila', 'user'])
            ->where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('required_date')
                  ->orWhere('required_date', '>=', now()->toDateString());
            })
            ->latest()
            ->paginate(15);
            
        return response()->json(['status' => 'success', 'data' => $requests]);
    }

    public function storeBloodRequest(Request $request)
    {
        $request->validate([
            'blood_group' => 'required|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'hospital_name' => 'required|string',
            'upazila_id' => 'required|exists:upazilas,id',
            'contact_phone' => 'required|string',
            'urgency' => 'required|in:normal,critical',
        ]);

        $bloodRequest = BloodRequest::create([
            'user_id' => Auth::id(),
            'blood_group' => $request->blood_group,
            'hospital_name' => $request->hospital_name,
            'upazila_id' => $request->upazila_id,
            'contact_phone' => $request->contact_phone,
            'urgency' => $request->urgency,
            'status' => 'open',
        ]);

        return response()->json(['status' => 'success', 'data' => $bloodRequest], 201);
    }

    public function registerDonor(Request $request)
    {
        $request->validate([
            'blood_group' => 'required|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'upazila_id' => 'required|exists:upazilas,id',
            'status' => 'required|in:available,unavailable',
        ]);

        $donor = Donor::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'blood_group' => $request->blood_group,
                'upazila_id' => $request->upazila_id,
                'status' => $request->status,
                'last_donation_date' => $request->last_donation_date,
            ]
        );

        return response()->json(['status' => 'success', 'data' => $donor]);
    }
}
