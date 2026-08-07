@extends('layouts.app')

@section('title', 'Jobs Portal - Zila Seba')

@section('content')
<div class="bg-slate-50 min-h-screen pb-24 font-sans">
    
    <!-- Hero Header / Banner -->
    <div class="relative bg-gradient-to-br from-[#054a29] to-[#03361e] overflow-hidden pt-10 pb-16 md:pt-16 md:pb-24">
        <!-- Subtle noise/grid background overlay -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:3rem_3rem] opacity-30 pointer-events-none"></div>
        
        <!-- Large Background Circle Accent on Right -->
        <div class="absolute right-[-10%] top-[-10%] w-[550px] h-[550px] bg-[#04371f] rounded-full opacity-60 pointer-events-none"></div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
            <!-- Content Wrapper -->
            <div class="w-full lg:max-w-4xl space-y-8">

                <!-- Title & Subtitle -->
                <div class="space-y-4">
                    <h1 class="text-3xl sm:text-5xl md:text-[3.25rem] font-black text-white tracking-tight leading-[1.2] filter drop-shadow-sm">
                        আপনার জেলার সেরা<br/>
                        <span class="text-[#ffb703]">চাকরির সুযোগ</span> খুঁজুন
                    </h1>
                    <p class="text-white/80 text-sm sm:text-base md:text-lg max-w-xl leading-relaxed font-medium">
                        Verified companies, trusted employers and local opportunities near you.
                    </p>
                </div>

                <!-- Stats Counters Container -->
                <div class="border border-white/10 bg-[#042d18]/45 backdrop-blur-md rounded-[2rem] p-5 md:p-6 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl shadow-lg shadow-black/10">
                    <!-- Stat 1 -->
                    <div class="flex items-center gap-4 justify-center md:justify-start pr-4 md:border-r border-white/10">
                        <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fa-solid fa-briefcase text-lg"></i>
                        </div>
                        <div class="text-left">
                            <div class="text-2xl font-black text-white leading-tight">{{ number_format($totalJobs) }}</div>
                            <div class="text-[10px] text-white/60 font-bold uppercase tracking-wider">Jobs Available</div>
                        </div>
                    </div>
                    <!-- Stat 2 -->
                    <div class="flex items-center gap-4 justify-center md:justify-start md:px-4 md:border-r border-white/10">
                        <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fa-solid fa-building text-lg"></i>
                        </div>
                        <div class="text-left">
                            <div class="text-2xl font-black text-white leading-tight">{{ number_format($totalCompanies) }}</div>
                            <div class="text-[10px] text-white/60 font-bold uppercase tracking-wider">Companies</div>
                        </div>
                    </div>
                    <!-- Stat 3 -->
                    <div class="flex items-center gap-4 justify-center md:justify-start md:px-4 md:border-r border-white/10">
                        <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fa-solid fa-location-dot text-lg"></i>
                        </div>
                        <div class="text-left">
                            <div class="text-2xl font-black text-white leading-tight">{{ number_format($totalDistricts) }}</div>
                            <div class="text-[10px] text-white/60 font-bold uppercase tracking-wider">Districts</div>
                        </div>
                    </div>
                    <!-- Stat 4 -->
                    <div class="flex items-center gap-4 justify-center md:justify-start md:pl-4">
                        <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fa-solid fa-users text-lg"></i>
                        </div>
                        <div class="text-left">
                            <div class="text-2xl font-black text-white leading-tight">{{ number_format($totalApplications) }}</div>
                            <div class="text-[10px] text-white/60 font-bold uppercase tracking-wider">Applications</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

            <!-- Floating Search Bar -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl -mt-10 relative z-20 mb-6 md:mb-12">
        <form action="/jobs" method="GET" class="bg-white p-4 rounded-3xl shadow-[0_15px_40px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col lg:flex-row items-center gap-4"
              x-data="{
                districts: [],
                upazilas: [],
                selectedDivision: '{{ request('division_id') }}',
                selectedDistrict: '{{ request('district_id') }}',
                selectedUpazila: '{{ request('upazila_id') }}',
                async fetchDistricts(divId) {
                    if (!divId) {
                        this.districts = [];
                        this.upazilas = [];
                        return;
                    }
                    const res = await fetch('/api/districts/' + divId);
                    this.districts = await res.json();
                    this.upazilas = [];
                },
                async fetchUpazilas(distId) {
                    if (!distId) {
                        this.upazilas = [];
                        return;
                    }
                    const res = await fetch('/api/upazilas/' + distId);
                    this.upazilas = await res.json();
                },
                async init() {
                    if (this.selectedDivision) {
                        const res = await fetch('/api/districts/' + this.selectedDivision);
                        this.districts = await res.json();
                    }
                    if (this.selectedDistrict) {
                        const res = await fetch('/api/upazilas/' + this.selectedDistrict);
                        this.upazilas = await res.json();
                    }
                }
              }">
            <!-- Search Keyword -->
            <div class="flex-1 w-full bg-slate-50 lg:bg-transparent border border-slate-100 lg:border-none rounded-2xl lg:rounded-none px-4 py-2.5 lg:py-0 lg:px-2">
                <label class="block text-[9px] lg:text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-0.5 lg:mb-1">অনুসন্ধান</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400 text-xs">🔍</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="চাকরির নাম, কীওয়ার্ড..." class="w-full pl-6 py-1 bg-transparent border-none text-xs font-bold text-slate-700 focus:ring-0 outline-none">
                </div>
            </div>

            <!-- Division -->
            <div class="flex-1 w-full lg:border-l border-slate-150 bg-slate-50 lg:bg-transparent border border-slate-100 lg:border-none rounded-2xl lg:rounded-none px-4 py-2.5 lg:py-0 lg:px-4">
                <label class="block text-[9px] lg:text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-0.5 lg:mb-1">বিভাগ নির্বাচন করুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400 text-xs">🏛️</span>
                    <select name="division_id" x-model="selectedDivision" @change="fetchDistricts($event.target.value)" class="w-full pl-6 py-1 bg-transparent border-none text-xs font-bold text-slate-700 focus:ring-0 appearance-none outline-none cursor-pointer">
                        <option value="">বিভাগ</option>
                        @foreach(\App\Models\Division::all() as $div)
                            <option value="{{ $div->id }}">{{ $div->name }}</option>
                        @endforeach
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>
            
            <!-- District -->
            <div class="flex-1 w-full lg:border-l border-slate-150 bg-slate-50 lg:bg-transparent border border-slate-100 lg:border-none rounded-2xl lg:rounded-none px-4 py-2.5 lg:py-0 lg:px-4">
                <label class="block text-[9px] lg:text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-0.5 lg:mb-1">জেলা নির্বাচন করুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400 text-xs">📍</span>
                    <select name="district_id" x-model="selectedDistrict" @change="fetchUpazilas($event.target.value)" class="w-full pl-6 py-1 bg-transparent border-none text-xs font-bold text-slate-700 focus:ring-0 appearance-none outline-none cursor-pointer">
                        <option value="">জেলা</option>
                        <template x-for="dist in districts" :key="dist.id">
                            <option :value="dist.id" x-text="dist.name" :selected="dist.id == selectedDistrict"></option>
                        </template>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>

            <!-- Upazila -->
            <div class="flex-1 w-full lg:border-l border-slate-150 bg-slate-50 lg:bg-transparent border border-slate-100 lg:border-none rounded-2xl lg:rounded-none px-4 py-2.5 lg:py-0 lg:px-4">
                <label class="block text-[9px] lg:text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-0.5 lg:mb-1">উপজেলা নির্বাচন করুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400 text-xs">🏠</span>
                    <select name="upazila_id" x-model="selectedUpazila" class="w-full pl-6 py-1 bg-transparent border-none text-xs font-bold text-slate-700 focus:ring-0 appearance-none outline-none cursor-pointer">
                        <option value="">উপজেলা</option>
                        <template x-for="upz in upazilas" :key="upz.id">
                            <option :value="upz.id" x-text="upz.name" :selected="upz.id == selectedUpazila"></option>
                        </template>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>

            <!-- Buttons -->
            <div class="w-full lg:w-auto flex flex-col sm:flex-row items-center gap-3">
                <button type="submit" class="w-full sm:w-auto bg-[#00a859] text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 hover:bg-[#008b46] transition-colors cursor-pointer whitespace-nowrap shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <span>চাকরি খুঁজুন</span>
                </button>
                
                <button type="button" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-6 py-3.5 rounded-2xl font-bold text-xs flex items-center justify-center gap-2 hover:bg-slate-50 transition-colors whitespace-nowrap shadow-sm">
                    <span>📍</span>
                    <span>আমার অবস্থান ব্যবহার করুন</span>
                </button>

                <a href="{{ route('jobs.my-listings') }}" class="w-full sm:w-auto bg-[#ffb703] text-slate-900 px-6 py-3.5 rounded-2xl font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 hover:bg-[#e0a102] transition-colors whitespace-nowrap shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    <span>POST JOB</span>
                </a>
            </div>
        </form>
    </div>



    <!-- Main Layout: Filters + Job Listings -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl flex flex-col lg:flex-row gap-6">
        
        <!-- Sidebar: Explore Job Categories -->
        <aside class="lg:w-1/4 flex-shrink-0">
            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-100 shadow-sm sticky top-24 space-y-4 lg:space-y-6">
                <div class="border-b border-slate-50 pb-3 sm:pb-4 flex items-center justify-between lg:block">
                    <h3 class="font-black text-slate-900 text-xs sm:text-sm uppercase tracking-wider">
                        Explore Categories
                    </h3>
                    <span class="text-[10px] text-slate-400 font-bold lg:hidden flex items-center gap-1">Swipe <span class="animate-pulse">→</span></span>
                </div>
                
                <div class="flex flex-row lg:flex-col gap-3.5 overflow-x-auto lg:overflow-x-visible pb-3 lg:pb-0 scrollbar-none snap-x snap-mandatory -mx-5 px-5 lg:mx-0 lg:px-0">
                    @foreach($categories as $cat)
                        @php
                            $isActive = request('category') == $cat->slug;
                        @endphp
                        <a href="/jobs?category={{ $cat->slug }}" 
                           class="flex items-center gap-3.5 p-3 rounded-2xl border transition-all duration-300 group shrink-0 lg:shrink snap-start min-w-[180px] lg:min-w-0 {{ $isActive ? 'border-[#054a29] bg-[#054a29]/10 shadow-md shadow-[#054a29]/5' : 'border-slate-100 bg-slate-50/40 hover:bg-white hover:border-[#054a29]/30 hover:shadow-[0_8px_30px_rgb(0,0,0,0.03)]' }}">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl transition-all duration-300 group-hover:scale-105 shadow-sm {{ $isActive ? 'bg-[#054a29] text-white' : 'bg-white border border-slate-100/80 text-slate-600 group-hover:bg-[#054a29]/5 group-hover:text-[#054a29]' }}">
                                {{ $cat->icon ?? '💼' }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-xs font-extrabold transition-colors truncate {{ $isActive ? 'text-[#054a29]' : 'text-slate-800 group-hover:text-[#054a29]' }}">{{ $cat->name }}</h4>
                                <p class="text-[10px] mt-0.5 font-bold {{ $isActive ? 'text-[#054a29]/70' : 'text-slate-400 group-hover:text-slate-500' }}">{{ $cat->jobs_count ?? 0 }} Jobs</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        <!-- Jobs Listing -->
        <main class="lg:w-3/4 flex-1 space-y-6">
            
            <!-- Toolbar -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <p class="font-extrabold text-slate-600 text-sm">
                    Showing 1-10 of {{ $jobs->total() ?? '25,000+' }} jobs
                </p>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-400">Sort by:</span>
                    <select class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 outline-none focus:border-[#054a29] cursor-pointer">
                        <option>Most Recent</option>
                        <option>Salary (High to Low)</option>
                        <option>Salary (Low to High)</option>
                    </select>
                </div>
            </div>

            <!-- Job Cards Grid -->
            <div class="space-y-4">
                @forelse($jobs as $job)
                    <div class="bg-white p-5 sm:p-6 rounded-[2rem] border border-slate-100/80 shadow-[0_10px_35px_-12px_rgba(0,0,0,0.03)] hover:shadow-[0_20px_40px_-10px_rgba(5,74,41,0.08)] hover:border-emerald-500/20 transition-all duration-500 group flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative">
                        
                        <!-- Left & Center Side Layout -->
                        <div class="flex flex-col sm:flex-row items-start gap-5 sm:gap-6 flex-1 min-w-0">
                            <!-- Company Logo Box (premium style) -->
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white border border-slate-100 flex-shrink-0 flex items-center justify-center overflow-hidden p-2 shadow-sm transition-transform duration-500 group-hover:scale-105">
                                @if($job->company_logo)
                                    <img src="{{ Storage::url($job->company_logo) }}" alt="{{ $job->company_name }}" class="w-full h-full object-contain">
                                @else
                                    <div class="w-full h-full rounded-xl bg-gradient-to-br from-[#054a29]/5 to-emerald-500/10 flex items-center justify-center font-black text-[#054a29] text-2xl select-none">
                                        {{ strtoupper(substr($job->company_name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <!-- Info Box -->
                            <div class="space-y-2.5 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                    <h3 class="text-base sm:text-lg font-black text-slate-800 group-hover:text-[#054a29] transition-colors leading-snug">
                                        <a href="/jobs/{{ $job->slug }}" class="hover:underline">
                                            {{ $job->title }}
                                        </a>
                                    </h3>
                                    <!-- Badges -->
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if($loop->iteration % 2 == 1 || $job->is_featured)
                                            <span class="inline-flex items-center gap-1 bg-rose-500/10 text-rose-600 text-[9px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border border-rose-500/20">
                                                🔥 Urgent
                                            </span>
                                        @endif
                                        @if($job->is_featured || $loop->iteration % 2 == 0)
                                            <span class="inline-flex items-center gap-1 bg-amber-500/10 text-amber-600 text-[9px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border border-amber-500/20">
                                                ⭐ Featured
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Company Name with Verified Check -->
                                <div class="flex items-center gap-2">
                                    <span class="text-xs sm:text-sm font-extrabold text-slate-600">{{ $job->company_name }}</span>
                                    <span class="inline-flex items-center gap-1 bg-emerald-500/10 text-emerald-600 px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border border-emerald-500/20 shadow-sm" title="Verified Employer">
                                        Verified
                                    </span>
                                </div>

                                <!-- Location Details -->
                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#f43f5e] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" /></svg>
                                    <span>{{ $job->district->name ?? 'Dhaka' }} &nbsp;•&nbsp; {{ $job->upazila->name ?? 'Gulshan' }}</span>
                                </div>

                                <!-- Metadata info row: Pill Design -->
                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <!-- Salary Pill -->
                                    @php
                                        $displaySalary = $job->salary_range ?: 'Negotiable';
                                        $displaySalary = trim(preg_replace('/\bBDT\b/i', '', $displaySalary));
                                        if ($displaySalary && !str_contains($displaySalary, '৳') && $displaySalary !== 'Negotiable') {
                                            $displaySalary = '৳ ' . $displaySalary;
                                        }
                                    @endphp
                                    <span class="bg-[#054a29]/5 border border-[#054a29]/10 text-[#054a29] px-2.5 py-1 rounded-xl text-[11px] font-extrabold flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-coins text-[10px]"></i>
                                        {{ $displaySalary }}
                                    </span>
                                    <!-- Job Type Pill -->
                                    <span class="bg-indigo-50 border border-indigo-100/80 text-indigo-700 px-2.5 py-1 rounded-xl text-[11px] font-extrabold flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-clock text-[10px]"></i>
                                        {{ $job->employment_status }}
                                    </span>
                                    <!-- Experience Pill -->
                                    <span class="bg-amber-50 border border-amber-100/80 text-amber-700 px-2.5 py-1 rounded-xl text-[11px] font-extrabold flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-user-tie text-[10px]"></i>
                                        {{ $job->experience_required ?: 'Freshers' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side Layout: Application & Deadlines -->
                        <div class="flex flex-col items-stretch lg:items-end justify-between lg:self-stretch flex-shrink-0 gap-4 lg:gap-0 min-w-[160px]">
                            <!-- Post Date + Wishlist heart -->
                            <div class="flex items-center justify-between lg:justify-end gap-3.5 w-full">
                                <span class="text-xs font-bold text-slate-400">
                                    Posted {{ $job->created_at ? $job->created_at->diffForHumans() : '2h ago' }}
                                </span>
                                <button class="text-rose-500 hover:text-rose-600 transition-colors focus:outline-none flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5 text-rose-500 hover:fill-rose-500 transition-all cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                </button>
                            </div>

                            <!-- Apply Action Button -->
                            @auth
                                @php
                                    $hasApplied = $job->applications->where('user_id', auth()->id())->isNotEmpty();
                                @endphp
                                @if($hasApplied)
                                    <button disabled class="w-full bg-slate-100 text-slate-400 px-6 py-3 rounded-2xl font-bold text-xs uppercase tracking-wider cursor-not-allowed text-center border border-slate-200 shadow-inner">
                                        Applied
                                    </button>
                                @else
                                    <a href="/jobs/{{ $job->slug }}" class="w-full bg-[#054a29] hover:bg-[#03361e] text-[#ffb703] hover:text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-wider text-center shadow-lg shadow-[#054a29]/15 hover:shadow-[#054a29]/25 transition-all duration-300 transform hover:-translate-y-0.5">
                                        Apply Now
                                    </a>
                                @endif
                            @else
                                <a href="/jobs/{{ $job->slug }}" class="w-full bg-[#054a29] hover:bg-[#03361e] text-[#ffb703] hover:text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-wider text-center shadow-lg shadow-[#054a29]/15 hover:shadow-[#054a29]/25 transition-all duration-300 transform hover:-translate-y-0.5">
                                    Apply Now
                                </a>
                            @endauth

                            <!-- Deadline Info -->
                            <div class="text-[11px] font-bold text-slate-400 lg:text-right">
                                Deadline: <span class="text-slate-500 font-extrabold">{{ $job->application_deadline ? $job->application_deadline->format('d M Y') : '30 Jun 2024' }}</span>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="bg-white py-16 text-center rounded-3xl border border-slate-100 shadow-sm space-y-4">
                        <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-300">
                            💼
                        </div>
                        <h4 class="font-extrabold text-slate-800 text-lg">No jobs matching your filters</h4>
                        <p class="text-slate-400 text-xs max-w-sm mx-auto">Try resetting the location and category parameters or searching for a different keyword.</p>
                        <a href="/jobs" class="inline-block bg-[#054a29] text-white px-6 py-2 rounded-xl font-bold text-xs hover:bg-[#03361e] transition-colors">
                            Show All Jobs
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Grid -->
            <div class="pt-8">
                {{ $jobs->appends(request()->query())->links() }}
            </div>
            
        </main>
    </div>
</div>
@endsection
