@extends('layouts.app')

@section('title', 'Blood Bank & Lifeline - Zila Seba')

@section('content')
    <!-- Premium Crimson Hero Banner -->
    <div class="relative bg-slate-950 text-white py-8 md:py-10 overflow-hidden border-b border-slate-900">
        <!-- Glowing Ambient Auras -->
        <div class="absolute top-0 left-1/4 w-[400px] h-[400px] bg-gradient-to-tr from-red-600/10 to-rose-600/5 rounded-full blur-[150px] pointer-events-none animate-pulse duration-[8000ms]"></div>
        <div class="absolute bottom-0 right-1/4 w-[400px] h-[400px] bg-gradient-to-br from-rose-500/10 to-red-900/5 rounded-full blur-[150px] pointer-events-none animate-pulse duration-[12000ms]"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-thread.png')] opacity-25"></div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl mx-auto text-center space-y-4 sm:space-y-6">
                <div class="inline-flex items-center gap-2 bg-red-500/10 border border-red-500/30 px-4 py-2 rounded-full text-red-400 text-xs font-semibold uppercase tracking-wider animate-bounce">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                    </span>
                    Emergency Blood Network
                </div>
                
                <h1 class="text-3xl md:text-5xl font-black tracking-tight leading-[1.1] bg-gradient-to-r from-white via-slate-100 to-red-400 bg-clip-text text-transparent">
                    Every Drop Saves <span class="bg-gradient-to-r from-red-500 to-rose-400 bg-clip-text text-transparent">A Precious Life</span>
                </h1>
                
                <p class="text-slate-400 text-sm md:text-base max-w-xl mx-auto leading-relaxed">
                    Connect with verified local donors or post an urgent request. Zila Seba's smart matching system bridges the gap between donors and patients instantly.
                </p>

                <!-- Stats Counter Row -->
                <div class="grid grid-cols-3 gap-3 max-w-md mx-auto pt-0 sm:pt-2">
                    <!-- Stat Item 1 -->
                    <div class="relative overflow-hidden bg-white/[0.02] border border-white/[0.06] hover:border-red-500/30 rounded-2xl p-3 md:p-3.5 backdrop-blur-md text-center transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/[0.05] group shadow-md shadow-black/5">
                        <div class="absolute -bottom-3 -right-3 w-10 h-10 bg-red-500/10 rounded-full blur-md group-hover:bg-red-500/20 transition-all duration-300"></div>
                        <div class="text-2xl md:text-3xl font-black text-red-500 tracking-tight transition-transform duration-300 group-hover:scale-105">{{ $totalDonors }}</div>
                        <div class="text-[9px] uppercase font-extrabold text-slate-400 tracking-widest mt-1">Active Donors</div>
                    </div>
                    <!-- Stat Item 2 -->
                    <div class="relative overflow-hidden bg-white/[0.02] border border-white/[0.06] hover:border-rose-500/30 rounded-2xl p-3 md:p-3.5 backdrop-blur-md text-center transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/[0.05] group shadow-md shadow-black/5">
                        <div class="absolute -bottom-3 -right-3 w-10 h-10 bg-rose-500/10 rounded-full blur-md group-hover:bg-rose-500/20 transition-all duration-300"></div>
                        <div class="text-2xl md:text-3xl font-black text-rose-400 tracking-tight transition-transform duration-300 group-hover:scale-105">{{ $totalRequests }}</div>
                        <div class="text-[9px] uppercase font-extrabold text-slate-400 tracking-widest mt-1">Open Requests</div>
                    </div>
                    <!-- Stat Item 3 -->
                    <div class="relative overflow-hidden bg-white/[0.02] border border-white/[0.06] hover:border-emerald-500/30 rounded-2xl p-3 md:p-3.5 backdrop-blur-md text-center transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/[0.05] group shadow-md shadow-black/5">
                        <div class="absolute -bottom-3 -right-3 w-10 h-10 bg-emerald-500/10 rounded-full blur-md group-hover:bg-emerald-500/20 transition-all duration-300"></div>
                        <div class="text-2xl md:text-3xl font-black text-emerald-400 tracking-tight transition-transform duration-300 group-hover:scale-105">100%</div>
                        <div class="text-[9px] uppercase font-extrabold text-slate-400 tracking-widest mt-1">Verified</div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-center items-center gap-3.5 w-full max-w-xl mx-auto">
                    <a href="#search-section" class="w-full sm:w-auto text-center bg-gradient-to-r from-red-600 via-rose-600 to-red-500 hover:from-red-700 hover:to-rose-700 text-white px-6 py-3.5 rounded-xl text-sm font-bold shadow-lg shadow-red-600/20 hover:shadow-red-600/35 transition-all duration-300 transform hover:-translate-y-0.5">
                        <i class="fas fa-search mr-1.5"></i> Find Donors
                    </a>
                    <div class="flex w-full sm:w-auto gap-3.5">
                        <a href="/blood/request/create" class="flex-1 sm:flex-initial text-center bg-slate-900/60 hover:bg-slate-900 text-red-400 border border-red-500/20 hover:border-red-500/40 px-4 sm:px-6 py-3.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-300 transform hover:-translate-y-0.5 shadow-sm">
                            <i class="fas fa-plus-circle mr-1.5"></i> Post Request
                        </a>
                        <a href="/blood/become-donor" class="flex-1 sm:flex-initial text-center bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-500 hover:from-emerald-700 hover:to-teal-700 text-white px-4 sm:px-6 py-3.5 rounded-xl text-xs sm:text-sm font-bold shadow-lg shadow-emerald-600/20 hover:shadow-emerald-600/35 transition-all duration-300 transform hover:-translate-y-0.5">
                            <i class="fas fa-user-plus mr-1.5"></i> Add Donor
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="bg-slate-50 dark:bg-slate-950 py-6 md:py-8" id="search-section">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Quick Group Filters -->
            <div class="mb-6 text-center space-y-3">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest">Filter instantly by Blood Group</h3>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="/blood" class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 {{ !request('blood_group') ? 'bg-red-600 text-white shadow-md shadow-red-600/10' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:border-red-500 hover:text-red-500' }}">
                        All Groups
                    </a>
                    @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
                        <a href="/blood?blood_group={{ urlencode($group) }}&division_id={{ request('division_id') }}&district_id={{ request('district_id') }}&upazila_id={{ request('upazila_id') }}" 
                           class="w-12 h-12 flex items-center justify-center rounded-xl text-sm font-black tracking-tight transition-all duration-300 {{ request('blood_group') == $group ? 'bg-red-600 text-white shadow-lg shadow-red-600/20 scale-105' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 hover:border-red-500 hover:text-red-500' }}">
                            {{ $group }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Search & Donors List (ColSpan 8) -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- Advanced Location Filter Form -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-850 p-5 md:p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-red-100 dark:bg-red-950/40 text-red-600 dark:text-red-400 flex items-center justify-center">
                                <i class="fas fa-filter text-sm"></i>
                            </div>
                            <h2 class="text-xl font-extrabold text-slate-800 dark:text-white">Filter by Location</h2>
                        </div>

                        <form action="/blood" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4"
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
                            <!-- Carry blood group parameter inside form -->
                            <input type="hidden" name="blood_group" value="{{ request('blood_group') }}">

                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase ml-2">Division</label>
                                <select name="division_id" x-model="selectedDivision" @change="fetchDistricts($event.target.value)" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-700 dark:text-slate-300 focus:ring-1 focus:ring-red-500 cursor-pointer">
                                    <option value="">All Divisions</option>
                                    @foreach(\App\Models\Division::all() as $division)
                                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase ml-2">District</label>
                                <select name="district_id" x-model="selectedDistrict" @change="fetchUpazilas($event.target.value)" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-700 dark:text-slate-300 focus:ring-1 focus:ring-red-500 cursor-pointer">
                                    <option value="">All Districts</option>
                                    <template x-for="dist in districts" :key="dist.id">
                                        <option :value="dist.id" x-text="dist.name" :selected="dist.id == selectedDistrict"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase ml-2">Upazila</label>
                                <select name="upazila_id" x-model="selectedUpazila" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-700 dark:text-slate-300 focus:ring-1 focus:ring-red-500 cursor-pointer">
                                    <option value="">All Upazilas</option>
                                    <template x-for="upz in upazilas" :key="upz.id">
                                        <option :value="upz.id" x-text="upz.name" :selected="upz.id == selectedUpazila"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="flex items-end">
                                <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white py-3 rounded-xl font-bold shadow-md shadow-red-600/10 hover:shadow-red-600/20 transition duration-300">
                                    Apply Filter
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Available Donors List -->
                    <div class="space-y-4">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                            <h3 class="text-xl font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
                                <i class="fas fa-users-cog text-red-500"></i> Available Donors
                                <span class="bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 text-xs px-2.5 py-1 rounded-full font-bold">
                                    {{ $donors->total() }} matches
                                </span>
                            </h3>
                            <div class="text-xs text-slate-400">Showing page {{ $donors->currentPage() }} of {{ $donors->lastPage() }}</div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @forelse($donors as $donor)
                                <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-100 dark:border-slate-850/60 shadow-sm hover:shadow-xl transition-all duration-300 flex items-center space-x-6 group relative overflow-hidden">
                                    <!-- Decorative Drop Glow -->
                                    <div class="absolute -top-10 -right-10 w-24 h-24 bg-red-500/5 rounded-full blur-xl group-hover:bg-red-500/10 transition-colors duration-500"></div>

                                    <!-- Droplet Styled Blood Group Box -->
                                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-rose-600 text-white rounded-2xl flex items-center justify-center text-2xl font-black shadow-md group-hover:scale-105 transition-transform duration-300 relative">
                                        <div class="absolute inset-0.5 rounded-[14px] border border-white/20"></div>
                                        {{ $donor->blood_group }}
                                    </div>

                                    <!-- Donor Details -->
                                    <div class="space-y-1.5 flex-1 min-w-0">
                                        <h4 class="font-bold text-slate-800 dark:text-slate-100 truncate group-hover:text-red-500 transition-colors duration-300">{{ $donor->user->name }}</h4>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5 truncate">
                                            <i class="fas fa-map-marker-alt text-[10px] text-slate-400"></i>
                                            {{ optional($donor->upazila)->name }}, {{ optional(optional($donor->upazila)->district)->name }}
                                        </div>
                                        @if($donor->address)
                                            <div class="text-[11px] text-slate-400 dark:text-slate-500 flex items-center gap-1.5 truncate font-medium">
                                                <i class="fas fa-location-arrow text-[9px] text-slate-400"></i>
                                                {{ $donor->address }}
                                            </div>
                                        @endif
                                        <div class="flex flex-wrap items-center gap-2 pt-1">
                                            <span class="inline-flex items-center gap-1 text-[9px] font-extrabold text-emerald-600 dark:text-emerald-400 uppercase tracking-widest">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Verified
                                            </span>
                                            @if($donor->last_donation_date)
                                                <span class="text-[9px] text-slate-400 dark:text-slate-500 font-medium">
                                                    Last: {{ \Carbon\Carbon::parse($donor->last_donation_date)->format('M Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Call Action -->
                                    <div class="flex-shrink-0 relative z-10">
                                        <a href="tel:{{ $donor->secondary_phone ?? $donor->user->phone }}" class="w-11 h-11 rounded-xl bg-slate-900 border border-slate-800/80 flex items-center justify-center text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-red-600 hover:to-rose-600 hover:border-transparent transition-all duration-300 hover:shadow-lg hover:shadow-red-600/20" title="Call Donor">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-850 p-12 text-center rounded-3xl col-span-full space-y-4">
                                    <div class="w-16 h-16 bg-slate-50 dark:bg-slate-950 text-slate-400 dark:text-slate-700 rounded-full flex items-center justify-center mx-auto">
                                        <i class="fas fa-users-slash text-2xl"></i>
                                    </div>
                                    <div class="space-y-1">
                                        <h4 class="font-extrabold text-slate-800 dark:text-white text-base">No Donors Found</h4>
                                        <p class="text-sm text-slate-400 max-w-sm mx-auto">There are no available donors registered in this location matching your criteria. Try expanding your search filter.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination Links -->
                        <div class="pt-6">
                            {{ $donors->appends(request()->query())->links() }}
                        </div>


                    </div>
                </div>

                <!-- Urgent Requests Column (ColSpan 4) -->
                <div class="lg:col-span-4 space-y-5">
                    <!-- Title Bar -->
                    <div class="flex justify-between items-center bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-850 p-4 sm:p-5 rounded-3xl shadow-sm">
                        <div class="space-y-0.5">
                            <h2 class="text-lg font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
                                <i class="fas fa-heartbeat text-red-600 animate-pulse"></i> Urgent Needs
                            </h2>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Help Save a Life Today</p>
                        </div>
                        <span class="w-2.5 h-2.5 bg-red-600 rounded-full animate-ping"></span>
                    </div>

                    <!-- Requests List -->
                    <div class="space-y-4">
                        @forelse($bloodRequests as $request)
                            <div class="bg-white dark:bg-slate-900 rounded-3xl border-l-4 border-red-600 border border-slate-100 dark:border-slate-850/60 p-6 shadow-sm hover:shadow-lg transition-all duration-300 space-y-5 relative overflow-hidden group">
                                <div class="flex justify-between items-start">
                                    <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 text-white rounded-xl flex items-center justify-center font-black text-lg shadow-md">
                                        {{ $request->blood_group }}
                                    </div>
                                    @if($request->urgency == 'critical')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 text-[9px] font-black uppercase tracking-wider rounded-full border border-red-100 dark:border-red-900/30 animate-pulse">
                                            <span class="w-1 h-1 rounded-full bg-red-600"></span> Critical
                                        </span>
                                    @else
                                        <span class="px-3 py-1 bg-slate-50 dark:bg-slate-950 text-slate-500 dark:text-slate-400 text-[9px] font-black uppercase tracking-wider rounded-full border border-slate-100 dark:border-slate-800">
                                            Normal
                                        </span>
                                    @endif
                                </div>

                                <div class="space-y-2">
                                    <h4 class="font-extrabold text-slate-800 dark:text-slate-100 leading-snug truncate">{{ $request->hospital_name }}</h4>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-2">
                                        <i class="fas fa-map-marker-alt text-[10px] text-slate-400"></i>
                                        {{ $request->upazila->name }}, {{ $request->upazila->district->name }}
                                    </div>
                                    
                                    <!-- Schedule Details -->
                                    <div class="pt-2 grid grid-cols-2 gap-2 text-[10px] font-bold uppercase tracking-wider">
                                        <div class="bg-slate-50 dark:bg-slate-950/60 border border-slate-100 dark:border-slate-800 p-2 rounded-xl text-red-600 dark:text-red-400 text-center">
                                            <span class="block text-[8px] text-slate-400 dark:text-slate-500 mb-0.5">Required Date</span>
                                            📅 {{ \Carbon\Carbon::parse($request->required_date)->format('d M, Y') }}
                                        </div>
                                        <div class="bg-slate-50 dark:bg-slate-950/60 border border-slate-100 dark:border-slate-800 p-2 rounded-xl text-slate-700 dark:text-slate-300 text-center">
                                            <span class="block text-[8px] text-slate-400 dark:text-slate-500 mb-0.5">Required Time</span>
                                            ⏰ {{ $request->required_time ?? 'Any Time' }}
                                        </div>
                                    </div>
                                </div>

                                @if($request->blood_image)
                                    <div class="w-full h-36 rounded-2xl overflow-hidden border border-slate-100 dark:border-slate-800 relative group-hover:scale-[1.01] transition-transform duration-300">
                                        <img src="{{ Storage::url($request->blood_image) }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-slate-950/10"></div>
                                    </div>
                                @endif

                                <div class="pt-4 border-t border-slate-100 dark:border-slate-850 flex items-center justify-between gap-4">
                                    <span class="text-[10px] font-semibold text-slate-400">{{ $request->created_at->diffForHumans() }}</span>
                                    <div class="flex items-center gap-2">
                                        @auth
                                            @if(auth()->id() == $request->user_id)
                                                <form action="{{ route('blood.complete', $request->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-emerald-600 dark:text-emerald-400 font-extrabold text-xs hover:underline flex items-center gap-1" title="Mark as Completed">
                                                        <i class="fas fa-check-circle"></i> Complete
                                                    </button>
                                                </form>
                                                <form action="{{ route('blood.destroy', $request->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to remove this request?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-slate-400 hover:text-red-600 font-extrabold text-xs hover:underline" title="Remove Request">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endauth
                                        <a href="tel:{{ $request->contact_phone }}" class="bg-red-50 hover:bg-red-100 dark:bg-red-950/40 dark:hover:bg-red-900/30 text-red-600 dark:text-red-400 px-4 py-2 rounded-xl text-xs font-bold hover:underline flex items-center gap-1.5 transition-colors duration-250">
                                            <i class="fas fa-phone-alt text-[10px]"></i>
                                            <span>Call Now</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-850 p-12 text-center rounded-3xl space-y-4">
                                <div class="w-12 h-12 bg-slate-50 dark:bg-slate-950 text-slate-400 dark:text-slate-700 rounded-full flex items-center justify-center mx-auto">
                                    <i class="fas fa-clipboard-check text-xl"></i>
                                </div>
                                <div class="space-y-1">
                                    <h4 class="font-extrabold text-slate-800 dark:text-white text-sm">No Urgent Requests</h4>
                                    <p class="text-xs text-slate-400">All current requests have been fulfilled or completed. Good work!</p>
                                </div>
                            </div>
                        @endforelse
                        
                        <!-- Pagination links for requests -->
                        @if($bloodRequests->hasPages())
                            <div class="pt-4">
                                {{ $bloodRequests->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
