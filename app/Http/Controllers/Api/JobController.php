<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\JobCategory;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPost::with(['category', 'district', 'upazila'])
            ->where('status', 'published');

        if ($request->has('category_id')) {
            $query->where('job_category_id', $request->category_id);
        }

        if ($request->has('district_id')) {
            $query->where('district_id', $request->district_id);
        }

        if ($request->has('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('company_name', 'like', '%' . $request->search . '%');
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->latest()->paginate(15)
        ]);
    }

    public function show($slug)
    {
        $job = JobPost::with(['category', 'district', 'upazila'])
            ->where('slug', $slug)
            ->firstOrFail();
            
        $job->increment('views_count');

        return response()->json(['status' => 'success', 'data' => $job]);
    }

    public function categories()
    {
        return response()->json([
            'status' => 'success',
            'data' => JobCategory::all()
        ]);
    }
}
