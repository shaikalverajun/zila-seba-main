@extends('layouts.app')

@section('title', 'Zila Seba - Your District Service Portal')

@section('content')
    <!-- Hero Section -->
    <div class="relative overflow-hidden" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 40%, #f8fafc 100%);">
        <!-- Decorative blobs -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary/8 rounded-full blur-[100px] pointer-events-none -translate-y-1/3 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-emerald-300/10 rounded-full blur-[80px] pointer-events-none translate-y-1/3 -translate-x-1/3"></div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14 lg:py-16 flex flex-col md:flex-row items-center gap-10 md:gap-12 relative z-10">
            <div class="md:w-1/2 space-y-6 text-center md:text-left">
                <div class="inline-flex items-center gap-2 bg-white/70 border border-emerald-100 rounded-full px-4 py-1.5 text-xs font-bold text-primary backdrop-blur-sm shadow-sm">
                    <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                    Serving all 64 Districts of Bangladesh
                </div>
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-slate-900 leading-tight">
                    {!! $settings['home_hero_title'] ?? 'Empowering Our <br><span class="text-primary italic">Community</span> Together' !!}
                </h1>
                <p class="text-base sm:text-lg text-slate-600 max-w-lg mx-auto md:mx-0 leading-relaxed">
                    {{ $settings['home_hero_subtitle'] ?? 'Find blood donors, buy local products, discover skilled experts, and stay updated with your district—all in one place.' }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center md:justify-start gap-3 sm:gap-4">
                    <a href="{{ $settings['home_hero_btn1_link'] ?? '/zila-hat' }}" class="w-full sm:w-auto bg-primary text-white px-7 py-3.5 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-secondary transition-all transform hover:-translate-y-0.5 text-center text-sm sm:text-base">
                        {{ $settings['home_hero_btn1_text'] ?? 'Explore Zila Hat' }}
                    </a>
                    <a href="{{ $settings['home_hero_btn2_link'] ?? '/blood' }}" class="w-full sm:w-auto bg-white border-2 border-slate-200 text-slate-700 px-7 py-3.5 rounded-xl font-bold hover:bg-slate-50 hover:border-slate-300 transition-all text-center text-sm sm:text-base">
                        {{ $settings['home_hero_btn2_text'] ?? 'Find Blood' }}
                    </a>
                </div>

                <!-- Stats Row -->
                <div class="flex flex-wrap justify-center md:justify-start gap-3 sm:gap-4 pt-3">
                    <!-- Districts Stat -->
                    <div class="group relative bg-white/70 backdrop-blur-xl border border-emerald-100/60 rounded-2xl px-5 py-3.5 sm:px-6 sm:py-4 shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_12px_40px_rgba(0,168,89,0.12)] transition-all duration-500 hover:-translate-y-1 overflow-hidden cursor-default">
                        <div class="absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-br from-emerald-400/15 to-teal-500/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="relative z-10 flex items-center gap-3">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-md shadow-emerald-500/20 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </div>
                            <div>
                                <div class="text-xl sm:text-2xl font-black text-slate-900 leading-none tracking-tight">{{ $totalDistricts }}</div>
                                <div class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Districts</div>
                            </div>
                        </div>
                    </div>

                    <!-- Members Stat -->
                    <div class="group relative bg-white/70 backdrop-blur-xl border border-blue-100/60 rounded-2xl px-5 py-3.5 sm:px-6 sm:py-4 shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_12px_40px_rgba(59,130,246,0.12)] transition-all duration-500 hover:-translate-y-1 overflow-hidden cursor-default">
                        <div class="absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-br from-blue-400/15 to-indigo-500/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="relative z-10 flex items-center gap-3">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            </div>
                            <div>
                                <div class="text-xl sm:text-2xl font-black text-slate-900 leading-none tracking-tight">{{ number_format($totalUsers) }}+</div>
                                <div class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Members</div>
                            </div>
                        </div>
                    </div>

                    <!-- Services Stat -->
                    <div class="group relative bg-white/70 backdrop-blur-xl border border-amber-100/60 rounded-2xl px-5 py-3.5 sm:px-6 sm:py-4 shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_12px_40px_rgba(245,158,11,0.12)] transition-all duration-500 hover:-translate-y-1 overflow-hidden cursor-default">
                        <div class="absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-br from-amber-400/15 to-orange-500/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="relative z-10 flex items-center gap-3">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-md shadow-amber-500/20 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </div>
                            <div>
                                <div class="text-xl sm:text-2xl font-black text-slate-900 leading-none tracking-tight">{{ number_format($totalServices) }}+</div>
                                <div class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Services</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="md:w-1/2 w-full relative">
                @if($banners->count() > 0)
                    <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border-4 sm:border-8 border-white group h-[280px] sm:h-[380px] md:h-[420px] lg:h-[450px]" x-data="{ activeSlide: 0, totalSlides: {{ $banners->count() }} }" x-init="setInterval(() => activeSlide = (activeSlide + 1) % totalSlides, 5000)">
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
                            
                            <img src="{{ Storage::url($banner->image_path) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-6 sm:p-10">
                                <div>
                                    <p class="text-white font-black text-lg sm:text-2xl leading-tight">{{ $banner->title }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        <!-- Navigation Arrows -->
                        <button @click="activeSlide = (activeSlide - 1 + totalSlides) % totalSlides" 
                                class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20 focus:outline-none backdrop-blur-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button @click="activeSlide = (activeSlide + 1) % totalSlides" 
                                class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20 focus:outline-none backdrop-blur-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </button>

                        <!-- Dots -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                            @foreach($banners as $index => $banner)
                                <button @click="activeSlide = {{ $index }}" class="w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full border border-white transition-all duration-300 focus:outline-none" :class="activeSlide === {{ $index }} ? 'bg-white' : 'bg-transparent hover:bg-white/50'"></button>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border-4 sm:border-8 border-white group">
                        <img src="{{ asset('assets/images/default-banner.png') }}" alt="Default Banner" class="w-full h-[280px] sm:h-[380px] md:h-[450px] object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-6 sm:p-10">
                            <div>
                                <p class="text-white font-black text-lg sm:text-2xl leading-tight">Empowering Every District with Digital Services</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Services Grid -->
    @php
        $services = isset($settings['home_quick_services']) 
            ? json_decode($settings['home_quick_services'], true) 
            : [
                ['icon' => '🩸', 'name' => 'Blood Donation', 'desc' => 'Save lives today', 'link' => '/blood', 'color' => 'bg-red-50 text-red-600'],
                ['icon' => '🛒', 'name' => 'Marketplace', 'desc' => 'Buy & sell locally', 'link' => '/marketplace', 'color' => 'bg-emerald-50 text-emerald-600'],
                ['icon' => '🛍️', 'name' => 'Zila Hat', 'desc' => 'Premium products', 'link' => '/zila-hat', 'color' => 'bg-blue-50 text-blue-600'],
                ['icon' => '🛠️', 'name' => 'Experts', 'desc' => 'Local skilled pros', 'link' => '/services', 'color' => 'bg-amber-50 text-amber-600'],
            ];
    @endphp
    @if(is_array($services) && count($services) > 0)
    <div class="bg-white py-8 sm:py-10 shadow-sm border-b border-slate-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                @foreach($services as $service)
                    <a href="{{ $service['link'] ?? '#' }}" class="bg-slate-50 hover:bg-white p-4 sm:p-5 md:p-6 rounded-2xl border border-slate-100 hover:border-primary/20 hover:shadow-lg transition-all duration-300 group flex flex-col items-center md:items-start text-center md:text-left">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 {{ $service['color'] ?? 'bg-slate-50 text-slate-600' }} rounded-xl flex items-center justify-center text-xl sm:text-2xl mb-3 sm:mb-4 group-hover:scale-110 transition-transform duration-300">
                            {{ $service['icon'] ?? '' }}
                        </div>
                        <h3 class="font-bold text-slate-800 text-sm sm:text-base leading-tight">{{ $service['name'] ?? '' }}</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-snug">{{ $service['desc'] ?? '' }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Latest Updates Section -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 md:py-8 grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-10 lg:gap-12">
        
        <!-- Local Notices -->
        <div class="lg:col-span-1 space-y-5">
            <div class="flex justify-between items-end">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-800">Local Notices</h2>
                <a href="/notices" class="text-primary text-sm font-bold hover:text-secondary transition-colors">View All →</a>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 divide-y divide-slate-50 overflow-hidden shadow-sm">
                @forelse($latestNotices as $notice)
                    <div class="p-4 hover:bg-slate-50 transition-colors">
                        <div class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">{{ $notice->created_at->format('M d, Y') }}</div>
                        <h4 class="font-bold text-slate-700 line-clamp-1 text-sm sm:text-base">{{ $notice->title }}</h4>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">{{ strip_tags($notice->content) }}</p>
                    </div>
                @empty
                    <p class="p-8 text-center text-slate-400 text-sm">No active notices.</p>
                @endforelse
            </div>
        </div>

        <!-- Featured Products -->
        <div class="lg:col-span-2 space-y-6 sm:space-y-8">
            <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    </div>
                    <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Featured in Zila Hat</h2>
                </div>
                <a href="/zila-hat" class="group flex items-center gap-2 text-primary font-bold hover:text-secondary transition-colors text-sm sm:text-base">
                    <span class="hidden sm:inline">Visit Zila Hat</span>
                    <span class="sm:hidden">See All</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6 md:gap-8">
                @foreach($featuredProducts as $product)
                    <div class="bg-white p-3 sm:p-4 rounded-[2rem] border border-slate-100/80 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.03)] hover:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.1)] hover:-translate-y-1.5 transition-all duration-300 group flex flex-col relative">
                        <!-- Image Container -->
                        <div class="relative h-44 sm:h-52 md:h-56 rounded-[1.5rem] overflow-hidden bg-slate-50 border border-slate-100/50">
                            <div class="absolute inset-0 bg-slate-100 animate-pulse"></div>
                            <img src="{{ Storage::url($product->featured_image) }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out z-10" loading="lazy">
                            
                            <!-- Badges & Overlays -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <div class="absolute top-3 left-3 sm:top-4 sm:left-4 z-20 flex flex-col gap-1.5">
                                @if($product->is_featured)
                                    <span class="bg-white/95 backdrop-blur-md text-primary text-[10px] font-black px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-full uppercase tracking-widest shadow-sm">Hot Item</span>
                                @endif
                                @if($product->discount_price && $product->discount_price < $product->base_price)
                                    @php
                                        $discountPct = round((($product->base_price - $product->discount_price) / $product->base_price) * 100);
                                    @endphp
                                    <span class="bg-red-500 text-white text-[10px] font-black px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-full uppercase tracking-widest shadow-sm">{{ $discountPct }}% OFF</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Content Container -->
                        <div class="pt-3 sm:pt-4 px-1 pb-1 flex-1 flex flex-col">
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
                            
                            <h4 class="text-base sm:text-lg font-extrabold text-slate-800 leading-snug mb-2 group-hover:text-primary transition-colors line-clamp-2">
                                <a href="/zila-hat/{{ $product->slug }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg before:absolute before:inset-0 before:z-10">{{ $product->name }}</a>
                            </h4>

                            <div class="flex items-center text-xs text-slate-400 mb-3 sm:mb-4 font-semibold">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4 mr-1.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $product->owner?->merchant?->district?->bn_name ?? $product->owner?->district?->bn_name ?? 'বাংলাদেশ' }}</span>
                            </div>
                            
                            <div class="mt-auto pt-2 flex justify-between items-center relative z-20">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-extrabold uppercase tracking-widest mb-1 block">PRICE</p>
                                    <div class="flex items-center gap-2">
                                        <div class="flex items-baseline text-[#00a859]">
                                            <span class="text-xl sm:text-[25px] font-black leading-none">{{ number_format($product->discount_price && $product->discount_price < $product->base_price ? $product->discount_price : $product->base_price, 0) }}</span>
                                            <span class="text-xs sm:text-sm font-extrabold ml-1">৳</span>
                                        </div>
                                        @if($product->discount_price && $product->discount_price < $product->base_price)
                                            <span class="text-[12px] sm:text-[13px] text-slate-400 line-through font-bold mt-1">৳{{ number_format($product->base_price, 0) }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <a href="/zila-hat/{{ $product->slug }}" class="px-4 sm:px-5 py-2 sm:py-2.5 bg-gradient-to-r from-[#00a859] to-[#059669] hover:from-[#008b46] hover:to-[#047857] text-white rounded-full font-extrabold text-[12px] sm:text-[13px] flex items-center justify-center gap-2 transition-all duration-300 shadow-md shadow-emerald-600/20 group transform hover:-translate-y-0.5">
                                        <span>View Details</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-white group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Expert Directory CTA -->
    <div class="bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 border-y border-slate-800/60 shadow-[0_20px_50px_rgba(0,0,0,0.3)] relative overflow-hidden py-10 sm:py-12 md:py-14">
        <div class="absolute -top-10 -right-10 w-80 h-80 bg-emerald-500/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-10 -left-10 w-80 h-80 bg-primary/10 rounded-full blur-[120px] pointer-events-none"></div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-8 md:gap-12 relative z-10">
            <div class="text-center md:text-left flex-1 max-w-3xl">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-4">{{ $settings['home_cta_title'] ?? 'Find Trusted Local Experts' }}</h2>
                <p class="text-slate-400 text-sm sm:text-base md:text-lg max-w-xl leading-relaxed">{{ $settings['home_cta_description'] ?? 'Need an ambulance, a plumber, or a doctor? Our verified expert directory connects you with the best professionals in your area.' }}</p>
                <div class="mt-6 sm:mt-8 flex flex-wrap gap-2 sm:gap-3 justify-center md:justify-start">
                    @foreach($serviceCategories->filter(fn($c) => strlen($c->name) > 2) as $cat)
                        <span class="bg-white/5 border border-white/10 hover:border-[#00a859]/40 text-slate-300 hover:text-white px-3 sm:px-4 py-2 rounded-full text-xs font-extrabold transition-all duration-300 backdrop-blur-md shadow-inner cursor-pointer hover:bg-[#00a859]/10">
                            {{ $cat->name }}
                        </span>
                    @endforeach
                </div>
            </div>
            <div class="flex-shrink-0 w-full md:w-auto flex justify-center md:justify-start">
                <a href="{{ $settings['home_cta_btn_link'] ?? '/services' }}" class="bg-white hover:bg-[#00a859] text-slate-900 hover:text-white px-8 sm:px-10 py-4 sm:py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:shadow-[0_20px_40px_rgba(0,168,89,0.25)] transition-all duration-300 transform hover:-translate-y-1 inline-flex items-center gap-2 whitespace-nowrap">
                    <span>{{ $settings['home_cta_btn_text'] ?? 'Open Directory' }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent News -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 md:py-10 relative">
        <!-- Background decoration -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-1/2 bg-gradient-to-b from-slate-50 to-transparent -z-10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="text-center space-y-3 mb-10 sm:mb-12 md:mb-16">
            <span class="text-emerald-700 font-extrabold tracking-widest text-xs uppercase bg-emerald-50 border border-emerald-100 px-4 py-1.5 rounded-full inline-block">Community Voice</span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">Around Your District</h2>
            <p class="text-slate-500 text-sm sm:text-base md:text-lg max-w-2xl mx-auto leading-relaxed">The latest stories, news, and inspiring updates straight from the heart of your local community.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5 sm:gap-6 md:gap-8">
            @foreach($recentBlogPosts as $post)
                @php
                    $imageUrl = Storage::url($post->featured_image);
                    // Use beautiful fallback static illustrations if missing/sample in local DB
                    if (str_contains($post->featured_image, 'sample.jpg') || !Storage::disk('public')->exists($post->featured_image)) {
                        if (str_contains(strtolower($post->category->name), 'news')) {
                            $imageUrl = asset('images/local_news_placeholder.png');
                        } elseif (str_contains(strtolower($post->category->name), 'success')) {
                            $imageUrl = asset('images/success_stories_placeholder.png');
                        } else {
                            $imageUrl = asset('images/local_news_placeholder.png');
                        }
                    }
                @endphp
                <div class="bg-white p-3 sm:p-4 rounded-[2rem] border border-slate-100/80 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.03)] hover:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.1)] hover:-translate-y-2 transition-all duration-500 group flex flex-col relative">
                    
                    <!-- Image Container -->
                    <div class="relative h-48 sm:h-52 md:h-60 rounded-[1.5rem] overflow-hidden bg-slate-50 border border-slate-100/50">
                        <div class="absolute inset-0 bg-slate-100 animate-pulse"></div>
                        <img src="{{ $imageUrl }}" alt="{{ $post->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out z-10" loading="lazy">
                        
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-slate-900/10 to-transparent z-10 opacity-60 group-hover:opacity-85 transition-opacity duration-350"></div>
                        
                        <!-- Category Badge -->
                        <div class="absolute top-3 left-3 sm:top-4 sm:left-4 z-20">
                            <span class="bg-white/95 backdrop-blur-sm text-[#00a859] font-black text-[10px] uppercase tracking-widest px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-full shadow-sm">
                                {{ $post->category->name }}
                            </span>
                        </div>
                        
                        <!-- Date -->
                        <div class="absolute bottom-3 left-3 sm:bottom-4 sm:left-4 z-20 flex items-center text-white/90 text-xs font-extrabold bg-black/45 backdrop-blur-sm px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-xl gap-1.5">
                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $post->created_at->format('M d, Y') }}
                        </div>
                    </div>
                    
                    <!-- Content Container -->
                    <div class="pt-4 sm:pt-5 px-1 pb-1 flex-1 flex flex-col">
                        <h3 class="text-base sm:text-xl font-extrabold text-slate-800 leading-snug mb-2 sm:mb-3 group-hover:text-primary transition-colors line-clamp-2">
                            <a href="/blog/{{ $post->slug }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg before:absolute before:inset-0 before:z-10">{{ $post->title }}</a>
                        </h3>
                        
                        <p class="text-slate-500 text-xs sm:text-sm line-clamp-3 mb-4 sm:mb-6 flex-grow leading-relaxed">{{ strip_tags($post->content) }}</p>
                        
                        <div class="mt-auto pt-3 sm:pt-4 border-t border-slate-100/70 flex items-center justify-between relative z-20">
                            <a href="/blog/{{ $post->slug }}" class="inline-flex items-center text-xs sm:text-sm font-extrabold text-slate-800 hover:text-primary group/btn transition-colors">
                                <span>Read Full Story</span>
                                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-100/80 group-hover/btn:bg-primary/10 text-slate-700 group-hover/btn:text-primary flex items-center justify-center ml-2 sm:ml-2.5 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 sm:h-3.5 sm:w-3.5 transform group-hover/btn:translate-x-0.5 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6 sm:mt-8 md:mt-12 text-center">
            <a href="/blog" class="inline-flex items-center justify-center px-7 sm:px-8 py-3.5 sm:py-4 text-xs font-black text-white transition-all duration-300 bg-slate-900 hover:bg-[#00a859] border border-transparent rounded-2xl focus:outline-none shadow-[0_15px_30px_rgba(15,23,42,0.15)] hover:shadow-[0_15px_35px_rgba(0,168,89,0.3)] hover:-translate-y-0.5 uppercase tracking-wider">
                View All News & Stories
            </a>
        </div>
    </div>
@endsection
