<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donor;
use Illuminate\Support\Facades\Auth;

class DonorController extends Controller
{
    public function index()
    {
        $districtId = Auth::user()->district_id;
        $donors = Donor::whereHas('upazila', fn($q) => $q->where('district_id', $districtId))
            ->with(['user', 'upazila'])
            ->latest()
            ->paginate(15);

        return view('moderator.donors.index', compact('donors'));
    }

    public function edit(Donor $donor)
    {
        if ($donor->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        return view('moderator.donors.edit', compact('donor'));
    }

    public function update(Request $request, Donor $donor)
    {
        if ($donor->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $validated = $request->validate([
            'is_available' => 'required|boolean',
            'status' => 'required|in:active,inactive,blacklisted',
        ]);

        $donor->update($validated);

        return redirect()->route('moderator.donors.index')->with('success', 'Donor updated successfully.');
    }

    public function destroy(Donor $donor)
    {
        if ($donor->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $donor->delete();

        return redirect()->route('moderator.donors.index')->with('success', 'Donor removed.');
    }
}
