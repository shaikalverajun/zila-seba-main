@extends('layouts.app')

@section('title', 'Zila Seba BD Official App Download — ' . \App\Models\Setting::get('site_name', 'Zila Seba BD'))

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    .app-download-page,
    .app-download-page h1,
    .app-download-page h2,
    .app-download-page h3,
    .app-download-page h4,
    .app-download-page p,
    .app-download-page span,
    .app-download-page a,
    .app-download-page div {
        font-family: 'Hind Siliguri', 'Noto Sans Bengali', 'Outfit', system-ui, sans-serif !important;
    }
    .app-download-page {
        background-color: #f7fbf8;
        color: #0f172a;
        overflow-x: hidden;
    }

    /* ===== HERO WATERMARK & BACKGROUND ===== */
    .hero-container {
        position: relative;
        background: radial-gradient(ellipse at 50% 0%, rgba(16, 185, 129, 0.08) 0%, rgba(247, 251, 248, 0) 75%);
    }
    .bd-map-watermark {
        position: absolute;
        top: 20px;
        left: 35%;
        width: 480px;
        opacity: 0.07;
        pointer-events: none;
        z-index: 0;
    }

    /* ===== PHONE MOCKUP STYLING ===== */
    .phone-mockup {
        position: relative;
        width: 290px;
        height: 575px;
        background: #090d16;
        border-radius: 46px;
        padding: 10px;
        box-shadow: 0 25px 60px -15px rgba(5, 150, 105, 0.25), 0 15px 35px -10px rgba(0, 0, 0, 0.3);
        border: 4px solid #1e293b;
        margin: 0 auto;
        z-index: 10;
    }
    .phone-notch {
        position: absolute;
        top: 14px;
        left: 50%;
        transform: translateX(-50%);
        width: 90px;
        height: 20px;
        background: #090d16;
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .camera-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #1e293b;
    }
    .phone-screen {
        width: 100%;
        height: 100%;
        background: #007a4b;
        border-radius: 38px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        font-family: 'Hind Siliguri', sans-serif;
    }

    /* Floating Tooltip Card */
    .floating-tooltip-card {
        position: absolute;
        top: 40px;
        left: -40px;
        background: #ffffff;
        border-radius: 16px;
        padding: 10px 14px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        border: 1px solid #e2e8f0;
        z-index: 30;
        display: flex;
        align-items: center;
        gap: 8px;
        max-width: 210px;
        animation: floatSlow 4s ease-in-out infinite;
    }
    @keyframes floatSlow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    /* ===== RIGHT FEATURE CARDS ===== */
    .feature-card-item {
        background: #ffffff;
        border-radius: 18px;
        padding: 14px 18px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .feature-card-item:hover {
        transform: translateX(6px);
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.1);
        border-color: #a7f3d0;
    }

    /* ===== STATS STRIP CARDS ===== */
    .stat-pill-card {
        background: #ffffff;
        border-radius: 22px;
        padding: 20px 24px;
        box-shadow: 0 6px 24px rgba(0,0,0,0.03);
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s ease;
    }
    .stat-pill-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.06);
    }

    /* ===== 6 FEATURE GRID CARDS ===== */
    .grid-feature-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 24px 20px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 16px rgba(0,0,0,0.02);
        transition: all 0.3s ease;
    }
    .grid-feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(16, 185, 129, 0.08);
        border-color: #a7f3d0;
    }

    /* ===== BOTTOM BANNER ===== */
    .bottom-qr-banner {
        background: linear-gradient(135deg, #044e3a 0%, #065f46 50%, #047857 100%);
        border-radius: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(4, 78, 58, 0.25);
    }
</style>
@endsection

@section('content')
@php
    $playStoreUrl = \App\Models\Setting::get('app_download_play_store_link')
        ?: \App\Models\Setting::get('app_download_link')
        ?: 'https://play.google.com/store/apps';
        
    $appStoreUrl  = \App\Models\Setting::get('app_download_app_store_link')
        ?: \App\Models\Setting::get('app_store_link')
        ?: 'https://www.apple.com/app-store/';
@endphp
<div class="app-download-page min-h-screen pb-4">

    {{-- ══════════════════════════════════════════════
         HERO SECTION
    ══════════════════════════════════════════════ --}}
    <div class="hero-container pt-6 pb-6 sm:pt-12 sm:pb-12">
        <!-- SVG Watermark Map of Bangladesh -->
        <svg class="bd-map-watermark" viewBox="0 0 500 600" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M220 50 C260 40 320 70 340 110 C360 150 410 180 430 220 C450 260 420 320 380 360 C340 400 310 460 260 500 C210 540 150 510 120 460 C90 410 60 360 70 300 C80 240 120 180 150 130 Z" stroke="#059669" stroke-width="2" stroke-dasharray="6 6"/>
        </svg>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                
                {{-- LEFT COLUMN: Headline & Download Buttons --}}
                <div class="lg:col-span-5 space-y-6 text-center lg:text-left">
                    
                    <!-- Top Pill Badge -->
                    <div>
                        <span class="inline-flex items-center gap-2 bg-emerald-100/70 border border-emerald-200/80 text-emerald-800 text-xs font-extrabold px-4 py-1.5 rounded-full">
                            আপনার জেলা, আপনার সেবা
                        </span>
                    </div>

                    <!-- Main Headline -->
                    <div class="space-y-1">
                        <h1 class="text-4xl sm:text-5xl lg:text-[3.25rem] font-black text-slate-900 leading-[1.15] tracking-tight">
                            এক প্ল্যাটফর্মে
                        </h1>
                        <h1 class="text-4xl sm:text-5xl lg:text-[3.25rem] font-black text-[#047857] leading-[1.15] tracking-tight">
                            সব জেলার সেবা
                        </h1>
                    </div>

                    <!-- Subtitle Description -->
                    <p class="text-slate-600 text-sm sm:text-base font-semibold leading-relaxed max-w-lg mx-auto lg:mx-0">
                        বাংলাদেশের ৬৪ জেলার মানুষের জন্য ডিজিটাল সেবা, পণ্য, বিশেষজ্ঞ পরামর্শ ও স্থানীয় তথ্য এখন হাতের মুঠোয়।
                    </p>

                    <!-- Official App Tag Pill -->
                    <div>
                        <span class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold px-4 py-2 rounded-full shadow-sm">
                            <i class="fa-solid fa-mobile-screen-button text-emerald-600"></i>
                            Zila Seba BD Official Mobile App
                        </span>
                    </div>

                    <!-- App Download Buttons -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-1">
                        <!-- Google Play Button -->
                        <a href="{{ $playStoreUrl }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center gap-3 bg-[#0f172a] hover:bg-[#047857] text-white px-6 py-3 rounded-2xl transition-all duration-300 shadow-lg hover:-translate-y-0.5">
                            <i class="fa-brands fa-google-play text-2xl text-emerald-400"></i>
                            <div class="text-left">
                                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider leading-none">GET IT ON</div>
                                <div class="text-sm font-extrabold leading-tight mt-0.5">Google Play</div>
                            </div>
                        </a>

                        <!-- App Store Button (Coming Soon) -->
                        <div class="relative group">
                            <a href="javascript:void(0)" onclick="alert('iOS App Store version is coming soon! Stay tuned.')"
                               class="flex items-center gap-3 bg-[#0f172a]/95 hover:bg-[#0f172a] text-white px-6 py-3 rounded-2xl transition-all duration-300 shadow-lg border border-slate-700/60 cursor-pointer">
                                <i class="fa-brands fa-apple text-2xl text-slate-300"></i>
                                <div class="text-left">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider leading-none">Download on the</span>
                                        <span class="bg-amber-400/20 text-amber-300 border border-amber-400/40 text-[8px] font-black uppercase px-2 py-0.5 rounded-full leading-none">Coming Soon</span>
                                    </div>
                                    <div class="text-sm font-extrabold leading-tight mt-0.5 text-slate-200">App Store</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- User Avatars + Rating Social Proof -->
                    <div class="flex items-center justify-center lg:justify-start gap-4 pt-2">
                        <div class="flex -space-x-2">
                            <div class="w-9 h-9 rounded-full bg-emerald-600 border-2 border-white text-white flex items-center justify-center text-xs font-black shadow-sm">ZS</div>
                            <div class="w-9 h-9 rounded-full bg-teal-600 border-2 border-white text-white flex items-center justify-center text-xs font-black shadow-sm">BD</div>
                            <div class="w-9 h-9 rounded-full bg-indigo-600 border-2 border-white text-white flex items-center justify-center text-xs font-black shadow-sm">DH</div>
                            <div class="w-9 h-9 rounded-full bg-amber-500 border-2 border-white text-white flex items-center justify-center text-xs font-black shadow-sm">★</div>
                        </div>
                        <div>
                            <div class="flex items-center gap-1 text-amber-400 text-xs">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <span class="font-extrabold text-slate-800 ml-1">4.9 / 5.0</span>
                            </div>
                            <p class="text-xs font-bold text-slate-500 mt-0.5">১০,০০০+ সন্তুষ্ট ব্যবহারকারী</p>
                        </div>
                    </div>

                </div>

                {{-- CENTER COLUMN: 3D Smartphone Mockup --}}
                <div class="lg:col-span-4 flex justify-center relative my-6 lg:my-0">
                    
                    <!-- Floating Tooltip Badge Card -->
                    <div class="floating-tooltip-card hidden sm:flex">
                        <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-sm flex-shrink-0">
                            <i class="fa-solid fa-droplet"></i>
                        </div>
                        <div>
                            <div class="text-[10px] font-black text-slate-800">ঢাকার সুবিধা</div>
                            <div class="text-[9px] text-slate-500 font-semibold leading-tight">আপনার জেলা সেবা পাচ্ছেন সুবিধায়!</div>
                        </div>
                    </div>

                    <!-- Phone Container -->
                    <div class="phone-mockup">
                        <div class="phone-notch">
                            <div class="camera-dot"></div>
                        </div>

                        <!-- Phone Inner App Screen -->
                        <div class="phone-screen">
                            <!-- App Top Header -->
                            <div class="bg-[#007a4b] text-white px-4 pt-7 pb-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-[10px]">ZS</div>
                                        <span class="text-xs font-extrabold">Zila Seba BD</span>
                                    </div>
                                    <span class="text-[9px] bg-white/20 px-2 py-0.5 rounded-full font-bold">ছাড়পত্র</span>
                                </div>
                            </div>

                            <!-- Inner Scroll Body -->
                            <div class="flex-1 p-3 space-y-2.5 bg-[#f0fdf4] overflow-y-auto text-slate-800">
                                <!-- Location Card -->
                                <div class="bg-[#007a4b] text-white p-3 rounded-2xl shadow-sm text-left">
                                    <div class="text-[9px] text-emerald-100 font-bold">ঢাকার সুবিধা</div>
                                    <div class="text-[10px] font-black mt-0.5">প্রিয় ঢাকাবাসী, আপনার জেলা সেবা পাচ্ছেন সুবিধায়!</div>
                                    <div class="text-[8px] text-emerald-200 mt-0.5">সব সেবাগুলো এখন এক জায়গায়:</div>
                                    <div class="flex items-center justify-between gap-1 mt-2.5">
                                        <span class="bg-white/15 p-1.5 rounded-lg text-[8px] font-bold">🩸 রক্তদান</span>
                                        <span class="bg-white/15 p-1.5 rounded-lg text-[8px] font-bold">👨‍⚕️ ডাক্তার</span>
                                        <span class="bg-white/15 p-1.5 rounded-lg text-[8px] font-bold">🔧 বাজার দর</span>
                                        <span class="bg-white/15 p-1.5 rounded-lg text-[8px] font-bold">🌾 কৃষি সেবা</span>
                                        <span class="bg-white/15 p-1.5 rounded-lg text-[8px] font-bold">💼 চাকরি</span>
                                    </div>
                                </div>

                                <!-- Notice Item -->
                                <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm text-left">
                                    <div class="flex items-center justify-between text-[8px] font-bold text-emerald-600">
                                        <span>সেবা নোটিশ</span>
                                        <span class="text-slate-400">আরও দেখুন</span>
                                    </div>
                                    <p class="text-[9px] font-bold text-slate-700 mt-1 leading-snug">সরকারি নোটিশ বিস্তারিত দেখুন...</p>
                                </div>

                                <!-- Price Tracker Card -->
                                <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm text-left">
                                    <div class="flex items-center justify-between text-[8px] font-bold text-emerald-600">
                                        <span>আজকের বাজার দর</span>
                                        <span class="text-slate-400">আরও দেখুন</span>
                                    </div>
                                    <div class="flex items-center justify-between mt-1">
                                        <span class="text-[9px] font-bold text-slate-800">চাল (মিনিকেট)</span>
                                        <span class="text-[9px] font-black text-emerald-600">৬৫.০০ টাকা / কেজি</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Navigation -->
                            <div class="bg-white border-t border-slate-100 py-2 px-4 flex items-center justify-between text-slate-400">
                                <span class="text-emerald-600 text-center"><i class="fa-solid fa-house text-xs"></i></span>
                                <span class="text-center"><i class="fa-solid fa-store text-xs"></i></span>
                                <span class="text-center"><i class="fa-solid fa-droplet text-xs text-rose-500"></i></span>
                                <span class="text-center"><i class="fa-solid fa-user text-xs"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: 4 Feature Cards --}}
                <div class="lg:col-span-3 space-y-3.5">
                    
                    <!-- Card 1 -->
                    <div class="feature-card-item">
                        <div class="w-11 h-11 rounded-2xl bg-rose-50 border border-rose-100 text-rose-500 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-droplet"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-900 text-sm">রক্তদাতা খুঁজুন</h3>
                            <p class="text-slate-400 text-xs font-semibold mt-0.5">জরুরী মুহুর্তে রক্তদাতার সন্ধান</p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="feature-card-item">
                        <div class="w-11 h-11 rounded-2xl bg-blue-50 border border-blue-100 text-blue-500 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-900 text-sm">ডাক্তারের পরামর্শ</h3>
                            <p class="text-slate-400 text-xs font-semibold mt-0.5">অভিজ্ঞ ডাক্তারের সাথে কথা বলুন</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="feature-card-item">
                        <div class="w-11 h-11 rounded-2xl bg-amber-50 border border-amber-100 text-amber-500 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-basket-shopping"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-900 text-sm">বাজার দর</h3>
                            <p class="text-slate-400 text-xs font-semibold mt-0.5">নিত্যপ্রয়োজনীয় পণ্যের নিয়মিত আপডেট থাকুন</p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="feature-card-item">
                        <div class="w-11 h-11 rounded-2xl bg-sky-50 border border-sky-100 text-sky-500 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-900 text-sm">জেলা তথ্য</h3>
                            <p class="text-slate-400 text-xs font-semibold mt-0.5">আপনার জেলার সকল তথ্য</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         STATISTICS STRIP (4 CARDS)
    ══════════════════════════════════════════════ --}}
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl py-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            
            <!-- Stat 1 -->
            <div class="stat-pill-card">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900">৫০,০০০+</h3>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mt-0.5">সক্রিয় ব্যবহারকারী</p>
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="stat-pill-card">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900">৬৪ জেলা</h3>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mt-0.5">সারা দেশে কভারেজ</p>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="stat-pill-card">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-droplet"></i>
                </div>
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900">১০,০০০+</h3>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mt-0.5">রক্তদাতা যুক্ত আছেন</p>
                </div>
            </div>

            <!-- Stat 4 -->
            <div class="stat-pill-card">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900">৫ মিনিট</h3>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mt-0.5">দ্রুত সেবা সময়</p>
                </div>
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         FEATURES SECTION ("কেন জেলা সেবা অ্যাপ ব্যবহার করবেন?")
    ══════════════════════════════════════════════ --}}
    <div class="pt-6 sm:pt-8 pb-6 sm:pb-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl text-center">
            
            <!-- Section Header -->
            <div class="mb-6 sm:mb-8">
                <span class="inline-flex items-center bg-emerald-100/70 border border-emerald-200 text-emerald-800 text-xs font-extrabold px-4 py-1.5 rounded-full mb-3">
                    আমাদের সেবা সমূহ
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight">
                    কেন জেলা সেবা অ্যাপ ব্যবহার করবেন?
                </h2>
                <p class="text-slate-500 text-sm font-semibold mt-2">
                    একটি অ্যাপেই পেয়ে যাচ্ছেন আপনার জেলার প্রয়োজনীয় সকল সুবিধা ও সেবা
                </p>
            </div>

            <!-- 6 Grid Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                
                <!-- Feature 1 -->
                <div class="grid-feature-card">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 text-amber-500 flex items-center justify-center text-xl mb-4">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900 mb-1.5">তাৎক্ষণিক সেবা নোটিফিকেশন</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        সরকারি নোটিশ, জরুরি সেবা, লোডশেডিং এবং গুরুত্বপূর্ণ আপডেট নোটিফিকেশনের মাধ্যমে সবার আগে।
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="grid-feature-card">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 text-rose-500 flex items-center justify-center text-xl mb-4">
                        <i class="fa-solid fa-droplet"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900 mb-1.5">লাইভ রক্তের ডোনার ম্যাচিং</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        জরুরি প্রয়োজনে আপনার আশেপাশের রক্তদাতার খুঁজে পান সহজেই, দ্রুত এবং নিশ্চিত।
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="grid-feature-card">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-500 flex items-center justify-center text-xl mb-4">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900 mb-1.5">জেলা হাট শপিং</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        আপনার জেলার বিশ্বস্ত পণ্যগুলি ঘরে বসে অর্ডার করুন এবং বিশ্বস্ত বিক্রেতার কাছ থেকে পান।
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="grid-feature-card">
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 border border-sky-100 text-sky-500 flex items-center justify-center text-xl mb-4">
                        <i class="fa-solid fa-wrench"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900 mb-1.5">এক্সপার্ট সার্ভিস ডিরেক্টরি</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        ডাক্তার, ইঞ্জিনিয়ার, আইনজীবী, মেকানিকসহ বিভিন্ন পেশাজীবীর যোগাযোগ তথ্য এক জায়গায়।
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="grid-feature-card">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 text-amber-700 flex items-center justify-center text-xl mb-4">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900 mb-1.5">স্থানীয় চাকরি ও ইভেন্ট</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        আপনার জেলার নতুন চাকরির খবর ও ইভেন্ট সম্পর্কে জানুন এবং সুযোগ নিন।
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="grid-feature-card">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center text-xl mb-4">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900 mb-1.5">শতভাগ নিরাপদ ও সহজ</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        নিরাপদ তথ্য, সহজ ব্যবহার এবং দ্রুত সেবা নিশ্চিত করতে আমরা প্রতিশ্রুতিবদ্ধ।
                    </p>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
