<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobPost;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobAppliedMail;
use App\Mail\JobApplicationReceivedMail;

class JobApplicationController extends Controller
{
    public function create(JobPost $job)
    {
        // Ensure job is published and not expired
        if ($job->status !== 'approved' || $job->application_deadline->endOfDay()->isPast()) {
            return redirect()->route('jobs.show', $job->slug)->with('error', 'This job is no longer accepting applications.');
        }

        // Check if already applied
        $hasApplied = JobApplication::where('user_id', auth()->id())
            ->where('job_post_id', $job->id)
            ->exists();

        if ($hasApplied) {
            return redirect()->route('jobs.show', $job->slug)->with('error', 'You have already applied for this position.');
        }

        return view('jobs.apply', compact('job', 'hasApplied'));
    }

    public function store(Request $request, JobPost $job)
    {
        if ($job->status !== 'approved' || $job->application_deadline->endOfDay()->isPast()) {
            return redirect()->route('jobs.show', $job->slug)->with('error', 'This job is no longer accepting applications.');
        }

        $existing = JobApplication::where('user_id', auth()->id())
            ->where('job_post_id', $job->id)
            ->first();

        if ($existing) {
            return redirect()->route('jobs.show', $job->slug)->with('error', 'You have already applied for this position.');
        }

        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120', // Max 5MB
            'portfolio_link' => 'nullable|url|max:255',
            'cover_letter' => 'nullable|string',
            'terms' => 'accepted'
        ]);

        $cvPath = $request->file('cv')->store('job_applications/cvs', 'public');

        $application = JobApplication::create([
            'job_post_id' => $job->id,
            'user_id' => auth()->id(),
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'cv_path' => $cvPath,
            'portfolio_link' => $validated['portfolio_link'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'status' => 'pending'
        ]);

        // Send email notification to job owner (employer)
        try {
            Mail::to($job->user->email)->send(new JobApplicationReceivedMail($application));
            if (class_exists(\App\Notifications\NewJobApplicationNotification::class)) {
                $job->user->notify(new \App\Notifications\NewJobApplicationNotification($application));
            }
        } catch (\Exception $e) {
            // Log error but continue
            \Log::error('Job application employer email failed: ' . $e->getMessage());
        }

        return redirect()->route('jobs.apply.success', $job)->with('success', 'Application submitted successfully!');
    }

    public function success(JobPost $job)
    {
        return view('jobs.apply-success', compact('job'));
    }

    public function index(JobPost $job)
    {
        if ($job->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) {
            abort(403, 'Unauthorized action.');
        }

        $applications = $job->applications()->with('user')->latest()->paginate(15);

        return view('jobs.applications', compact('job', 'applications'));
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $application->load('jobPost');
        if ($application->jobPost->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,shortlisted,interview,accepted,rejected,hired',
        ]);

        $application->update([
            'status' => $validated['status'],
        ]);

        try {
            if (class_exists(\App\Notifications\JobApplicationStatusUpdatedNotification::class)) {
                $application->user->notify(new \App\Notifications\JobApplicationStatusUpdatedNotification($application));
            }
        } catch (\Exception $e) {
            \Log::error('Job application status notification failed: ' . $e->getMessage());
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $application->status,
                'message' => 'Application status updated successfully!'
            ]);
        }

        return back()->with('success', 'Application status updated successfully!');
    }

    public function receivedRequests(Request $request)
    {
        $user = auth()->user();
        
        $query = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['user.district.division', 'user.upazila', 'jobPost']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('jobPost', function($qj) use ($search) {
                      $qj->where('title', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('job_post_id') && $request->job_post_id !== 'all') {
            $query->where('job_post_id', $request->job_post_id);
        }

        $applications = $query->latest()->paginate(10)->withQueryString();
        $myJobs = JobPost::where('user_id', $user->id)->get();

        // Calculate Statistics
        $totalApplications = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();
        
        $pendingCount = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'pending')->count();
        
        $reviewedCount = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'reviewed')->count();
        
        $shortlistedCount = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'shortlisted')->count();

        $interviewCount = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'interview')->count();
        
        $acceptedCount = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'accepted')->count();
        
        $rejectedCount = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'rejected')->count();
        
        $hiredCount = JobApplication::whereHas('jobPost', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'hired')->count();

        $statistics = [
            'total' => $totalApplications,
            'pending' => $pendingCount,
            'reviewed' => $reviewedCount,
            'shortlisted' => $shortlistedCount,
            'interview' => $interviewCount,
            'accepted' => $acceptedCount,
            'rejected' => $rejectedCount,
            'hired' => $hiredCount,
        ];

        if ($request->ajax()) {
            return view('dashboard.job-requests-list', compact('applications'))->render();
        }

        return view('dashboard.job-requests', compact('applications', 'myJobs', 'statistics'));
    }

    public function myApplications()
    {
        $applications = JobApplication::where('user_id', auth()->id())
            ->with('jobPost.user')
            ->latest()
            ->paginate(10);
            
        return view('dashboard.my-applications', compact('applications'));
    }
}
