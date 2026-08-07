<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notice;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function index()
    {
        $districtId = Auth::user()->district_id;
        $notices = Notice::where('district_id', $districtId)
            ->latest()
            ->paginate(15);

        return view('moderator.notices.index', compact('notices'));
    }

    public function create()
    {
        return view('moderator.notices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $validated['district_id'] = Auth::user()->district_id;

        Notice::create($validated);

        return redirect()->route('moderator.notices.index')->with('success', 'Notice created successfully.');
    }

    public function edit(Notice $notice)
    {
        if ($notice->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        return view('moderator.notices.edit', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        if ($notice->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $notice->update($validated);

        return redirect()->route('moderator.notices.index')->with('success', 'Notice updated successfully.');
    }

    public function destroy(Notice $notice)
    {
        if ($notice->district_id !== Auth::user()->district_id) {
            abort(403);
        }

        $notice->delete();

        return redirect()->route('moderator.notices.index')->with('success', 'Notice deleted.');
    }
}
