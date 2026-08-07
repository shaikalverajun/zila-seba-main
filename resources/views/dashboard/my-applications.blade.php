@extends('layouts.dashboard')

@section('title', 'My Applications - Zila Seba')

@section('dashboard_content')
<div class="space-y-6">
    <section class="bg-white dark:bg-slate-900 p-6 md:p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm relative">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight flex items-center gap-3">
                <span class="bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 w-12 h-12 rounded-2xl flex items-center justify-center text-lg"><i class="fas fa-file-alt"></i></span>
                My Applications
            </h2>
        </div>

        @if($applications->count() > 0)
            <div class="space-y-4">
                @foreach($applications as $application)
                    <div class="bg-slate-50/50 dark:bg-slate-800/50 p-6 rounded-[1.5rem] border border-slate-100 dark:border-slate-700 hover:border-blue-200 dark:hover:border-blue-700 hover:shadow-lg hover:shadow-blue-500/5 transition-all group">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="flex items-start gap-4">
                                <div class="w-14 h-14 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden shrink-0">
                                    @if($application->jobPost->company_logo)
                                        <img src="{{ Storage::url($application->jobPost->company_logo) }}" class="w-full h-full object-contain p-2">
                                    @else
                                        <i class="fas fa-building text-slate-300 dark:text-slate-600 text-2xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('jobs.show', $application->jobPost->slug) }}" class="text-lg font-black text-slate-800 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ $application->jobPost->title }}</a>
                                    <p class="text-slate-500 dark:text-slate-400 font-semibold text-sm mt-1">{{ $application->jobPost->company_name }}</p>
                                    <p class="text-slate-400 dark:text-slate-500 text-xs font-medium mt-2 flex items-center gap-1.5">
                                        <i class="far fa-clock"></i> Applied on {{ $application->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="md:text-right flex flex-col md:items-end gap-3">
                                @php
                                    $statusColor = 'bg-slate-100 text-slate-700 border-slate-200';
                                    if ($application->status === 'pending') $statusColor = 'bg-amber-100 text-amber-700 border-amber-200';
                                    if ($application->status === 'reviewed') $statusColor = 'bg-blue-100 text-blue-700 border-blue-200';
                                    if ($application->status === 'shortlisted') $statusColor = 'bg-indigo-100 text-indigo-700 border-indigo-200';
                                    if ($application->status === 'interview') $statusColor = 'bg-purple-100 text-purple-700 border-purple-200';
                                    if ($application->status === 'accepted') $statusColor = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                                    if ($application->status === 'hired') $statusColor = 'bg-teal-100 text-teal-700 border-teal-200';
                                    if ($application->status === 'rejected') $statusColor = 'bg-rose-100 text-rose-700 border-rose-200';
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl text-xs font-black uppercase tracking-widest border shadow-sm {{ $statusColor }}">
                                    {{ $application->status }}
                                </span>
                                <a href="{{ route('jobs.show', $application->jobPost->slug) }}" class="text-[11px] font-bold text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 uppercase tracking-widest flex items-center gap-1 transition-colors">
                                    View Job <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $applications->links() }}
            </div>
        @else
            <div class="bg-slate-50/80 dark:bg-slate-800/80 p-12 rounded-[2rem] text-center border-2 border-dashed border-slate-200 dark:border-slate-700 flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-white dark:bg-slate-900 rounded-[1.5rem] shadow-sm flex items-center justify-center text-slate-300 dark:text-slate-600 text-4xl mb-5 border border-slate-100 dark:border-slate-800">📄</div>
                <h4 class="text-lg font-bold text-slate-800 dark:text-white mb-1">No applications yet</h4>
                <p class="text-slate-500 dark:text-slate-400 font-medium text-sm mb-5">You haven't applied for any jobs.</p>
                <a href="{{ route('jobs.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-md hover:bg-blue-700 transition-colors">Find Jobs</a>
            </div>
        @endif
    </section>
</div>
@endsection
