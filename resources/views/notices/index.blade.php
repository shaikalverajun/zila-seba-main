@extends('layouts.app')

@section('title', 'নোটিশ ও বিজ্ঞপ্তি - Zila Seba')

@section('content')
@php
    $faIconMap = [
        'briefcase' => 'fa-briefcase',
        'academic-cap' => 'fa-graduation-cap',
        'building-library' => 'fa-building-columns',
    ];
@endphp
<div class="bg-slate-50 min-h-screen pb-24 font-sans" x-data="{ 
    selectedNotice: null,
    showModal: false,
    openNotice(title, date, location, category, content) {
        this.selectedNotice = { title, date, location, category, content };
        this.showModal = true;
    }
}">
    
    <!-- Hero Header / Banner -->
    <div class="relative bg-gradient-to-r from-[#eefaf4] via-[#f7fdfb] to-[#eefaf4] overflow-hidden pt-12 pb-16 border-b border-slate-100/60">
        <!-- Decorative grid overlay -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(16,185,129,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(16,185,129,0.03)_1px,transparent_1px)] bg-[size:2.5rem_2.5rem] opacity-70 pointer-events-none"></div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <!-- Left: Bell Notification Icon -->
            <div class="flex items-center gap-6 flex-1 text-center md:text-left flex-col md:flex-row">
                <div class="w-16 h-16 rounded-full bg-[#10b981]/10 border border-[#10b981]/20 flex items-center justify-center text-[#10b981] shadow-inner relative flex-shrink-0 animate-bounce duration-1000">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1 right-1 w-3.5 h-3.5 bg-red-500 rounded-full border-2 border-white"></span>
                </div>
                
                <!-- Center: Title and Subtitle -->
                <div class="space-y-2">
                    <h1 class="text-2xl sm:text-4xl font-black text-slate-800 tracking-tight leading-tight">
                        আপনার এলাকার <span class="text-[#00a859]">গুরুত্বপূর্ণ নোটিশ</span> খুঁজুন
                    </h1>
                    <p class="text-slate-500 text-sm sm:text-base font-medium max-w-xl">
                        বিভাগ, জেলা ও উপজেলা নির্বাচন করে সর্বশেষ সরকারি ও স্থানীয় নোটিশ দেখুন
                    </p>
                </div>
            </div>
            
            <!-- Right: Megaphone Illustration -->
            <div class="hidden md:block w-48 h-32 relative flex-shrink-0">
                <img src="/images/megaphone.png" alt="Megaphone" class="w-full h-full object-contain transform -rotate-12 filter drop-shadow-[0_10px_20px_rgba(16,185,129,0.1)]">
            </div>
        </div>
    </div>

    <!-- Floating Search Bar -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl -mt-6 relative z-20 mb-6">
        <form action="/notices" method="GET" class="bg-white p-4 rounded-3xl shadow-[0_15px_40px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col lg:flex-row items-center gap-4"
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
                <button type="submit" class="w-full sm:w-auto bg-[#00a859] text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 hover:bg-[#008b46] transition-colors cursor-pointer whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <span>নোটিশ খুঁজুন</span>
                </button>
                
                <button type="button" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-6 py-3.5 rounded-2xl font-bold text-xs flex items-center justify-center gap-2 hover:bg-slate-50 transition-colors whitespace-nowrap">
                    <span>📍</span>
                    <span>আমার অবস্থান ব্যবহার করুন</span>
                </button>
            </div>
        </form>
    </div>


    <!-- Main Section: Notices & Sidebar -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl flex flex-col lg:flex-row gap-6">
        
        <!-- Left Side: Notices List -->
        <main class="lg:w-3/4 flex-1 space-y-8">
            
            <!-- Section A: National Notices (সারা বাংলাদেশ নোটিশ) -->
            @if(isset($nationalNotices) && $nationalNotices->count() > 0)
                <div class="space-y-4 mb-10">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-5">
                        <h3 class="font-black text-slate-800 text-base sm:text-lg flex items-center gap-2">
                            <span class="text-xl">🇧🇩</span> সারা বাংলাদেশ নোটিশ (National Notices)
                        </h3>
                        <span class="bg-emerald-50 text-[#00a859] px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">সবার জন্য প্রযোজ্য</span>
                    </div>

                    <div class="space-y-4">
                        @foreach($nationalNotices as $notice)
                            @php
                                $catIcon = '🔔';
                                $catBg = 'bg-slate-100 text-slate-600 border-slate-200';
                                $catStyle = '';
                                if ($notice->noticeCategory) {
                                    $catIcon = $notice->noticeCategory->icon ?: '🔔';
                                    if ($notice->noticeCategory->color) {
                                        $color = $notice->noticeCategory->color;
                                        $catBg = '';
                                        $catStyle = "background-color: {$color}1A; color: {$color}; border-color: {$color}33;";
                                    }
                                }
                                $locationText = 'সারা বাংলাদেশ';
                                $locationEmoji = '🇧🇩';
                            @endphp
                            
                            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.01)] hover:shadow-lg transition-all duration-300 group flex flex-col sm:flex-row gap-5 items-start relative">
                                <!-- Icon Box -->
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl border {{ $catBg }} flex-shrink-0 shadow-sm" style="{{ $catStyle ?? '' }}">
                                    @if(array_key_exists($catIcon, $faIconMap))
                                        <i class="fa-solid {{ $faIconMap[$catIcon] }}"></i>
                                    @else
                                        {{ $catIcon }}
                                    @endif
                                </div>

                                <!-- Info details -->
                                <div class="space-y-2.5 flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-bold text-slate-400">
                                        <span class="flex items-center gap-1">
                                            <span>📅</span> {{ $notice->created_at->format('d M, Y') }}
                                        </span>
                                        <span class="flex items-center gap-1 text-[#00a859]">
                                            <span>{{ $locationEmoji }}</span> {{ $locationText }}@if($locationText === 'সারা বাংলাদেশ')<span class="hidden">All Districts</span>@endif
                                        </span>
                                    </div>

                                    <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug group-hover:text-[#00a859] transition-colors">
                                        {{ $notice->title }}
                                    </h2>

                                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed font-medium line-clamp-2">
                                        {{ strip_tags($notice->content) }}
                                    </p>
                                </div>

                                <!-- Right actions -->
                                <div class="flex sm:flex-col items-center justify-between sm:justify-center gap-4 self-stretch flex-shrink-0 min-w-[140px] border-t sm:border-t-0 sm:border-l border-slate-100 pt-4 sm:pt-0 sm:pl-5">
                                    <button @click="openNotice('{{ addslashes($notice->title) }}', '{{ $notice->created_at->format('d M, Y') }}', '{{ $locationText }}', '{{ $notice->category }}', '{{ addslashes(nl2br($notice->content)) }}')" 
                                            class="bg-white border border-[#00a859] hover:bg-[#00a859] hover:text-white text-[#00a859] px-5 py-2.5 rounded-xl font-bold text-xs transition-colors cursor-pointer shadow-sm">
                                        বিস্তারিত দেখুন
                                    </button>
                                    
                                    <button class="text-slate-400 hover:text-rose-500 transition-colors focus:outline-none flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Section B: Local Notices (আপনার এলাকার নোটিশ) -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-5">
                    <h3 class="font-black text-slate-800 text-base sm:text-lg flex items-center gap-2">
                        <span class="text-xl">📍</span> আপনার এলাকার নোটিশ (Local Notices)
                    </h3>
                    @if($selectedDistrict)
                        <span class="bg-rose-50 text-[#f43f5e] px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">{{ $selectedDistrict->name }} জেলা</span>
                    @endif
                </div>

                <div class="space-y-4">
                    @forelse($notices as $notice)
                        @php
                            $catIcon = '🔔';
                            $catBg = 'bg-slate-100 text-slate-600 border-slate-200';
                            $catStyle = '';
                            if ($notice->noticeCategory) {
                                $catIcon = $notice->noticeCategory->icon ?: '🔔';
                                if ($notice->noticeCategory->color) {
                                    $color = $notice->noticeCategory->color;
                                    $catBg = '';
                                    $catStyle = "background-color: {$color}1A; color: {$color}; border-color: {$color}33;";
                                }
                            }

                            $locationText = 'সারা বাংলাদেশ';
                            $locationEmoji = '🇧🇩';
                            if ($notice->division_id) {
                                $locationEmoji = '📍';
                                if ($notice->upazila_id && $notice->upazila) {
                                    $locationText = $notice->upazila->name . ' উপজেলা, ' . $notice->district->name;
                                } elseif ($notice->district_id && $notice->district) {
                                    $locationText = $notice->district->name . ' জেলা';
                                } else {
                                    $locationEmoji = '🏛️';
                                    $locationText = $notice->division->name . ' বিভাগ';
                                }
                            }
                        @endphp
                        
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.01)] hover:shadow-lg transition-all duration-300 group flex flex-col sm:flex-row gap-5 items-start relative">
                            <!-- Icon Box -->
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl border {{ $catBg }} flex-shrink-0 shadow-sm" style="{{ $catStyle ?? '' }}">
                                @if(array_key_exists($catIcon, $faIconMap))
                                    <i class="fa-solid {{ $faIconMap[$catIcon] }}"></i>
                                @else
                                    {{ $catIcon }}
                                @endif
                            </div>

                            <!-- Info details -->
                            <div class="space-y-2.5 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-bold text-slate-400">
                                    <span class="flex items-center gap-1">
                                        <span>📅</span> {{ $notice->created_at->format('d M, Y') }}
                                    </span>
                                    <span class="flex items-center gap-1 text-[#f43f5e]">
                                        <span>{{ $locationEmoji }}</span> {{ $locationText }}
                                    </span>
                                </div>

                                <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug group-hover:text-[#00a859] transition-colors">
                                    {{ $notice->title }}
                                </h2>

                                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed font-medium line-clamp-2">
                                    {{ strip_tags($notice->content) }}
                                </p>
                            </div>

                            <!-- Right actions -->
                            <div class="flex sm:flex-col items-center justify-between sm:justify-center gap-4 self-stretch flex-shrink-0 min-w-[140px] border-t sm:border-t-0 sm:border-l border-slate-100 pt-4 sm:pt-0 sm:pl-5">
                                <button @click="openNotice('{{ addslashes($notice->title) }}', '{{ $notice->created_at->format('d M, Y') }}', '{{ $locationText }}', '{{ $notice->category }}', '{{ addslashes(nl2br($notice->content)) }}')" 
                                        class="bg-white border border-[#00a859] hover:bg-[#00a859] hover:text-white text-[#00a859] px-5 py-2.5 rounded-xl font-bold text-xs transition-colors cursor-pointer shadow-sm">
                                    বিস্তারিত দেখুন
                                </button>
                                
                                <button class="text-slate-400 hover:text-rose-500 transition-colors focus:outline-none flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white py-16 text-center rounded-3xl border border-slate-100 shadow-sm space-y-4">
                            <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-400 text-2xl">
                                📢
                            </div>
                            <h4 class="font-extrabold text-slate-800 text-lg">কোনো নোটিশ পাওয়া যায়নি</h4>
                            <p class="text-slate-400 text-xs max-w-sm mx-auto">নির্বাচিত লোকেশনের জন্য বর্তমানে কোনো সক্রিয় নোটিশ নেই।</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pagination Grid -->
            <div class="pt-8">
                {{ $notices->appends(request()->query())->links() }}
            </div>
            
        </main>

        <!-- Right Side: Sidebar -->
        <aside class="lg:w-1/4 flex-shrink-0 space-y-6">
            
            <!-- Box 1: Quick category list -->
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-5">
                <h3 class="font-black text-slate-900 text-xs uppercase tracking-wider border-b border-slate-50 pb-3">
                    দ্রুত নোটিশ খুঁজুন
                </h3>
                
                <div class="space-y-1.5">
                    @foreach($categories as $category)
                        @php $isActive = request('category') == $category->slug; @endphp
                        <a href="/notices?category={{ $category->slug }}{{ request('division_id') ? '&division_id=' . request('division_id') : '' }}{{ request('district_id') ? '&district_id=' . request('district_id') : '' }}{{ request('upazila_id') ? '&upazila_id=' . request('upazila_id') : '' }}" 
                           class="flex items-center justify-between group py-3 rounded-xl transition-all duration-200 border-l-4 {{ $isActive ? 'border-[#00a859] bg-[#f0fbf6] text-[#008b46] font-bold pl-3 pr-4' : 'border-transparent text-slate-600 hover:bg-slate-50 pl-4 pr-4' }}">
                            <span class="text-xs font-bold flex items-center gap-2">
                                <span class="text-sm">
                                    @if(array_key_exists($category->icon, $faIconMap))
                                        <i class="fa-solid {{ $faIconMap[$category->icon] }} text-xs"></i>
                                    @else
                                        {{ $category->icon ?: '🔔' }}
                                    @endif
                                </span>
                                <span>{{ $category->name }}</span>
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-slate-400 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Box 2: Notification Toggle settings -->
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-5">
                <h3 class="font-black text-slate-900 text-xs uppercase tracking-wider border-b border-slate-50 pb-3">
                    নোটিফিকেশন সেটিংস
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-xs font-semibold text-slate-500 leading-relaxed">
                            গুরুত্বপূর্ণ নোটিশ পেতে নোটিফিকেশন চালু করুন
                        </p>
                        <div class="relative flex-shrink-0" x-data="{ enabled: true }">
                            <button @click="enabled = !enabled" 
                                    :class="enabled ? 'bg-[#00a859]' : 'bg-slate-200'" 
                                    class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none">
                                <span :class="enabled ? 'translate-x-4.5' : 'translate-x-0.5'" 
                                      class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                            </button>
                        </div>
                    </div>
                    
                    <button class="w-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 py-3 rounded-2xl font-bold text-xs flex items-center justify-center gap-2 transition-all cursor-pointer shadow-sm">
                        <span>⚙️</span>
                        <span>সেটিংস পরিবর্তন করুন</span>
                    </button>
                </div>
            </div>

        </aside>
    </div>

    <!-- Notice Detail Modal -->
    <div x-show="showModal" class="fixed inset-0 z-[120] flex items-center justify-center p-4" x-cloak>
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-md" @click="showModal = false"></div>
        
        <!-- Modal container -->
        <div class="relative w-full max-w-lg bg-white rounded-[2rem] shadow-2xl overflow-hidden flex flex-col max-h-[85vh]"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
            
            <!-- Header -->
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-[#00a859] to-emerald-700 text-white">
                <div>
                    <h2 class="text-lg font-black tracking-tight" x-text="selectedNotice?.title"></h2>
                    <div class="flex items-center gap-3 text-[10px] text-emerald-100 font-bold uppercase tracking-wider mt-1">
                        <span x-text="'📅 ' + selectedNotice?.date"></span>
                        <span x-text="'📍 ' + selectedNotice?.location"></span>
                    </div>
                </div>
                <button @click="showModal = false" class="p-2 hover:bg-white/10 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <!-- Body -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div class="text-slate-600 leading-relaxed text-sm whitespace-pre-line font-medium" x-html="selectedNotice?.content"></div>
            </div>
            
            <!-- Footer -->
            <div class="p-6 border-t border-slate-100 flex justify-end">
                <button @click="showModal = false" class="bg-[#00a859] text-white px-6 py-2.5 rounded-xl font-bold text-xs hover:bg-[#008b46] transition-colors cursor-pointer">
                    বন্ধ করুন
                </button>
            </div>
        </div>
    </div>
    
</div>
@endsection
