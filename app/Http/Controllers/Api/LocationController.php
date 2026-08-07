<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function divisions()
    {
        return response()->json(['status' => 'success', 'data' => Division::all()]);
    }

    public function districts(Request $request)
    {
        $query = District::query();
        if ($request->has('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        return response()->json(['status' => 'success', 'data' => $query->get()]);
    }

    public function upazilas(Request $request)
    {
        $query = Upazila::query();
        if ($request->has('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        return response()->json(['status' => 'success', 'data' => $query->get()]);
    }
}
