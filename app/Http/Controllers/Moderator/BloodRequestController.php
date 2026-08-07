<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BloodRequest;
use Illuminate\Support\Facades\Auth;

class BloodRequestController extends Controller
{
    public function index()
    {
        $districtId = Auth::user()->district_id;
        $requests = BloodRequest::whereHas('upazila', fn($q) => $q->where('district_id', $districtId))
            ->with(['user', 'upazila'])
            ->latest()
            ->paginate(15);

        return view('moderator.blood-requests.index', compact('requests'));
    }

    public function edit(BloodRequest $blood_request)
    {
        if ($blood_request->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        return view('moderator.blood-requests.edit', compact('blood_request'));
    }

    public function update(Request $request, BloodRequest $blood_request)
    {
        if ($blood_request->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:open,fulfilled,cancelled',
        ]);

        $blood_request->update($validated);

        return redirect()->route('moderator.blood-requests.index')->with('success', 'Request updated successfully.');
    }

    public function destroy(BloodRequest $blood_request)
    {
        if ($blood_request->upazila->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $blood_request->delete();

        return redirect()->route('moderator.blood-requests.index')->with('success', 'Request deleted.');
    }
}
