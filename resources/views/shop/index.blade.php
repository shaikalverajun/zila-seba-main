@extends('layouts.app')

@section('title', 'Zila Hat - Premium Local Marketplace')

@section('content')
<div x-data="zilaHat()" class="bg-slate-50 min-h-screen pb-20 font-sans">
    
    <!-- Hero Banner Carousel -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl mt-6 relative group/slider">
        <div class="w-full rounded-[2rem] overflow-hidden shadow-lg h-[240px] sm:h-[320px] md:h-[360px] lg:h-[400px] relative bg-[#054a29]">
            @if(isset($banners) && $banners->isNotEmpty())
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
                    <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title ?? 'Zila Hat' }}" class="w-full h-full object-cover">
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
                <!-- Fallback Content -->
                <div class="px-8 py-12 lg:py-16 relative z-10 w-full lg:w-3/5">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-[1.3] md:leading-[1.2] tracking-tight mb-8 max-w-2xl drop-shadow-md">
                        আপনার জেলার জনপ্রিয় পণ্যের
                        <span class="block mt-2 text-transparent bg-clip-text bg-gradient-to-r from-[#ffb703] to-[#ffe599] filter drop-shadow-sm">এক বিশ্বস্ত ঠিকানা</span>
                    </h1>
                </div>
                <div class="hidden lg:block absolute right-0 bottom-0 h-[110%] w-2/5">
                    <div class="absolute inset-0 bg-gradient-to-l from-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 right-10 w-64 h-64 bg-green-500/20 rounded-full blur-3xl"></div>
                </div>
            @endif
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl mt-6 relative z-20">
        <form action="/zila-hat" method="GET" class="bg-white p-4 rounded-3xl shadow-[0_15px_40px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col lg:flex-row items-center gap-4"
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
                <label class="block text-[9px] lg:text-[10px] font-extrabold text-[#00a859] uppercase tracking-wider mb-0.5 lg:mb-1">পণ্য খুঁজুন</label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 text-slate-400 text-xs">🔍</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="কীওয়ার্ড লিখুন..." class="w-full pl-6 py-1 bg-transparent border-none text-xs font-bold text-slate-700 focus:ring-0 outline-none">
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
                            <option value="{{ $div->id }}">{{ $div->bn_name ?: $div->name }}</option>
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
                            <option :value="dist.id" x-text="dist.bn_name || dist.name" :selected="dist.id == selectedDistrict"></option>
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
                            <option :value="upz.id" x-text="upz.bn_name || upz.name" :selected="upz.id == selectedUpazila"></option>
                        </template>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute right-2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>

            <!-- Buttons -->
            <div class="w-full lg:w-auto flex flex-col sm:flex-row items-center gap-3">
                <button type="submit" class="w-full sm:w-auto bg-[#00a859] text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 hover:bg-[#008b46] transition-colors cursor-pointer whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <span>পণ্য খুঁজুন</span>
                </button>
                
                <button type="button" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-6 py-3.5 rounded-2xl font-bold text-xs flex items-center justify-center gap-2 hover:bg-slate-50 transition-colors whitespace-nowrap">
                    <span>📍</span>
                    <span>আমার অবস্থান ব্যবহার করুন</span>
                </button>
            </div>
        </form>
    </div>



    <!-- Category Quick Pills Bar -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl mt-6">
        <div class="flex items-center gap-2.5 overflow-x-auto pb-2 pt-1 scrollbar-none">
            <a href="/zila-hat" 
               class="px-5 py-2.5 rounded-2xl text-xs font-extrabold transition-all duration-300 flex items-center gap-2 whitespace-nowrap shadow-sm {{ !request('category') ? 'bg-[#00a859] text-white shadow-emerald-600/20 ring-2 ring-[#00a859]/30' : 'bg-white text-slate-700 border border-slate-200/80 hover:border-[#00a859] hover:text-[#00a859]' }}">
                <span>🛒</span>
                <span>সব পণ্য</span>
            </a>
            @foreach($categories as $cat)
                @php
                    $isSelected = is_array(request('category')) && in_array($cat->slug, request('category'));
                    $icon = match(strtolower($cat->slug)) {
                        'mach', 'fish' => '🐟',
                        'hal-hathiar', 'tools' => '🛠️',
                        'shobji', 'vegetables' => '🥬',
                        'mangsho', 'meat' => '🥩',
                        'modhu', 'honey' => '🍯',
                        'hastashilpa', 'crafts' => '🧶',
                        'phul', 'flowers' => '🌸',
                        'phol', 'fruits' => '🍎',
                        default => '📦'
                    };
                @endphp
                <a href="/zila-hat?category[]={{ $cat->slug }}" 
                   class="px-5 py-2.5 rounded-2xl text-xs font-extrabold transition-all duration-300 flex items-center gap-2 whitespace-nowrap shadow-sm {{ $isSelected ? 'bg-[#00a859] text-white shadow-emerald-600/20 ring-2 ring-[#00a859]/30' : 'bg-white text-slate-700 border border-slate-200/80 hover:border-[#00a859] hover:text-[#00a859]' }}">
                    <span>{{ $icon }}</span>
                    <span>{{ $cat->name }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Main Layout: Sidebar + Product Grid -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl mt-6 flex flex-col lg:flex-row gap-6" id="products">
        
        <!-- Sidebar Filters -->
        <aside class="lg:w-1/4 flex-shrink-0">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm sticky top-24">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <h3 class="font-black text-slate-900 text-lg">ফিল্টার</h3>
                    <a href="/zila-hat" class="text-xs font-bold text-[#054a29] hover:underline">Reset All</a>
                </div>
                
                <form action="/zila-hat" method="GET" class="space-y-6">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    
                    <!-- Price Range -->
                    <div class="space-y-3">
                        <h4 class="font-bold text-slate-800 text-sm">মূল্য পরিসীমা (৳)</h4>
                        <div class="pt-2">
                            <input type="range" min="0" max="100000" step="100" class="w-full h-1.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#054a29]">
                        </div>
                        <div class="flex justify-between text-xs font-bold text-slate-500">
                            <span>৳ 0</span>
                            <span>৳ 100,000+</span>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="space-y-3">
                        <h4 class="font-bold text-slate-800 text-sm">বিভাগ</h4>
                        <div class="space-y-2">
                            @foreach($categories as $cat)
                                <label class="flex items-center justify-between cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <input type="checkbox" name="category[]" value="{{ $cat->slug }}"
                                               {{ is_array(request('category')) && in_array($cat->slug, request('category')) ? 'checked' : '' }}
                                               @change="$el.form.submit()"
                                               class="form-checkbox text-[#054a29] border-slate-300 rounded focus:ring-[#054a29] w-4 h-4 transition-all">
                                        <span class="text-sm text-slate-600 group-hover:text-[#054a29]">{{ $cat->name }}</span>
                                    </div>
                                    <span class="text-xs text-slate-400">({{ $cat->products()->where('is_active', true)->count() }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4 space-y-2">
                        <button type="submit" class="w-full bg-[#054a29] text-white py-3 rounded-lg font-bold text-sm hover:bg-[#03361e] transition-colors">
                            ফিল্টার করুন
                        </button>
                        <a href="/zila-hat" class="w-full bg-slate-100 text-slate-700 py-3 rounded-lg font-bold text-sm hover:bg-slate-200 transition-colors text-center block">
                            সব ফিল্টার রিসেট করুন
                        </a>
                    </div>
                </form>
            </div>
        </aside>

        <!-- Product Listing -->
        <main class="lg:w-3/4 flex-1 space-y-6">
            
            <!-- Toolbar -->
            <div class="flex flex-col md:flex-row justify-between items-end md:items-center gap-4">
                <p class="font-bold text-slate-600 text-lg">
                    মোট {{ $products->total() }} টি পণ্য পাওয়া গেছে
                </p>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-slate-500">Sort by:</span>
                        <select class="bg-white border border-slate-200 rounded-lg px-3 py-1.5 text-sm font-bold text-slate-700 outline-none focus:border-[#054a29]">
                            <option>জনপ্রিয়</option>
                            <option>নতুন</option>
                            <option>মূল্য (কম থেকে বেশি)</option>
                            <option>মূল্য (বেশি থেকে কম)</option>
                        </select>
                    </div>
                    <div class="flex items-center bg-white border border-slate-200 rounded-lg overflow-hidden">
                        <button class="p-1.5 bg-slate-100 text-[#054a29]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        </button>
                        <button class="p-1.5 text-slate-400 hover:text-slate-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="bg-white p-4 rounded-[2rem] border border-slate-100/80 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.03)] hover:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.1)] hover:-translate-y-1.5 transition-all duration-300 group flex flex-col relative">
                        <!-- Image Container -->
                        <div class="relative h-56 rounded-[1.5rem] overflow-hidden bg-slate-50 border border-slate-150/50">
                            <div class="absolute inset-0 bg-slate-100 animate-pulse"></div>
                            <img src="{{ Storage::url($product->featured_image) }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out z-10" loading="lazy">
                            
                            <!-- Badges & Overlays -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <div class="absolute top-4 left-4 z-20 flex flex-col gap-1.5">
                                @if($product->is_featured)
                                    <span class="bg-white/95 backdrop-blur-md text-primary text-[10px] font-black px-3 py-1.5 rounded-full uppercase tracking-widest shadow-sm">Hot Item</span>
                                @endif
                                @if($product->discount_price && $product->discount_price < $product->base_price)
                                    @php
                                        $discountPct = round((($product->base_price - $product->discount_price) / $product->base_price) * 100);
                                    @endphp
                                    <span class="bg-red-500 text-white text-[10px] font-black px-3 py-1.5 rounded-full uppercase tracking-widest shadow-sm">{{ $discountPct }}% OFF</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Content Container -->
                        <div class="pt-4 px-1 pb-1 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-1.5 mb-2">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[#00a859] font-extrabold text-sm">•</span>
                                    <div class="text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">{{ $product->category->name }}</div>
                                </div>
                                @if($product->unit_value && $product->unit_type)
                                    <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-md uppercase tracking-wide">
                                        {{ $product->unit_value }} {{ $product->unit_type }}
                                    </span>
                                @endif
                            </div>
                            
                            <h4 class="text-lg font-extrabold text-slate-800 leading-snug mb-2 group-hover:text-primary transition-colors line-clamp-2">
                                <a href="/zila-hat/{{ $product->slug }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg before:absolute before:inset-0 before:z-10">{{ $product->name }}</a>
                            </h4>

                            <div class="flex items-center text-xs text-slate-400 mb-4 font-semibold">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $product->owner?->merchant?->district?->bn_name ?? $product->owner?->district?->bn_name ?? 'বাংলাদেশ' }}</span>
                            </div>
                            
                            <div class="mt-auto pt-2 flex justify-between items-center relative z-20">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-extrabold uppercase tracking-widest mb-1.5 block">PRICE</p>
                                    <div class="flex items-center gap-2">
                                        <div class="flex items-baseline text-[#00a859]">
                                            <span class="text-[25px] font-black leading-none">{{ number_format($product->discount_price && $product->discount_price < $product->base_price ? $product->discount_price : $product->base_price, 0) }}</span>
                                            <span class="text-sm font-extrabold ml-1">৳</span>
                                        </div>
                                        @if($product->discount_price && $product->discount_price < $product->base_price)
                                            <span class="text-[13px] text-slate-400 line-through font-bold mt-1">৳{{ number_format($product->base_price, 0) }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <a href="/zila-hat/{{ $product->slug }}" class="px-5 py-2.5 bg-gradient-to-r from-[#00a859] to-[#059669] hover:from-[#008b46] hover:to-[#047857] text-white rounded-full font-extrabold text-[13px] flex items-center justify-center gap-2 transition-all duration-300 shadow-md shadow-emerald-600/20 group transform hover:-translate-y-0.5">
                                        <span>View Details</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center space-y-4">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-2xl">🔍</div>
                        <h3 class="text-xl font-bold text-slate-800">কোনো পণ্য পাওয়া যায়নি</h3>
                        <p class="text-slate-500">আপনার ফিল্টার পরিবর্তন করে পুনরায় চেষ্টা করুন।</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pt-10 pb-8 flex justify-center">
                {{ $products->appends(request()->query())->links() }}
            </div>
            
            <!-- Trust Features Bottom Bar -->
            <div class="pt-6 pb-2">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center lg:text-left">
                    <div class="flex flex-col lg:flex-row items-center gap-3">
                        <div class="w-10 h-10 text-[#054a29] flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm">ফ্রি ডেলিভারি</h4>
                            <p class="text-[10px] text-slate-500">৳৫০০+ অর্ডারে</p>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row items-center gap-3">
                        <div class="w-10 h-10 text-[#054a29] flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04kM12 20.944a11.955 11.955 0 01-8.618-3.04" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm">নিরাপদ পেমেন্ট</h4>
                            <p class="text-[10px] text-slate-500">100% নিরাপদ</p>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row items-center gap-3">
                        <div class="w-10 h-10 text-[#054a29] flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm">সহজ রিটার্ন</h4>
                            <p class="text-[10px] text-slate-500">৭ দিনের রিটার্ন সুবিধা</p>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row items-center gap-3">
                        <div class="w-10 h-10 text-[#054a29] flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm">24/7 সাপোর্ট</h4>
                            <p class="text-[10px] text-slate-500">সার্বিক পাশে আছি আমরা</p>
                        </div>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('zilaHat', (slidesCount = {{ isset($banners) && $banners->count() > 0 ? $banners->count() : 1 }}) => ({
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
