@extends('layouts.app')

@section('title', 'Community Marketplace - Zila Seba')

@section('content')
@php
    // Categories are now loaded dynamically from the controller
@endphp
<div x-data="marketplaceSlider({{ $banners->count() > 0 ? $banners->count() : 1 }})" class="bg-slate-50 min-h-screen pb-20 font-sans">
    
    <!-- Hero Banner Carousel -->
    <div class="mx-4 lg:mx-auto max-w-7xl mt-6 relative group/slider">
        <div class="w-full rounded-[2rem] overflow-hidden shadow-lg h-[340px] sm:h-[360px] lg:h-[400px] relative">
            @if($banners->isNotEmpty())
                @foreach($banners as $index => $banner)
                <div x-show="activeSlide === {{ $index }}" 
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-700"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute inset-0 w-full h-full"
                     @if($index > 0) style="display: none;" @endif>
                    <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title ?? 'Zila Seba Marketplace' }}" class="w-full h-full object-cover">
                </div>
                @endforeach
                
                @if($banners->count() > 1)
                <!-- Navigation Arrows -->
                <button @click="activeSlide = (activeSlide - 1 + totalSlides) % totalSlides" 
                        class="absolute left-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center opacity-0 group-hover/slider:opacity-100 transition-opacity duration-300 z-20 focus:outline-none backdrop-blur-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button @click="activeSlide = (activeSlide + 1) % totalSlides" 
                        class="absolute right-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center opacity-0 group-hover/slider:opacity-100 transition-opacity duration-300 z-20 focus:outline-none backdrop-blur-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
                
                <!-- Dots -->
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-3 z-20">
                    @foreach($banners as $index => $banner)
                        <button @click="activeSlide = {{ $index }}" class="w-3.5 h-3.5 rounded-full border-2 border-white transition-all duration-300 focus:outline-none shadow-sm" :class="activeSlide === {{ $index }} ? 'bg-white' : 'bg-transparent hover:bg-white/20'"></button>
                    @endforeach
                </div>
                @endif
            @else
                <img src="{{ asset('images/marketplace_hero_banner.png') }}" alt="Zila Seba Marketplace" class="w-full h-full object-cover">
            @endif
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="mx-4 lg:mx-auto max-w-7xl mt-6 relative z-20">
        <form action="/marketplace" method="GET" class="bg-white p-4 rounded-3xl shadow-[0_15px_40px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col lg:flex-row items-center gap-4"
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
            <div class="flex-1 w-full pl-2">
                <label class="block text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-1">পণ্য খুঁজুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400">🔍</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="কীওয়ার্ড লিখুন..." class="w-full pl-6 py-1.5 bg-white border-none text-xs font-bold text-slate-700 focus:ring-0 outline-none">
                </div>
            </div>

            <!-- Division -->
            <div class="flex-1 w-full lg:border-l border-slate-150 pl-4">
                <label class="block text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-1">বিভাগ নির্বাচন করুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400">🏛️</span>
                    <select name="division_id" x-model="selectedDivision" @change="fetchDistricts($event.target.value)" class="w-full pl-6 py-1.5 bg-white border-none text-xs font-bold text-slate-700 focus:ring-0 appearance-none outline-none cursor-pointer">
                        <option value="">বিভাগ</option>
                        @foreach(\App\Models\Division::all() as $div)
                            <option value="{{ $div->id }}">{{ $div->bn_name ?: $div->name }}</option>
                        @endforeach
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>
            
            <!-- District -->
            <div class="flex-1 w-full lg:border-l border-slate-150 pl-4">
                <label class="block text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-1">জেলা নির্বাচন করুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400">📍</span>
                    <select name="district_id" x-model="selectedDistrict" @change="fetchUpazilas($event.target.value)" class="w-full pl-6 py-1.5 bg-white border-none text-xs font-bold text-slate-700 focus:ring-0 appearance-none outline-none cursor-pointer">
                        <option value="">জেলা</option>
                        <template x-for="dist in districts" :key="dist.id">
                            <option :value="dist.id" x-text="dist.bn_name || dist.name" :selected="dist.id == selectedDistrict"></option>
                        </template>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>

            <!-- Upazila -->
            <div class="flex-1 w-full lg:border-l border-slate-150 pl-4">
                <label class="block text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-1">উপজেলা নির্বাচন করুন</label>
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
                <button type="submit" class="w-full sm:w-auto bg-[#00a859] text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 hover:bg-[#008b46] transition-colors cursor-pointer whitespace-nowrap shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <span>পণ্য খুঁজুন</span>
                </button>
                
                <button type="button" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-6 py-3.5 rounded-2xl font-bold text-xs flex items-center justify-center gap-2 hover:bg-slate-50 transition-colors whitespace-nowrap shadow-sm">
                    <span>📍</span>
                    <span>আমার অবস্থান ব্যবহার করুন</span>
                </button>

                <a href="/marketplace/create" class="w-full sm:w-auto bg-[#ffb703] text-slate-900 px-6 py-3.5 rounded-2xl font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 hover:bg-[#e0a102] transition-colors whitespace-nowrap shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    <span>POST AD</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Main Layout: Sidebar + Product Grid -->
    <div class="mx-4 lg:mx-auto max-w-7xl mt-8 flex flex-col lg:flex-row gap-6" id="products">
        
        <!-- Sidebar Filters -->
        <aside class="lg:w-1/4 flex-shrink-0">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm sticky top-24">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <h3 class="font-black text-slate-900 text-lg">ফিল্টার</h3>
                    <a href="/marketplace" class="text-xs font-bold text-[#054a29] hover:underline">রিসেট করুন</a>
                </div>
                
                <form action="/marketplace" method="GET" class="space-y-6">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif


                    <!-- Categories -->
                    <div class="space-y-3" x-data="{ expanded: false }">
                        <h4 class="font-bold text-slate-800 text-sm">ক্যাটাগরি</h4>
                        <div class="space-y-2">
                            <label class="flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center space-x-3">
                                    <input type="checkbox" onchange="if(this.checked) { window.location.href='/marketplace'; }" {{ empty(request('category')) ? 'checked' : '' }} class="form-checkbox text-[#054a29] border-slate-300 rounded focus:ring-[#054a29] w-4 h-4 transition-all">
                                    <span class="text-sm font-bold {{ empty(request('category')) ? 'text-[#054a29]' : 'text-slate-600' }}">সকল পণ্য</span>
                                </div>
                                <span class="text-xs {{ empty(request('category')) ? 'text-[#054a29]' : 'text-slate-500' }} font-bold">{{ \App\Models\MarketplacePost::where('status', 'active')->count() }}</span>
                            </label>
                            
                            @foreach($categories as $cat)
                                <label class="flex items-center justify-between cursor-pointer group" {{ $loop->iteration > 6 ? 'x-show="expanded" x-cloak' : '' }}>
                                    <div class="flex items-center space-x-3">
                                        <input type="checkbox" name="category[]" value="{{ $cat->id }}" {{ in_array($cat->id, (array)request('category')) ? 'checked' : '' }} onchange="this.form.submit()" class="form-checkbox text-[#054a29] border-slate-300 rounded focus:ring-[#054a29] w-4 h-4 transition-all">
                                        <span class="text-sm text-slate-600 group-hover:text-[#054a29]">{{ $cat->name_bn ?: $cat->name }}</span>
                                    </div>
                                    <span class="text-xs text-slate-400">{{ $cat->posts_count }}</span>
                                </label>
                            @endforeach
                            
                            @if($categories->count() > 6)
                                <button type="button" @click="expanded = !expanded" class="text-[#054a29] text-xs font-bold hover:underline inline-block mt-2 focus:outline-none">
                                    <span x-text="expanded ? 'কম দেখুন' : 'আরও দেখুন'"></span>
                                </button>
                            @endif
                        </div>
                    </div>

                </form>
            </div>
        </aside>

        <!-- Product Listing -->
        <main class="lg:w-3/4 flex-1 space-y-6">
            
            <!-- Toolbar -->
            <div class="flex flex-col md:flex-row justify-between items-end md:items-center gap-4">
                <p class="font-bold text-slate-600 text-lg">
                    মোট {{ $posts->total() ?? '২৪,৫৬৮' }} টি পণ্য পাওয়া গেছে
                </p>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($posts as $post)
                    <a href="/marketplace/{{ $post->id }}" class="bg-white rounded-2xl border border-slate-100 hover:shadow-lg hover:border-slate-200 transition-all relative flex flex-col p-3 group">
                        
                        <!-- Image Container -->
                        <div class="relative h-48 bg-[#f4f6f8] rounded-xl overflow-hidden mb-4 flex items-center justify-center">
                            
                            @if($post->images->count() > 0)
                                <img src="{{ Storage::url($post->images->first()->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <!-- Placeholder Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            @endif
                            
                            <!-- Badges -->
                            <div class="absolute bottom-3 left-3 flex z-10">
                                @if($post->type == 'sell')
                                    <span class="bg-[#054a29] text-white text-[10px] font-bold px-2.5 py-1 rounded shadow-sm uppercase tracking-wide">
                                        For Sale
                                    </span>
                                @elseif($post->type == 'rent')
                                    <span class="bg-orange-500 text-white text-[10px] font-bold px-2.5 py-1 rounded shadow-sm uppercase tracking-wide">
                                        For Rent
                                    </span>
                                @else
                                    <span class="bg-blue-500 text-white text-[10px] font-bold px-2.5 py-1 rounded shadow-sm uppercase tracking-wide">
                                        {{ ucfirst($post->type) }}
                                    </span>
                                @endif
                            </div>

                            <!-- Wishlist Button -->
                            <button class="absolute top-3 right-3 w-8 h-8 rounded-full flex items-center justify-center text-slate-300 hover:text-red-500 hover:bg-red-50 transition-colors bg-white shadow-sm border border-slate-100 z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                            </button>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 flex flex-col px-1 pb-1">
                            <h4 class="font-bold text-slate-800 text-[15px] group-hover:text-[#054a29] transition line-clamp-1 mb-1.5">
                                {{ $post->title }}
                            </h4>
                            
                            <div class="flex justify-between items-center mb-3">
                                <div class="text-[11px] font-bold text-slate-500">{{ optional($post->category)->name ?? 'Uncategorized' }}</div>
                            </div>
                            
                            <div class="text-xl font-black text-[#054a29] mb-3">
                                ৳ {{ number_format($post->price, 0) }}
                            </div>
                            
                            <div class="flex justify-between items-center mt-auto pt-1 mb-3">
                                <div class="flex items-center text-[11px] text-slate-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1 text-[#054a29]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    {{ optional($post->upazila)->name ?? 'ঢাকা সদর' }}
                                </div>
                            </div>

                            <div class="w-full bg-[#054a29]/5 text-[#054a29] border border-[#054a29]/20 text-center py-2 rounded-xl text-xs font-bold group-hover:bg-[#054a29] group-hover:text-white transition-colors">
                                View Details
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-500">
                        <p>No products found.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pt-8 flex justify-center pb-8 border-b border-slate-200">
                {{ $posts->links() }}
            </div>
            
        </main>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('marketplaceSlider', (slidesCount = 1) => ({
            activeSlide: 0,
            totalSlides: slidesCount,
            init() {
                if(this.totalSlides > 1) {
                    setInterval(() => {
                        this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    }, 5000);
                }
            }
        }));
    });
</script>
@endsection
