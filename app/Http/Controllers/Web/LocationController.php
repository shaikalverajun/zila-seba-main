<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $divisions = Division::with(['districts.upazilas'])->orderBy('name')->get();
        return view('location.select', compact('divisions'));
    }

    public function set(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'nullable|exists:upazilas,id'
        ]);

        $district = District::find($request->district_id);
        
        $data = [
            'division_id' => $district->division_id,
            'division_name' => $district->division->name,
            'district_id' => $district->id,
            'district_name' => $district->name,
        ];

        if ($request->upazila_id) {
            $upazila = Upazila::find($request->upazila_id);
            $data['upazila_id'] = $upazila->id;
            $data['upazila_name'] = $upazila->name;
        }
        
        session($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->intended('/');
    }

    public function getDivisions()
    {
        return response()->json(Division::orderBy('name')->get());
    }

    public function getDistricts($divisionId)
    {
        return response()->json(District::where('division_id', $divisionId)->orderBy('name')->get());
    }

    public function getUpazilas($districtId)
    {
        return response()->json(Upazila::where('district_id', $districtId)->orderBy('name')->get());
    }
}
