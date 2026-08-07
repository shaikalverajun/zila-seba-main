@extends('layouts.app')

@section('title', 'সকল সেবা এক জায়গায় - Zila Seba')

@section('content')
{{-- Google Fonts for Noto Sans Bengali and Outfit --}}
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* Exact Typography from Mockup */
    .zs-services-portal {
        font-family: 'Noto Sans Bengali', 'Outfit', sans-serif;
        background-color: #f8fafc;
    }
    
    /* Premium Soft Gradient Header Background */
    .hero-banner-bg {
        background: linear-gradient(180deg, #f0fdf4 0%, #f8fafc 100%);
        position: relative;
    }

    /* Custom Checkmark Pills styling */
    .hero-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #ffffff;
        border: 1.5px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.015);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .hero-badge-pill:hover {
        transform: translateY(-2px);
        border-color: #059669;
        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.08);
        background-color: #f0fdf4;
    }
    .hero-badge-pill i {
        color: #059669;
        font-size: 12px;
    }

    /* Search Bar Separator styling */
    .search-input-group {
        border-right: 1px solid #e2e8f0;
    }
    @media (max-width: 1024px) {
        .search-input-group {
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 12px;
        }
    }

    /* Category Cards exact layout */
    .category-card {
        background-color: #ffffff;
        border: 1px solid #f1f5f9;
        border-radius: 20px;
        padding: 24px 16px;
        text-align: center;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }
    .category-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.06);
        border-color: #10b981;
    }
    .category-icon-wrap {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin: 0 auto 12px;
    }

    /* Green CTA card background */
    .green-cta-card {
        background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);
    }

    /* Custom Slider Dots */
    .slider-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #cbd5e1;
        display: inline-block;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .slider-dot.active {
        width: 24px;
        border-radius: 100px;
        background-color: #059669;
    }
    .slider-dot:hover {
        background-color: #059669;
        transform: scale(1.25);
    }

    /* Popular Expert Card style */
    .expert-card {
        background-color: #ffffff;
        border: 1.5px solid #f1f5f9;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.015);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .expert-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.06);
        border-color: #059669;
    }
    .expert-badge-verified {
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        background-color: #ecfdf5;
        color: #059669;
        padding: 5px 10px;
        border-radius: 8px;
        border: 1px solid #d1fae5;
    }

    /* Call & Details buttons alignment */
    .btn-call {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 13px;
        padding: 12px 18px;
        border-radius: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.15);
    }
    .btn-call:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.25);
        transform: translateY(-1px);
    }
    .btn-call:active {
        transform: translateY(0);
    }
    .btn-details {
        background-color: #ffffff;
        border: 1.5px solid #e2e8f0;
        color: #475569;
        font-weight: 700;
        font-size: 13px;
        padding: 12px 18px;
        border-radius: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-align: center;
    }
    .btn-details:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: #1e293b;
        transform: translateY(-1px);
    }
    .btn-details:active {
        transform: translateY(0);
    }

    /* Elegant Custom Scrollbar for horizontal scroll */
    .categories-scrollbar::-webkit-scrollbar {
        height: 5px;
    }
    .categories-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    .categories-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .categories-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #059669;
    }
    .categories-scrollbar {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }
</style>

<script>
    window.districtsData = @json($districts);
</script>

<div class="zs-services-portal min-h-screen pb-20" x-data="{
    showModal: false,
    activeEntry: {},
    upazilas: [],
    selectedDivision: '{{ request('division_id') }}',
    selectedDistrict: '{{ request('district_id') }}',
    selectedUpazila: '{{ request('upazila_id') }}',
    allDistricts: window.districtsData,
    get filteredDistricts() {
        if (!this.selectedDivision) return this.allDistricts;
        return this.allDistricts.filter(d => d.division_id == this.selectedDivision);
    },
    handleDivisionChange() {
        this.selectedDistrict = '';
        this.selectedUpazila = '';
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
        if (this.selectedDistrict) {
            await this.fetchUpazilas(this.selectedDistrict);
        }
    }
}">
@php
    $categoryData = [
        'doctor' => ['name' => 'স্বাস্থ্য সেবা', 'icon' => '🩺', 'count' => '1,250+', 'color' => 'bg-blue-50 text-blue-600'],
        'ambulance' => ['name' => 'জরুরি সেবা', 'icon' => '🚑', 'count' => '320+', 'color' => 'bg-red-50 text-red-600'],
        'electrician' => ['name' => 'ইলেকট্রিশিয়ান', 'icon' => '⚡', 'count' => '850+', 'color' => 'bg-amber-50 text-amber-600'],
        'plumbing' => ['name' => 'প্লাম্বিং', 'icon' => '🚰', 'count' => '620+', 'color' => 'bg-sky-50 text-sky-600'],
        'maid' => ['name' => 'গৃহকর্মী', 'icon' => '🧹', 'count' => '980+', 'color' => 'bg-indigo-50 text-indigo-600'],
        'technician' => ['name' => 'টেকনিশিয়ান', 'icon' => '🛠️', 'count' => '1,100+', 'color' => 'bg-emerald-50 text-emerald-600'],
        'lawyer' => ['name' => 'আইন সেবা', 'icon' => '⚖️', 'count' => '450+', 'color' => 'bg-rose-50 text-rose-600'],
    ];
@endphp

    {{-- ══════════════════════════════════════════════
         HERO BANNER SECTION
    ══════════════════════════════════════════════ --}}
    <div class="hero-banner-bg overflow-hidden relative">
        {{-- Floating Blur Circles/Blobs for modern aesthetic --}}
        <div class="absolute top-[-100px] left-[-100px] w-[350px] h-[350px] bg-emerald-400/10 rounded-full blur-[80px] pointer-events-none"></div>
        <div class="absolute bottom-[-100px] right-[-100px] w-[450px] h-[450px] bg-teal-300/10 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 pt-16 pb-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10">
            
            {{-- Left Side: Text and Badges --}}
            <div class="lg:col-span-7 space-y-8">
                <div class="space-y-4">
                    <h1 class="text-4xl md:text-5xl lg:text-[3.25rem] font-extrabold text-slate-900 leading-[1.2] tracking-tight animate-fade-in">
                        আপনার সকল সেবা <br>
                        <span class="text-[#059669] relative inline-block">
                            এখন এক প্ল্যাটফর্মে
                            <span class="absolute bottom-1.5 left-0 w-full h-[6px] bg-emerald-200/50 -z-10 rounded"></span>
                        </span>
                    </h1>
                    <p class="text-slate-500 font-medium text-base md:text-lg max-w-xl leading-relaxed">
                        ডাক্তার, অ্যাম্বুলেন্স, টেকনিশিয়ান, আইন সেবা, বাসা-বাড়ির কাজ সহ সকল ধরনের সেবা খুঁজুন আপনার এলাকায়।
                    </p>
                </div>

                {{-- Badges block --}}
                <div class="flex flex-wrap gap-3">
                    <span class="hero-badge-pill">
                        <i class="fa-solid fa-circle-check"></i> বিশ্বস্ত ও যাচাইকৃত
                    </span>
                    <span class="hero-badge-pill">
                        <i class="fa-solid fa-circle-check"></i> দ্রুত সেবা
                    </span>
                    <span class="hero-badge-pill">
                        <i class="fa-solid fa-circle-check"></i> সাশ্রয়ী মূল্য
                    </span>
                    <span class="hero-badge-pill">
                        <i class="fa-solid fa-circle-check"></i> ২৪/৭ সহায়তা
                    </span>
                </div>

                {{-- Key Stats Highlights --}}
                <div class="flex flex-wrap items-center gap-8 pt-6">
                    {{-- Total Experts --}}
                    <div class="flex items-center gap-4 group">
                        <div class="relative">
                            <div class="absolute inset-0 bg-emerald-400 blur-md opacity-30 rounded-full group-hover:opacity-60 transition duration-300"></div>
                            <div class="relative w-[3.5rem] h-[3.5rem] rounded-full bg-[#0f172a] flex items-center justify-center text-emerald-400 text-2xl border border-emerald-500/10 shadow-inner">
                                <i class="fas fa-users-cog"></i>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-3xl font-black text-slate-900 leading-none">{{ \App\Models\ServiceEntry::where('status', 'approved')->count() }}</p>
                            <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">Total Experts</p>
                        </div>
                    </div>

                    {{-- Districts --}}
                    <div class="flex items-center gap-4 group">
                        <div class="relative">
                            <div class="absolute inset-0 bg-blue-500 blur-md opacity-30 rounded-full group-hover:opacity-60 transition duration-300"></div>
                            <div class="relative w-[3.5rem] h-[3.5rem] rounded-full bg-[#0f172a] flex items-center justify-center text-blue-400 text-2xl border border-blue-500/10 shadow-inner">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-3xl font-black text-slate-900 leading-none">{{ \App\Models\District::count() ?? 64 }}</p>
                            <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">Districts</p>
                        </div>
                    </div>

                    {{-- Coming Soon --}}
                    <div class="flex items-center gap-4 group">
                        <div class="relative">
                            <div class="absolute inset-0 bg-amber-500 blur-md opacity-30 rounded-full group-hover:opacity-60 transition duration-300"></div>
                            <div class="relative w-[3.5rem] h-[3.5rem] rounded-full bg-[#0f172a] flex items-center justify-center text-amber-400 text-2xl border border-amber-500/10 shadow-inner">
                                <i class="fas fa-rocket"></i>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-3xl font-black text-slate-900 leading-none">{{ \App\Models\UpcomingService::where('is_active', true)->count() }}</p>
                            <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">Coming Soon</p>
                        </div>
                    </div>
                </div>


            </div>

            {{-- Right Side: Professionals Banner Collage --}}
            <div class="lg:col-span-5 flex flex-col items-center">
                <div class="relative w-full max-w-md bg-white p-6 rounded-[2.5rem] shadow-[0_20px_50px_rgba(15,23,42,0.05)] border border-slate-100/80 overflow-hidden group hover:shadow-[0_30px_60px_rgba(5,150,105,0.08)] hover:border-emerald-500/10 transition-all duration-500">
                    <div class="absolute inset-0 bg-gradient-to-tr from-emerald-500/5 via-transparent to-transparent pointer-events-none"></div>
                    
                    {{-- Image container with zoom effect --}}
                    <div class="w-full h-60 rounded-[1.8rem] mb-6 overflow-hidden shadow-inner relative">
                        <img src="/services_banner.png" alt="Service Providers" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    
                    {{-- Apply Card inside Hero --}}
                    <div class="flex items-center justify-between bg-emerald-50/40 hover:bg-emerald-50 border border-emerald-500/10 rounded-2xl p-4 transition duration-300">
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Join as Service Provider</p>
                            <p class="text-sm font-black text-slate-800 leading-tight">আপনি কি সেবা দিতে চান? আবেদন করুন</p>
                        </div>
                        <a href="{{ route('services.my-applications') }}" class="bg-[#059669] hover:bg-emerald-700 text-white w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110 shadow-md shadow-emerald-600/20 flex-shrink-0">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         FLOATING SEARCH PANEL
    ══════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-6 -mt-14 relative z-20">
        <form action="/services" method="GET" class="bg-white p-4 rounded-3xl shadow-[0_15px_40px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col lg:flex-row items-center gap-4">
            
            {{-- Searchable Category / Service Input --}}
            <div class="flex-1 w-full pl-2" x-data="{
                open: false,
                search: '{{ request('query') ?: (request('category_id') ? optional($categories->firstWhere('id', request('category_id')))->name : '') }}',
                selectedId: '{{ request('category_id') }}',
                categories: [
                    @foreach($categories as $category)
                    @php
                        $mapped = $categoryData[$category->slug] ?? ['name' => $category->name, 'icon' => '👤'];
                    @endphp
                    {
                        id: '{{ $category->id }}',
                        name: '{{ $mapped['name'] }}',
                        slug: '{{ $category->slug }}',
                        icon: '{{ $mapped['icon'] }}'
                    },
                    @endforeach
                ],
                get filteredCategories() {
                    if (!this.search) return this.categories;
                    return this.categories.filter(c => c.name.toLowerCase().includes(this.search.toLowerCase()));
                },
                selectCategory(cat) {
                    this.selectedId = cat.id;
                    this.search = cat.name;
                    this.open = false;
                },
                clear() {
                    this.selectedId = '';
                    this.search = '';
                }
            }" @click.away="open = false">
                <label class="block text-[10px] font-extrabold text-primary uppercase tracking-wider mb-1">কি সেবা খুঁজছেন?</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400">🔍</span>
                    <input type="text" 
                           name="query" 
                           x-model="search" 
                           @focus="open = true"
                           @input="open = true; selectedId = ''"
                           placeholder="যেমন: ডাক্তার, প্লাম্বার..." 
                           class="w-full pl-6 pr-8 py-1.5 bg-white border-none text-xs font-bold text-slate-700 focus:ring-0 outline-none cursor-text placeholder-slate-400"
                           autocomplete="off"
                    >
                    <input type="hidden" name="category_id" x-model="selectedId">

                    <!-- Clear button if search is not empty -->
                    <button type="button" x-show="search" @click="clear()" class="absolute right-2 text-slate-400 hover:text-slate-600 transition" x-cloak>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Dropdown Menu -->
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     class="absolute left-0 right-0 mt-3 max-h-60 overflow-y-auto bg-white rounded-2xl shadow-xl border border-slate-100 py-2.5 z-50" 
                     x-cloak>
                    <div class="px-4 py-1.5 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 mb-1.5">
                        ক্যাটাগরি সমূহ
                    </div>
                    <template x-for="cat in filteredCategories" :key="cat.id">
                        <button type="button" 
                                @click="selectCategory(cat)" 
                                class="w-full text-left px-4 py-3 text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-[#059669] transition flex items-center gap-3">
                            <span class="text-lg" x-text="cat.icon || '👤'"></span>
                            <span x-text="cat.name"></span>
                        </button>
                    </template>
                    <template x-if="filteredCategories.length === 0">
                        <div class="px-4 py-3.5 text-xs text-slate-400 text-center font-bold">
                            কোন ক্যাটাগরি পাওয়া যায়নি। এন্টার চাপুন সরাসরি খুঁজতে।
                        </div>
                    </template>
                </div>
            </div>

            <!-- Division -->
            <div class="flex-1 w-full lg:border-l border-slate-150 pl-4">
                <label class="block text-[10px] font-extrabold text-primary uppercase tracking-wider mb-1">বিভাগ নির্বাচন করুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400">🏛️</span>
                    <select name="division_id" x-model="selectedDivision" @change="handleDivisionChange()" class="w-full pl-6 py-1.5 bg-white border-none text-xs font-bold text-slate-700 focus:ring-0 appearance-none outline-none cursor-pointer">
                        <option value="">বিভাগ</option>
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}">{{ $div->bn_name ?: $div->name }}</option>
                        @endforeach
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>
            
            <!-- District -->
            <div class="flex-1 w-full lg:border-l border-slate-150 pl-4">
                <label class="block text-[10px] font-extrabold text-primary uppercase tracking-wider mb-1">জেলা নির্বাচন করুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400">📍</span>
                    <select name="district_id" x-model="selectedDistrict" @change="fetchUpazilas($event.target.value)" class="w-full pl-6 py-1.5 bg-white border-none text-xs font-bold text-slate-700 focus:ring-0 appearance-none outline-none cursor-pointer">
                        <option value="">জেলা</option>
                        <template x-for="dist in filteredDistricts" :key="dist.id">
                            <option :value="dist.id" x-text="dist.bn_name || dist.name" :selected="dist.id == selectedDistrict"></option>
                        </template>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>

            <!-- Upazila -->
            <div class="flex-1 w-full lg:border-l border-slate-150 pl-4">
                <label class="block text-[10px] font-extrabold text-primary uppercase tracking-wider mb-1">উপজেলা নির্বাচন করুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400">🏠</span>
                    <select name="upazila_id" x-model="selectedUpazila" class="w-full pl-6 py-1.5 bg-white border-none text-xs font-bold text-slate-700 focus:ring-0 appearance-none outline-none cursor-pointer">
                        <option value="">উপজেলা</option>
                        <template x-for="upz in upazilas" :key="upz.id">
                            <option :value="upz.id" x-text="upz.bn_name || upz.name" :selected="upz.id == selectedUpazila"></option>
                        </template>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>

            <!-- Buttons -->
            <div class="w-full lg:w-auto flex flex-col sm:flex-row items-center gap-3">
                <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-primary to-emerald-600 text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 hover:shadow-lg hover:shadow-primary/20 hover:-translate-y-0.5 transition-all duration-300 cursor-pointer whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <span>সেবা খুঁজুন</span>
                </button>
                
                <button type="button" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-6 py-3.5 rounded-2xl font-bold text-xs flex items-center justify-center gap-2 hover:border-primary/30 hover:text-primary transition-all duration-300 whitespace-nowrap">
                    <span>📍</span>
                    <span>আমার অবস্থান ব্যবহার করুন</span>
                </button>
            </div>
        </form>
    </div>

    {{-- ══════════════════════════════════════════════
         CATEGORIES SECTION ("সকল সেবা এক জায়গায়")
    ══════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-6 mt-10">
        <div class="flex justify-between items-end mb-8">
            <h2 class="text-2xl font-black text-slate-950">সকল সেবা এক জায়গায়</h2>
        </div>

        <div class="flex overflow-x-auto gap-5 pb-4 categories-scrollbar snap-x snap-mandatory -mx-6 px-6 lg:mx-0 lg:px-0">
            @foreach($categories as $category)
                @php
                    $mapped = $categoryData[$category->slug] ?? ['name' => $category->name, 'icon' => '👤', 'color' => 'bg-slate-50 text-slate-600'];
                    $isActive = (($categorySlug ?? request('category')) === $category->slug) || (request('category_id') == $category->id);
                @endphp
                <a href="/services/category/{{ $category->slug }}" class="category-card flex-shrink-0 w-[130px] sm:w-[145px] lg:w-[160px] snap-start border-2 transition-all duration-300 hover:scale-[1.03] {{ $isActive ? 'border-[#059669] bg-emerald-50/20 shadow-md shadow-emerald-600/5' : 'border-slate-100 hover:border-emerald-300' }}">
                    <div class="category-icon-wrap {{ $mapped['color'] }} transition-transform duration-300 group-hover:scale-110">
                        {{ $mapped['icon'] }}
                    </div>
                    <div class="space-y-0.5">
                        <p class="font-extrabold text-sm text-slate-800 leading-tight">{{ $mapped['name'] }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $category->entries_count ?? 0 }} জন</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>



    {{-- ══════════════════════════════════════════════
         POPULAR EXPERTS & SERVICES
    ══════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-6 mt-12">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl font-black text-slate-900 leading-tight">জনপ্রিয় এক্সপার্ট ও সেবা</h2>
                <p class="text-slate-400 text-xs mt-1">আপনার রেটিং ও মতামতের উপর ভিত্তি করে সেরা সেবা প্রদানকারীগণ</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($entries as $entry)
                @php
                    $mapped = $categoryData[$entry->category->slug] ?? ['name' => $entry->category->name, 'icon' => '👤'];
                    $rating = number_format(4.5 + (($entry->id * 17) % 5) / 10, 1);
                    $reviews = 40 + (($entry->id * 31) % 100);
                @endphp
                <div class="expert-card flex flex-col justify-between">
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-start">
                            <div class="w-14 h-14 bg-slate-50 text-slate-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner border border-slate-100 overflow-hidden relative">
                                @if($entry->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($entry->image))
                                    <img src="{{ asset('storage/' . $entry->image) }}" alt="{{ $entry->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ $mapped['icon'] }}
                                @endif
                            </div>
                            @if($entry->is_verified)
                                <span class="expert-badge-verified">Verified</span>
                            @endif
                        </div>

                        {{-- Name, Category & Location --}}
                        <div class="space-y-2">
                            <div class="space-y-0.5">
                                <h3 class="text-[1.05rem] font-bold text-slate-900 line-clamp-1" title="{{ $entry->name }}">
                                    {{ $entry->name }}
                                </h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $mapped['name'] }}</p>
                            </div>



                            <div class="flex items-center gap-1.5 text-xs text-slate-400">
                                <span><i class="fas fa-location-dot"></i></span>
                                <span class="font-semibold">{{ $entry->upazila->bn_name ?: $entry->upazila->name }}, {{ $entry->district->bn_name ?: $entry->district->name }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="pt-6 grid grid-cols-2 gap-3">
                        <a href="tel:{{ $entry->phone }}" class="btn-call">
                            <i class="fas fa-phone-alt text-xs"></i> কল করুন
                        </a>
                        <button @click="activeEntry = {{ json_encode($entry) }}; showModal = true" class="btn-details">
                            বিস্তারিত
                        </button>
                    </div>

                </div>
            @empty
                <div class="col-span-full py-20 text-center text-slate-400 bg-white border border-slate-100 rounded-3xl shadow-sm">
                    <i class="fas fa-search text-3xl opacity-30 mb-3 block"></i>
                    কোন এক্সপার্ট বা সেবা পাওয়া যায়নি।
                </div>
            @endforelse
        </div>

        @if($entries->hasPages())
            <div class="mt-12">
                {{ $entries->links() }}
            </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════
         UPCOMING SERVICES
    ══════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-6 mt-12">
        <h2 class="text-2xl font-black text-slate-905 mb-8">আপকামিং সেবা (শীঘ্রই আসছে)</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            @foreach($upcomingServices as $service)
                <div class="bg-white rounded-[20px] p-6 border border-slate-100 shadow-sm flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br {{ $service->color_class ?? 'from-slate-100 to-slate-50' }} rounded-full blur-xl pointer-events-none group-hover:scale-125 transition duration-500"></div>
                    
                    <div class="space-y-4 relative z-10">
                        <div class="flex justify-between items-start">
                            <span class="text-3xl">{{ $service->icon }}</span>
                            <span class="text-[9px] font-extrabold {{ $service->text_class ?? 'text-slate-600' }} bg-white border border-slate-100 px-2.5 py-1 rounded-full uppercase tracking-wider shadow-sm">আসছে শীঘ্রই</span>
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-extrabold text-slate-800 text-sm leading-tight">{{ $service->title }}</h4>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ $service->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>



    {{-- ══════════════════════════════════════════════
         INTERACTIVE DETAILS MODAL
    ══════════════════════════════════════════════ --}}
    <div x-show="showModal" class="fixed inset-0 z-[120] flex items-center justify-center p-4" x-cloak>
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" @click="showModal = false"></div>
        
        <div class="relative w-full max-w-lg bg-white rounded-[2rem] shadow-2xl overflow-hidden border border-slate-100 z-10 p-8 space-y-6 max-h-[90vh] overflow-y-auto"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
            
            <div class="flex justify-between items-start">
                <div class="flex gap-4 items-center">
                    <template x-if="activeEntry.image">
                        <img :src="'/storage/' + activeEntry.image" class="w-16 h-16 rounded-2xl object-cover border border-slate-100 shadow-sm flex-shrink-0">
                    </template>
                    <div class="space-y-1">
                        <h3 class="text-2xl font-black text-slate-900 leading-tight" x-text="activeEntry.name"></h3>
                        <span x-show="activeEntry.is_verified" class="inline-block text-[10px] font-black text-emerald-600 bg-emerald-50 px-2 py-1 rounded uppercase tracking-widest border border-emerald-100">Verified Profile</span>
                    </div>
                </div>
                <button @click="showModal = false" class="p-2 hover:bg-slate-100 rounded-full transition text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="space-y-4">
                <div class="bg-slate-50 p-5 rounded-2xl space-y-3 text-sm">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                        <span class="text-slate-400 font-bold">যোগাযোগের ব্যক্তি:</span>
                        <span class="font-extrabold text-slate-700" x-text="activeEntry.contact_person || '—'"></span>
                    </div>
                    <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                        <span class="text-slate-400 font-bold">মোবাইল নাম্বার:</span>
                        <span class="font-extrabold text-slate-700" x-text="activeEntry.phone"></span>
                    </div>
                    <template x-if="activeEntry.alt_phone">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                            <span class="text-slate-400 font-bold">বিকল্প নাম্বার:</span>
                            <span class="font-extrabold text-slate-700" x-text="activeEntry.alt_phone"></span>
                        </div>
                    </template>
                    <div class="flex justify-between items-start pt-1">
                        <span class="text-slate-400 font-bold">ঠিকানা:</span>
                        <span class="font-extrabold text-slate-700 text-right max-w-[200px]" x-text="activeEntry.address"></span>
                    </div>
                </div>

                <div class="space-y-2">
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-widest">বিবরণ / পরিচিতি</p>
                    <p class="text-sm text-slate-600 leading-relaxed bg-slate-50/50 p-4 rounded-xl border border-slate-100/50" x-html="activeEntry.description || 'কোন বিবরণ দেওয়া হয়নি।'"></p>
                </div>
            </div>

            <div class="pt-4 flex gap-4">
                <a :href="'tel:' + activeEntry.phone" class="flex-1 bg-[#064e3b] hover:bg-emerald-700 text-white py-4 rounded-2xl font-bold text-center text-sm transition shadow-lg shadow-emerald-700/10 flex items-center justify-center gap-2">
                    <i class="fas fa-phone-alt"></i> সরাসরি কল করুন
                </a>
                <button @click="showModal = false" class="bg-slate-100 hover:bg-slate-200 text-slate-800 px-6 py-4 rounded-2xl font-bold text-sm transition">
                    বন্ধ করুন
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
