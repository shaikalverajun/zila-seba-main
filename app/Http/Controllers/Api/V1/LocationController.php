<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function divisions()
    {
        return response()->json(Division::all());
    }

    public function districts(Request $request)
    {
        $query = District::query();
        if ($request->has('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        return response()->json($query->get());
    }

    public function upazilas(Request $request)
    {
        $query = Upazila::query();
        if ($request->has('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        return response()->json($query->get());
    }
}
