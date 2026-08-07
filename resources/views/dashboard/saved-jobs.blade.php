@extends('layouts.dashboard')

@section('title', 'Saved Jobs - Zila Seba')

@section('dashboard_content')
<div class="space-y-8">
    <div class="space-y-1">
        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Saved Jobs</h1>
        <p class="text-slate-500 font-medium">Job listings you have saved for later from the Job Portal.</p>
    </div>

    @if($jobs->count() > 0)
        <div class="grid grid-cols-1 gap-6">
            @foreach($jobs as $job)
                <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm flex items-center justify-between group hover:border-primary transition">
                    <div class="flex items-center space-x-6">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center overflow-hidden border border-slate-100">
                            @if($job->company_logo)
                                <img src="{{ Storage::url($job->company_logo) }}" class="w-full h-full object-contain">
                            @else
                                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-lg leading-tight group-hover:text-primary transition">
                                <a href="{{ route('jobs.show', $job->slug) }}">{{ $job->title }}</a>
                            </h4>
                            <p class="text-sm text-slate-500 font-medium mt-1">{{ $job->company_name }} • {{ $job->job_type }}</p>
                        </div>
                    </div>
                    <div class="text-right flex items-center space-x-6">
                        <div class="hidden md:block">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Deadline</p>
                            <p class="font-black text-slate-700">{{ \Carbon\Carbon::parse($job->application_deadline)->format('d M, Y') }}</p>
                        </div>
                        <a href="{{ route('jobs.show', $job->slug) }}" class="bg-slate-100 hover:bg-primary hover:text-white text-slate-700 px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition">
                            View Job
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $jobs->links() }}
        </div>
    @else
        <div class="bg-white p-16 rounded-3xl text-center border border-slate-100 shadow-sm max-w-2xl mx-auto space-y-6">
            <div class="w-24 h-24 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center mx-auto border border-slate-100 shadow-inner">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
            </div>
            <div class="space-y-2">
                <h3 class="text-2xl font-black text-slate-800 tracking-tight">No Saved Jobs</h3>
                <p class="text-slate-400 max-w-sm mx-auto leading-relaxed">You haven't saved any job listings yet. Browse the Job Portal and bookmark jobs to apply later.</p>
            </div>
            <div class="pt-4">
                <a href="{{ route('jobs.index') }}" class="inline-block bg-primary hover:bg-secondary text-white px-8 py-4 rounded-xl font-black text-sm transition shadow-lg shadow-primary/20">
                    Browse Jobs
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
