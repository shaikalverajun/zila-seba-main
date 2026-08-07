@extends('layouts.app')

@section('title', 'Applications for ' . $job->title . ' - Zila Seba')

@section('content')
<div class="bg-slate-50 min-h-screen pt-20 pb-12">
    <div class="container mx-auto px-4">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 space-y-6 md:space-y-0">
            <div>
                <a href="{{ route('jobs.my-listings') }}" class="text-primary hover:underline text-sm font-bold flex items-center space-x-2 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back to My Listings</span>
                </a>
                <h1 class="text-4xl font-black text-slate-800 tracking-tight">Applications</h1>
                <p class="text-slate-500 mt-1">Review applicant details for <span class="font-bold text-slate-700">{{ $job->title }}</span></p>
            </div>
            
            <div class="bg-white px-6 py-3 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-3 text-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-slate-600 font-bold">Total Applicants: {{ $applications->total() }}</span>
            </div>
        </div>

        @if($applications->count() > 0)
            <div class="grid grid-cols-1 gap-6">
                @foreach($applications as $application)
                    <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        
                        <!-- Left section: Applicant basic info -->
                        <div class="flex items-center space-x-6">
                            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center font-bold text-xl uppercase">
                                {{ substr($application->user->name ?? $application->email, 0, 2) }}
                            </div>
                            <div>
                                <h3 class="font-black text-slate-800 text-xl">{{ $application->user->name ?? 'Guest User' }}</h3>
                                <div class="flex flex-wrap items-center gap-4 mt-2 text-sm text-slate-500">
                                    <span class="flex items-center space-x-1.5">
                                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.25v11.5a2.25 2.25 0 0 1-2.25 2.25H4.5a2.25 2.25 0 0 1-2.25-2.25V6.25m19.5 0A2.25 2.25 0 0 0 19.5 4H4.5a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.225a3 3 0 0 1-3 3H7.5a3 3 0 0 1-3-3V6.25m18 0l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                        <span>{{ $application->email }}</span>
                                    </span>
                                    <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                                    <span class="flex items-center space-x-1.5">
                                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.824-1.802-5.137-4.116-6.938-6.939l1.293-.97c.362-.271.528-.733.417-1.173L6.763 3.42C6.637 2.92 6.188 2.5 5.67 2.5H4.25a2.25 2.25 0 0 0-2.25 2.25v2z" />
                                        </svg>
                                        <span>{{ $application->phone }}</span>
                                    </span>
                                    <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                                    <span class="flex items-center space-x-1.5">
                                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                                        </svg>
                                        <span>Applied {{ $application->created_at->diffForHumans() }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Middle section: CV & Portfolio links -->
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ Storage::url($application->cv_path) }}" target="_blank" class="inline-flex items-center space-x-2 bg-indigo-550 bg-indigo-600 text-white px-5 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Download CV</span>
                            </a>

                            @if($application->portfolio_link)
                                <a href="{{ $application->portfolio_link }}" target="_blank" class="inline-flex items-center space-x-2 bg-slate-100 text-slate-600 px-5 py-3 rounded-xl font-bold hover:bg-slate-200 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    <span>Portfolio</span>
                                </a>
                            @endif
                        </div>

                        <!-- Right section: Status & Action -->
                        <div class="flex items-center space-x-4 border-t lg:border-t-0 pt-4 lg:pt-0">
                            <div>
                                <form action="{{ route('jobs.applications.update-status', $application->id) }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="status-{{ $application->id }}" class="text-xs font-black text-slate-400 uppercase tracking-wider block mr-1">Status</label>
                                    <select name="status" id="status-{{ $application->id }}" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-slate-700 rounded-xl px-4 py-2 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-primary">
                                        <option value="pending" {{ $application->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="reviewed" {{ $application->status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                        <option value="accepted" {{ $application->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </form>
                            </div>

                            <div>
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                        'reviewed' => 'bg-blue-50 text-blue-600 border-blue-100',
                                        'accepted' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'rejected' => 'bg-rose-50 text-rose-600 border-rose-100',
                                    ];
                                @endphp
                                <span class="inline-block px-4 py-2 border rounded-xl text-sm font-black uppercase tracking-wider {{ $statusColors[$application->status] ?? $statusColors['pending'] }}">
                                    {{ $application->status }}
                                </span>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $applications->links() }}
            </div>
        @else
            <div class="bg-white rounded-[3rem] p-16 text-center shadow-xl shadow-slate-200/50 border border-slate-100">
                <div class="w-24 h-24 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-6 border border-slate-100 shadow-inner">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">No Applications Yet</h3>
                <p class="text-slate-500 mb-8 font-medium">When candidates apply to your job post, their details and CV will appear right here.</p>
                <a href="{{ route('jobs.my-listings') }}" class="inline-flex items-center space-x-3 bg-slate-900 text-white px-10 py-5 rounded-[2rem] font-black shadow-xl shadow-slate-200 hover:bg-primary transition-all">
                    <span>Back to My Listings</span>
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
