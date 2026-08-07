@extends('layouts.app')

@section('title', $product->name . ' - Zila Hat')

@section('content')
@php
    // Prepare images array
    $images = [Storage::url($product->featured_image)];
    if ($product->images && $product->images->count() > 0) {
        foreach($product->images as $img) {
            if (!empty($img->image_path)) {
                $images[] = Storage::url($img->image_path);
            }
        }
    }
@endphp

<div class="min-h-screen bg-[#f8fafc] dark:bg-slate-950 py-8 transition-colors duration-300 font-sans">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        
        <!-- Breadcrumbs & Top Bar Actions -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <nav class="flex items-center text-xs font-bold text-slate-400 space-x-2.5">
                <a href="/" class="hover:text-[#00a859] transition-colors flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    Home
                </a>
                <span class="opacity-40">›</span>
                <a href="/zila-hat" class="hover:text-[#00a859] transition-colors">Zila Hat</a>
                <span class="opacity-40">›</span>
                <a href="/zila-hat?category={{ $product->category->slug }}" class="hover:text-[#00a859] transition-colors">
                    {{ $product->category->name }}
                </a>
                <span class="opacity-40">›</span>
                <span class="text-slate-700 dark:text-slate-300 truncate max-w-[200px] sm:max-w-none">{{ $product->name }}</span>
            </nav>


        </div>

        <div class="flex flex-col lg:flex-row gap-8 items-start">
            
            <!-- Left Side: Product Gallery Slider & Badges -->
            <div class="w-full lg:w-1/2 flex flex-col space-y-6"
                 x-data="{ 
                     images: @js($images),
                     activeIndex: 0
                 }">
                
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-[2rem] p-6 shadow-[0_10px_30px_-5px_rgba(0,0,0,0.015)]">
                    <!-- Main image view -->
                    <div class="relative w-full h-[450px] sm:h-[550px] bg-slate-50 dark:bg-slate-950 rounded-[1.8rem] overflow-hidden group">
                        <img :src="images[activeIndex]" class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-700 select-none">
                        
                        <!-- Badges -->
                        <div class="absolute top-5 left-5 z-20 flex flex-col gap-2">
                            @if($product->is_featured)
                                <span class="px-3.5 py-1.5 rounded-full bg-[#00a859] text-white text-[10px] font-black uppercase tracking-wider shadow-md flex items-center gap-1 select-none">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    Featured
                                </span>
                            @endif
                            @if($product->discount_price && $product->discount_price < $product->base_price)
                                @php
                                    $mainPct = round((($product->base_price - $product->discount_price) / $product->base_price) * 100);
                                @endphp
                                <span style="background-color: #ef4444; color: #ffffff;" class="px-3.5 py-1.5 rounded-full text-white text-[10px] font-black uppercase tracking-wider shadow-md flex items-center gap-1 select-none">
                                    {{ $mainPct }}% OFF
                                </span>
                            @endif
                        </div>

                        <!-- Slide Navigation Arrows -->
                        <button @click="activeIndex = (activeIndex - 1 + images.length) % images.length" 
                                class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 text-slate-800 flex items-center justify-center hover:bg-white transition-all shadow-[0_4px_12px_rgba(0,0,0,0.1)] active:scale-95 duration-100 z-20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button @click="activeIndex = (activeIndex + 1) % images.length" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 text-slate-800 flex items-center justify-center hover:bg-white transition-all shadow-[0_4px_12px_rgba(0,0,0,0.1)] active:scale-95 duration-100 z-20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <!-- Counter tag -->
                        <div class="absolute bottom-5 left-5 z-20 bg-black/40 backdrop-blur-md text-white px-3.5 py-1 rounded-xl text-xs font-black">
                            <span x-text="activeIndex + 1"></span>/<span x-text="images.length"></span>
                        </div>
                    </div>

                    <!-- Thumbnails grid -->
                    <div class="grid grid-cols-4 gap-4 mt-6">
                        <template x-for="(img, idx) in images.slice(0, 4)" :key="idx">
                            <button @click="activeIndex = idx" 
                                    class="relative rounded-2xl overflow-hidden h-20 bg-slate-50 border-2 transition duration-200"
                                    :class="activeIndex === idx ? 'border-[#00a859] scale-[0.98]' : 'border-slate-100/60 hover:border-slate-200'">
                                <img :src="img" class="w-full h-full object-cover">
                                
                                <!-- Indicator overlay on the 4th thumbnail if there are more than 4 images -->
                                <div x-show="idx === 3 && images.length > 4" class="absolute inset-0 bg-black/60 backdrop-blur-[1px] flex items-center justify-center text-white font-extrabold text-base">
                                    <span x-text="'+' + (images.length - 4)"></span>
                                </div>
                            </button>
                        </template>
                    </div>

                    <!-- Left Column Footer: Standard Brand badges -->
                    <div class="grid grid-cols-3 gap-3 border-t border-slate-50 dark:border-slate-850/50 mt-8 pt-6">
                        <div class="flex flex-col items-center text-center p-3 rounded-2xl bg-slate-50/50 dark:bg-slate-900/40 border border-slate-100/40">
                            <div class="w-10 h-10 bg-[#eefaf4] text-[#00a859] rounded-xl flex items-center justify-center mb-2.5 shadow-inner">
                                <svg class="w-5 h-5 text-[#00a859]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>
                            </div>
                            <h5 class="text-[10px] font-black text-slate-850 dark:text-slate-100 uppercase tracking-tight">100% Authentic</h5>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-semibold mt-0.5 leading-none">Original Products</p>
                        </div>
                        <div class="flex flex-col items-center text-center p-3 rounded-2xl bg-slate-50/50 dark:bg-slate-900/40 border border-slate-100/40">
                            <div class="w-10 h-10 bg-[#eefaf4] text-[#00a859] rounded-xl flex items-center justify-center mb-2.5 shadow-inner">
                                <svg class="w-5 h-5 text-[#00a859]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h5 class="text-[10px] font-black text-slate-850 dark:text-slate-100 uppercase tracking-tight">{{ $product->district ? $product->district->name : 'District' }} Based</h5>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-semibold mt-0.5 leading-none">Delivery all over BD</p>
                        </div>
                        <div class="flex flex-col items-center text-center p-3 rounded-2xl bg-slate-50/50 dark:bg-slate-900/40 border border-slate-100/40">
                            <div class="w-10 h-10 bg-[#eefaf4] text-[#00a859] rounded-xl flex items-center justify-center mb-2.5 shadow-inner">
                                <svg class="w-5 h-5 text-[#00a859]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499c.197-.39.73-.39.927 0l2.184 4.327 4.705.696c.427.063.597.585.29.897l-3.414 3.4 1.037 4.78a.502.502 0 01-.715.558L12 15.688l-4.218 2.251a.502.502 0 01-.715-.558l1.037-4.78-3.414-3.4c-.307-.312-.137-.834.29-.897l4.705-.696 2.184-4.327z" />
                                </svg>
                            </div>
                            <h5 class="text-[10px] font-black text-slate-850 dark:text-slate-100 uppercase tracking-tight">Trusted by 10K+</h5>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-semibold mt-0.5 leading-none">Affordable across BD</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Details & Options Info -->
            <div class="w-full lg:w-1/2 flex flex-col space-y-6"
                 x-data="{
                     selectedVariant: null,
                     price: {{ $product->discount_price ?? $product->base_price }},
                     qty: 1
                 }">
                
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-[2rem] p-8 shadow-[0_10px_30px_-5px_rgba(0,0,0,0.015)] flex flex-col space-y-6">
                    
                    <!-- Top Category & Star Ratings -->
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-black tracking-wider text-[#00a859] bg-[#eefaf4] uppercase">
                                {{ $product->category->name }}
                            </span>
                        </div>
                    </div>

                    <!-- Product Heading -->
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white leading-tight tracking-tight">
                        {{ $product->name }}
                    </h1>

                    <!-- Location & Unit Info -->
                    <div class="flex flex-col gap-1.5 mt-2 mb-3">
                        @if($product->district_id || $product->upazila_id)
                            <div class="flex items-center text-xs font-semibold text-slate-500 gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $product->upazila?->bn_name ?? $product->upazila?->name ?? '' }}{{ $product->upazila && $product->district ? ', ' : '' }}{{ $product->district?->bn_name ?? $product->district?->name ?? '' }}</span>
                            </div>
                        @endif

                        @if($product->unit_value && $product->unit_type)
                            <div class="flex items-center text-xs font-bold text-[#00a859] gap-1.5">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                </svg>
                                <span>{{ $product->unit_value }} {{ $product->unit_type }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Pricing Info block -->
                    <div class="flex items-center flex-wrap gap-4 border-b border-slate-50 dark:border-slate-850/50 pb-5">
                        <span class="text-4xl font-black text-[#00a859] tracking-tight">
                            <span x-text="new Intl.NumberFormat('en-IN').format(price)">{{ number_format($product->discount_price ?? $product->base_price, 0) }}</span> ৳
                        </span>
                        @if($product->discount_price && $product->discount_price < $product->base_price)
                            <span class="text-lg text-slate-400 line-through font-bold">
                                {{ number_format($product->base_price, 0) }} ৳
                            </span>
                            @php
                                $pct = round((($product->base_price - $product->discount_price) / $product->base_price) * 100);
                            @endphp
                            <span class="bg-[#eefaf4] text-[#00a859] px-2.5 py-1 rounded-[6px] text-xs font-black">{{ $pct }}% OFF</span>
                        @endif
                    </div>



                    <!-- Description -->
                    <div x-data="{ expanded: false, isOverflowing: false }" 
                         x-init="$nextTick(() => { isOverflowing = $refs.descContent.scrollHeight > $refs.descContent.clientHeight })"
                         class="mt-2 mb-2">
                        <div class="relative">
                            <div x-ref="descContent"
                                 class="prose prose-slate dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 text-sm leading-relaxed font-medium transition-all duration-700 ease-in-out overflow-hidden"
                                 :style="expanded ? 'max-height: ' + $refs.descContent.scrollHeight + 'px' : 'max-height: 11.5rem;'">
                                {!! $product->description !!}
                            </div>
                            
                            <!-- Fade Out Overlay -->
                            <div x-show="!expanded && isOverflowing" 
                                 x-transition.opacity.duration.300ms
                                 class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-white dark:from-slate-900 to-transparent pointer-events-none">
                            </div>
                        </div>
                        
                        <!-- Toggle Button -->
                        <div x-show="isOverflowing" class="mt-3 flex" style="display: none;">
                            <button @click="expanded = !expanded" 
                                    class="text-[#00a859] hover:text-[#009b50] text-sm font-black flex items-center gap-1.5 transition-colors focus:outline-none select-none">
                                <span x-text="expanded ? 'See Less' : 'See More'"></span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-500" :class="expanded ? '-rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Shop & Security highlights -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-center gap-3.5 p-4 rounded-3xl bg-slate-50/50 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-850/40">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 flex items-center justify-center text-emerald-500 flex-shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase leading-none">Verified Shop</h4>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold mt-1">Authentic merchant</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3.5 p-4 rounded-3xl bg-slate-50/50 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-850/40">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/20 flex items-center justify-center text-indigo-500 flex-shrink-0">
                                <svg class="w-5 h-5 text-[#4f46e5]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase leading-none">Secure Payment</h4>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold mt-1">100% safe checkout</p>
                            </div>
                        </div>
                    </div>

                    <!-- Variants Section logic removed -->

                    <!-- Quantity & Action Buttons -->
                    <form action="/cart/add" method="POST" class="space-y-4" x-ref="cartForm">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="variant_id" :value="selectedVariant">
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            <!-- Qty selector -->
                            <div class="flex items-center justify-between bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-850 rounded-2xl p-2 w-full sm:w-auto shrink-0">
                                <button type="button" @click="if(qty > 1) qty--" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 text-slate-500 hover:text-[#00a859] transition shadow-sm select-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" /></svg>
                                </button>
                                <input type="number" name="quantity" x-model="qty" class="w-12 bg-transparent border-none text-center font-bold text-sm text-slate-900 dark:text-white focus:ring-0 p-0 m-0" min="1" readonly>
                                <button type="button" @click="qty++" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 text-slate-500 hover:text-[#00a859] transition shadow-sm select-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                </button>
                            </div>
                            
                            @guest
                            <!-- Add to Cart (Guest) -->
                            <button type="button" @click.prevent="$dispatch('open-login-modal')" class="flex-1 min-h-[56px] bg-[#00a859] hover:bg-[#009b50] text-white rounded-2xl font-black text-sm transition-all flex items-center justify-center gap-2 shadow-lg shadow-emerald-500/10 group cursor-pointer select-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                Add to Cart
                            </button>

                            <!-- Buy Now (Guest) -->
                            <button type="button" @click.prevent="$dispatch('open-login-modal')" class="flex-1 min-h-[56px] bg-[#084236] hover:bg-[#052b23] text-white rounded-2xl font-black text-sm transition-all flex items-center justify-center gap-2 shadow-lg group cursor-pointer select-none">
                                <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                Buy Now
                            </button>

                            <!-- Wishlist (Guest) -->
                            <button type="button" @click.prevent="$dispatch('open-login-modal')" class="w-14 h-14 shrink-0 rounded-2xl bg-white dark:bg-slate-800 border border-slate-150 dark:border-slate-700 text-slate-400 hover:text-rose-500 hover:border-rose-300 flex items-center justify-center transition shadow-sm cursor-pointer">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            </button>
                            @else
                            <!-- Add to Cart -->
                            <button type="submit" class="flex-1 min-h-[56px] bg-[#00a859] hover:bg-[#009b50] text-white rounded-2xl font-black text-sm transition-all flex items-center justify-center gap-2 shadow-lg shadow-emerald-500/10 group cursor-pointer select-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                Add to Cart
                            </button>

                            <!-- Buy Now -->
                            <button type="button" 
                                    @click="const input = document.createElement('input'); input.type = 'hidden'; input.name = 'buy_now'; input.value = '1'; $refs.cartForm.appendChild(input); $refs.cartForm.submit();"
                                    class="flex-1 min-h-[56px] bg-[#084236] hover:bg-[#052b23] text-white rounded-2xl font-black text-sm transition-all flex items-center justify-center gap-2 shadow-lg group cursor-pointer select-none">
                                <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                Buy Now
                            </button>

                            <!-- Wishlist toggle -->
                            <button type="button" 
                                    x-data="{ isSaved: {{ auth()->user()->savedProducts()->where('product_id', $product->id)->exists() ? 'true' : 'false' }} }"
                                    @click="fetch('/wishlist/toggle-product/{{ $product->id }}', { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'} }).then(res=>res.json()).then(data => { isSaved = data.is_saved; })"
                                    :class="isSaved ? 'text-rose-500 border-rose-300' : 'text-slate-400 hover:text-rose-500 hover:border-rose-300'"
                                    class="w-14 h-14 shrink-0 rounded-2xl bg-white dark:bg-slate-800 border border-slate-150 dark:border-slate-700 flex items-center justify-center transition shadow-sm cursor-pointer">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            </button>
                            @endguest
                        </div>
                    </form>

                    <!-- Delivery Information box -->
                    <div class="bg-slate-50/70 dark:bg-slate-900/70 border border-slate-100/80 dark:border-slate-800/80 rounded-[2.2rem] p-6 space-y-6 shadow-[0_8px_30px_rgba(0,0,0,0.015)]">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-[#00a859] rounded-full"></span>
                            <h4 class="text-xs font-black text-slate-850 dark:text-slate-100 uppercase tracking-widest">Delivery Information</h4>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Card 1: Charge -->
                            <div class="group relative bg-white dark:bg-slate-950 p-4.5 rounded-[1.5rem] border border-slate-100/80 dark:border-slate-850 hover:border-emerald-100 hover:shadow-[0_10px_35px_rgba(0,168,89,0.04)] dark:hover:border-emerald-950/40 transition-all duration-300 flex items-center gap-4">
                                <div class="w-11 h-11 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 text-[#00a859] flex items-center justify-center group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124l-.625-9.82c-.04-.63-.57-1.12-1.2-1.12H14.25M16.5 18.75h-2.25m0-11.25V18.75m0-11.25C14.25 7.5 12 7.5 12 7.5h-1.5V14.25h9.75V11.25a3.375 3.375 0 00-3.375-3.375z" />
                                    </svg>
                                </div>
                                <div class="space-y-0.5">
                                    <p class="text-[10px] text-slate-405 dark:text-slate-500 font-bold uppercase tracking-wide">Delivery Charge</p>
                                    <p class="text-[13px] font-black text-slate-800 dark:text-slate-200">
                                        {{ $product->free_delivery || empty($product->delivery_fee) ? 'Free' : $product->delivery_fee . ' ৳' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Card 2: Time -->
                            <div class="group relative bg-white dark:bg-slate-950 p-4.5 rounded-[1.5rem] border border-slate-100/80 dark:border-slate-850 hover:border-emerald-100 hover:shadow-[0_10px_35px_rgba(0,168,89,0.04)] dark:hover:border-emerald-950/40 transition-all duration-300 flex items-center gap-4">
                                <div class="w-11 h-11 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 text-[#00a859] flex items-center justify-center group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="space-y-0.5">
                                    <p class="text-[10px] text-slate-405 dark:text-slate-500 font-bold uppercase tracking-wide">Delivery Time</p>
                                    <p class="text-[13px] font-black text-slate-800 dark:text-slate-200">
                                        @php
                                            $delTime = !empty($product->delivery_time) ? $product->delivery_time : '2 - 3 Days';
                                            if (is_numeric($delTime) || preg_match('/^\d+\s*-\s*\d+$/', $delTime)) {
                                                $delTime .= ' Days';
                                            }
                                        @endphp
                                        {{ $delTime }}
                                    </p>
                                    <p class="text-[9px] text-slate-400 font-bold tracking-tight">From {{ $product->district ? $product->district->name : 'Satkhira' }}</p>
                                </div>
                            </div>

                            <!-- Card 3: Est -->
                            <div class="group relative bg-white dark:bg-slate-950 p-4.5 rounded-[1.5rem] border border-slate-100/80 dark:border-slate-850 hover:border-emerald-100 hover:shadow-[0_10px_35px_rgba(0,168,89,0.04)] dark:hover:border-emerald-950/40 transition-all duration-300 flex items-center gap-4">
                                <div class="w-11 h-11 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 text-[#00a859] flex items-center justify-center group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                </div>
                                <div class="space-y-0.5">
                                    <p class="text-[10px] text-slate-405 dark:text-slate-500 font-bold uppercase tracking-wide">Estimated Delivery</p>
                                    <p class="text-[13px] font-black text-[#00a859]">
                                        {{ now()->addDays(2)->format('d M') }} - {{ now()->addDays(4)->format('d M') }}
                                    </p>
                                    <p class="text-[9px] text-[#00a859] font-bold tracking-tight">Order today</p>
                                </div>
                            </div>
                        </div>

                        <!-- COD Banner -->
                        <div class="flex items-center gap-2.5 bg-[#eefaf4] dark:bg-emerald-950/20 text-[#00a859] text-xs font-black px-4.5 py-3.5 rounded-2xl border border-[#00a859]/10">
                            <div class="w-5 h-5 flex items-center justify-center bg-emerald-500 text-white rounded-full text-[10px] shadow-sm flex-shrink-0">✓</div>
                            <span>Cash on Delivery available on this product</span>
                        </div>
                    </div>

                    <!-- Bottom badges -->
                    <div class="grid grid-cols-3 gap-2 text-center text-slate-600 dark:text-slate-400">
                        <div class="flex flex-col items-center justify-center space-y-1 p-2">
                            <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                            </svg>
                            <h5 class="text-[10px] font-black text-slate-850 dark:text-slate-100 uppercase tracking-tight">Easy Returns</h5>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-medium">7 days return</p>
                        </div>
                        <div class="flex flex-col items-center justify-center space-y-1 p-2 border-l border-slate-100 dark:border-slate-850">
                            <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                            </svg>
                            <h5 class="text-[10px] font-black text-slate-850 dark:text-slate-100 uppercase tracking-tight">Quality Guarantee</h5>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-medium">100% authentic</p>
                        </div>
                        <div class="flex flex-col items-center justify-center space-y-1 p-2 border-l border-slate-100 dark:border-slate-850">
                            <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75-3.75h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                            </svg>
                            <h5 class="text-[10px] font-black text-slate-850 dark:text-slate-100 uppercase tracking-tight">24/7 Support</h5>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-medium">We are here</p>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        @if($relatedProducts->count() > 0)
        <div class="mt-32 border-t border-slate-200 dark:border-slate-800 pt-20">
            <div class="flex items-end justify-between mb-10">
                <div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">You May Also Like</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-2 text-lg">Discover similar products from this category.</p>
                </div>
                <a href="/zila-hat?category={{ $product->category->slug }}" class="hidden sm:flex items-center text-[#00a859] font-black uppercase text-xs hover:underline gap-1">
                    See All
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 stroke-[2.5]" viewBox="0 0 24 24" stroke="currentColor" fill="none">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($relatedProducts as $related)
                    <a href="/zila-hat/{{ $related->slug }}" class="group bg-white dark:bg-slate-900 rounded-[2.2rem] p-4 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:border-emerald-100 transition-all duration-300 relative flex flex-col h-full">
                        <div class="relative w-full pb-[100%] rounded-[1.8rem] overflow-hidden mb-6 bg-slate-50 dark:bg-slate-950">
                            <img src="{{ Storage::url($related->featured_image) }}" alt="{{ $related->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            @if($related->discount_price && $related->discount_price < $related->base_price)
                                @php
                                    $relPct = round((($related->base_price - $related->discount_price) / $related->base_price) * 100);
                                @endphp
                                <div class="absolute top-4 left-4 z-20">
                                    <span style="background-color: #ef4444; color: #ffffff;" class="text-[9px] font-black tracking-wider uppercase px-2 py-1 rounded shadow-sm select-none">
                                        {{ $relPct }}% OFF
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex flex-col flex-grow px-2 pb-2">
                            <h4 class="font-bold text-lg text-slate-850 dark:text-white group-hover:text-[#00a859] transition-colors line-clamp-2 mb-2">
                                {{ $related->name }}
                            </h4>
                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-50 dark:border-slate-850/50">
                                <div class="flex flex-col">
                                    @if($related->discount_price && $related->discount_price < $related->base_price)
                                        <p style="color: #ef4444;" class="text-xl font-black leading-tight">{{ number_format($related->discount_price, 0) }} ৳</p>
                                        <p class="text-xs text-slate-400 line-through font-bold leading-none mt-1">{{ number_format($related->base_price, 0) }} ৳</p>
                                    @else
                                        <p class="text-xl font-black text-[#00a859] leading-tight">{{ number_format($related->base_price, 0) }} ৳</p>
                                    @endif
                                </div>
                                <div class="w-10 h-10 rounded-full bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-400 group-hover:bg-[#00a859] group-hover:text-white transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2500/svg" class="h-4 w-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            
            <div class="mt-8 sm:hidden text-center">
                <a href="/zila-hat?category={{ $product->category->slug }}" class="inline-flex items-center justify-center px-6 py-4 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-bold text-slate-900 dark:text-white bg-white dark:bg-slate-800 hover:bg-slate-50 transition-colors w-full">
                    See All {{ $product->category->name }}
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
