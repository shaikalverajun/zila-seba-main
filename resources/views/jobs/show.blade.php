@extends('layouts.app')

@section('title', $job->title . ' - ' . $job->company_name . ' | Zila Seba Jobs')

@section('content')
<div class="bg-slate-50 min-h-screen pb-20 font-sans">
    
    <!-- Hero Header with Glassmorphism and Gradients -->
    <div class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 pt-12 pb-24 md:pt-20 md:pb-32 border-b border-slate-800 overflow-hidden">
        <!-- Background Decorative Blobs -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-500/20 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-emerald-500/10 rounded-full blur-[80px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row gap-8 items-start md:items-center">
                
                <!-- Company Logo -->
                <div class="w-28 h-28 bg-white/95 backdrop-blur-xl p-3 rounded-[1.5rem] shadow-[0_10px_40px_rgba(0,0,0,0.3)] border border-white/10 flex-shrink-0 flex items-center justify-center relative group overflow-hidden transition-all duration-500 hover:shadow-indigo-500/20 hover:-translate-y-1">
                    @if($job->company_logo)
                        <img src="{{ Storage::url($job->company_logo) }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-slate-50 rounded-xl flex items-center justify-center text-slate-300 font-black text-4xl">{{ substr($job->company_name, 0, 1) }}</div>
                    @endif
                </div>
                
                <!-- Job Title & Meta Information -->
                <div class="flex-1 space-y-4 text-white">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-3xl md:text-5xl font-black tracking-tight leading-tight">{{ $job->title }}</h1>
                            <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm backdrop-blur-md">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                            @if($job->is_urgent)
                            <span class="bg-rose-500/10 text-rose-400 border border-rose-500/30 text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm backdrop-blur-md">
                                <i class="fas fa-bolt"></i> Urgent Hiring
                            </span>
                            @endif
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-y-3 gap-x-6 text-sm font-medium text-slate-300">
                            <span class="flex items-center gap-2 hover:text-white transition cursor-pointer text-slate-200">
                                <i class="far fa-building text-slate-400"></i> {{ $job->company_name }}
                            </span>
                            <span class="flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-emerald-400"></i> 
                                {{ $job->upazila?->name ?? 'Location N/A' }}{{ $job->district ? ', ' . $job->district->name : '' }}
                            </span>
                            <span class="flex items-center gap-2 text-indigo-300 bg-indigo-500/10 px-2.5 py-1 rounded-md border border-indigo-500/20">
                                <i class="fas fa-briefcase"></i> {{ $job->employment_status }}
                            </span>
                            <span class="flex items-center gap-2">
                                <i class="far fa-clock text-slate-400"></i> Posted {{ $job->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="max-w-7xl mx-auto px-6 -mt-20 md:-mt-16 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Column: Job Details -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- Quick Overview Stats Card -->
                <div class="bg-white/90 backdrop-blur-xl p-8 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-white flex flex-wrap gap-8 justify-between items-center transition-all hover:shadow-[0_20px_40px_rgb(0,0,0,0.08)]">
                    <div class="space-y-1.5 flex-1 min-w-[120px]">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1.5"><i class="fas fa-money-bill-wave text-emerald-500 text-sm"></i> Salary Range</p>
                        <p class="text-[1.1rem] font-black text-slate-800 truncate" title="{{ $job->salary_range ?: 'Negotiable' }}">{{ $job->salary_range ?: 'Negotiable' }}</p>
                    </div>
                    <div class="w-px h-12 bg-slate-100 hidden md:block"></div>
                    <div class="space-y-1.5 flex-1 min-w-[120px]">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1.5"><i class="fas fa-calendar-alt text-indigo-500 text-sm"></i> Deadline</p>
                        <p class="text-[1.1rem] font-black text-red-600 truncate">{{ $job->application_deadline->format('d M, Y') }}</p>
                    </div>
                    <div class="w-px h-12 bg-slate-100 hidden md:block"></div>
                    <div class="space-y-1.5 flex-1 min-w-[120px]">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1.5"><i class="fas fa-graduation-cap text-amber-500 text-sm"></i> Education</p>
                        <p class="text-[1.1rem] font-black text-slate-800 truncate" title="{{ $job->education_required ?: 'N/A' }}">{{ $job->education_required ?: 'N/A' }}</p>
                    </div>
                    <div class="w-px h-12 bg-slate-100 hidden md:block"></div>
                    <div class="space-y-1.5 flex-1 min-w-[120px]">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1.5"><i class="fas fa-chart-line text-blue-500 text-sm"></i> Experience</p>
                        <p class="text-[1.1rem] font-black text-slate-800 truncate" title="{{ $job->experience_required ?: 'Any' }}">{{ $job->experience_required ?: 'Any' }}</p>
                    </div>
                </div>

                <!-- Job Description Card -->
                <div class="bg-white p-8 md:p-10 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100/80 space-y-6 relative overflow-hidden group hover:border-indigo-100 transition-colors">
                    <div class="absolute top-0 left-0 w-2 h-full bg-indigo-500"></div>
                    <h3 class="text-2xl font-black text-slate-900 flex items-center gap-3">
                        <span class="bg-indigo-50 text-indigo-600 w-10 h-10 rounded-xl flex items-center justify-center"><i class="fas fa-align-left"></i></span>
                        Job Description
                    </h3>
                    <div class="prose prose-slate prose-lg max-w-none break-words text-slate-600 leading-relaxed prose-headings:font-bold prose-headings:text-slate-800 prose-a:text-indigo-600 prose-p:mb-4">
                        {!! $job->description !!}
                    </div>
                </div>

                <!-- Requirements Card -->
                @if($job->requirements)
                <div class="bg-white p-8 md:p-10 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100/80 space-y-6 relative overflow-hidden hover:border-emerald-100 transition-colors">
                    <div class="absolute top-0 left-0 w-2 h-full bg-emerald-500"></div>
                    <h3 class="text-2xl font-black text-slate-900 flex items-center gap-3">
                        <span class="bg-emerald-50 text-emerald-600 w-10 h-10 rounded-xl flex items-center justify-center"><i class="fas fa-tasks"></i></span>
                        Requirements & Skills
                    </h3>
                    <div class="prose prose-slate prose-lg max-w-none break-words text-slate-600 leading-relaxed prose-li:marker:text-emerald-500">
                        {!! $job->requirements !!}
                    </div>
                </div>
                @endif

                <!-- Benefits Card -->
                @if($job->benefits)
                <div class="bg-white p-8 md:p-10 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100/80 space-y-6 relative overflow-hidden hover:border-pink-100 transition-colors">
                    <div class="absolute top-0 left-0 w-2 h-full bg-pink-500"></div>
                    <h3 class="text-2xl font-black text-slate-900 flex items-center gap-3">
                        <span class="bg-pink-50 text-pink-600 w-10 h-10 rounded-xl flex items-center justify-center"><i class="fas fa-gift"></i></span>
                        Benefits & Perks
                    </h3>
                    <div class="prose prose-slate prose-lg max-w-none break-words text-slate-600 leading-relaxed prose-li:marker:text-pink-500">
                        {!! $job->benefits !!}
                    </div>
                </div>
                @endif
                
            </div>

            <!-- Right Column: Sticky Sidebar -->
            <div class="lg:col-span-4 space-y-8">
                
                <div class="sticky top-24 space-y-8">
                    
                    <!-- Sticky Apply Panel -->
                    <div class="bg-gradient-to-br from-indigo-600 to-indigo-900 p-8 rounded-[2rem] shadow-[0_20px_50px_rgba(79,70,229,0.3)] text-white relative overflow-hidden border border-indigo-500/30">
                        <!-- Glass shine overlay -->
                        <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                        
                        <div class="relative z-10 space-y-6">
                            <div>
                                <h3 class="text-2xl font-black mb-2">Ready to Apply?</h3>
                                <p class="text-indigo-100 text-sm font-medium leading-relaxed">Don't miss out! Submit your application before the deadline on <strong class="text-white">{{ $job->application_deadline->format('d M, Y') }}</strong>.</p>
                            </div>
                            <div class="space-y-3.5 pt-2">
                                @php
                                    $hasApplied = false;
                                    if(auth()->check()) {
                                        $hasApplied = \App\Models\JobApplication::where('user_id', auth()->id())
                                            ->where('job_post_id', $job->id)
                                            ->exists();
                                    }
                                @endphp

                                @if(auth()->check() && $job->user_id === auth()->id())
                                    @if($job->status !== 'approved')
                                    <div class="mb-3 w-full bg-amber-500/20 text-amber-100 py-3 rounded-xl font-bold text-center border border-amber-500/30 flex items-center justify-center gap-2 backdrop-blur-md text-sm">
                                        <i class="fas fa-info-circle text-amber-400"></i> Status: {{ ucwords(str_replace('_', ' ', $job->status)) }}
                                    </div>
                                    @endif
                                    <a href="{{ route('jobs.edit', $job->id) }}" class="w-full bg-white text-indigo-700 hover:bg-indigo-50 py-4 rounded-xl font-bold text-center border border-white/20 flex items-center justify-center gap-2 backdrop-blur-md transition-all shadow-xl">
                                        <i class="fas fa-edit text-lg"></i> Edit Your Job
                                    </a>
                                @elseif($job->status === 'pending_review')
                                    <div class="w-full bg-amber-500/20 text-amber-100 py-4 rounded-xl font-bold text-center cursor-not-allowed border border-amber-500/30 flex items-center justify-center gap-2 backdrop-blur-md">
                                        <i class="fas fa-clock text-lg text-amber-400"></i> Pending Admin Review
                                    </div>
                                @elseif(in_array($job->status, ['rejected', 'suspended', 'expired']))
                                    <div class="w-full bg-rose-500/20 text-rose-100 py-4 rounded-xl font-bold text-center cursor-not-allowed border border-rose-500/30 flex items-center justify-center gap-2 backdrop-blur-md">
                                        <i class="fas fa-ban text-lg text-rose-400"></i> Not Available
                                    </div>
                                @elseif($job->application_deadline->isPast() && !$job->application_deadline->isToday())
                                    <div class="w-full bg-rose-500/20 text-rose-100 py-4 rounded-xl font-bold text-center cursor-not-allowed border border-rose-500/30 flex items-center justify-center gap-2 backdrop-blur-md">
                                        <i class="fas fa-times-circle text-lg text-rose-400"></i> Deadline Passed
                                    </div>
                                @elseif($hasApplied)
                                    <button disabled class="w-full bg-white/20 text-white py-4 rounded-xl font-bold text-center cursor-not-allowed border border-white/20 flex items-center justify-center gap-2 backdrop-blur-md">
                                        <i class="fas fa-check-circle text-lg"></i> Already Applied
                                    </button>
                                @else
                                    @auth
                                        <a href="{{ route('jobs.apply', $job->id) }}" class="block w-full bg-white text-indigo-700 py-4 rounded-xl font-black text-center hover:bg-indigo-50 hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-indigo-900/30 flex items-center justify-center gap-2">
                                            <i class="fas fa-paper-plane"></i> Apply Now
                                        </a>
                                        <button type="button" 
                                            x-data="{ isSaved: {{ auth()->user()->savedJobs()->where('job_post_id', $job->id)->exists() ? 'true' : 'false' }} }"
                                            @click="fetch('/wishlist/toggle-job/{{ $job->id }}', { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'} }).then(res=>res.json()).then(data => { isSaved = data.is_saved; })"
                                            class="mt-3 block w-full bg-indigo-900/40 border border-indigo-400/20 py-3.5 rounded-xl font-bold text-center hover:bg-indigo-800 transition flex items-center justify-center gap-2 backdrop-blur-sm hover:border-indigo-400/40"
                                            :class="isSaved ? 'text-rose-400 border-rose-400/30' : 'text-indigo-50'">
                                            <i class="fas fa-heart" :class="isSaved ? 'text-rose-400' : ''"></i> <span x-text="isSaved ? 'Saved to Wishlist' : 'Save Job'"></span>
                                        </button>
                                    @else
                                        <button type="button" @click.prevent="$dispatch('open-login-modal')" class="block w-full bg-white text-indigo-700 py-4 rounded-xl font-black text-center hover:bg-indigo-50 hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-indigo-900/30 flex items-center justify-center gap-2">
                                            <i class="fas fa-paper-plane"></i> Apply Now
                                        </button>
                                        <button type="button" @click.prevent="$dispatch('open-login-modal')" class="mt-3 block w-full bg-indigo-900/40 border border-indigo-400/20 text-indigo-50 py-3.5 rounded-xl font-bold text-center hover:bg-indigo-800 transition flex items-center justify-center gap-2 backdrop-blur-sm hover:border-indigo-400/40">
                                            <i class="far fa-heart"></i> Save Job
                                        </button>
                                    @endauth

                                    @if($job->apply_link)
                                        <a href="{{ $job->apply_link }}" target="_blank" class="block w-full bg-indigo-900/40 border border-indigo-400/20 text-indigo-50 py-3.5 rounded-xl font-bold text-center hover:bg-indigo-800 transition flex items-center justify-center gap-2 backdrop-blur-sm hover:border-indigo-400/40">
                                            <i class="fas fa-external-link-alt"></i> Apply on External Site
                                        </a>
                                    @elseif($job->company_website)
                                        <a href="{{ $job->company_website }}" target="_blank" class="block w-full bg-indigo-900/40 border border-indigo-400/20 text-indigo-50 py-3.5 rounded-xl font-bold text-center hover:bg-indigo-800 transition flex items-center justify-center gap-2 backdrop-blur-sm hover:border-indigo-400/40">
                                            <i class="fas fa-globe"></i> Visit Company Website
                                        </a>
                                    @endif

                                    @if($job->contact_email)
                                        <a href="mailto:{{ $job->contact_email }}?subject=Application for {{ $job->title }}" class="block w-full bg-indigo-900/40 border border-indigo-400/20 text-indigo-50 py-3.5 rounded-xl font-bold text-center hover:bg-indigo-800 transition flex items-center justify-center gap-2 backdrop-blur-sm hover:border-indigo-400/40">
                                            <i class="fas fa-envelope"></i> Email CV to HR
                                        </a>
                                    @endif
                                    
                                    @if($job->contact_phone)
                                        <div class="pt-5 pb-1 border-t border-indigo-500/40 text-center mt-2">
                                            <p class="text-[10px] text-indigo-300 font-bold uppercase tracking-widest mb-1.5">Direct HR Contact</p>
                                            <a href="tel:{{ $job->contact_phone }}" class="text-white font-black hover:text-emerald-300 transition flex items-center justify-center gap-2 text-lg">
                                                <i class="fas fa-phone-alt"></i> {{ $job->contact_phone }}
                                            </a>
                                        </div>
                                    @endif

                                    @if($job->requires_cv)
                                        <div class="mt-4 bg-indigo-900/50 rounded-lg p-3 flex items-center gap-3 border border-indigo-500/20">
                                            <i class="fas fa-file-pdf text-amber-400 text-xl"></i>
                                            <p class="text-xs text-indigo-100 font-medium">A professional CV/Resume is required to apply for this position.</p>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Company Profile Section -->
                    <div class="bg-white p-8 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100">
                        <div class="flex items-start gap-5 mb-6">
                            <div class="w-[72px] h-[72px] bg-slate-50 rounded-[1.25rem] overflow-hidden border border-slate-100 flex-shrink-0 p-2 shadow-sm">
                                @if($job->company_logo)
                                    <img src="{{ Storage::url($job->company_logo) }}" class="w-full h-full object-contain">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300 font-black text-3xl">{{ substr($job->company_name, 0, 1) }}</div>
                                @endif
                            </div>
                            <div class="pt-1">
                                <h3 class="font-black text-slate-800 text-lg leading-tight">{{ $job->company_name }}</h3>
                                <p class="text-xs text-slate-400 font-bold mt-1.5 flex items-center gap-1.5">
                                    <i class="fas fa-map-marker-alt text-slate-300"></i> {{ $job->district ? $job->district->name : 'Bangladesh' }}
                                </p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <p class="text-sm text-slate-500 leading-relaxed">
                                A trusted and verified organization providing professional career opportunities. Committed to excellence, growth, and community development.
                            </p>
                            @if($job->company_website)
                                <a href="{{ $job->company_website }}" target="_blank" class="block w-full text-center text-slate-700 font-bold text-sm bg-slate-50 hover:bg-slate-100 border border-slate-200 py-3.5 rounded-xl transition-colors hover:text-indigo-600 flex items-center justify-center gap-2">
                                    <i class="fas fa-external-link-square-alt"></i> Company Profile
                                </a>
                            @endif
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
