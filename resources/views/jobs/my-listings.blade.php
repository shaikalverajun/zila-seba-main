@extends('layouts.dashboard')

@section('title', 'My Job Listings - Zila Seba')

@section('dashboard_content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">My Job Listings</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage your job openings and track their approval status.</p>
        </div>
        <a href="{{ route('jobs.create') }}" class="bg-primary hover:bg-primary/90 text-white px-6 py-2.5 rounded-xl font-bold shadow-md shadow-primary/20 transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Post New Job
        </a>
    </div>

    @if($jobs->count() > 0)
        <div class="grid grid-cols-1 gap-4">
            @foreach($jobs as $job)
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="flex items-start md:items-center gap-5">
                        <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">
                            💼
                        </div>
                        <div>
                            <div class="flex items-center gap-3 mb-1">
                                <h3 class="font-bold text-slate-800 dark:text-white text-lg">{{ $job->title }}</h3>
                                @if($job->status === 'approved')
                                    <span class="bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">Approved</span>
                                @elseif($job->status === 'pending_review')
                                    <span class="bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">Pending Review</span>
                                @elseif($job->status === 'rejected')
                                    <span class="bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-400 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">Rejected</span>
                                @elseif($job->status === 'suspended')
                                    <span class="bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">Suspended</span>
                                @else
                                    <span class="bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">{{ $job->status }}</span>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-3 text-sm text-slate-500 dark:text-slate-400">
                                <span class="flex items-center gap-1"><i class="fas fa-building text-slate-400"></i> {{ $job->company_name }}</span>
                                <span class="w-1 h-1 bg-slate-300 dark:bg-slate-700 rounded-full"></span>
                                <span class="flex items-center gap-1"><i class="fas fa-map-marker-alt text-slate-400"></i> {{ $job->district->name ?? 'N/A' }}</span>
                                <span class="w-1 h-1 bg-slate-300 dark:bg-slate-700 rounded-full"></span>
                                <span class="flex items-center gap-1"><i class="fas fa-clock text-slate-400"></i> Ends: {{ $job->application_deadline->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <a href="{{ route('jobs.applications', $job->id) }}" class="flex-1 md:flex-none text-center px-4 py-2 bg-indigo-50 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-400 rounded-xl font-bold hover:bg-indigo-100 dark:hover:bg-indigo-500/30 transition text-sm">
                            Applications ({{ $job->applications()->count() }})
                        </a>
                        
                        <!-- Dropdown Actions -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" class="p-2 bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                <i class="fas fa-ellipsis-v w-5"></i>
                            </button>
                            <div x-show="open" x-transition.opacity.scale.95 class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 z-50" x-cloak>
                                @if($job->status === 'pending_review' || $job->status === 'rejected')
                                    <a href="{{ route('jobs.edit', $job->id) }}" class="flex items-center gap-3 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700">
                                        <i class="fas fa-edit text-slate-400 w-4"></i> Edit Draft
                                    </a>
                                @endif
                                
                                <form action="{{ route('jobs.duplicate', $job->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700">
                                        <i class="fas fa-copy text-slate-400 w-4"></i> Duplicate
                                    </button>
                                </form>
                                
                                @if($job->status === 'approved')
                                    <div class="px-4 py-2 text-[10px] leading-tight text-slate-400 dark:text-slate-500 border-t border-slate-100 dark:border-slate-700 mt-1 pt-2">
                                        Approved jobs cannot be edited. Duplicate to submit changes.
                                    </div>
                                @endif
                                
                                <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job listing?');" class="border-t border-slate-100 dark:border-slate-700 mt-1 pt-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm font-semibold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-500/10">
                                        <i class="fas fa-trash-alt w-4"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    @else
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] p-16 text-center shadow-sm border border-slate-100 dark:border-slate-800">
            <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 text-slate-300 rounded-full flex items-center justify-center text-3xl mx-auto mb-6">💼</div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">No Listings Found</h3>
            <p class="text-slate-500 dark:text-slate-400 mb-8 text-sm">You haven't posted any job opportunities yet.</p>
            <a href="{{ route('jobs.create') }}" class="inline-flex items-center gap-2 bg-primary text-white px-8 py-3 rounded-xl font-bold shadow-md shadow-primary/20 hover:bg-primary/90 transition-all">
                <i class="fas fa-plus"></i> Post Job Listing
            </a>
        </div>
    @endif
</div>
@endsection
