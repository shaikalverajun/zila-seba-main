<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donor;

class DonorController extends Controller
{
    public function search(Request $request)
    {
        $query = Donor::with(['user', 'upazila'])->where('status', 'available');

        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }

        if ($request->filled('district_id')) {
            $query->whereHas('upazila', function ($q) use ($request) {
                $q->where('district_id', $request->district_id);
            });
        }

        return response()->json($query->paginate(20));
    }
}
