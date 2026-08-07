@extends('layouts.app')

@section('title', 'Events Portal - Zila Seba')

@section('content')
<div class="bg-slate-50 min-h-screen pb-24 font-sans">
    
    <!-- Hero Header / Banner -->
    <div class="relative bg-gradient-to-br from-[#0c0f24] via-[#090b1c] to-[#04050d] overflow-hidden pt-10 pb-16 md:pt-16 md:pb-24 text-white">
        <!-- Subtle noise/grid background overlay -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:3rem_3rem] opacity-35 pointer-events-none"></div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
            <!-- Left Side: Title and Stats -->
            <div class="w-full lg:w-3/5 space-y-8 text-center lg:text-left">
                <div class="space-y-4">
                    <span class="inline-flex items-center bg-white/10 text-white/95 text-xs font-bold px-3 py-1 rounded-full border border-white/10 gap-1.5 backdrop-blur-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#00d26a] animate-pulse"></span>
                        Discover • Book • Enjoy
                    </span>
                    <h1 class="text-3xl sm:text-5xl md:text-[3.25rem] font-black text-white tracking-tight leading-[1.2] filter drop-shadow-sm">
                        আপনার জেলার<br/>
                        সেরা <span class="text-[#00d26a]">ইভেন্ট</span> এক প্ল্যাটফর্মে
                    </h1>
                    <p class="text-white/80 text-sm sm:text-base md:text-lg max-w-xl leading-relaxed font-medium">
                        Discover amazing events, book tickets instantly, and connect with people around you.
                    </p>
                </div>

                <!-- Stats Counters Grid -->
                <div class="grid grid-cols-3 gap-6 pt-6 border-t border-white/10 max-w-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#10b981]/20 border border-[#10b981]/30 flex items-center justify-center text-[#10b981] flex-shrink-0">
                            <i class="fa-solid fa-calendar-days text-base"></i>
                        </div>
                        <div class="text-left">
                            <div class="text-base font-black text-white leading-tight">{{ $eventsCount }}</div>
                            <div class="text-[10px] text-white/60 font-bold uppercase tracking-wider">Total Events</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#a855f7]/20 border border-[#a855f7]/30 flex items-center justify-center text-[#a855f7] flex-shrink-0">
                            <i class="fa-solid fa-tags text-base"></i>
                        </div>
                        <div class="text-left">
                            <div class="text-base font-black text-white leading-tight">{{ $categoriesCount }}</div>
                            <div class="text-[10px] text-white/60 font-bold uppercase tracking-wider">Categories</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#3b82f6]/20 border border-[#3b82f6]/30 flex items-center justify-center text-[#3b82f6] flex-shrink-0">
                            <i class="fa-solid fa-map-location-dot text-base"></i>
                        </div>
                        <div class="text-left">
                            <div class="text-base font-black text-white leading-tight">{{ $districtsCount }}</div>
                            <div class="text-[10px] text-white/60 font-bold uppercase tracking-wider">Districts</div>
                        </div>
                    </div>
                </div>
            </div>
            
            @php
                $getBannerUrl = function($key, $default) {
                    $val = \App\Models\Setting::get($key);
                    if ($val) {
                        // If it is JSON encoded array (common in Filament file uploads)
                        if (Str::startsWith($val, '[')) {
                            $decoded = json_decode($val, true);
                            $val = is_array($decoded) ? (reset($decoded) ?: '') : $val;
                        }
                    }
                    $val = $val ?: $default;
                    return Str::startsWith($val, 'http') || Str::startsWith($val, 'images/') ? asset($val) : Storage::url($val);
                };
            @endphp

            <!-- Right Side: Graphic/Illustration (Premium Collage) -->
            <div class="hidden lg:grid grid-cols-3 gap-3.5 w-[38%] h-[280px] relative mt-6 select-none pointer-events-none">
                <div class="col-span-2 relative h-[130px] transform rotate-[-4deg] rounded-2xl overflow-hidden border-2 border-white/10 shadow-xl">
                    <img src="{{ $getBannerUrl('events_banner_1', 'images/events/tech_summit.png') }}" class="w-full h-full object-cover">
                </div>
                <div class="col-span-1 relative h-[130px] transform rotate-[3deg] rounded-2xl overflow-hidden border-2 border-white/10 shadow-xl">
                    <img src="{{ $getBannerUrl('events_banner_2', 'images/events/rock_concert.png') }}" class="w-full h-full object-cover">
                </div>
                <div class="col-span-1 relative h-[130px] transform rotate-[2deg] rounded-2xl overflow-hidden border-2 border-white/10 shadow-xl">
                    <img src="{{ $getBannerUrl('events_banner_3', 'images/events/food_festival.png') }}" class="w-full h-full object-cover">
                </div>
                <div class="col-span-2 relative h-[130px] transform rotate-[-2deg] rounded-2xl overflow-hidden border-2 border-white/10 shadow-xl">
                    <img src="{{ $getBannerUrl('events_banner_4', 'images/events/business_workshop.png') }}" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Search Bar -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl -mt-10 relative z-20 mb-6 md:mb-12">
        <form action="/events" method="GET" class="bg-white p-4 rounded-3xl shadow-[0_15px_40px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col lg:flex-row items-center gap-4"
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
            <!-- Division -->
            <div class="flex-1 w-full bg-slate-50 lg:bg-transparent border border-slate-100 lg:border-none rounded-2xl lg:rounded-none px-4 py-2.5 lg:py-0 lg:px-2">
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
                    <span>ইভেন্ট খুঁজুন</span>
                </button>
                
                <button type="button" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-6 py-3.5 rounded-2xl font-bold text-xs flex items-center justify-center gap-2 hover:bg-slate-50 transition-colors whitespace-nowrap shadow-sm">
                    <span>📍</span>
                    <span>আমার অবস্থান ব্যবহার করুন</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Main Layout: Filters + Events Listings -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl flex flex-col lg:flex-row gap-6">
        
        <!-- Sidebar Categories -->
        <aside class="lg:w-1/4 flex-shrink-0">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm sticky top-24 space-y-6">
                <h3 class="font-black text-slate-800 text-xs uppercase tracking-widest flex items-center gap-2 border-b border-slate-50 pb-3">
                    <svg class="w-4 h-4 text-[#00a859]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Categories</span>
                </h3>
                <div class="space-y-1">
                    <!-- All Events -->
                    <a href="/events{{ request('search') ? '?search=' . request('search') : '' }}" class="flex items-center justify-between group py-3 rounded-xl transition-all duration-350 {{ !request('category') ? 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-black pl-4 pr-4 shadow-md shadow-emerald-500/10' : 'text-slate-600 hover:bg-slate-50 hover:text-[#00a859] pl-4 pr-4' }}">
                        <span class="text-xs font-extrabold">All Events</span>
                        <span class="text-[10px] font-bold transition-colors duration-200 px-2.5 py-0.5 rounded-md {{ !request('category') ? 'text-emerald-700 bg-white shadow-sm' : 'text-slate-400 bg-slate-100 group-hover:bg-emerald-500/10 group-hover:text-emerald-700' }}">
                            {{ $categories->sum('events_count') }}
                        </span>
                    </a>
                    
                    <!-- Individual Categories -->
                    @foreach($categories as $cat)
                        @php $isActive = request('category') == $cat->slug; @endphp
                        <a href="/events?category={{ $cat->slug }}{{ request('search') ? '&search=' . request('search') : '' }}" class="flex items-center justify-between group py-3 rounded-xl transition-all duration-300 {{ $isActive ? 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-black pl-4 pr-4 shadow-md shadow-emerald-500/10' : 'text-slate-600 hover:bg-slate-50 hover:text-[#00a859] pl-4 pr-4' }}">
                            <span class="text-xs font-extrabold">{{ $cat->name }}</span>
                            <span class="text-[10px] font-bold transition-colors duration-200 px-2.5 py-0.5 rounded-md {{ $isActive ? 'text-emerald-700 bg-white shadow-sm' : 'text-slate-400 bg-slate-100 group-hover:bg-emerald-500/10 group-hover:text-emerald-700' }}">
                                {{ $cat->events_count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        <!-- Events List -->
        <main class="lg:w-3/4 flex-1 space-y-6">
            
            <!-- Toolbar -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <p class="font-extrabold text-slate-600 text-sm">
                    Showing 1-12 of {{ $events->total() }} events
                </p>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-400">Sort by:</span>
                    <form action="/events" method="GET" id="sortForm">
                        @foreach(request()->except('sort') as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <select name="sort" onchange="document.getElementById('sortForm').submit()" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 outline-none focus:border-[#00a859] cursor-pointer">
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                            <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Date (Ascending)</option>
                            <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Date (Descending)</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Events Listings Cards -->
            <div class="space-y-4">
                @forelse($events as $event)
                    @php
                        // Realistic mockup prices, ratings, and seat counts
                        $ticketPrice = 0;
                        if ($event->ticket_registration_link) {
                            $prices = [1200, 800, 200, 600, 1500, 500];
                            $ticketPrice = $prices[$event->id % count($prices)];
                        }
                        $seatsLeft = ($event->id * 150 + 50) % 900 + 50;
                        $rating = 4.0 + (($event->id * 3) % 10) / 10;
                        $reviews = ($event->id * 47) % 500 + 50;
                        $isFeatured = ($event->id % 2 == 1);
                    @endphp
                    <div class="bg-white p-5 rounded-[2rem] border border-slate-100/80 shadow-[0_10px_35px_-12px_rgba(0,0,0,0.03)] hover:shadow-[0_20px_40px_-10px_rgba(0,168,89,0.06)] hover:border-emerald-500/20 transition-all duration-500 group flex flex-col md:flex-row gap-6 relative">
                        
                        <!-- Left Side: Image Box -->
                        <div class="w-full md:w-64 aspect-[16/10] md:h-40 rounded-2xl overflow-hidden border border-slate-100 flex-shrink-0 relative shadow-sm">
                            @if($event->banner_image)
                                <img src="{{ Str::startsWith($event->banner_image, 'http') || Str::startsWith($event->banner_image, 'images/') ? asset($event->banner_image) : Storage::url($event->banner_image) }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-900 to-rose-950 flex items-center justify-center text-rose-500/20 font-black">
                                    No Image
                                </div>
                            @endif
                            
                            <!-- Featured Overlay Badge -->
                            @if($isFeatured)
                                <span class="absolute top-3 left-3 bg-[#00b862] text-white text-[9px] font-black uppercase tracking-wider px-2.5 py-1 rounded shadow-sm z-10">
                                    Featured
                                </span>
                            @endif
                        </div>

                        <!-- Center Side: Details -->
                        <div class="space-y-2.5 flex-1 min-w-0">
                            <h3 class="text-base sm:text-lg font-black text-slate-800 group-hover:text-[#00a859] transition-colors leading-snug">
                                <a href="/events/{{ $event->slug }}" class="hover:underline">
                                    {{ $event->title }}
                                </a>
                            </h3>

                            <!-- Organizer Name with Verified Check -->
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-extrabold text-slate-600">{{ $event->organizer_name ?: 'Organizer' }}</span>
                                <span class="inline-flex items-center gap-1 bg-blue-500/10 text-blue-600 px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border border-blue-500/20 shadow-sm" title="Verified Organizer">
                                    Verified
                                </span>
                            </div>

                            <!-- Metadata info row: Pill Design -->
                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <!-- Date & Time Pill -->
                                <span class="bg-indigo-50 border border-indigo-100/85 text-indigo-700 px-2.5 py-1 rounded-xl text-[11px] font-extrabold flex items-center gap-1.5 shadow-sm">
                                    <i class="fa-solid fa-calendar-day text-[10px]"></i>
                                    {{ $event->event_date->format('d M Y') }} • {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}
                                </span>
                                <!-- Location Pill -->
                                <span class="bg-[#f43f5e]/5 border border-[#f43f5e]/10 text-[#f43f5e] px-2.5 py-1 rounded-xl text-[11px] font-extrabold flex items-center gap-1.5 shadow-sm">
                                    <i class="fa-solid fa-location-dot text-[10px]"></i>
                                    {{ $event->location_address }}
                                </span>
                                <!-- Seats Pill -->
                                <span class="bg-[#e6f7ed] border border-[#c2f0d5] text-[#00b862] px-2.5 py-1 rounded-xl text-[11px] font-extrabold flex items-center gap-1.5 shadow-sm">
                                    <i class="fa-solid fa-chair text-[10px]"></i>
                                    {{ $seatsLeft }} Seats Left
                                </span>
                            </div>
                        </div>

                        <!-- Right Side: Heart, Price, Action -->
                        <div class="flex flex-col items-stretch md:items-end justify-between md:self-stretch flex-shrink-0 gap-4 md:gap-0 min-w-[150px]">
                            <!-- Heart Icon -->
                            <button class="text-rose-500 hover:text-rose-600 transition-colors focus:outline-none flex-shrink-0 md:self-end">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5 text-rose-500 hover:fill-rose-500 transition-all cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                            </button>

                            <!-- Ticket Price -->
                            <div class="text-left md:text-right">
                                @if($ticketPrice > 0)
                                    <div class="text-lg font-black text-slate-800">৳{{ number_format($ticketPrice) }}</div>
                                    <div class="text-[10px] font-bold text-slate-400">Starting From</div>
                                @else
                                    <div class="text-lg font-black text-emerald-600">Free</div>
                                    <div class="text-[10px] font-bold text-slate-400">Free Entry</div>
                                @endif
                            </div>

                            <!-- Action Button -->
                            <a href="{{ route('events.show', $event->slug) }}" class="w-full md:w-auto bg-[#00a859] hover:bg-[#008b46] text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-wider text-center shadow-lg shadow-emerald-500/15 hover:shadow-emerald-500/25 transition-all duration-300 transform hover:-translate-y-0.5">
                                Register Now
                            </a>
                        </div>

                    </div>
                @empty
                    <div class="bg-white py-16 text-center rounded-3xl border border-slate-100 shadow-sm space-y-4 col-span-full">
                        <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-400 text-2xl">
                            📅
                        </div>
                        <h4 class="font-extrabold text-slate-800 text-lg">No events matching your filters</h4>
                        <p class="text-slate-400 text-xs max-w-sm mx-auto">Try resetting filters or searching for different keywords.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Grid -->
            <div class="pt-8">
                {{ $events->appends(request()->query())->links() }}
            </div>
            
        </main>
    </div>
</div>
@endsection
