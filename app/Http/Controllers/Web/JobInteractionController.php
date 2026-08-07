<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobPost;
use App\Models\SavedJob;
use App\Models\JobReport;

class JobInteractionController extends Controller
{
    public function toggleSave(JobPost $job)
    {
        $saved = SavedJob::where('user_id', auth()->id())
            ->where('job_post_id', $job->id)
            ->first();

        if ($saved) {
            $saved->delete();
            return back()->with('success', 'Job removed from saved list.');
        } else {
            SavedJob::create([
                'user_id' => auth()->id(),
                'job_post_id' => $job->id,
            ]);
            return back()->with('success', 'Job saved successfully.');
        }
    }

    public function report(Request $request, JobPost $job)
    {
        $request->validate([
            'reason' => 'required|string|max:1000'
        ]);

        JobReport::create([
            'user_id' => auth()->id(),
            'job_post_id' => $job->id,
            'reason' => $request->reason,
        ]);

        return back()->with('success', 'Job reported successfully. Our team will review it.');
    }
}
