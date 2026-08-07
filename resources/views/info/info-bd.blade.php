@extends('layouts.app')

@section('title', 'InfoBD - জেলা, উপজেলা ও দর্শনীয় স্থানের তথ্যভান্ডার | Zila Seba')
@section('meta_description', 'বাংলাদেশের ৬৪ জেলা, ৪৯৫ উপজেলা, দর্শনীয় স্থান, ঐতিহ্যবাহী খাবার, ইতিহাস, সংস্কৃতি ও গুরুত্বপূর্ণ সকল তথ্য')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .info-page {
        font-family: 'Noto Sans Bengali', 'Outfit', sans-serif;
    }
    /* Custom Scrollbar for district list */
    .custom-scroll::-webkit-scrollbar {
        width: 5px;
    }
    .custom-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
        background: rgba(16, 185, 129, 0.2);
        border-radius: 9999px;
    }
    .custom-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(16, 185, 129, 0.5);
    }
    /* Bouncing map pin style */
    @keyframes pinBounce {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-8px) scale(1.05); }
    }
    .map-pin-pulse {
        animation: pinBounce 2s ease-in-out infinite;
    }
</style>
@endsection

@section('content')
<div class="info-page bg-slate-50 min-h-screen pb-16">
    
    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ HERO BANNER SECTION ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="relative overflow-hidden pt-12 pb-16 bg-emerald-950 text-white">
        <!-- Background graphics -->
        <div class="absolute inset-0 bg-cover bg-center opacity-15 mix-blend-overlay" style="background-image: url('https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=1200&q=80');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-950 via-emerald-900/90 to-transparent"></div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Hero Left: Headlines -->
                <div class="lg:col-span-7 space-y-6">
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-black leading-tight">
                        বাংলাদেশের সকল<br>
                        <span class="text-emerald-400">জেলা, উপজেলা ও</span><br>
                        দর্শনীয় স্থানের এক বিশ্বস্ত তথ্যভান্ডার
                    </h1>
                    <p class="text-emerald-100 text-sm sm:text-base max-w-xl leading-relaxed">
                        বাংলাদেশের ৬৪ জেলা, ৪৯৫ উপজেলা, দর্শনীয় স্থান, ঐতিহ্যবাহী খাবার, ইতিহাস, সংস্কৃতি ও গুরুত্বপূর্ণ সকল তথ্য এক জায়গায় সহজে পেয়ে যান।
                    </p>
                </div>
                
                <!-- Hero Right: Search Card -->
                <div class="lg:col-span-5">
                    <div class="bg-white/10 backdrop-blur-md p-6 sm:p-8 rounded-3xl border border-white/20 shadow-2xl">
                        <h3 class="text-white text-base sm:text-lg font-bold mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-magnifying-glass text-emerald-400"></i> জেলা বা স্থান সন্ধান করুন
                        </h3>
                        
                        <div class="relative">
                            <div class="flex items-center bg-white rounded-2xl overflow-hidden shadow-inner p-1">
                                <input type="text" id="mainSearchInput" placeholder="জেলা বা উপজেলা বা স্থান খুঁজুন..." 
                                    class="w-full px-4 py-3 bg-transparent text-slate-800 focus:outline-none placeholder-slate-400 text-sm"
                                    onkeyup="handleSearch(event)">
                                <button onclick="triggerSearch()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-xl transition duration-300 whitespace-nowrap text-sm">
                                    খুঁজুন
                                </button>
                            </div>
                            
                            <!-- Search Autocomplete Suggestions dropdown -->
                            <div id="searchSuggestions" class="absolute left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-100 max-h-60 overflow-y-auto hidden z-50 text-slate-800 text-sm">
                                <!-- Dynamically populated by JS -->
                            </div>
                        </div>

                        <!-- Trending Links — Dynamic from DB (is_popular districts) -->
                        <div class="mt-4 flex flex-wrap items-center gap-1.5 text-xs text-emerald-200">
                            <span class="font-bold text-white">জনপ্রিয় অনুসন্ধান:</span>
                            @forelse($popularDistricts->take(6) as $pop)
                                <button onclick="quickSearch('{{ $pop->bn_name ?: $pop->name }}')"
                                    class="bg-white/10 hover:bg-white/20 px-2.5 py-1 rounded-full transition text-[11px] text-emerald-200">
                                    {{ $pop->bn_name ?: $pop->name }}
                                </button>
                            @empty
                                {{-- Fallback if no popular districts set in admin --}}
                                <button onclick="quickSearch('ঢাকা')" class="bg-white/10 hover:bg-white/20 px-2.5 py-1 rounded-full transition text-[11px] text-emerald-200">ঢাকা জেলা</button>
                                <button onclick="quickSearch('কক্সবাজার')" class="bg-white/10 hover:bg-white/20 px-2.5 py-1 rounded-full transition text-[11px] text-emerald-200">কক্সবাজার</button>
                                <button onclick="quickSearch('সাজেক')" class="bg-white/10 hover:bg-white/20 px-2.5 py-1 rounded-full transition text-[11px] text-emerald-200">সাজেক ভ্যালি</button>
                                <button onclick="quickSearch('সুন্দরবন')" class="bg-white/10 hover:bg-white/20 px-2.5 py-1 rounded-full transition text-[11px] text-emerald-200">সুন্দরবন</button>
                                <button onclick="quickSearch('সিলেট')" class="bg-white/10 hover:bg-white/20 px-2.5 py-1 rounded-full transition text-[11px] text-emerald-200">সিলেট</button>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ STATS COUNTERS BAR ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl -mt-8 relative z-20">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6 divide-y md:divide-y-0 md:divide-x divide-slate-100">
                <!-- Stat 1 -->
                <div class="flex items-center gap-4 px-4 py-2 md:py-0">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800 font-sans leading-none">{{ $stats['districts'] ?? 64 }}</div>
                        <div class="text-[11px] font-bold text-slate-500 mt-1">টি জেলা</div>
                    </div>
                </div>
                <!-- Stat 2 -->
                <div class="flex items-center gap-4 px-4 pt-4 md:pt-0 py-2 md:py-0">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-location-crosshairs"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800 font-sans leading-none">{{ $stats['upazilas'] ?? 495 }}</div>
                        <div class="text-[11px] font-bold text-slate-500 mt-1">টি উপজেলা</div>
                    </div>
                </div>
                <!-- Stat 3 -->
                <div class="flex items-center gap-4 px-4 pt-4 md:pt-0 py-2 md:py-0">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800 font-sans leading-none">{{ $stats['unions'] ?? 4558 }}</div>
                        <div class="text-[11px] font-bold text-slate-500 mt-1">টি ইউনিয়ন</div>
                    </div>
                </div>
                <!-- Stat 4 -->
                <div class="flex items-center gap-4 px-4 pt-4 md:pt-0 py-2 md:py-0">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800 font-sans leading-none">{{ $stats['attractions'] ?? '2,000+' }}</div>
                        <div class="text-[11px] font-bold text-slate-500 mt-1">দর্শনীয় স্থান</div>
                    </div>
                </div>
                <!-- Stat 5 -->
                <div class="flex items-center gap-4 px-4 pt-4 md:pt-0 py-2 md:py-0">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800 font-sans leading-none">২,৩৫০+</div>
                        <div class="text-[11px] font-bold text-slate-500 mt-1">তথ্য সেবা</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ CATEGORIES GRID ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl mt-12">
        <div class="grid grid-cols-2 md:grid-cols-6 gap-5">
            <!-- Cat 1 -->
            <div class="bg-white border border-slate-100 hover:border-emerald-200 p-5 rounded-3xl text-center space-y-3 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 group shadow-sm">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto text-lg group-hover:scale-110 transition duration-300">
                    <i class="fa-solid fa-map-pin"></i>
                </div>
                <h4 class="font-black text-slate-900 text-sm">জেলা সমূহ</h4>
                <p class="text-slate-400 text-[10px] leading-relaxed">৬৪ জেলার বিস্তারিত তথ্য</p>
                <a href="javascript:void(0)" onclick="scrollToExplorer(); event.preventDefault();" class="text-emerald-600 hover:text-emerald-700 text-xs font-bold block pt-1">বিস্তারিত দেখুন →</a>
            </div>
            <!-- Cat 2 -->
            <div class="bg-white border border-slate-100 hover:border-purple-200 p-5 rounded-3xl text-center space-y-3 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 group shadow-sm">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mx-auto text-lg group-hover:scale-110 transition duration-300">
                    <i class="fa-solid fa-location-crosshairs"></i>
                </div>
                <h4 class="font-black text-slate-900 text-sm">উপজেলা সমূহ</h4>
                <p class="text-slate-400 text-[10px] leading-relaxed">সকল উপজেলার তথ্য</p>
                <a href="javascript:void(0)" onclick="scrollToElement('activeDistrictUpazilas'); event.preventDefault();" class="text-purple-600 hover:text-purple-700 text-xs font-bold block pt-1">বিস্তারিত দেখুন →</a>
            </div>
            <!-- Cat 3 -->
            <div class="bg-white border border-slate-100 hover:border-blue-200 p-5 rounded-3xl text-center space-y-3 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 group shadow-sm">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto text-lg group-hover:scale-110 transition duration-300">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <h4 class="font-black text-slate-900 text-sm">দর্শনীয় স্থান</h4>
                <p class="text-slate-400 text-[10px] leading-relaxed">দেশের সেরা দর্শনীয় স্থান</p>
                <a href="javascript:void(0)" onclick="scrollToElement('columnAttractions'); event.preventDefault();" class="text-blue-600 hover:text-blue-700 text-xs font-bold block pt-1">বিস্তারিত দেখুন →</a>
            </div>
            <!-- Cat 4 -->
            <div class="bg-white border border-slate-100 hover:border-amber-200 p-5 rounded-3xl text-center space-y-3 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 group shadow-sm">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mx-auto text-lg group-hover:scale-110 transition duration-300">
                    <i class="fa-solid fa-bowl-food"></i>
                </div>
                <h4 class="font-black text-slate-900 text-sm">ঐতিহ্যবাহী খাবার</h4>
                <p class="text-slate-400 text-[10px] leading-relaxed">দেশের ঐতিহ্যবাহী খাবার</p>
                <a href="javascript:void(0)" onclick="scrollToElement('columnFoods'); event.preventDefault();" class="text-amber-600 hover:text-amber-700 text-xs font-bold block pt-1">বিস্তারিত দেখুন →</a>
            </div>
            <!-- Cat 5 -->
            <div class="bg-white border border-slate-100 hover:border-teal-200 p-5 rounded-3xl text-center space-y-3 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 group shadow-sm">
                <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center mx-auto text-lg group-hover:scale-110 transition duration-300">
                    <i class="fa-solid fa-landmark"></i>
                </div>
                <h4 class="font-black text-slate-900 text-sm">ইতিহাস ও ঐতিহ্য</h4>
                <p class="text-slate-400 text-[10px] leading-relaxed">ইতিহাস, সংস্কৃতি ও ঐতিহ্য</p>
                <a href="javascript:void(0)" onclick="scrollToElement('columnHistory'); event.preventDefault();" class="text-teal-600 hover:text-teal-700 text-xs font-bold block pt-1">বিস্তারিত দেখুন →</a>
            </div>
            <!-- Cat 6 -->
            <div class="bg-white border border-slate-100 hover:border-red-200 p-5 rounded-3xl text-center space-y-3 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 group shadow-sm">
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center mx-auto text-lg group-hover:scale-110 transition duration-300">
                    <i class="fa-solid fa-info"></i>
                </div>
                <h4 class="font-black text-slate-900 text-sm">তথ্য সেবা</h4>
                <p class="text-slate-400 text-[10px] leading-relaxed">সকল তথ্য সেবা এক জায়গায়</p>
                <a href="{{ route('services.index') }}" class="text-red-600 hover:text-red-700 text-xs font-bold block pt-1">বিস্তারিত দেখুন →</a>
            </div>
        </div>
    </div>

    {{-- POPULAR DISTRICTS SECTION --}}
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl mt-14">
        <div class="flex items-center justify-between mb-6">
            <div><h2 class="text-2xl font-black text-slate-900">জনপ্রিয় জেলা সমূহ</h2></div>
            <a href="javascript:void(0)" onclick="scrollToExplorer(); event.preventDefault();" class="text-emerald-600 hover:text-emerald-700 font-bold text-sm flex items-center gap-1">সব জেলা দেখুন <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>
        <div class="relative px-6">
            <div class="swiper popularDistrictsSwiper overflow-hidden">
                <div class="swiper-wrapper py-2">
                    @forelse($popularDistricts as $pop)
                    <div class="swiper-slide h-auto">
                        @php $popImg = (!empty($pop->images) && is_array($pop->images) && count($pop->images)>0) ? $pop->images[0] : 'https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=600&q=80'; @endphp
                        <div onclick="selectPopularDistrict('{{ $pop->name }}')" class="bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 cursor-pointer group">
                            <div class="h-40 overflow-hidden relative">
                                <img src="{{ $popImg }}" alt="{{ $pop->bn_name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute bottom-4 left-4 right-4">
                                    <span class="bg-emerald-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider mb-1 inline-block">জনপ্রিয়</span>
                                    <h4 class="font-black text-white text-base leading-tight">{{ $pop->bn_name }}</h4>
                                </div>
                            </div>
                            <div class="p-4 grid grid-cols-3 gap-1 text-[10px] text-slate-500 text-center divide-x divide-slate-100">
                                <div><div class="font-sans font-bold text-slate-800 text-xs">{{ $pop->upazilas_count }}</div><div>উপজেলা</div></div>
                                <div><div class="font-sans font-bold text-slate-800 text-xs">{{ $pop->unions_count ?: '—' }}</div><div>ইউনিয়ন</div></div>
                                <div><div class="font-sans font-bold text-slate-800 text-xs">{{ $pop->attractions_count }}</div><div>দর্শনীয় স্থান</div></div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="swiper-slide"><div class="bg-slate-50 border border-dashed border-slate-200 rounded-3xl p-10 text-center text-slate-400 text-sm"><i class="fa-solid fa-star text-3xl text-slate-300 mb-3 block"></i><p class="font-bold text-slate-500 mb-1">কোনো জনপ্রিয় জেলা নেই</p><p class="text-xs">Admin থেকে জেলা Edit করুন ও জনপ্রিয় toggle চালু করুন</p></div></div>
                    @endforelse
                </div>
            </div>
            <button class="popular-prev absolute -left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white hover:bg-slate-50 text-slate-700 hidden sm:flex items-center justify-center shadow-lg border border-slate-100 transition z-20 hover:scale-105 active:scale-95"><i class="fa-solid fa-chevron-left text-xs"></i></button>
            <button class="popular-next absolute -right-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white hover:bg-slate-50 text-slate-700 hidden sm:flex items-center justify-center shadow-lg border border-slate-100 transition z-20 hover:scale-105 active:scale-95"><i class="fa-solid fa-chevron-right text-xs"></i></button>
        </div>
    </div>


    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ MAIN DISTRICT EXPLORER SECTION ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div id="explorer" class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl mt-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar: Districts List -->
            <div class="lg:col-span-3 bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden flex flex-col max-h-[750px]">
                <div class="p-5 border-b border-slate-100 space-y-4">
                    <h3 class="font-black text-slate-900 text-lg flex items-center gap-2">
                        <i class="fa-solid fa-map text-emerald-600"></i> জেলা সমূহ
                    </h3>
                    
                    <!-- Search within list -->
                    <div class="relative">
                        <input type="text" id="sidebarSearch" placeholder="জেলা খুঁজুন..." 
                            class="w-full pl-9 pr-4 py-2 border border-slate-100 rounded-xl bg-slate-50 text-slate-800 text-xs focus:outline-none focus:border-emerald-500 focus:bg-white transition"
                            onkeyup="filterSidebarList()">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-[10px] text-slate-400"></i>
                    </div>
                </div>
                
                <!-- Scrollable list of 64 districts -->
                <div id="sidebarList" class="flex-1 overflow-y-auto p-4 space-y-1.5 custom-scroll">
                    @foreach($districts as $d)
                    <button onclick="changeActiveDistrict({{ $d->id }})" 
                        id="districtBtn-{{ $d->id }}" 
                        data-name="{{ $d->name }}"
                        data-bn-name="{{ $d->bn_name }}"
                        class="w-full text-left px-4 py-3 rounded-2xl flex items-center justify-between transition-all duration-200 group text-slate-700 hover:bg-slate-50 border border-transparent">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-500 group-hover:bg-emerald-50 group-hover:text-emerald-600 transition">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <span class="text-xs font-black">{{ $d->bn_name }}</span>
                        </div>
                        <span class="text-[9px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full font-bold group-hover:bg-emerald-100 group-hover:text-emerald-700 transition">
                            {{ $d->upazilas_count }} উপজেলা
                        </span>
                    </button>
                    @endforeach
                </div>
                
                <!-- Sidebar footer button -->
                <div class="p-4 border-t border-slate-100">
                    <button onclick="resetSidebarList()" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl flex items-center justify-center gap-1.5 transition shadow-md shadow-emerald-600/10">
                        <i class="fa-solid fa-arrow-rotate-right"></i> তালিকা রিসেট করুন
                    </button>
                </div>
            </div>

            <!-- Right Main: District Details Container -->
            <div class="lg:col-span-9 bg-white border border-slate-100 rounded-3xl shadow-sm p-6 sm:p-8 space-y-5 flex flex-col justify-start">
                
                <!-- Top Header Info -->
                <div class="space-y-4">
                    <!-- Breadcrumbs -->
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1">
                        <span>হোম</span> <i class="fa-solid fa-chevron-right text-[8px]"></i> 
                        <span>জেলা সমূহ</span> <i class="fa-solid fa-chevron-right text-[8px]"></i> 
                        <span id="breadcrumbActive" class="text-emerald-600">ঢাকা জেলা</span>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2">
                        <div>
                            <h2 id="activeDistrictName" class="text-2xl sm:text-3xl font-black text-slate-900">ঢাকা জেলা</h2>
                            <p id="activeDistrictDivision" class="text-xs font-bold text-emerald-600 mt-1 uppercase tracking-wide">ঢাকা বিভাগ</p>
                        </div>
                        <a id="activeDistrictLink" href="javascript:void(0)" target="_blank" class="text-xs text-slate-400 hover:text-emerald-600 font-bold transition flex items-center gap-1">
                            <i class="fa-solid fa-globe"></i> অফিসিয়াল ওয়েবসাইট
                        </a>
                    </div>

                    <!-- Description -->
                    <p id="activeDistrictDescription" class="text-slate-600 text-sm leading-relaxed">
                        <!-- Populated by JS -->
                    </p>
                </div>

                <!-- Split layout: Info Grid + Dynamic Image Slider -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-stretch pt-2">
                    
                    <!-- Left: Technical Specs Table -->
                    <div class="md:col-span-5 bg-slate-50 border border-slate-100 rounded-2xl p-5 space-y-4">
                        <h4 class="text-xs font-black text-slate-900 uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-200 pb-2">
                            <i class="fa-solid fa-list-check text-emerald-600"></i> জেলার পরিচিতি ও বিবরণ
                        </h4>
                        
                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between py-1 border-b border-slate-200/50">
                                <span class="text-slate-500">জেলার আয়তন</span>
                                <strong id="specArea" class="text-slate-800">—</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/50">
                                <span class="text-slate-500">জনসংখ্যা</span>
                                <strong id="specPopulation" class="text-slate-800">—</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/50">
                                <span class="text-slate-500">ইউনিয়নের সংখ্যা</span>
                                <strong id="specUnions" class="text-slate-800">—</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/50">
                                <span class="text-slate-500">ডাক কোড</span>
                                <strong id="specZip" class="text-slate-800">—</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/50">
                                <span class="text-slate-500">স্থাপিত সাল</span>
                                <strong id="specEstablished" class="text-slate-800">—</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/50">
                                <span class="text-slate-500">জেলা প্রশাসক</span>
                                <strong id="specDC" class="text-slate-800">—</strong>
                            </div>
                            <div id="specDCPhoneRow" class="flex justify-between py-1 border-b border-slate-200/50" style="display:none!important">
                                <span class="text-slate-500">ডিসি ফোন</span>
                                <strong id="specDCPhone" class="text-slate-800">—</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Dynamic Carousel / Slideshow -->
                    <div class="md:col-span-7 bg-slate-50 border border-slate-100 rounded-2xl relative overflow-hidden min-h-[260px] flex flex-col justify-end shadow-sm">
                        <!-- Image elements dynamically replaced by JS -->
                        <img id="carouselImage" src="" alt="District Slider" class="absolute inset-0 w-full h-full object-cover transition-all duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        
                        <!-- Prev/Next Controls inside slider -->
                        <button onclick="prevSlide()" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center text-xs transition z-10 backdrop-blur-sm">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button onclick="nextSlide()" class="absolute right-3.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center text-xs transition z-10 backdrop-blur-sm">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                        
                        <!-- Slider pagination dots indicators -->
                        <div id="carouselDots" class="flex justify-center gap-1.5 p-4 relative z-10">
                            <!-- Dots dynamically populated by JS -->
                        </div>
                    </div>
                </div>

                <!-- Sub-section: Upazilas list -->
                <div class="space-y-4 pt-2">
                    <h4 class="text-xs font-black text-slate-900 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-location-crosshairs text-emerald-600"></i> উপজেলা সমূহ
                    </h4>
                    
                    <div id="activeDistrictUpazilas" class="flex flex-wrap gap-2.5">
                        <!-- Upazila pills dynamically populated by JS -->
                    </div>
                    
                    <!-- Search Upazila button redirects -->
                    <div class="pt-2 flex justify-start">
                        <a href="javascript:void(0)" onclick="focusSearch(); event.preventDefault();" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl flex items-center gap-1.5 transition shadow-lg shadow-emerald-600/15">
                            <i class="fa-solid fa-globe"></i> সকল উপজেলা দেখুন
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ BOTTOM COLUMNS GRID ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl mt-14">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            <!-- Column 1: Attraction lists -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 space-y-4 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="font-black text-slate-900 text-sm flex items-center gap-1.5">
                        <i class="fa-solid fa-camera text-emerald-600"></i> স্থানীয় স্থান
                    </h3>
                    <a href="javascript:void(0)" onclick="scrollToExplorer(); event.preventDefault();" class="text-[10px] text-emerald-600 hover:underline font-bold">সব দেখুন →</a>
                </div>
                
                <div id="columnAttractions" class="space-y-4 flex-1 my-3">
                    <!-- Dynamic attraction rows -->
                </div>
            </div>

            <!-- Column 2: Traditional Foods lists -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 space-y-4 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="font-black text-slate-900 text-sm flex items-center gap-1.5">
                        <i class="fa-solid fa-utensils text-emerald-600"></i> ঐতিহ্যবাহী খাবার
                    </h3>
                    <a href="javascript:void(0)" onclick="scrollToExplorer(); event.preventDefault();" class="text-[10px] text-emerald-600 hover:underline font-bold">সব দেখুন →</a>
                </div>
                
                <div id="columnFoods" class="space-y-4 flex-1 my-3">
                    <!-- Dynamic food items with round frames -->
                </div>
            </div>

            <!-- Column 3: History snippets -->
            <div id="columnHistory" class="bg-white border border-slate-100 rounded-3xl p-6 space-y-4 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="font-black text-slate-900 text-sm flex items-center gap-1.5">
                        <i class="fa-solid fa-landmark text-emerald-600"></i> ইতিহাস ও ঐতিহ্য
                    </h3>
                    <a href="javascript:void(0)" onclick="scrollToExplorer(); event.preventDefault();" class="text-[10px] text-emerald-600 hover:underline font-bold">সব দেখুন →</a>
                </div>
                
                <div class="space-y-4 flex-1 my-3 flex flex-col justify-between">
                    <div class="h-32 rounded-2xl overflow-hidden bg-slate-100">
                        <img id="historyImage" src="https://images.unsplash.com/photo-1608958416719-75c5e8adfe7c?auto=format&fit=crop&w=350&q=80" alt="History Image" class="w-full h-full object-cover">
                    </div>
                    <p id="historySnippet" class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                        <!-- Populated by JS -->
                    </p>
                    <button onclick="scrollToExplorer()" class="w-full py-2 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200/50 hover:border-emerald-200 text-[11px] font-black rounded-xl transition">
                        বিস্তারিত পড়ুন
                    </button>
                </div>
            </div>

            <!-- Column 4: Bangladesh Map Widget with relocating active coordinates pin -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 space-y-4 shadow-sm flex flex-col">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="font-black text-slate-900 text-sm flex items-center gap-1.5">
                        <i class="fa-solid fa-map-location-dot text-emerald-600"></i> অবস্থান মানচিত্র
                    </h3>
                </div>
                
                <div class="w-full flex-1 min-h-[250px] relative">
                    <div id="leafletMap" class="absolute inset-0 w-full h-full rounded-2xl border border-slate-200 bg-slate-50" style="z-index: 10;"></div>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ JAVASCRIPT STATE ENGINE ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // Raw database collections passed from controller
    const allDistricts = @json($districts);
    const divisionsData = @json($divisions);
    const upazilasMap = @json($upazilasMap);
    const attractionsMap = @json($attractionsMap);

    const premiumOverrides = {
        "Comilla": {
            description: "কুমিল্লা জেলা বাংলাদেশের পূর্ব-মধ্যাঞ্চলে অবস্থিত চট্টগ্রাম বিভাগের একটি ঐতিহ্যবাহী জেলা। এই অঞ্চলটি প্রাচীন সমতট রাজ্যের অংশ ছিল এবং এটি তার সমৃদ্ধ ঐতিহাসিক নিদর্শন, শালবন বিহার এবং মিষ্টি রসমালাইয়ের জন্য সুপরিচিত।",
            area: "৩,১৪০.৬০ বর্গ কিমি",
            population: "৩৪,০৭,২৭৬ জন (২০২২)",
            zip: "৩৫০০",
            established: "১৭৯০ সাল",
            dc: "খন্দকার ইয়াসির আরেফীন",
            website: "www.comilla.gov.bd",
            images: [
                "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=800&q=80"
            ],
            attractions: [
                { name: "ময়নামতি শালবন বিহার", rating: "৪.৮", image: "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=150&q=80" },
                { name: "ধর্মসাগর দিঘী", rating: "৪.৬", image: "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=150&q=80" },
                { name: "লালমাই পাহাড়", rating: "৪.৫", image: "https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=150&q=80" }
            ],
            foods: [
                { name: "কুমিল্লার রসমালাই", rating: "৪.৯", image: "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=150&q=80" },
                { name: "ঐতিহ্যবাহী খাদি পিঠা", rating: "৪.৪", image: "https://images.unsplash.com/photo-1633945274405-b6c8069047b0?auto=format&fit=crop&w=150&q=80" }
            ],
            history: "কুমিল্লার ইতিহাস অত্যন্ত প্রাচীন। এটি প্রাচীন সমতটের রাজধানী ছিল। ঐতিহাসিক ময়নামতি ও শালবন বিহার খ্রিষ্টীয় সপ্তম থেকে দ্বাদশ শতকের বৌদ্ধ সভ্যতার নিদর্শন বহন করে।",
            lat: 23.4682,
            lon: 91.1788
        },
        "Dhaka": {
            description: "ঢাকা জেলা বাংলাদেশের মধ্য-উত্তরাঞ্চলে অবস্থিত এবং দেশের অন্যতম গুরুত্বপূর্ণ ও প্রাচীন শহর। এটি বাংলাদেশের রাজধানী ও সর্ববৃহৎ জেলা। বুড়িগঙ্গা নদীর তীরে অবস্থিত এই ঐতিহাসিক জেলা মুঘল আমল থেকে শুরু করে আধুনিক কাল পর্যন্ত ব্যবসা-বাণিজ্য, সংস্কৃতি ও রাজনীতির প্রধান কেন্দ্র হিসেবে চলে আসছে।",
            area: "১,৪৬৩.৬০ বর্গ কিমি",
            population: "৪৪,০৭,২৭৬ জন (২০২২)",
            zip: "১২০০",
            established: "১৭৭২ সাল",
            dc: "মোহাম্মদ মইনুল ইসলাম",
            website: "www.dhaka.gov.bd",
            images: [
                "https://images.unsplash.com/photo-1608958416719-75c5e8adfe7c?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1599074900409-e85d9ecb4b7a?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1562513881-7034739b626e?auto=format&fit=crop&w=800&q=80"
            ],
            attractions: [
                { name: "আহসান মঞ্জিল", rating: "৪.৮", image: "https://images.unsplash.com/photo-1608958416719-75c5e8adfe7c?auto=format&fit=crop&w=150&q=80" },
                { name: "লালবাগ কেল্লা", rating: "৪.৭", image: "https://images.unsplash.com/photo-1599074900409-e85d9ecb4b7a?auto=format&fit=crop&w=150&q=80" },
                { name: "জাতীয় সংসদ ভবন", rating: "৪.৭", image: "https://images.unsplash.com/photo-1562513881-7034739b626e?auto=format&fit=crop&w=150&q=80" },
                { name: "বুড়িগঙ্গা নদীর তীর", rating: "৪.৪", image: "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=150&q=80" }
            ],
            foods: [
                { name: "ঢাকার বিরিয়ানি", rating: "৪.৮", image: "https://images.unsplash.com/photo-1633945274405-b6c8069047b0?auto=format&fit=crop&w=150&q=80" },
                { name: "হালিম", rating: "৪.৭", image: "https://images.unsplash.com/photo-1541832676-9b763b0239ab?auto=format&fit=crop&w=150&q=80" },
                { name: "কাচ্চি বিরিয়ানি", rating: "৪.৬", image: "https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=150&q=80" },
                { name: "চিতই পিঠা", rating: "৪.৫", image: "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=150&q=80" }
            ],
            history: "ঢাকার ঐতিহাসিক গুরুত্ব অপরিসীম। মুঘল সুবাদার ইসলাম খান ১৬১০ সালে ঢাকাকে সুবাহ বাংলার রাজধানী ঘোষণা করেন। বুড়িগঙ্গার তীরের এই নগরী দীর্ঘ চারশত বছরেরও বেশি সময়ের আন্দোলন ও সংগ্রামের রাজসাক্ষী।",
            lat: 23.8103,
            lon: 90.4125
        },
        "Chittagong": {
            description: "চট্টগ্রাম জেলা বাংলাদেশের দক্ষিণ-পূর্বাঞ্চলে অবস্থিত একটি প্রধান প্রশাসনিক ও বন্দর নগরী। এটি দেশের অর্থনৈতিক হৃদপিণ্ড হিসেবে পরিচিত, কারণ এখানে দেশের সিংহভাগ আমদানি-রপ্তানি বাণিজ্য পরিচালিত হয়। পাহাড়, সমুদ্র ও নদীবেষ্টিত এই এলাকা পর্যটকদের অন্যতম প্রধান আকর্ষণ।",
            area: "৫,২৮২.৯২ বর্গ কিমি",
            population: "৯১,৫৬,৭৩০ জন (২০২২)",
            zip: "৪০০০",
            established: "১৬৬৬ সাল",
            dc: "ফরিদা ইয়াসমিন",
            website: "www.chittagong.gov.bd",
            images: [
                "https://images.unsplash.com/photo-1624314155184-a14a38dfc7a7?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1582738411706-bfc8e691d1c2?auto=format&fit=crop&w=800&q=80"
            ],
            attractions: [
                { name: "পতেঙ্গা সমুদ্র সৈকত", rating: "৪.৭", image: "https://images.unsplash.com/photo-1582738411706-bfc8e691d1c2?auto=format&fit=crop&w=150&q=80" },
                { name: "ফয়েজ লেক", rating: "৪.৬", image: "https://images.unsplash.com/photo-1624314155184-a14a38dfc7a7?auto=format&fit=crop&w=150&q=80" }
            ],
            foods: [
                { name: "মেজবানি মাংস", rating: "৪.৯", image: "https://images.unsplash.com/photo-1633945274405-b6c8069047b0?auto=format&fit=crop&w=150&q=80" },
                { name: "কালা ভুনা", rating: "৪.৯", image: "https://images.unsplash.com/photo-1541832676-9b763b0239ab?auto=format&fit=crop&w=150&q=80" },
                { name: "বেলা বিস্কুট", rating: "৪.৭", image: "https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=150&q=80" }
            ],
            history: "প্রাচীনকাল থেকেই চট্টগ্রাম বন্দর বিশ্বজুড়ে সুপরিচিত ছিল। ইবনে বতুতা, ফা হিয়েনসহ বিশ্বখ্যাত পর্যটকরা চট্টগ্রাম ভ্রমণ করেছেন। ১৬৬৬ সালে মুঘলরা আরাকানদের পরাজিত করে চট্টগ্রামের নাম রাখেন ইসলামাবাদ।",
            lat: 22.3569,
            lon: 91.7832
        },
        "Rajshahi": {
            description: "রাজশাহী জেলা বাংলাদেশের পশ্চিমাঞ্চলে পদ্মা নদীর তীরে অবস্থিত একটি ঐতিহ্যবাহী জেলা। রেশম ও সুস্বাদু আমের জন্য এটি বিশেষভাবে বিখ্যাত, তাই একে 'রেশম নগরী' এবং 'আমের রাজধানী' বলা হয়। দেশের অন্যতম পরিচ্ছন্ন ও শিক্ষানগরী হিসেবে এর বিশেষ সুখ্যাতি রয়েছে।",
            area: "২,৪০৭ বর্গ কিমি",
            population: "২৯,১৫,০০৮ জন (২০২২)",
            zip: "৬০০০",
            established: "১৭৭২ সাল",
            dc: "মো. আব্দুল জলিল",
            website: "www.rajshahi.gov.bd",
            images: [
                "https://images.unsplash.com/photo-1567157577867-05ccb1388e66?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=800&q=80"
            ],
            attractions: [
                { name: "পুঠিয়া রাজবাড়ী", rating: "৪.৭", image: "https://images.unsplash.com/photo-1567157577867-05ccb1388e66?auto=format&fit=crop&w=150&q=80" },
                { name: "বরেন্দ্র গবেষণা জাদুঘর", rating: "৪.৮", image: "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=150&q=80" }
            ],
            foods: [
                { name: "রাজশাহীর মিষ্টি আম", rating: "৪.৯", image: "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=150&q=80" },
                { name: "কলাইয়ের রুটি", rating: "৪.৭", image: "https://images.unsplash.com/photo-1541832676-9b763b0239ab?auto=format&fit=crop&w=150&q=80" }
            ],
            history: "ঐতিহাসিক বরেন্দ্র অঞ্চলের অংশ রাজশাহী জেলা সেন ও পাল বংশের রাজত্বের সাক্ষী। ব্রিটিশ ইস্ট ইন্ডিয়া কোম্পানির আমলে এখানে অন্যতম বড় রেশম কুঠি গড়ে ওঠে। রেশম চাষে এই এলাকার সমৃদ্ধি বিশ্বখ্যাত।",
            lat: 24.3636,
            lon: 88.6241
        },
        "Sylhet": {
            description: "সিলেট জেলা বাংলাদেশের উত্তর-পূর্বাঞ্চলে অবস্থিত একটি ধর্মীয় ও প্রাকৃতিকভাবে সমৃদ্ধ জেলা। দুটি পাতা একটি কুঁড়ির দেশ বলা হয় সিলেটকে। সবুজ চা বাগান, উথাল-পাথাল পাহাড়ি ছড়া ও স্বচ্ছ পানির নদী জাফলং, রাতারগুলের জলাবন এবং হযরত শাহজালাল (র.) ও শাহপরান (র.)-এর পুণ্যভূমি হিসেবে এটি সমধিক পরিচিত।",
            area: "৩,৪৯৫.২৪ বর্গ কিমি",
            population: "৩৮,৬২,৪৩০ জন (২০২২)",
            zip: "৩১০০",
            established: "১৭৮২ সাল",
            dc: "শেখ রাসেল হাসান",
            website: "www.sylhet.gov.bd",
            images: [
                "https://images.unsplash.com/photo-1628155930542-3c7a64e2c833?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=800&q=80"
            ],
            attractions: [
                { name: "জাফলং জিরো পয়েন্ট", rating: "৪.৭", image: "https://images.unsplash.com/photo-1628155930542-3c7a64e2c833?auto=format&fit=crop&w=150&q=80" },
                { name: "রাতারগুল সোয়াম্প ফরেস্ট", rating: "৪.৮", image: "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=150&q=80" }
            ],
            foods: [
                { name: "সাত রঙের চা", rating: "৪.৮", image: "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=150&q=80" },
                { name: "আখনি পোলাও", rating: "৪.৬", image: "https://images.unsplash.com/photo-1633945274405-b6c8069047b0?auto=format&fit=crop&w=150&q=80" }
            ],
            history: "হযরত Shahjalal এবং ৩১৩ জন আউলিয়ার সিলেটে আগমনের পর এই অঞ্চলের ইতিহাস পাল্টে যায়। পূর্বে শ্রীহট্ট নামে পরিচিত এই অঞ্চলটি আসাম প্রদেশের অংশও ছিল এবং ১৯৪৭ সালের গণভোটের মাধ্যমে পূর্ব বাংলায় যুক্ত হয়।",
            lat: 24.8949,
            lon: 91.8687
        },
        "Khulna": {
            description: "খুলনা জেলা বাংলাদেশের দক্ষিণ-পশ্চিমাঞ্চলে রূপসা ও ভৈরব নদীর তীরে অবস্থিত একটি শিল্প ও বাণিজ্যিক নগরী। বিশ্বের বৃহত্তম ম্যানগ্রোভ বন সুন্দরবনের সিংহভাগ এই জেলায় অবস্থিত। এছাড়াও রুপালি চিংড়ি ও মৃৎশিল্পের জন্য খুলনা জেলা অনন্য।",
            area: "৪,৩৯৪.৪৫ বর্গ কিমি",
            population: "২৬,১৬,৫৮০ জন (২০২২)",
            zip: "৯০০০",
            established: "১৮৮২ সাল",
            dc: "খন্দকার ইয়াসির আরেফীন",
            website: "www.khulna.gov.bd",
            images: [
                "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=800&q=80"
            ],
            attractions: [
                { name: "সুন্দরবন অভয়ারণ্য", rating: "৪.৯", image: "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=150&q=80" },
                { name: "রূপসা সেতু", rating: "৪.৫", image: "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=150&q=80" }
            ],
            foods: [
                { name: "চুইঝাল গরুর মাংস", rating: "৪.৯", image: "https://images.unsplash.com/photo-1633945274405-b6c8069047b0?auto=format&fit=crop&w=150&q=80" },
                { name: "বাগদা চিংড়ি", rating: "৪.৮", image: "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=150&q=80" }
            ],
            history: "মোঘল ও ব্রিটিশ আমলে ভৈরব তীরের এই জনপদ নদী বাণিজ্যের অন্যতম মূল কেন্দ্র ছিল। হযরত খান জাহান আলী এই অঞ্চলের প্রভূত উন্নয়ন সাধন করেন এবং ঐতিহ্যবাহী জলাধার ও বিশ্ব ঐতিহ্য ষাট গম্বুজ মসজিদ নির্মাণ করেন।",
            lat: 22.8456,
            lon: 89.5403
        }
    };

    

    // Client state managers
    let currentDistrictId = null;
    let currentDistrictData = null;
    let currentImageIndex = 0;
    
    // Leaflet map instance and active marker reference
    let leafletMap = null;
    let mapMarker = null;

    // Run automatically on page load
    window.addEventListener('DOMContentLoaded', () => {
        // Initialize Leaflet map targeting Bangladesh center (approx 23.6850, 90.3563)
        try {
            leafletMap = L.map('leafletMap', {
                scrollWheelZoom: false, // Avoid hijacking scroll
                dragging: !L.Browser.mobile, // Dragging enabled except on mobile (allows scrolling page)
                tap: !L.Browser.mobile
            }).setView([23.6850, 90.3563], 7);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 18
            }).addTo(leafletMap);

            // Handcrafted premium marker icon using the pulsing rose location icon to fit beautifully with design
            const customIcon = L.divIcon({
                html: `
                    <div class="relative flex items-center justify-center" style="margin-top: -24px;">
                        <i class="fa-solid fa-location-pin text-rose-600 text-3xl drop-shadow-[0_4px_6px_rgba(0,0,0,0.3)] map-pin-pulse z-20"></i>
                        <div class="absolute bottom-0 w-2 h-1 bg-black/35 rounded-full scale-100 blur-[1px] z-10"></div>
                        <div class="absolute w-6 h-6 rounded-full bg-rose-500/20 border border-rose-500/40 animate-ping z-0"></div>
                    </div>
                `,
                className: 'custom-map-marker-wrapper',
                iconSize: [32, 32],
                iconAnchor: [16, 32]
            });

            mapMarker = L.marker([23.6850, 90.3563], { icon: customIcon }).addTo(leafletMap);
        } catch (error) {
            console.error("Leaflet initialization failed: ", error);
        }

        // Initialize Swiper for Popular Districts
        new Swiper('.popularDistrictsSwiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            navigation: {
                nextEl: '.popular-next',
                prevEl: '.popular-prev',
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                1024: { slidesPerView: 5 }
            }
        });

        // Default select Comilla or Dhaka if found, else first district
        const defaultD = allDistricts.find(d => d.name === 'Dhaka') || allDistricts[0];
        if (defaultD) {
            changeActiveDistrict(defaultD.id);
        }
    });

    function getImageUrl(src) {
        if (!src) return "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=150&q=80";
        if (src.startsWith('http') || src.startsWith('/') || src.startsWith('data:')) {
            return src;
        }
        return '/storage/' + src;
    }

    // Helper: Build structured data from DB values and premium content fallback overrides
    function compileDistrictData(d) {
        const override = premiumOverrides[d.name] || premiumOverrides[d.bn_name] || {};
        
        // Find division name
        const divisionObj = divisionsData.find(div => div.id === d.division_id);
        const divisionName = divisionObj ? (divisionObj.bn_name || divisionObj.name) : 'বাংলাদেশ';

        // Get upazilas list
        const upazilas = upazilasMap[d.id] || [];

        // Dynamic attractions fallback if database is empty
        let attractions = attractionsMap[d.id] || [];
        if (attractions.length === 0) {
            attractions = override.attractions ? override.attractions : [
                { name: "কেন্দ্রীয় জামে মসজিদ", rating: "৪.৫", image: "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=150&q=80" },
                { name: "ঐতিহাসিক নদী ঘাট", rating: "৪.৪", image: "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=150&q=80" },
                { name: "জেলা স্মৃতিসৌধ ও উদ্যান", rating: "৪.৩", image: "https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=150&q=80" }
            ];
        }

        // Prioritize DB fields, fallback to overrides, then default strings
        const description = d.description || override.description || `${d.bn_name} জেলা বাংলাদেশের ${divisionName} বিভাগের একটি ঐতিহাসিক অঞ্চল। এই অঞ্চলটি প্রাচীনকাল থেকেই তার বিশিষ্ট কৃষ্টি, সংস্কৃতি ও প্রাকৃতিক সৌন্দর্যের জন্য পরিচিত।`;
        const area = d.area || override.area || "—";
        const population = d.population || override.population || "—";
        const zip = d.zip || override.zip || "—";
        const established = d.established || override.established || "—";
        const dc = d.dc || override.dc || "—";
        const website = d.url || override.website || `www.${d.name.toLowerCase()}.gov.bd`;
        const history = d.culture || d.culture_text || override.history || `${d.bn_name} জেলার ঐতিহাসিক ও সাংস্কৃতিক গুরুত্ব অপরিসীম। প্রাচীন শাসন আমল ও আমাদের মহান মুক্তিযুদ্ধের গৌরবময় স্মৃতির সাক্ষী এই জেলাটি বাংলাদেশের গৌরব।`;
        
        let images = [];
        if (d.images && d.images.length > 0) {
            images = d.images;
        } else if (override.images && override.images.length > 0) {
            images = override.images;
        } else {
            images = [
                "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1588702547919-26089e690ecc?auto=format&fit=crop&w=800&q=80"
            ];
        }

        let foods = [];
        if (d.foods && d.foods.length > 0) {
            foods = d.foods;
        } else if (override.foods && override.foods.length > 0) {
            foods = override.foods;
        } else {
            foods = [
                { name: `${d.bn_name} এর মিষ্টি`, rating: "৪.৭", image: "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=150&q=80" },
                { name: "ঐতিহ্যালবাহী হালিম", rating: "৪.৫", image: "https://images.unsplash.com/photo-1541832676-9b763b0239ab?auto=format&fit=crop&w=150&q=80" }
            ];
        }

        const lat = d.lat || override.lat || 23.6850;
        const lon = d.lon || override.lon || 90.3563;
        
        // Count from upazila count fallback or database unions_count field
        const unions = d.unions_count || override.unions || '—';

        return {
            id: d.id,
            name: d.name,
            bn_name: d.bn_name,
            divisionName: divisionName,
            description: description,
            area: area,
            population: population,
            unions: String(unions),
            zip: zip,
            established: established,
            dc: dc,
            dc_phone: d.dc_phone || null,
            website: website,
            images: images,
            upazilas: upazilas,
            attractions: attractions,
            foods: foods,
            history: history,
            lat: lat,
            lon: lon
        };
    }

    function changeActiveDistrict(id, highlightUpazilaName = null) {
        const rawD = allDistricts.find(d => d.id === id);
        if (!rawD) return;

        currentDistrictId = id;
        currentDistrictData = compileDistrictData(rawD);
        currentDistrictData.highlightedUpazila = highlightUpazilaName;
        currentImageIndex = 0;

        updateUIComponents();
    }

    // Updates all detailed view panels and widgets based on current selection
    function updateUIComponents() {
        if (!currentDistrictData) return;

        // 1. Text & Headers
        document.getElementById('breadcrumbActive').innerText = currentDistrictData.bn_name;
        document.getElementById('activeDistrictName').innerText = currentDistrictData.bn_name;
        document.getElementById('activeDistrictDivision').innerText = currentDistrictData.divisionName;
        document.getElementById('activeDistrictDescription').innerText = currentDistrictData.description;
        
        // Link update safely
        const webLink = document.getElementById('activeDistrictLink');
        let webUrl = currentDistrictData.website;
        if (webUrl && webUrl.trim() !== '') {
            if (!webUrl.startsWith('http://') && !webUrl.startsWith('https://')) {
                webUrl = 'https://' + webUrl;
            }
            webLink.href = webUrl;
            webLink.style.display = 'inline-flex';
        } else {
            webLink.href = 'javascript:void(0)';
            webLink.style.display = 'none';
        }

        // 2. Info spec grid values
        document.getElementById('specArea').innerText = currentDistrictData.area || '—';
        document.getElementById('specPopulation').innerText = currentDistrictData.population || '—';
        document.getElementById('specUnions').innerText = currentDistrictData.unions || '—';
        document.getElementById('specZip').innerText = currentDistrictData.zip || '—';
        document.getElementById('specEstablished').innerText = currentDistrictData.established || '—';
        document.getElementById('specDC').innerText = currentDistrictData.dc || '—';

        // DC Phone (show row only if data exists)
        const dcPhoneRow = document.getElementById('specDCPhoneRow');
        const dcPhoneEl = document.getElementById('specDCPhone');
        if (currentDistrictData.dc_phone) {
            dcPhoneEl.innerText = currentDistrictData.dc_phone;
            dcPhoneRow.style.display = 'flex';
        } else {
            dcPhoneRow.style.display = 'none';
        }


        // 3. Carousel images
        updateCarousel();

        // 4. Upazila pills list
        const upazilaContainer = document.getElementById('activeDistrictUpazilas');
        upazilaContainer.innerHTML = '';
        if (currentDistrictData.upazilas.length > 0) {
            currentDistrictData.upazilas.forEach(u => {
                const badge = document.createElement('div');
                const isHighlighted = currentDistrictData.highlightedUpazila && 
                    (u.bn_name.trim() === currentDistrictData.highlightedUpazila.trim() || 
                     u.name.toLowerCase().trim() === currentDistrictData.highlightedUpazila.toLowerCase().trim());
                
                if (isHighlighted) {
                    badge.className = "bg-emerald-600 border border-emerald-700 text-white text-xs px-3.5 py-2 rounded-xl font-black transition duration-300 transform scale-110 shadow-md animate-pulse cursor-default";
                } else {
                    badge.className = "bg-slate-50 border border-slate-200/60 text-slate-800 text-xs px-3.5 py-2 rounded-xl font-medium transition cursor-default hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700";
                }
                
                badge.innerText = u.bn_name;
                upazilaContainer.appendChild(badge);
            });
        } else {
            upazilaContainer.innerHTML = `<div class="text-slate-400 text-xs py-2">কোনো উপজেলা ডাটাবেজে পাওয়া যায়নি।</div>`;
        }

        // 5. Sidebar highlights class assignments
        allDistricts.forEach(d => {
            const btn = document.getElementById(`districtBtn-${d.id}`);
            if (btn) {
                if (d.id === currentDistrictId) {
                    btn.className = "w-full text-left px-4 py-3 rounded-2xl flex items-center justify-between transition-all duration-200 group bg-emerald-50 text-emerald-800 border border-emerald-100";
                } else {
                    btn.className = "w-full text-left px-4 py-3 rounded-2xl flex items-center justify-between transition-all duration-200 group text-slate-700 hover:bg-slate-50 border border-transparent";
                }
            }
        });

        // 6. Column 1: Attractions update
        const attractionsList = document.getElementById('columnAttractions');
        attractionsList.innerHTML = '';
        currentDistrictData.attractions.forEach(attr => {
            const row = document.createElement('div');
            row.className = "flex items-center gap-3.5 p-1 hover:bg-slate-50 rounded-2xl transition cursor-default";
            row.innerHTML = `
                <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0">
                    <img src="${getImageUrl(attr.image)}" alt="${attr.name}" class="w-full h-full object-cover">
                </div>
                <div class="self-center">
                    <h4 class="font-black text-slate-900 text-xs leading-snug">${attr.name}</h4>
                </div>
            `;
            attractionsList.appendChild(row);
        });

        // 7. Column 2: Foods update
        const foodsList = document.getElementById('columnFoods');
        foodsList.innerHTML = '';
        currentDistrictData.foods.forEach(f => {
            const row = document.createElement('div');
            row.className = "flex items-center gap-3.5 p-1 hover:bg-slate-50 rounded-2xl transition cursor-default";
            row.innerHTML = `
                <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-100 flex-shrink-0 border-2 border-slate-100 shadow-sm">
                    <img src="${getImageUrl(f.image)}" alt="${f.name}" class="w-full h-full object-cover">
                </div>
                <div class="self-center">
                    <h4 class="font-black text-slate-900 text-xs leading-snug">${f.name}</h4>
                </div>
            `;
            foodsList.appendChild(row);
        });

        // 8. Column 3: History block update
        document.getElementById('historySnippet').innerText = currentDistrictData.history;
        if (currentDistrictData.images && currentDistrictData.images.length > 0) {
            document.getElementById('historyImage').src = getImageUrl(currentDistrictData.images[0]);
        }

        // 9. Column 4: Bangladesh Map relocate pin marker
        relocateMapPin(currentDistrictData.lat, currentDistrictData.lon);
    }

    // Carousel slideshow updater logic
    function updateCarousel() {
        const carouselImg = document.getElementById('carouselImage');
        const dotsContainer = document.getElementById('carouselDots');
        
        if (!currentDistrictData.images || currentDistrictData.images.length === 0) {
            carouselImg.src = "https://images.unsplash.com/photo-1596422846543-75c6fc18a523?auto=format&fit=crop&w=800&q=80";
            dotsContainer.innerHTML = '';
            return;
        }

        carouselImg.src = getImageUrl(currentDistrictData.images[currentImageIndex]);
        
        // Populate pagination dots indicator
        dotsContainer.innerHTML = '';
        currentDistrictData.images.forEach((img, idx) => {
            const dot = document.createElement('button');
            dot.className = `w-2 h-2 rounded-full transition-all duration-300 ${idx === currentImageIndex ? 'bg-white w-4' : 'bg-white/40'}`;
            dot.onclick = () => {
                currentImageIndex = idx;
                updateCarousel();
            };
            dotsContainer.appendChild(dot);
        });
    }

    function prevSlide() {
        if (!currentDistrictData.images || currentDistrictData.images.length === 0) return;
        currentImageIndex = (currentImageIndex - 1 + currentDistrictData.images.length) % currentDistrictData.images.length;
        updateCarousel();
    }

    function nextSlide() {
        if (!currentDistrictData.images || currentDistrictData.images.length === 0) return;
        currentImageIndex = (currentImageIndex + 1) % currentDistrictData.images.length;
        updateCarousel();
    }

    // Relocates and animate-pans Leaflet map pin to target latitude/longitude
    function relocateMapPin(lat, lon) {
        if (!lat || !lon) return;
        const parsedLat = parseFloat(lat);
        const parsedLon = parseFloat(lon);
        if (isNaN(parsedLat) || isNaN(parsedLon)) return;
        
        // Safety check to prevent Leaflet from crashing with out-of-range coordinates (like phone numbers)
        if (parsedLat < -90 || parsedLat > 90 || parsedLon < -180 || parsedLon > 180) return;

        if (leafletMap && mapMarker) {
            // Update marker coordinates
            mapMarker.setLatLng([parsedLat, parsedLon]);
            // Animate pan map view to marker with zoom 9
            leafletMap.setView([parsedLat, parsedLon], 9, { animate: true, duration: 0.8 });
            
            // Force redraw/invalidation in case container was hidden/resized
            setTimeout(() => {
                leafletMap.invalidateSize();
            }, 100);
        }
    }

    // Handles clicking popular districts cards
    function selectPopularDistrict(englishName) {
        const targetD = allDistricts.find(d => d.name.toLowerCase() === englishName.toLowerCase() || d.bn_name.includes(englishName));
        if (targetD) {
            changeActiveDistrict(targetD.id);
            scrollToExplorer();
        }
    }

    // Scroll smoothly to dynamic explorer panel
    function scrollToExplorer() {
        const target = document.getElementById('explorer');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Scroll smoothly to any element target block
    function scrollToElement(id) {
        const target = document.getElementById(id);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    // Scroll up to search input area
    function focusSearch() {
        const searchInput = document.getElementById('mainSearchInput');
        if (searchInput) {
            searchInput.focus();
            window.scrollTo({ top: searchInput.offsetTop - 150, behavior: 'smooth' });
        }
    }

    // Instant query tagging search helper
    function quickSearch(tag) {
        document.getElementById('mainSearchInput').value = tag;
        triggerSearch();
    }

    // Keyup triggers autocomplete filters or enter query selections
    function handleSearch(event) {
        const query = event.target.value.trim().toLowerCase();
        const suggestionsBox = document.getElementById('searchSuggestions');
        
        if (query.length < 1) {
            suggestionsBox.classList.add('hidden');
            return;
        }

        // Search districts and upazilas matches
        const matches = [];
        
        allDistricts.forEach(d => {
            if (d.name.toLowerCase().includes(query) || d.bn_name.includes(query)) {
                matches.push({ type: 'district', id: d.id, display: `${d.bn_name} (জেলা)` });
            }
            // check upazilas
            const upazilas = upazilasMap[d.id] || [];
            upazilas.forEach(u => {
                if (u.name.toLowerCase().includes(query) || u.bn_name.includes(query)) {
                    matches.push({ type: 'upazila', id: d.id, display: `${u.bn_name} (${d.bn_name} এর উপজেলা)`, upazilaName: u.bn_name });
                }
            });
        });

        // Limit results to 6 items
        const results = matches.slice(0, 6);
        
        if (results.length === 0) {
            suggestionsBox.innerHTML = `<div class="p-4 text-slate-400 text-xs text-center">কোনো তথ্য পাওয়া যায়নি।</div>`;
        } else {
            suggestionsBox.innerHTML = '';
            results.forEach(res => {
                const item = document.createElement('button');
                item.className = "w-full text-left px-4 py-2.5 hover:bg-slate-50 border-b border-slate-100 last:border-0 font-medium transition text-xs text-slate-800";
                item.innerText = res.display;
                item.onclick = () => {
                    changeActiveDistrict(res.id, res.type === 'upazila' ? res.upazilaName : null);
                    suggestionsBox.classList.add('hidden');
                    scrollToExplorer();
                };
                suggestionsBox.appendChild(item);
            });
        }
        suggestionsBox.classList.remove('hidden');

        // Trigger on enter key
        if (event.key === 'Enter') {
            triggerSearch();
        }
    }

    // Handles clicking search button
    function triggerSearch() {
        const query = document.getElementById('mainSearchInput').value.trim().toLowerCase();
        if (!query) return;

        // Auto select first match
        const found = allDistricts.find(d => d.name.toLowerCase().includes(query) || d.bn_name.includes(query));
        if (found) {
            changeActiveDistrict(found.id);
            scrollToExplorer();
        } else {
            // Check upazilas map matches
            for (const districtId in upazilasMap) {
                const upazilas = upazilasMap[districtId] || [];
                const matchedUpazila = upazilas.find(u => u.name.toLowerCase().includes(query) || u.bn_name.includes(query));
                if (matchedUpazila) {
                    changeActiveDistrict(parseInt(districtId), matchedUpazila.bn_name);
                    scrollToExplorer();
                    break;
                }
            }
        }
        document.getElementById('searchSuggestions').classList.add('hidden');
    }

    // Sidebar search listing filter input
    function filterSidebarList() {
        const query = document.getElementById('sidebarSearch').value.trim().toLowerCase();
        
        allDistricts.forEach(d => {
            const btn = document.getElementById(`districtBtn-${d.id}`);
            if (btn) {
                if (d.name.toLowerCase().includes(query) || d.bn_name.includes(query)) {
                    btn.style.display = 'flex';
                } else {
                    btn.style.display = 'none';
                }
            }
        });
    }

    // Reset sidebar listing filter view
    function resetSidebarList() {
        document.getElementById('sidebarSearch').value = '';
        allDistricts.forEach(d => {
            const btn = document.getElementById(`districtBtn-${d.id}`);
            if (btn) {
                btn.style.display = 'flex';
            }
        });
    }
</script>
@endsection
