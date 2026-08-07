<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\JobCategory;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPost::with(['category', 'district', 'upazila', 'applications'])
            ->where('status', 'approved');

        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        } elseif (!$request->filled('division_id') && session()->has('district_id')) {
            $query->where('district_id', session('district_id'));
        }

        if ($request->filled('upazila_id')) {
            $query->where('upazila_id', $request->upazila_id);
        }

        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        if ($request->filled('experience')) {
            $query->where('experience_required', 'like', "%{$request->experience}%");
        }

        if ($request->filled('is_featured')) {
            $query->where('is_featured', true);
        }

        $jobs = $query->latest()->paginate(10);
        
        $categories = JobCategory::withCount(['jobs' => function ($q) {
            $q->where('status', 'approved');
        }])->get();

        $totalJobs = JobPost::where('status', 'approved')->count();
        $totalCompanies = JobPost::where('status', 'approved')->distinct('company_name')->count('company_name');
        $totalDistricts = JobPost::where('status', 'approved')->distinct('district_id')->count('district_id');
        if ($totalDistricts == 0) {
            $totalDistricts = \App\Models\District::count();
        }
        $totalApplications = \App\Models\JobApplication::count();

        return view('jobs.index', compact('jobs', 'categories', 'totalJobs', 'totalCompanies', 'totalDistricts', 'totalApplications'));
    }

    public function show($slug)
    {
        $job = JobPost::with(['category', 'district', 'upazila'])
            ->where('slug', $slug)
            ->firstOrFail();

        $job->increment('views_count');

        return view('jobs.show', compact('job'));
    }

    public function create()
    {
        $categories = JobCategory::all();
        $divisions = \App\Models\Division::all();
        return view('jobs.create', compact('categories', 'divisions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_category_id' => 'required|string',
            'new_category_name' => 'required_if:job_category_id,new|nullable|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'description' => 'required|string',
            'employment_status' => 'required|string',
            'education_required' => 'required|string|max:255',
            'experience_required' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'is_urgent' => 'nullable|boolean',
            'application_deadline' => 'required|date|after:today',
            'apply_link' => 'nullable|url',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
            'requires_cv' => 'nullable|boolean',
        ]);

        $jobCategoryId = $validated['job_category_id'];
        if ($jobCategoryId === 'new') {
            $newCategoryName = trim($request->new_category_name);
            $slug = \Illuminate\Support\Str::slug($newCategoryName);
            
            $category = JobCategory::where('slug', $slug)->orWhere('name', 'like', $newCategoryName)->first();
            if (!$category) {
                $category = JobCategory::create([
                    'name' => $newCategoryName,
                    'bn_name' => $newCategoryName,
                    'slug' => $slug,
                ]);
            }
            $jobCategoryId = $category->id;
        } else {
            $exists = JobCategory::where('id', $jobCategoryId)->exists();
            if (!$exists) {
                return back()->withErrors(['job_category_id' => 'The selected category is invalid.'])->withInput();
            }
        }

        $job = JobPost::create([
            'user_id' => auth()->id(),
            'job_category_id' => $jobCategoryId,
            'division_id' => $validated['division_id'],
            'district_id' => $validated['district_id'],
            'upazila_id' => $validated['upazila_id'],
            'title' => $validated['title'],
            'slug' => \Illuminate\Support\Str::slug($validated['title'] . '-' . time()),
            'company_name' => $validated['company_name'],
            'description' => $validated['description'],
            'employment_status' => $validated['employment_status'],
            'education_required' => $validated['education_required'] ?? null,
            'experience_required' => $validated['experience_required'] ?? null,
            'salary_range' => $validated['salary_range'],
            'is_urgent' => $validated['is_urgent'] ?? false,
            'application_deadline' => $validated['application_deadline'],
            'apply_link' => $validated['apply_link'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'requires_cv' => $validated['requires_cv'] ?? false,
            'status' => 'pending_review'
        ]);

        try {
            $admins = \App\Models\User::where('role', 'admin')->get();
            \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\NewJobPostedNotification($job));
        } catch (\Exception $e) {
            \Log::error('New Job Notification failed: ' . $e->getMessage());
        }

        return redirect('/jobs/my-listings')->with('success', 'Job posted successfully! It is pending admin review.');
    }

    public function edit(JobPost $job)
    {
        if ($job->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);
        if ($job->status === 'approved') {
            return redirect()->route('jobs.my-listings')->with('error', 'Approved jobs cannot be edited. Please duplicate to make changes.');
        }

        $categories = JobCategory::all();
        $divisions = \App\Models\Division::all();
        return view('jobs.edit', compact('job', 'categories', 'divisions'));
    }

    public function update(Request $request, JobPost $job)
    {
        if ($job->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);
        if ($job->status === 'approved') {
            return redirect()->route('jobs.my-listings')->with('error', 'Approved jobs cannot be edited.');
        }

        $validated = $request->validate([
            'job_category_id' => 'required|string',
            'new_category_name' => 'required_if:job_category_id,new|nullable|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'description' => 'required|string',
            'employment_status' => 'required|string',
            'education_required' => 'required|string|max:255',
            'experience_required' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'is_urgent' => 'nullable|boolean',
            'application_deadline' => 'required|date',
            'apply_link' => 'nullable|url',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
            'requires_cv' => 'nullable|boolean',
        ]);

        $jobCategoryId = $validated['job_category_id'];
        if ($jobCategoryId === 'new') {
            $newCategoryName = trim($request->new_category_name);
            $slug = \Illuminate\Support\Str::slug($newCategoryName);
            
            $category = JobCategory::where('slug', $slug)->orWhere('name', 'like', $newCategoryName)->first();
            if (!$category) {
                $category = JobCategory::create([
                    'name' => $newCategoryName,
                    'bn_name' => $newCategoryName,
                    'slug' => $slug,
                ]);
            }
            $jobCategoryId = $category->id;
        } else {
            $exists = JobCategory::where('id', $jobCategoryId)->exists();
            if (!$exists) {
                return back()->withErrors(['job_category_id' => 'The selected category is invalid.'])->withInput();
            }
        }

        $job->update([
            'job_category_id' => $jobCategoryId,
            'division_id' => $validated['division_id'],
            'district_id' => $validated['district_id'],
            'upazila_id' => $validated['upazila_id'],
            'title' => $validated['title'],
            'company_name' => $validated['company_name'],
            'description' => $validated['description'],
            'employment_status' => $validated['employment_status'],
            'education_required' => $validated['education_required'] ?? null,
            'experience_required' => $validated['experience_required'] ?? null,
            'salary_range' => $validated['salary_range'],
            'is_urgent' => $validated['is_urgent'] ?? false,
            'application_deadline' => $validated['application_deadline'],
            'apply_link' => $validated['apply_link'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'requires_cv' => $validated['requires_cv'] ?? false,
            'status' => 'pending_review', // Reset status if edited after rejection
        ]);

        return redirect('/jobs/my-listings')->with('success', 'Job updated successfully! It is pending admin review.');
    }

    public function duplicate(JobPost $job)
    {
        if ($job->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);

        $newJob = $job->replicate();
        $newJob->title = $newJob->title . ' (Copy)';
        $newJob->slug = \Illuminate\Support\Str::slug($newJob->title . '-' . time());
        $newJob->status = 'pending_review';
        $newJob->views_count = 0;
        $newJob->save();

        return redirect()->route('jobs.my-listings')->with('success', 'Job duplicated successfully. You can now edit the draft.');
    }

    public function destroy(JobPost $job)
    {
        if ($job->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) abort(403);
        $job->delete();
        return redirect()->route('jobs.my-listings')->with('success', 'Job post deleted successfully.');
    }

    public function myListings()
    {
        $jobs = JobPost::where('user_id', auth()->id())
            ->with(['category', 'district'])
            ->latest()
            ->paginate(12);
        return view('jobs.my-listings', compact('jobs'));
    }
}
