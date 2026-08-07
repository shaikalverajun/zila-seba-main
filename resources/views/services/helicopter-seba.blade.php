@extends('layouts.app')

@section('title', 'Helicopter Seba - আকাশপথে প্রিমিয়াম যাত্রা | Zila Seba')
@section('body_bg', 'bg-slate-950')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .heli-page {
        font-family: 'Noto Sans Bengali', 'Outfit', sans-serif;
    }
    
    /* Hero Section animated sky background */
    .hero-section {
        background-color: #030712;
        background-image: radial-gradient(circle at 70% 30%, #1e293b 0%, #030712 100%);
        background-size: cover;
    }

    /* Clouds scrolling */
    @keyframes cloudsMove {
        from {
            background-position: 0px 0px;
        }
        to {
            background-position: -2000px 0px;
        }
    }

    /* Helicopter flight banking and hovering */
    @keyframes heliFlight {
        0%, 100% {
            transform: translateY(0px) rotate(0deg);
        }
        25% {
            transform: translateY(-10px) rotate(-1.5deg) scale(1.01);
        }
        50% {
            transform: translateY(3px) rotate(0.5deg);
        }
        75% {
            transform: translateY(-7px) rotate(-0.5deg) scale(0.99);
        }
    }

    /* Gold styling for buttons */
    .btn-gold {
        background: #fbbf24;
        color: #0c0a00;
        font-weight: 800;
        transition: all 0.3s;
    }
    .btn-gold:hover {
        background: #f59e0b;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(251, 191, 36, 0.3);
    }

    /* Scroll reveal transitions */
    .reveal-item {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .reveal-item.revealed {
        opacity: 1;
        transform: translateY(0);
    }
    
    /* Animation delays for staggered grids */
    .delay-100 { transition-delay: 100ms; }
    .delay-200 { transition-delay: 200ms; }
    .delay-300 { transition-delay: 300ms; }
    .delay-400 { transition-delay: 400ms; }
    .delay-500 { transition-delay: 500ms; }

    /* Animated gradient pulse for connecting line */
    @keyframes pulseLine {
        0% { background-position: 0% 50%; }
        100% { background-position: -200% 50%; }
    }
    .connecting-line {
        background: linear-gradient(90deg, rgba(251,191,36,0.1) 0%, rgba(251,191,36,0.7) 50%, rgba(251,191,36,0.1) 100%);
        background-size: 200% 100%;
        animation: pulseLine 5s linear infinite;
    }

    /* Glow overlay for premium cards */
    .glow-overlay {
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 50% 115%, rgba(251, 191, 36, 0.08), transparent 70%);
        opacity: 0;
        transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: none;
        border-radius: inherit;
        z-index: 1;
    }
    .group:hover .glow-overlay {
        opacity: 1;
    }
</style>
@endsection

@section('content')
<div class="heli-page text-white" style="background-color: #030712; background-image: radial-gradient(circle at 50% 30%, #111827 0%, #030712 100%);">
    
    @if(request()->query('booking_success'))
    <div class="container mx-auto px-4 pt-6 max-w-7xl relative" style="z-index: 50;">
        <div class="bg-gradient-to-r from-emerald-950/95 to-teal-950/90 border border-emerald-500/30 rounded-3xl p-5 shadow-2xl flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl flex-shrink-0 border border-emerald-500/30">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <h4 class="text-white font-black text-base leading-snug">আপনার বুকিং অনুরোধটি সফলভাবে সম্পন্ন হয়েছে!</h4>
                    <p class="text-emerald-300 text-xs mt-1">আমাদের একজন প্রতিনিধি শীঘ্রই আপনার সাথে যোগাযোগ করবেন। বুকিং এর সময়: <span class="bg-emerald-500/20 px-2.5 py-0.5 rounded font-black text-white ml-1">{{ request()->query('booking_time') }}</span></p>
                </div>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-slate-400 hover:text-white transition-colors cursor-pointer p-2">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
    </div>
    @endif
    
    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ HERO SECTION ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="hero-section relative pt-8 pb-8 md:pt-14 md:pb-14 overflow-hidden border-b border-white/5">
        <!-- Drifting Cloud Layer 1 -->
        <div class="absolute inset-0 opacity-40 mix-blend-screen bg-repeat-x pointer-events-none" 
             style="background-image: url('{{ asset("images/helicopter_sky_bg.png") }}'); background-size: auto 100%; animation: cloudsMove 100s linear infinite; z-index: 1;"></div>
             
        <!-- Drifting Cloud Layer 2 -->
        <div class="absolute inset-0 opacity-15 mix-blend-screen bg-repeat-x pointer-events-none" 
             style="background-image: url('{{ asset("images/helicopter_sky_bg.png") }}'); background-size: auto 70%; animation: cloudsMove 60s linear infinite reverse; z-index: 2; transform: scaleY(-1);"></div>

        <!-- Dark radial vignette and gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/85 to-transparent pointer-events-none" style="z-index: 3;"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-slate-950/30 pointer-events-none" style="z-index: 3;"></div>
        
        <!-- Animated flying helicopter -->
        <div class="absolute right-[-4%] md:right-[2%] lg:right-[4%] top-[12%] md:top-[10%] w-[260px] sm:w-[380px] md:w-[500px] pointer-events-none select-none mix-blend-screen"
             style="animation: heliFlight 6s ease-in-out infinite; z-index: 4;">
            <img src="{{ asset('images/helicopter_animated_asset.png') }}" 
                 alt="Flying Helicopter" 
                 class="w-full h-auto object-contain drop-shadow-[0_20px_40px_rgba(0,0,0,0.6)]">
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative" style="z-index: 10;">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Hero Left: Headlines & Buttons -->
                <div class="lg:col-span-7 text-left space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-xs font-black uppercase tracking-wider">
                        <i class="fa-solid fa-circle-check text-xs animate-pulse"></i> ZILA SEBA HELICOPTER SERVICE
                    </div>
                    
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-white leading-[1.15] drop-shadow-[0_4px_12px_rgba(0,0,0,0.5)]">
                        আকাশপথে দ্রুত<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-200">নিরাপদ ও প্রিমিয়াম</span> যাত্রা
                    </h1>
                    
                    <p class="text-slate-300 text-sm sm:text-base md:text-lg max-w-xl leading-relaxed drop-shadow-[0_2px_6px_rgba(0,0,0,0.5)]">
                        বাংলাদেশের যেকোনো প্রান্তে VIP, Corporate, Wedding ও Emergency Helicopter Service। নিরাপদ আকাশপথের জন্য আজই আমাদের সাথে যোগাযোগ করুন।
                    </p>
                    
                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="{{ route('helicopter.book.form') }}" class="btn-gold px-8 py-4 rounded-2xl text-sm inline-flex items-center gap-2.5 font-bold shadow-lg hover:shadow-amber-500/20 transform hover:-translate-y-0.5 transition duration-200">
                            <i class="fa-solid fa-helicopter text-base"></i> <span>এখনই বুক করুন</span>
                        </a>
                        <a href="tel:{{ \App\Models\Setting::get('helicopter_phone_number', '01700000000') }}" class="bg-slate-900/80 hover:bg-slate-900/100 text-white border border-slate-700/80 px-8 py-4 rounded-2xl text-sm font-bold transition inline-flex items-center gap-2.5 shadow-lg transform hover:-translate-y-0.5 duration-200">
                            <i class="fa-solid fa-phone text-[#fbbf24] text-base"></i> <span>কল করুন</span>
                        </a>
                        <a href="https://wa.me/{{ \App\Models\Setting::get('helicopter_whatsapp_number', '8801700000000') }}" target="_blank" class="bg-emerald-600/15 hover:bg-emerald-600/25 text-emerald-400 border border-emerald-500/30 px-8 py-4 rounded-2xl text-sm font-bold transition inline-flex items-center gap-2.5 shadow-lg transform hover:-translate-y-0.5 duration-200">
                            <i class="fa-brands fa-whatsapp text-[#25D366] text-lg"></i> <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ SERVICES SECTION ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="pt-6 pb-6 sm:pt-8 sm:pb-8 border-b border-white/5">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="text-center mb-6">
                <span class="text-[#fbbf24] text-xs font-black uppercase tracking-widest block mb-1">আমাদের সেবা সমূহ</span>
                <h2 class="text-2xl md:text-3.5xl font-black text-white mt-2">আমরা যে হেলিকপ্টার সেবা প্রদান করি</h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                @foreach($services as $i => $s)
                <div class="rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.35)] hover:-translate-y-1 transition duration-300 flex flex-col h-full group reveal-item delay-{{ ($i % 5) * 100 }}" style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.08); position: relative;">
                    <div class="glow-overlay"></div>
                    <div class="h-44 overflow-hidden bg-slate-950 relative">
                         @if($s->image)
                             @if(str_contains($s->image, '/'))
                                 <img src="{{ \Illuminate\Support\Facades\Storage::url($s->image) }}" alt="{{ $s->title }}" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out">
                             @else
                                 <img src="{{ asset('images/' . $s->image) }}" alt="{{ $s->title }}" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out">
                             @endif
                         @else
                             <div class="w-full h-full flex items-center justify-center bg-slate-900 text-slate-500">
                                 <i class="fa-solid fa-helicopter text-3xl"></i>
                             </div>
                         @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4 relative z-10">
                        <div>
                            <h4 class="font-black text-white text-base mb-2 group-hover:text-[#fbbf24] transition duration-300 leading-snug">{{ $s->title }}</h4>
                            <p class="text-slate-400 text-xs leading-relaxed">{{ $s->description }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ WHY CHOOSE US ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="why-us-section pt-6 pb-6 sm:pt-8 sm:pb-8 border-b border-white/5">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="text-center mb-6">
                <span class="text-[#fbbf24] text-xs font-black uppercase tracking-widest block mb-1">কেন আমাদের বেছে নেবেন</span>
                <h2 class="text-2xl md:text-3.5xl font-black text-white mt-2">কেন আমাদের বেছে নেবেন?</h2>
            </div>
            
            @php
            $features = [
                ['icon' => 'fa-solid fa-shield-halved', 'title' => 'ভেরিফাইড অপারেটর', 'desc' => 'আমাদের সকল অপারেটর সরকারিভাবে অনুমোদিত।'],
                ['icon' => 'fa-solid fa-user-ninja', 'title' => 'অভিজ্ঞ পাইলট', 'desc' => 'অভিজ্ঞ ও প্রশিক্ষিত পাইলট দ্বারা পরিচালিত।'],
                ['icon' => 'fa-solid fa-shield-cat', 'title' => 'নিরাপদ ও নির্ভরযোগ্য', 'desc' => 'সর্বোচ্চ নিরাপত্তা মান নিশ্চিত করা হয়।'],
                ['icon' => 'fa-solid fa-bolt', 'title' => 'দ্রুত বুকিং প্রসেস', 'desc' => 'সহজ ও দ্রুত বুকিং ব্যবস্থা।'],
                ['icon' => 'fa-solid fa-map-location-dot', 'title' => 'সারা দেশে সেবা', 'desc' => 'বাংলাদেশের যেকোনো প্রান্তে আমাদের সেবা।'],
                ['icon' => 'fa-solid fa-headset', 'title' => '২৪/৭ সাপোর্ট', 'desc' => 'আমরা আছি আপনার পাশে সব সময়।']
            ];
            @endphp
            
            <div class="grid grid-cols-2 md:grid-cols-6 gap-6">
                @foreach($features as $i => $f)
                <div class="p-5 rounded-2xl text-center space-y-3 hover:-translate-y-1 transition-all duration-300 group shadow-lg reveal-item delay-{{ ($i % 6) * 100 }}" style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.08); position: relative;">
                    <div class="glow-overlay"></div>
                    <div class="w-10 h-10 bg-[#fbbf24]/10 text-[#fbbf24] rounded-xl flex items-center justify-center mx-auto text-base group-hover:scale-110 transition duration-300 relative z-10">
                        <i class="{{ $f['icon'] }}"></i>
                    </div>
                    <h4 class="font-black text-white text-xs transition duration-300 group-hover:text-[#fbbf24] relative z-10">{{ $f['title'] }}</h4>
                    <p class="text-slate-400 text-[10px] leading-relaxed relative z-10">{{ $f['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ HOW IT WORKS ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="pt-6 pb-6 sm:pt-8 sm:pb-8 border-b border-white/5">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="text-center mb-6">
                <span class="text-[#fbbf24] text-xs font-black uppercase tracking-widest block mb-1">বুকিং প্রক্রিয়া</span>
                <h2 class="text-2xl md:text-3.5xl font-black text-white mt-2 relative inline-block">
                    কিভাবে <span class="relative pb-2">কাজ করে?<span class="absolute bottom-0 left-0 right-0 h-[2px] bg-[#fbbf24] rounded-full"></span></span>
                </h2>
            </div>
            
            @php
            $steps = [
                ['num' => '01', 'title' => 'লোকেশন নির্বাচন', 'desc' => 'আপনার পিকআপ এবং ড্রপ লোকেশন নির্ধারণ করুন।'],
                ['num' => '02', 'title' => 'কোটেশন কনফার্মেশন', 'desc' => 'আমাদের সাথে আলোচনা করে ভাড়ার বাজেট কনফার্ম করুন।'],
                ['num' => '03', 'title' => 'ফ্লাইট অ্যারেঞ্জমেন্ট', 'desc' => 'প্রয়োজনীয় প্রশাসনিক পারমিশন ও ক্লিয়ারেন্স সম্পন্নকরণ।'],
                ['num' => '04', 'title' => 'যাত্রা শুরু', 'desc' => 'নির্ধারিত সময়ে প্রিমিয়াম হেলিকপ্টারে আরামদায়ক উড্ডয়ন।']
            ];
            @endphp
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative mt-4">
                <!-- Connecting Line (Desktop) -->
                <div class="absolute hidden md:block top-[28px] left-[10%] right-[10%] h-[2px] connecting-line z-0"></div>
                
                @foreach($steps as $i => $step)
                <div class="text-center space-y-4 relative flex flex-col items-center group z-10 reveal-item delay-{{ $i * 100 }}">
                    <div class="w-14 h-14 rounded-full bg-slate-900 border-2 border-[#fbbf24] flex items-center justify-center text-white font-bold text-base shadow-[0_0_20px_rgba(251,191,36,0.25)] relative z-10 transition-all duration-300 group-hover:scale-110 group-hover:shadow-[0_0_30px_rgba(251,191,36,0.5)] group-hover:border-white">
                        {{ $step['num'] }}
                    </div>
                    <h4 class="font-black text-white text-sm group-hover:text-[#fbbf24] transition duration-300">{{ $step['title'] }}</h4>
                    <p class="text-slate-400 text-xs max-w-[220px] mx-auto leading-relaxed">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ FLEET SECTION ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="fleet-price-section pt-6 pb-6 sm:pt-8 sm:pb-8 border-b border-white/5">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="space-y-6">
                <div class="text-center mb-6">
                    <span class="text-[#fbbf24] text-xs font-black uppercase tracking-widest block mb-1">আমাদের হেলিকপ্টার ফ্লিট</span>
                    <h2 class="text-2xl md:text-3.5xl font-black text-white mt-1">আমাদের হেলিকপ্টার ফ্লিট</h2>
                </div>
                
                <div class="relative px-4 md:px-6">
                    <!-- Swiper Container -->
                    <div class="swiper fleet-swiper overflow-hidden pb-4">
                        <div class="swiper-wrapper">
                            @foreach($fleets as $i => $h)
                            <div class="swiper-slide h-auto reveal-item delay-{{ ($i % 3) * 100 }}">
                                <div class="rounded-2xl overflow-hidden shadow-lg hover:-translate-y-1 transition duration-300 flex flex-col h-full group" style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.08); position: relative;">
                                    <div class="glow-overlay"></div>
                                    <div class="h-48 overflow-hidden bg-slate-950 relative">
                                        @if($h->image)
                                            @if(str_contains($h->image, '/'))
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($h->image) }}" alt="{{ $h->name }}" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out">
                                            @else
                                                <img src="{{ asset('images/' . $h->image) }}" alt="{{ $h->name }}" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out">
                                            @endif
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-slate-900 text-slate-500">
                                                <i class="fa-solid fa-helicopter text-3xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4 relative z-10">
                                        <div>
                                            <h4 class="font-black text-white text-[15px] leading-snug group-hover:text-[#fbbf24] transition duration-300">{{ $h->name }}</h4>
                                        </div>
                                        
                                        <!-- Specifications Grid -->
                                        <div class="grid grid-cols-2 gap-x-2 gap-y-3 pt-3 border-t border-white/5 text-[11px]">
                                            <div class="flex items-center gap-1.5 text-slate-400">
                                                <i class="fa-solid fa-users text-[#fbbf24] text-[10px]"></i>
                                                <span>যাত্রী: <strong class="text-white">{{ $h->capacity }}</strong></span>
                                            </div>
                                            <div class="flex items-center gap-1.5 text-slate-400">
                                                <i class="fa-solid fa-gauge-high text-[#fbbf24] text-[10px]"></i>
                                                <span>গতি: <strong class="text-white">{{ $h->speed }}</strong></span>
                                            </div>
                                            <div class="flex items-center gap-1.5 text-slate-400">
                                                <i class="fa-solid fa-route text-[#fbbf24] text-[10px]"></i>
                                                <span>রেঞ্জ: <strong class="text-white">{{ $h->range }}</strong></span>
                                            </div>
                                            <div class="flex items-center gap-1.5 text-slate-400">
                                                <i class="fa-solid fa-tag text-[#fbbf24] text-[10px]"></i>
                                                <span>ভাড়া: <strong class="text-white">{{ $h->price }}</strong></span>
                                            </div>
                                        </div>
                                        
                                        <!-- Booking Action Button inside card -->
                                        <div class="pt-2">
                                            <a href="{{ route('helicopter.book.form', ['model' => $h->name]) }}" class="w-full py-2.5 bg-white/5 border border-white/10 text-white text-[11px] font-black rounded-lg flex items-center justify-center gap-1.5 hover:bg-[#fbbf24] hover:text-slate-900 transition duration-300">
                                                <span>বুকিং করুন</span> <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Navigation Buttons -->
                    <button class="swiper-prev-btn absolute top-1/2 -left-2 md:-left-4 -translate-y-1/2 w-9 h-9 rounded-full bg-slate-900 border border-white/10 shadow-lg flex items-center justify-center text-slate-400 hover:bg-[#fbbf24] hover:text-slate-900 hover:border-[#fbbf24] transition duration-300 z-10 cursor-pointer">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button class="swiper-next-btn absolute top-1/2 -right-2 md:-right-4 -translate-y-1/2 w-9 h-9 rounded-full bg-slate-900 border border-white/10 shadow-lg flex items-center justify-center text-slate-400 hover:bg-[#fbbf24] hover:text-slate-900 hover:border-[#fbbf24] transition duration-300 z-10 cursor-pointer">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ CTA BANNER ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <style>
        @keyframes ctaHeliFloat {
            0%   { transform: translateY(0px) rotate(-1deg); }
            50%  { transform: translateY(-8px) rotate(1deg); }
            100% { transform: translateY(0px) rotate(-1deg); }
        }
        .cta-heli-img {
            animation: ctaHeliFloat 5s ease-in-out infinite;
            filter: drop-shadow(0 8px 24px rgba(251,191,36,0.25)) drop-shadow(0 2px 8px rgba(0,0,0,0.5));
        }
        .cta-heli-img:hover {
            animation-play-state: paused;
        }
    </style>

    <div class="relative overflow-hidden" style="background: linear-gradient(105deg, #0b0f1e 0%, #111827 45%, #1a1300 80%, #0d0c00 100%);">
        {{-- subtle glow --}}
        <div class="absolute right-0 top-0 bottom-0 w-1/3 pointer-events-none" style="background: radial-gradient(ellipse at right center, rgba(251,191,36,0.08) 0%, transparent 70%);"></div>
        {{-- bottom line --}}
        <div class="absolute bottom-0 left-0 right-0 h-px" style="background: linear-gradient(90deg, transparent, rgba(251,191,36,0.5) 40%, rgba(251,191,36,0.5) 60%, transparent);"></div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 py-8 md:py-0 min-h-[120px] text-center md:text-left">

                {{-- Animated Helicopter Image --}}
                <div class="flex-shrink-0 w-48 sm:w-52 md:w-64 overflow-hidden rounded-xl" style="line-height:0;">
                    <img src="{{ asset('images/helicopter_cta_banner.png') }}"
                         alt="Premium Helicopter"
                         class="cta-heli-img w-full object-cover select-none rounded-xl"
                         style="height: 110px; object-position: center;">
                </div>

                {{-- Divider glow line --}}
                <div class="self-stretch w-px mx-4 sm:mx-6 hidden md:block" style="background: linear-gradient(to bottom, transparent, rgba(251,191,36,0.25) 30%, rgba(251,191,36,0.25) 70%, transparent);"></div>

                {{-- Text --}}
                <div class="flex-1">
                    <h3 class="text-white font-black text-lg sm:text-xl md:text-2xl leading-snug mb-1">
                        প্রস্তুত আকাশপথে যাত্রার জন্য?
                    </h3>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        এখনই বুক করুন এবং উপভোগ করুন প্রিমিয়াম হেলিকপ্টার সার্ভিস।
                    </p>
                </div>

                {{-- CTA Button --}}
                <div class="flex-shrink-0 w-full md:w-auto flex justify-center md:justify-start">
                    <a href="{{ route('helicopter.book.form') }}"
                        class="flex items-center justify-center gap-2 w-full md:w-auto px-6 py-3 rounded-xl font-black text-slate-900 text-sm sm:text-base transition-all duration-300 hover:scale-105 hover:shadow-[0_8px_24px_rgba(251,191,36,0.5)] whitespace-nowrap"
                        style="background: linear-gradient(135deg, #fcd34d 0%, #fbbf24 60%, #d97706 100%); box-shadow: 0 6px 20px rgba(251,191,36,0.3);">
                        এখনই বুক করুন
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // ── Swiper Init ──────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper('.fleet-swiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            navigation: { nextEl: '.swiper-next-btn', prevEl: '.swiper-prev-btn' },
            breakpoints: {
                640: { slidesPerView: 2, spaceBetween: 20 },
                1024: { slidesPerView: 3, spaceBetween: 24 }
            }
        });

        // ── Scroll Reveal Observer ──────────────────────────────────
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    revealObserver.unobserve(entry.target); // stop observing once shown
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });

        document.querySelectorAll('.reveal-item').forEach(item => {
            revealObserver.observe(item);
        });
    });
</script>
@endsection
