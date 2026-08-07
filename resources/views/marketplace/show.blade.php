@extends('layouts.app')

@section('title', $post->title . ' - Marketplace')

@section('content')

{{-- ═══════════════════════════════════════════
    MARKETPLACE PRODUCT DETAIL — PREMIUM UI
═══════════════════════════════════════════ --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

    .mp-page { font-family: 'Inter', sans-serif; background: #f1f5f9; min-height: 100vh; }
    .dark .mp-page { background: #020617; }

    /* Glass morphism cards */
    .glass-card {
        background: rgba(255,255,255,0.97);
        border: 1px solid rgba(255,255,255,0.8);
        backdrop-filter: blur(20px);
        box-shadow: 0 4px 24px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    }
    .dark .glass-card {
        background: rgba(15,23,42,0.95);
        border: 1px solid rgba(255,255,255,0.06);
        box-shadow: 0 4px 24px rgba(0,0,0,0.4);
    }

    /* Gradient text */
    .gradient-text { background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

    /* Scrollbar */
    .scrollbar-none::-webkit-scrollbar { display: none; }
    .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }

    /* Thumbnail active ring */
    .thumb-active { box-shadow: 0 0 0 3px #10b981, 0 0 0 5px rgba(16,185,129,0.2); }

    /* Floating price bar */
    .price-highlight {
        background: linear-gradient(135deg, rgba(16,185,129,0.08), rgba(5,150,105,0.04));
        border: 1.5px solid rgba(16,185,129,0.2);
    }
    .dark .price-highlight {
        background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(5,150,105,0.06));
        border-color: rgba(16,185,129,0.3);
    }

    /* Seller card dark bg */
    .seller-dark {
        background: linear-gradient(135deg, #0f172a 0%, #111827 40%, #0c1220 100%);
        border: 1px solid rgba(255,255,255,0.07);
    }

    /* CTA button */
    .btn-primary {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 8px 24px rgba(16,185,129,0.35), 0 2px 4px rgba(16,185,129,0.2);
        transition: all 0.25s ease;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #059669, #047857);
        box-shadow: 0 12px 30px rgba(16,185,129,0.45);
        transform: translateY(-2px);
    }
    .btn-primary:active { transform: translateY(0); }

    .btn-whatsapp {
        background: rgba(16,185,129,0.1);
        border: 1.5px solid rgba(16,185,129,0.25);
        color: #34d399;
        transition: all 0.25s ease;
    }
    .btn-whatsapp:hover {
        background: #10b981;
        border-color: #10b981;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16,185,129,0.3);
    }

    /* Tag badge */
    .tag-sell { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .tag-buy  { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .tag-rent { background: #f5f3ff; color: #5b21b6; border: 1px solid #ddd6fe; }
    .dark .tag-sell { background: rgba(16,185,129,0.12); color: #6ee7b7; border-color: rgba(16,185,129,0.25); }
    .dark .tag-buy  { background: rgba(59,130,246,0.12); color: #93c5fd; border-color: rgba(59,130,246,0.25); }
    .dark .tag-rent { background: rgba(139,92,246,0.12); color: #c4b5fd; border-color: rgba(139,92,246,0.25); }

    /* Card hover effect */
    .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important; }
    .dark .card-hover:hover { box-shadow: 0 20px 40px rgba(0,0,0,0.5) !important; }

    /* Dot grid pattern */
    .dot-grid {
        background-image: radial-gradient(circle, rgba(255,255,255,0.07) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Section divider */
    .section-label {
        font-size: 9px; font-weight: 900; letter-spacing: 0.2em;
        text-transform: uppercase; color: #10b981;
        display: flex; align-items: center; gap: 8px;
    }
    .section-label::before {
        content: ''; width: 20px; height: 2px;
        background: linear-gradient(90deg, #10b981, transparent);
        border-radius: 1px;
    }

    /* Related card image zoom */
    .rel-img { overflow: hidden; }
    .rel-img img { transition: transform 0.5s cubic-bezier(0.4,0,0.2,1); }
    .card-hover:hover .rel-img img { transform: scale(1.07); }

    /* Pulse dot */
    @keyframes pulse-dot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.6;transform:scale(1.3)} }
    .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }

    /* Description fade overlay */
    .desc-fade { background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.97)); }
    .dark .desc-fade { background: linear-gradient(to bottom, transparent, rgba(15,23,42,0.97)); }
</style>

<div class="mp-page pb-24 relative overflow-hidden">

    {{-- Ambient blobs --}}
    <div class="fixed top-0 right-0 w-[800px] h-[800px] rounded-full pointer-events-none z-0"
         style="background: radial-gradient(circle, rgba(16,185,129,0.06) 0%, transparent 70%); transform: translate(30%, -30%);"></div>
    <div class="fixed bottom-0 left-0 w-[600px] h-[600px] rounded-full pointer-events-none z-0"
         style="background: radial-gradient(circle, rgba(99,102,241,0.05) 0%, transparent 70%); transform: translate(-30%, 30%);"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-5 lg:py-8 max-w-7xl relative z-10">

        {{-- ── Breadcrumb ── --}}
        <nav class="flex items-center gap-1.5 text-[11px] font-semibold mb-6 flex-wrap">
            <a href="/" class="text-slate-500 dark:text-slate-400 hover:text-primary transition-colors flex items-center gap-1">
                <i class="fas fa-home text-[10px]"></i> Home
            </a>
            <i class="fas fa-chevron-right text-[8px] text-slate-300 dark:text-slate-700"></i>
            <a href="/marketplace" class="text-slate-500 dark:text-slate-400 hover:text-primary transition-colors">Marketplace</a>
            @if($post->category)
                <i class="fas fa-chevron-right text-[8px] text-slate-300 dark:text-slate-700"></i>
                <a href="/marketplace?category={{ $post->category->id }}" class="text-slate-500 dark:text-slate-400 hover:text-primary transition-colors">{{ $post->category->name }}</a>
            @endif
            <i class="fas fa-chevron-right text-[8px] text-slate-300 dark:text-slate-700"></i>
            <span class="text-slate-800 dark:text-slate-200 font-bold">{{ Str::limit($post->title, 40) }}</span>
        </nav>

        {{-- ══════════════════════════════════
            MAIN GRID: Gallery + Details
        ══════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_480px] gap-5 xl:gap-8">

            {{-- ┌─────────────────────────────┐
                │   LEFT: IMAGE GALLERY        │
                └─────────────────────────────┘ --}}
            <div x-data="productGallery([
                @if($post->images->count() > 0)
                    @foreach($post->images as $img)
                        '{{ Storage::url($img->image_path) }}'{{ !$loop->last ? ',' : '' }}
                    @endforeach
                @else
                    'placeholder'
                @endif
            ])">

                {{-- Main Image --}}
                <div class="glass-card rounded-[2rem] overflow-hidden group select-none"
                     @touchstart="handleTouchStart" @touchmove="handleTouchMove" @touchend="handleTouchEnd">

                    @if($post->images->count() > 0)
                        <div class="relative h-[440px] sm:h-[580px] cursor-zoom-in" @click="openLightbox()">

                            <template x-for="(img, index) in images" :key="index">
                                <img :src="img"
                                     x-show="activeIndex === index"
                                     x-transition:enter="transition ease-out duration-500"
                                     x-transition:enter-start="opacity-0 scale-[1.04]"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-250 absolute inset-0"
                                     x-transition:leave-start="opacity-100"
                                     x-transition:leave-end="opacity-0"
                                     class="w-full h-full object-cover absolute inset-0"
                                     loading="lazy" alt="{{ $post->title }}">
                            </template>

                            {{-- Top gradient overlay --}}
                            <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/30 to-transparent pointer-events-none z-10"></div>
                            {{-- Bottom gradient overlay --}}
                            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/40 to-transparent pointer-events-none z-10"></div>

                            {{-- Type badge (top-left) --}}
                            @php
                                $typeLabel = match(strtolower($post->type)) {
                                    'sell' => ['label' => 'For Sale', 'bg' => '#10b981'],
                                    'buy'  => ['label' => 'Wanted', 'bg' => '#3b82f6'],
                                    'rent' => ['label' => 'For Rent', 'bg' => '#8b5cf6'],
                                    default => ['label' => ucfirst($post->type), 'bg' => '#64748b'],
                                };
                            @endphp
                            <div class="absolute top-4 left-4 z-20">
                                <span class="px-3 py-1.5 rounded-xl text-[10px] font-black text-white uppercase tracking-widest shadow-lg"
                                      style="background: {{ $typeLabel['bg'] }}; box-shadow: 0 4px 12px rgba(0,0,0,0.3);">
                                    {{ $typeLabel['label'] }}
                                </span>
                            </div>

                            {{-- Image counter (top-right) --}}
                            <template x-if="images.length > 1">
                                <div class="absolute top-4 right-4 z-20 bg-black/50 backdrop-blur-md text-white text-[10px] font-black px-3 py-1.5 rounded-xl tracking-wider">
                                    <span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span>
                                </div>
                            </template>

                            {{-- Zoom hint (bottom-left) --}}
                            <div class="absolute bottom-5 left-5 z-20 bg-black/40 backdrop-blur-md text-white text-[9px] font-bold px-3 py-1.5 rounded-lg flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-all duration-300">
                                <i class="fas fa-expand-arrows-alt text-[8px]"></i> Click to zoom
                            </div>

                            {{-- Nav arrows --}}
                            <template x-if="images.length > 1">
                                <div>
                                    <button @click.stop="prev()"
                                            class="absolute left-5 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-2xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-md shadow-xl flex items-center justify-center text-slate-700 dark:text-slate-200 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white transition-all duration-200 hover:scale-105 border border-white/50 cursor-pointer">
                                        <i class="fas fa-chevron-left text-xs"></i>
                                    </button>
                                    <button @click.stop="next()"
                                            class="absolute right-5 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-2xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-md shadow-xl flex items-center justify-center text-slate-700 dark:text-slate-200 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white transition-all duration-200 hover:scale-105 border border-white/50 cursor-pointer">
                                        <i class="fas fa-chevron-right text-xs"></i>
                                    </button>
                                </div>
                            </template>

                            {{-- Dot indicator (bottom-center) --}}
                            <template x-if="images.length > 1">
                                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5">
                                    <template x-for="(img, i) in images" :key="i">
                                        <button @click.stop="setActive(i)"
                                                class="rounded-full transition-all duration-300 cursor-pointer"
                                                :style="activeIndex === i ? 'width:20px;height:6px;background:#10b981;' : 'width:6px;height:6px;background:rgba(255,255,255,0.5);'">
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>

                    @else
                        <div class="w-full h-[440px] sm:h-[580px] flex flex-col items-center justify-center"
                             style="background: linear-gradient(135deg, #f1f5f9, #e2e8f0)">
                            <div class="w-24 h-24 rounded-3xl bg-white/60 flex items-center justify-center mb-4 shadow-sm">
                                <i class="fas fa-image text-4xl text-slate-300"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">No Image Available</span>
                        </div>
                    @endif
                </div>

                {{-- Thumbnail Strip --}}
                @if($post->images->count() > 1)
                    <div class="flex items-center gap-3 mt-4 overflow-x-auto pb-1 scrollbar-none">
                        <template x-for="(img, index) in images" :key="index">
                            <button @click="setActive(index)"
                                    class="relative shrink-0 w-[80px] h-[80px] rounded-xl overflow-hidden transition-all duration-300 cursor-pointer"
                                    :class="activeIndex === index ? 'thumb-active scale-105' : 'opacity-50 hover:opacity-90 hover:scale-105'">
                                <img :src="img" class="w-full h-full object-cover" loading="lazy">
                            </button>
                        </template>
                    </div>
                @endif

                {{-- Share + Actions Row --}}
                <div class="glass-card rounded-2xl mt-3 p-3.5 flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <i class="fas fa-share-alt text-slate-400 dark:text-slate-600 text-xs"></i>
                        <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Share</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank"
                           class="w-9 h-9 rounded-xl flex items-center justify-center transition-all hover:scale-110 text-sm"
                           style="background:#dbeafe;color:#1d4ed8;" onmouseover="this.style.background='#1d4ed8';this.style.color='#fff'" onmouseout="this.style.background='#dbeafe';this.style.color='#1d4ed8'">
                            <i class="fab fa-facebook-f text-xs"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . request()->url()) }}" target="_blank"
                           class="w-9 h-9 rounded-xl flex items-center justify-center transition-all hover:scale-110"
                           style="background:#dcfce7;color:#16a34a;" onmouseover="this.style.background='#16a34a';this.style.color='#fff'" onmouseout="this.style.background='#dcfce7';this.style.color='#16a34a'">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->url()) }}" target="_blank"
                           class="w-9 h-9 rounded-xl flex items-center justify-center transition-all hover:scale-110"
                           style="background:#f0f9ff;color:#0369a1;" onmouseover="this.style.background='#0369a1';this.style.color='#fff'" onmouseout="this.style.background='#f0f9ff';this.style.color='#0369a1'">
                            <i class="fab fa-twitter text-xs"></i>
                        </a>
                        <button id="copy-link-btn" onclick="
                            navigator.clipboard.writeText(window.location.href).then(()=>{
                                this.style.background='#10b981';this.style.color='#fff';
                                this.innerHTML='<i class=\'fas fa-check text-xs\'></i>';
                                setTimeout(()=>{this.style.background='#f8fafc';this.style.color='#64748b';this.innerHTML='<i class=\'fas fa-link text-xs\'></i>'},2200);
                            })"
                           class="w-9 h-9 rounded-xl flex items-center justify-center transition-all hover:scale-110 cursor-pointer border border-slate-200 dark:border-slate-700"
                           style="background:#f8fafc;color:#64748b;">
                            <i class="fas fa-link text-xs"></i>
                        </button>
                    </div>
                </div>

                {{-- Lightbox --}}
                <template x-teleport="body">
                    <div x-show="lightboxOpen" style="display:none;"
                         class="fixed inset-0 z-[200] flex items-center justify-center"
                         style="background:rgba(2,6,23,0.97); backdrop-filter:blur(24px);"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         @keydown.escape.window="closeLightbox()"
                         @keydown.arrow-left.window="prev()"
                         @keydown.arrow-right.window="next()">

                        <div class="fixed inset-0" style="background:rgba(2,6,23,0.97); backdrop-filter:blur(24px); z-index:-1;"></div>

                        {{-- Controls --}}
                        <div class="absolute top-6 right-6 z-[210] flex items-center gap-3">
                            <span class="bg-white/10 text-white text-xs font-black px-4 py-2 rounded-xl border border-white/15 tracking-widest">
                                <span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span>
                            </span>
                            <button @click="closeLightbox()"
                                    class="w-11 h-11 rounded-xl bg-white/10 hover:bg-red-500 border border-white/15 text-white flex items-center justify-center transition-all hover:rotate-90 cursor-pointer">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <div class="relative w-full h-full flex items-center justify-center p-8 sm:p-20" @click.self="closeLightbox()">
                            <template x-if="images.length > 1">
                                <button @click.stop="prev()" class="absolute left-6 sm:left-10 w-14 h-14 rounded-full bg-white/10 hover:bg-white/25 border border-white/15 text-white flex items-center justify-center transition-all hover:scale-110 cursor-pointer">
                                    <i class="fas fa-chevron-left text-xl"></i>
                                </button>
                            </template>

                            <img :src="images[activeIndex]"
                                 class="max-w-full max-h-full object-contain rounded-2xl"
                                 style="filter: drop-shadow(0 30px 60px rgba(0,0,0,0.5));"
                                 @click.stop=""
                                 x-transition:enter="transition ease-out duration-400"
                                 x-transition:enter-start="opacity-0 scale-90"
                                 x-transition:enter-end="opacity-100 scale-100">

                            <template x-if="images.length > 1">
                                <button @click.stop="next()" class="absolute right-6 sm:right-10 w-14 h-14 rounded-full bg-white/10 hover:bg-white/25 border border-white/15 text-white flex items-center justify-center transition-all hover:scale-110 cursor-pointer">
                                    <i class="fas fa-chevron-right text-xl"></i>
                                </button>
                            </template>

                            <template x-if="images.length > 1">
                                <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-2">
                                    <template x-for="(img, i) in images" :key="i">
                                        <button @click.stop="setActive(i)" class="rounded-full transition-all cursor-pointer"
                                                :style="activeIndex===i?'width:24px;height:7px;background:#10b981;':'width:7px;height:7px;background:rgba(255,255,255,0.3);'">
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            {{-- ┌─────────────────────────────┐
                │   RIGHT: PRODUCT DETAILS     │
                └─────────────────────────────┘ --}}
            <div class="flex flex-col gap-3.5">

                {{-- ── Title & Price ── --}}
                <div class="glass-card rounded-[1.75rem] overflow-hidden">
                    {{-- Rainbow accent line --}}
                    <div style="height:3px; background: linear-gradient(90deg, #10b981 0%, #3b82f6 33%, #8b5cf6 66%, #f59e0b 100%);"></div>

                    <div class="p-5">
                        {{-- Badges row --}}
                        <div class="flex flex-wrap items-center gap-2 mb-4">
                            @php
                                $tagClass = match(strtolower($post->type)) {
                                    'sell' => 'tag-sell',
                                    'buy'  => 'tag-buy',
                                    'rent' => 'tag-rent',
                                    default => 'tag-sell',
                                };
                                $tagIcon = match(strtolower($post->type)) {
                                    'sell' => 'fa-tag',
                                    'buy'  => 'fa-shopping-bag',
                                    'rent' => 'fa-key',
                                    default => 'fa-circle',
                                };
                            @endphp
                            <span class="{{ $tagClass }} text-[10px] font-black px-3 py-1 rounded-lg uppercase tracking-widest flex items-center gap-1.5">
                                <i class="fas {{ $tagIcon }} text-[8px]"></i>
                                {{ $typeLabel['label'] }}
                            </span>

                            @if($post->category)
                                <span class="bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 text-[10px] font-bold px-3 py-1 rounded-lg flex items-center gap-1.5">
                                    <i class="fas fa-th-large text-[8px] text-slate-400"></i>
                                    {{ $post->category->name }}
                                </span>
                            @endif

                            <span class="ml-auto text-[10px] font-semibold text-slate-400 dark:text-slate-500 flex items-center gap-1">
                                <i class="far fa-clock text-[9px]"></i>
                                {{ $post->created_at->diffForHumans() }}
                            </span>
                        </div>

                        {{-- Title --}}
                        <h1 class="text-2xl sm:text-[26px] font-black text-slate-800 dark:text-white leading-snug tracking-tight mb-4">
                            {{ $post->title }}
                        </h1>

                        {{-- Price Block --}}
                        <div class="price-highlight rounded-2xl px-5 py-3.5 mb-4 flex items-center justify-between">
                            <div>
                                <p class="text-[9px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-[0.2em] mb-1">
                                    {{ $post->type === 'rent' ? 'Rent / Month' : 'Asking Price' }}
                                </p>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-4xl sm:text-5xl font-black gradient-text tracking-tight">
                                        {{ number_format($post->price, 0) }}
                                    </span>
                                    <span class="text-2xl font-black text-emerald-500">৳</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center"
                                 style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(5,150,105,0.08)); border: 1px solid rgba(16,185,129,0.2);">
                                <i class="fas fa-money-bill-wave text-emerald-500 text-xl"></i>
                            </div>
                        </div>

                        {{-- Meta cards --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl p-3.5 flex items-center gap-3"
                                 style="background: linear-gradient(135deg, #eef2ff, #f8faff); border: 1px solid #e0e7ff;">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                                     style="background:#e0e7ff; color:#4f46e5;">
                                    <i class="fas fa-map-marker-alt text-sm"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[8px] font-black uppercase tracking-widest text-indigo-400 mb-0.5">Location</p>
                                    <p class="text-xs font-bold text-slate-700 truncate">
                                        {{ $post->upazila?->name ?? '' }}{{ $post->district ? ', ' . $post->district->name : 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <div class="rounded-xl p-3.5 flex items-center gap-3"
                                 style="background: linear-gradient(135deg, #fffbeb, #fefce8); border: 1px solid #fde68a;">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                                     style="background:#fde68a; color:#b45309;">
                                    <i class="fas fa-hashtag text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-[8px] font-black uppercase tracking-widest text-amber-400 mb-0.5">Ad ID</p>
                                    <p class="text-xs font-bold text-slate-700">#{{ str_pad($post->id, 6, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── Description ── --}}
                <div class="glass-card rounded-[1.75rem] p-5" x-data="{ expanded: false }">
                    <div class="section-label mb-4">Description</div>

                    {{-- Collapsible text wrapper --}}
                    <div class="relative">
                        <div class="text-slate-600 dark:text-slate-300 text-[14px] leading-[1.85] font-medium whitespace-pre-wrap overflow-hidden transition-all duration-500"
                             :style="expanded ? 'max-height: 9999px;' : 'max-height: calc(1.85em * 8);'">
                            {!! nl2br(e($post->description)) !!}
                        </div>

                        {{-- Fade overlay when collapsed --}}
                        <div x-show="!expanded"
                             class="absolute bottom-0 inset-x-0 h-16 pointer-events-none desc-fade">
                        </div>
                    </div>

                    {{-- See More / See Less button --}}
                    <button @click="expanded = !expanded"
                            class="mt-3 flex items-center gap-2 text-sm font-extrabold transition-all cursor-pointer group"
                            style="color:#10b981;">
                        <span x-text="expanded ? 'See Less' : 'See More'"></span>
                        <span class="w-6 h-6 rounded-lg flex items-center justify-center transition-all duration-300"
                              style="background:rgba(16,185,129,0.12); border:1px solid rgba(16,185,129,0.2);"
                              :style="expanded ? 'transform:rotate(180deg)' : 'transform:rotate(0deg)'">
                            <i class="fas fa-chevron-down text-[10px]" style="color:#10b981;"></i>
                        </span>
                    </button>
                </div>

                {{-- ── Premium Seller Card ── --}}
                <div class="seller-dark rounded-[1.75rem] overflow-hidden relative">
                    <div class="dot-grid absolute inset-0 pointer-events-none"></div>

                    {{-- Glow blobs --}}
                    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full pointer-events-none"
                         style="background: radial-gradient(circle, rgba(16,185,129,0.2) 0%, transparent 65%);"></div>
                    <div class="absolute -bottom-12 -left-12 w-44 h-44 rounded-full pointer-events-none"
                         style="background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, transparent 70%);"></div>

                    {{-- Top accent line --}}
                    <div style="height:2px; background: linear-gradient(90deg, transparent, rgba(16,185,129,0.6), transparent);"></div>

                    <div class="relative z-10 p-5">

                        {{-- Label --}}
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-2">
                                <span class="pulse-dot w-1.5 h-1.5 rounded-full block" style="background:#10b981;"></span>
                                <span class="text-[9px] font-black uppercase tracking-[0.25em]" style="color:#475569;">Seller Information</span>
                            </div>
                            <span class="text-[9px] font-black uppercase tracking-widest px-2.5 py-1 rounded-lg"
                                  style="background:rgba(16,185,129,0.1); color:#34d399; border:1px solid rgba(16,185,129,0.2);">
                                <i class="fas fa-check-circle text-[8px]"></i> Verified
                            </span>
                        </div>

                        {{-- Seller Profile Row --}}
                        <div class="flex items-center gap-4 mb-5">
                            {{-- Avatar --}}
                            <div class="relative shrink-0">
                                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-black text-white"
                                     style="background: linear-gradient(135deg, #10b981, #047857); box-shadow: 0 0 0 3px rgba(16,185,129,0.25), 0 8px 24px rgba(16,185,129,0.3);">
                                    {{ strtoupper(substr(optional($post->user)->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full border-[2.5px] flex items-center justify-center"
                                     style="background:#10b981; border-color:#0f172a;">
                                    <i class="fas fa-check text-white" style="font-size:6px"></i>
                                </div>
                            </div>

                            {{-- Name & meta --}}
                            <div class="flex-1 min-w-0">
                                <h4 class="text-lg font-black text-white tracking-tight truncate leading-tight">
                                    {{ optional($post->user)->name ?? 'Unknown Seller' }}
                                </h4>
                                <p class="text-[10px] font-semibold mt-1 flex items-center gap-1.5" style="color:#475569;">
                                    <i class="fas fa-calendar-alt text-[9px]" style="color:#334155;"></i>
                                    Member since {{ optional(optional($post->user)->created_at)->format('M Y') ?? 'N/A' }}
                                </p>
                                @if(optional($post->user)->phone)
                                    <p class="text-[11px] font-bold mt-1 flex items-center gap-1.5" style="color:#6ee7b7;">
                                        <i class="fas fa-phone-alt text-[9px]"></i>
                                        {{ optional($post->user)->phone }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- CTA Buttons — side by side --}}
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            {{-- Call --}}
                            <a href="tel:{{ optional($post->user)->phone }}"
                               class="btn-primary flex items-center justify-center gap-2 py-3.5 rounded-xl font-extrabold text-white text-sm cursor-pointer">
                                <i class="fas fa-phone-alt text-xs"></i>
                                Call Now
                            </a>

                            {{-- WhatsApp --}}
                            @if(optional($post->user)->phone)
                            @php
                                $cleanPhone = preg_replace('/[^0-9]/', '', $post->user->phone);
                                if (strpos($cleanPhone, '01') === 0 && strlen($cleanPhone) === 11) {
                                    $whatsappNumber = '88' . $cleanPhone;
                                } else {
                                    $whatsappNumber = $cleanPhone;
                                }
                            @endphp
                            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hi! I saw your listing "' . $post->title . '" on Zila Seba. Is it still available?') }}"
                               target="_blank"
                               class="btn-whatsapp flex items-center justify-center gap-2 py-3.5 rounded-xl font-extrabold text-sm cursor-pointer">
                                <i class="fab fa-whatsapp text-base"></i>
                                WhatsApp
                            </a>
                            @else
                            <button disabled class="flex items-center justify-center gap-2 py-3.5 rounded-xl font-extrabold text-sm cursor-not-allowed opacity-40"
                                    style="background:rgba(16,185,129,0.1); color:#34d399; border:1.5px solid rgba(16,185,129,0.2);">
                                <i class="fab fa-whatsapp text-base"></i>
                                WhatsApp
                            </button>
                            @endif
                        </div>


                        {{-- Safety note --}}
                        <div class="flex items-start gap-3 pt-4" style="border-top:1px solid rgba(255,255,255,0.06);">
                            <div class="w-7 h-7 rounded-lg shrink-0 flex items-center justify-center mt-0.5"
                                 style="background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.2);">
                                <i class="fas fa-shield-alt text-[10px]" style="color:#34d399;"></i>
                            </div>
                            <p class="text-[10px] leading-relaxed font-medium" style="color:#475569;">
                                <strong style="color:#64748b;">Stay safe.</strong> Never pay in advance. Always inspect before purchase.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- ── Footer meta row ── --}}
                <div class="glass-card rounded-2xl px-5 py-3.5 flex items-center justify-between text-[10px]">
                    <span class="font-semibold text-slate-400 dark:text-slate-500 flex items-center gap-2">
                        <i class="fas fa-calendar-alt text-slate-300 dark:text-slate-700"></i>
                        Posted on {{ $post->created_at->format('d M Y \a\t h:i A') }}
                    </span>
                    <button class="font-bold flex items-center gap-1.5 transition-colors cursor-pointer hover:opacity-80"
                            style="color:#f87171;">
                        <i class="fas fa-flag text-[9px]"></i> Report Ad
                    </button>
                </div>


            </div>
        </div>

        {{-- ══════════════════════════════════
            RELATED ADS
        ══════════════════════════════════ --}}
        @if(isset($relatedPosts) && $relatedPosts->count() > 0)
            <div class="mt-14">
                {{-- Section Header --}}
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                    <div>
                        <div class="section-label mb-3">You might also like</div>
                        <h2 class="text-3xl sm:text-4xl font-black text-slate-800 dark:text-white tracking-tight">Similar Listings</h2>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1 font-medium">Explore more from this category</p>
                    </div>
                    <a href="/marketplace"
                       class="glass-card inline-flex items-center gap-2 px-5 py-3 rounded-xl font-bold text-sm text-slate-600 dark:text-slate-300 hover:text-primary transition-all hover:-translate-y-0.5 whitespace-nowrap cursor-pointer">
                        Browse All <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach($relatedPosts as $item)
                        @php
                            $relBadge = match(strtolower($item->type)) {
                                'sell' => 'background:#10b981',
                                'buy'  => 'background:#3b82f6',
                                'rent' => 'background:#8b5cf6',
                                default => 'background:#64748b',
                            };
                        @endphp
                        <a href="{{ route('marketplace.show', $item->id) }}"
                           class="glass-card card-hover rounded-2xl overflow-hidden flex flex-col group">

                            {{-- Image --}}
                            <div class="h-52 rel-img relative">
                                @php $itemImage = $item->primaryImage ?? $item->images->first(); @endphp
                                @if($itemImage)
                                    <img src="{{ Storage::url($itemImage->image_path) }}" alt="{{ $item->title }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center"
                                         style="background:linear-gradient(135deg,#f1f5f9,#e2e8f0);">
                                        <i class="fas fa-image text-2xl text-slate-300 mb-2"></i>
                                        <span class="text-[9px] font-black uppercase tracking-wider text-slate-400">No Image</span>
                                    </div>
                                @endif

                                {{-- Overlay on hover --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                                {{-- Type pill --}}
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-white text-[9px] font-black uppercase tracking-widest shadow-sm"
                                      style="{{ $relBadge }}; box-shadow:0 2px 8px rgba(0,0,0,0.2);">
                                    {{ $item->type }}
                                </span>
                            </div>

                            {{-- Content --}}
                            <div class="p-4 flex flex-col flex-grow">
                                <span class="text-[9px] font-black uppercase tracking-widest flex items-center gap-1 mb-2"
                                      style="color:#10b981;">
                                    <i class="fas fa-tag text-[8px]"></i>
                                    {{ $item->category->name ?? 'Marketplace' }}
                                </span>

                                <h4 class="font-black text-slate-800 dark:text-white text-sm leading-snug line-clamp-2 mb-2 flex-grow group-hover:text-primary transition-colors">
                                    {{ $item->title }}
                                </h4>

                                <div class="flex items-center gap-1 text-[10px] text-slate-400 font-semibold mb-3">
                                    <i class="fas fa-map-marker-alt text-[9px]"></i>
                                    <span class="truncate">{{ $item->upazila?->name }}{{ $item->district ? ', '.$item->district->name : '' }}</span>
                                </div>

                                <div class="flex items-end justify-between pt-3 mt-auto"
                                     style="border-top:1px solid rgba(0,0,0,0.06);">
                                    <div>
                                        <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest block mb-0.5">Price</span>
                                        <span class="text-base font-black text-slate-800 dark:text-white">৳{{ number_format($item->price, 0) }}</span>
                                    </div>
                                    <span class="text-[9px] font-bold text-slate-400 flex items-center gap-1">
                                        <i class="far fa-clock text-[8px]"></i>
                                        {{ $item->created_at->diffForHumans(null, true) }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('productGallery', (imageArray) => ({
            images: imageArray.filter(img => img !== 'placeholder'),
            activeIndex: 0,
            lightboxOpen: false,
            touchStartX: 0,
            touchEndX: 0,
            init() {
                this.images.forEach(src => { const i = new Image(); i.src = src; });
            },
            next() { if(this.images.length > 1) this.activeIndex = (this.activeIndex + 1) % this.images.length; },
            prev() { if(this.images.length > 1) this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length; },
            setActive(i) { this.activeIndex = i; },
            openLightbox() { if(this.images.length > 0){ this.lightboxOpen = true; document.body.style.overflow = 'hidden'; } },
            closeLightbox() { this.lightboxOpen = false; document.body.style.overflow = ''; },
            handleTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX; },
            handleTouchMove(e) { if(Math.abs(e.changedTouches[0].screenX - this.touchStartX) > 20) e.preventDefault(); },
            handleTouchEnd(e) { this.touchEndX = e.changedTouches[0].screenX; this.handleSwipe(); },
            handleSwipe() {
                if(this.touchEndX < this.touchStartX - 50) this.next();
                if(this.touchEndX > this.touchStartX + 50) this.prev();
            }
        }));
    });
</script>
@endsection
