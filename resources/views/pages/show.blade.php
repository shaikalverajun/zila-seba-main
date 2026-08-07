@extends('layouts.app')

@section('title', $page->title . ' — ' . \App\Models\Setting::get('site_name', 'Zila Seba BD'))

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ─── Page wrapper ─── */
.cms-page { font-family: 'Inter', 'Hind Siliguri', sans-serif; background: #f8fafc; min-height: 80vh; }

/* ─── Hero strip ─── */
.cms-hero {
    background: linear-gradient(135deg, #064e3b 0%, #022c22 50%, #011f18 100%);
    position: relative; overflow: hidden; padding: 52px 0 84px;
}
.cms-hero-grid {
    position: absolute; inset: 0; pointer-events: none;
    background-image:
        linear-gradient(rgba(16,185,129,.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(16,185,129,.05) 1px, transparent 1px);
    background-size: 40px 40px;
}
.cms-hero-glow {
    position: absolute; top: -100px; left: 50%; transform: translateX(-50%);
    width: 600px; height: 300px;
    background: radial-gradient(circle, rgba(16,185,129,0.22) 0%, rgba(5,150,105,0) 70%);
    pointer-events: none; filter: blur(50px);
}
.cms-hero-wave {
    position: absolute; bottom: -1px; left: 0; right: 0; line-height: 0; pointer-events: none;
}
.cms-hero-wave svg { display: block; width: 100%; height: 64px; }

.cms-breadcrumb {
    display: flex; align-items: center; gap: 6px;
    font-size: .72rem; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; margin-bottom: 18px;
}
.cms-breadcrumb a { color: #a7f3d0; opacity: 0.85; text-decoration: none; transition: all .2s; }
.cms-breadcrumb a:hover { opacity: 1; color: #34d399; }
.cms-breadcrumb .sep { color: #047857; font-size: .6rem; }
.cms-breadcrumb .current { color: #34d399; }

.cms-page-title {
    font-size: clamp(1.8rem, 4vw, 2.6rem);
    font-weight: 900; color: #ffffff;
    letter-spacing: -.02em; line-height: 1.2;
    margin-bottom: 12px;
}

.cms-page-meta {
    display: flex; align-items: center; gap: 10px;
    font-size: .8rem; color: #a7f3d0; font-weight: 500;
    opacity: 0.9;
}
.cms-page-meta .dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #34d399; animation: pulse 2s infinite;
}
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

/* ─── Content card ─── */
.cms-content-wrap {
    max-width: 920px; margin: 0 auto;
    padding: 0 16px; position: relative; z-index: 10;
    margin-top: -28px;
}
.cms-card {
    background: #ffffff; border-radius: 24px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 20px 45px -15px rgba(0,0,0,.06), 0 1px 3px 0 rgba(0,0,0,.02);
    padding: 48px 52px;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
}
@media(max-width: 640px) { .cms-card { padding: 28px 20px; border-radius: 20px; } }

/* ─── Prose content ─── */
.cms-prose { font-family: 'Hind Siliguri', 'Inter', sans-serif; }
.cms-prose p {
    font-size: .975rem; color: #334155; line-height: 1.85;
    margin-bottom: 16px; font-weight: 400;
}
.cms-prose strong { color: #0f172a; font-weight: 700; }
.cms-prose h2, .cms-prose h3, .cms-prose h4 {
    font-weight: 800; color: #0f172a;
    margin-top: 32px; margin-bottom: 12px;
}
.cms-prose h2 { font-size: 1.4rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; }
.cms-prose h3 { font-size: 1.2rem; }
.cms-prose h4 { font-size: 1.05rem; }

.cms-prose a {
    color: #10b981; font-weight: 600;
    text-decoration: none; border-bottom: 1.5px solid #a7f3d0;
    transition: all .15s;
}
.cms-prose a:hover { color: #059669; border-color: #10b981; }

.cms-prose ul { list-style: disc; padding-left: 22px; margin-bottom: 16px; }
.cms-prose ol { list-style: decimal; padding-left: 22px; margin-bottom: 16px; }
.cms-prose li { font-size: .95rem; color: #334155; margin-bottom: 8px; line-height: 1.7; }

/* ─── TABLE (Modern Responsive) ─── */
.cms-prose table {
    width: 100%; border-collapse: collapse;
    margin: 28px 0; font-family: 'Hind Siliguri', 'Inter', sans-serif;
    border: 1px solid #e2e8f0;
    border-radius: 14px; overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
}
@media (max-width: 768px) {
    .cms-prose table {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
}
.cms-prose thead { background: #f8fafc; border-bottom: 2px solid #e2e8f0; }
.cms-prose th {
    padding: 16px 20px; text-align: left;
    font-size: .88rem; font-weight: 800; color: #1e293b;
    border-bottom: 1px solid #e2e8f0;
    letter-spacing: 0.02em;
}
.cms-prose td {
    padding: 16px 20px;
    font-size: .92rem; color: #475569;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.cms-prose tbody tr:last-child td { border-bottom: none; }
.cms-prose tbody tr:hover { background: rgba(16, 185, 129, 0.02); }
.cms-prose td a { color: #10b981; font-weight: 700; border-bottom: 1.5px solid #a7f3d0; }
.cms-prose td a:hover { color: #059669; border-color: #10b981; text-decoration: none; }

/* ─── blockquote ─── */
.cms-prose blockquote {
    border-left: 4px solid #10b981; padding: 14px 20px;
    background: #f0fdf4; border-radius: 0 12px 12px 0;
    margin: 20px 0; font-style: italic; color: #334155;
    font-weight: 500;
}

/* ─── Footer row ─── */
.cms-footer-row {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; padding-top: 20px; margin-top: 24px;
    border-top: 1px solid #f1f5f9; font-size: .75rem; flex-wrap: wrap;
}
.cms-official-badge {
    display: flex; align-items: center; gap: 6px;
    background: #e6f7ed; border: 1px solid #c2f0d5;
    border-radius: 999px; padding: 5px 14px;
    color: #00a859; font-weight: 700;
}
.cms-updated { color: #94a3b8; font-weight: 600; }
.cms-updated span { color: #475569; font-weight: 700; }
</style>
@endsection

@section('content')
@if($page->slug === 'app-download')
@php
    // Helper to translate emoji/text icons to Font Awesome class names
    $getFaIcon = function($icon) {
        $icon = trim($icon);
        $map = [
            '👥' => 'fa-solid fa-users',
            '🗺️' => 'fa-solid fa-map-location-dot',
            '🏢' => 'fa-solid fa-store',
            '🩸' => 'fa-solid fa-droplet',
            '⚡' => 'fa-solid fa-bolt',
            '🛍️' => 'fa-solid fa-bag-shopping',
            '💼' => 'fa-solid fa-briefcase',
            '📅' => 'fa-solid fa-calendar-days',
            '👤' => 'fa-solid fa-user',
            '🛎️' => 'fa-solid fa-bell',
            '📢' => 'fa-solid fa-bullhorn',
        ];
        if (isset($map[$icon])) {
            return $map[$icon];
        }
        if (str_contains($icon, 'fa-')) {
            return $icon;
        }
        return 'fa-solid fa-circle-info';
    };
    $heroTitle = \App\Models\Setting::get('app_download_hero_title', 'Zila Seba App <br/> <span class="text-[#00a859]">আপনার জেলা</span> এখন হাতের মুঠোয়!');
    $heroDesc = \App\Models\Setting::get('app_download_hero_description', 'জেলা সেবা, রক্তের প্রয়োজনে, মার্কেটপ্লেস, এক্সপার্ট সার্ভিস, চাকরির খবর সব এক অ্যাপে।');
    $playStoreLink = \App\Models\Setting::get('app_download_play_store_link', 'https://play.google.com/store');
    $appStoreLink = \App\Models\Setting::get('app_download_app_store_link', 'https://apple.com/app-store');
    $userCountText = \App\Models\Setting::get('app_download_user_count_text', '50,000+ Users trust Zila Seba App');

    // Stats Repeaters
    $rawStats = \App\Models\Setting::get('app_download_stats');
    $stats = $rawStats ? json_decode($rawStats, true) : null;
    if (empty($stats) || !is_array($stats)) {
        $stats = [
            ['icon' => '👥', 'value' => '50K+', 'label' => 'Active Users', 'color' => 'bg-emerald-100 text-[#00a859]'],
            ['icon' => '🗺️', 'value' => '64', 'label' => 'Districts Covered', 'color' => 'bg-emerald-100 text-[#00a859]'],
            ['icon' => '🏢', 'value' => '15K+', 'label' => 'Businesses', 'color' => 'bg-emerald-100 text-[#00a859]'],
            ['icon' => '🩸', 'value' => '25K+', 'label' => 'Blood Donors', 'color' => 'bg-rose-100 text-rose-600'],
        ];
    }

    // Features Repeaters
    $rawFeatures = \App\Models\Setting::get('app_download_features');
    $features = $rawFeatures ? json_decode($rawFeatures, true) : null;
    if (empty($features) || !is_array($features)) {
        $features = [
            ['fa_icon' => 'fa-solid fa-bolt', 'title' => 'দ্রুত নোটিফিকেশন', 'desc' => 'জরুরি নোটিস, রক্তের প্রয়োজন ও গুরুত্বপূর্ণ আপডেট সাথে সাথে পান।', 'color' => 'bg-emerald-50 text-[#00a859]'],
            ['fa_icon' => 'fa-solid fa-bag-shopping', 'title' => 'লোকাল মার্কেটপ্লেস', 'desc' => 'আপনার এলাকার পণ্য ও সেবার বিজ্ঞাপন দিন বা খুঁজে নিন সহজেই।', 'color' => 'bg-emerald-50 text-[#00a859]'],
            ['fa_icon' => 'fa-solid fa-droplet', 'title' => 'রক্তের প্রয়োজন', 'desc' => 'রক্তের প্রয়োজন পোস্ট করুন এবং দ্রুত রেসপন্স পান আপনার এলাকায়।', 'color' => 'bg-rose-50 text-rose-600'],
            ['fa_icon' => 'fa-solid fa-user-tie', 'title' => 'এক্সপার্ট সেবা', 'desc' => 'প্লাম্বার, ইলেকট্রিশিয়ান, ডাক্তার সহ বিভিন্ন বিশেষজ্ঞ সেবা নিন।', 'color' => 'bg-blue-50 text-blue-600'],
            ['fa_icon' => 'fa-solid fa-briefcase', 'title' => 'চাকরির সুযোগ', 'desc' => 'আপনার জেলার ও আপনার জন্য উপযুক্ত চাকরির খবর পান।', 'color' => 'bg-emerald-50 text-[#00a859]'],
            ['fa_icon' => 'fa-solid fa-calendar-days', 'title' => 'ইভেন্ট ও নোটিস', 'desc' => 'স্থানীয় ইভেন্ট, মিটিং এবং সরকারি নোটিস সম্পর্কে জানুন।', 'color' => 'bg-emerald-50 text-[#00a859]'],
        ];
    }
@endphp
<div class="bg-gradient-to-b from-emerald-50/60 via-white to-slate-50 text-slate-900 font-sans relative overflow-hidden pb-10">
    <!-- Decorative Background Glow Orbs -->
    <div class="absolute top-[80px] left-[-100px] w-96 h-96 rounded-full bg-emerald-500/10 blur-[90px] pointer-events-none"></div>
    <div class="absolute top-[300px] right-[-100px] w-96 h-96 rounded-full bg-teal-500/10 blur-[90px] pointer-events-none"></div>

    <!-- Hero Section -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl pt-8 sm:pt-14 pb-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">
            <!-- Left Side: Text and Buttons -->
            <div class="w-full lg:w-1/2 space-y-6 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 bg-emerald-100/80 text-emerald-800 text-xs font-black uppercase tracking-wider px-4 py-2 rounded-full border border-emerald-200 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    OFFICIAL RELEASE • VER 2.4.0
                </span>
                <h1 class="text-3xl sm:text-5xl md:text-[3.25rem] font-black text-slate-900 tracking-tight leading-[1.25]">
                    {!! $heroTitle !!}
                </h1>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-xl font-medium mx-auto lg:mx-0">
                    {{ $heroDesc }}
                </p>
                
                <!-- Play Store / App Store Download Buttons -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ $playStoreLink }}" target="_blank" class="flex items-center gap-3.5 bg-slate-900 hover:bg-emerald-600 text-white rounded-2xl px-6 py-3 transition-all duration-300 shadow-xl shadow-slate-900/15 transform hover:-translate-y-1 group">
                        <i class="fa-brands fa-google-play text-2xl text-emerald-400 group-hover:text-white group-hover:scale-110 transition-all"></i>
                        <div class="text-left">
                            <div class="text-[9px] font-bold text-slate-400 group-hover:text-emerald-100 uppercase tracking-wider leading-none">GET IT ON</div>
                            <div class="text-sm font-black leading-none mt-1">Google Play</div>
                        </div>
                    </a>
                    
                    <a href="{{ $appStoreLink }}" target="_blank" class="flex items-center gap-3.5 bg-white hover:bg-slate-900 hover:text-white border-2 border-slate-200 hover:border-slate-900 text-slate-800 rounded-2xl px-6 py-3 transition-all duration-300 shadow-md transform hover:-translate-y-1 group">
                        <i class="fa-brands fa-apple text-2xl text-slate-900 group-hover:text-white group-hover:scale-110 transition-all"></i>
                        <div class="text-left">
                            <div class="text-[9px] font-bold text-slate-400 group-hover:text-slate-300 uppercase tracking-wider leading-none">Download on the</div>
                            <div class="text-sm font-black leading-none mt-1">App Store</div>
                        </div>
                    </a>
                </div>

                <!-- Overlapping Avatars and Social Proof -->
                <div class="flex items-center justify-center lg:justify-start gap-3.5 pt-4">
                    <div class="flex -space-x-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-xs border-2 border-white shadow-sm">ZS</div>
                        <div class="w-8 h-8 rounded-full bg-teal-600 text-white flex items-center justify-center font-bold text-xs border-2 border-white shadow-sm">BD</div>
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs border-2 border-white shadow-sm">★</div>
                    </div>
                    <span class="text-slate-600 font-bold text-xs sm:text-sm">{{ $userCountText }}</span>
                </div>
            </div>

            <!-- Right Side: Phone Mockup -->
            <div class="w-full lg:w-1/2 flex justify-center relative">
                <div class="relative max-w-full">
                    <!-- Phone frame -->
                    <div class="relative w-[270px] sm:w-[290px] h-[540px] bg-slate-950 rounded-[2.8rem] p-3 shadow-2xl border-4 border-slate-800 ring-8 ring-slate-900/40 flex flex-col justify-between overflow-hidden mx-auto">
                        <!-- Camera Notch -->
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-28 h-5 bg-slate-950 rounded-b-xl z-50 flex items-center justify-center">
                            <div class="w-3 h-3 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center">
                                <div class="w-1 h-1 rounded-full bg-blue-700"></div>
                            </div>
                        </div>

                        <!-- App Screen Preview -->
                        <div class="w-full h-full bg-[#f8fafc] text-slate-900 rounded-[2.2rem] overflow-hidden flex flex-col justify-between relative select-none">
                            <!-- App Header -->
                            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-4 pt-7 pb-3.5 text-center relative shadow-sm">
                                <h3 class="text-xs font-black tracking-wide">Zila Seba BD App</h3>
                                <p class="text-[9px] text-emerald-100 font-medium">জেলা সেবা ডিজিটাল পোর্টাল</p>
                            </div>
                            
                            <!-- App Body Contents -->
                            <div class="flex-1 p-3 space-y-2.5 overflow-y-auto">
                                <!-- Service Cards Grid -->
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm flex flex-col items-center gap-1 text-center">
                                        <i class="fa-solid fa-bullhorn text-emerald-600 text-sm"></i>
                                        <span class="text-[9px] font-black text-slate-700">জেলা নোটিশ</span>
                                    </div>
                                    <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm flex flex-col items-center gap-1 text-center">
                                        <i class="fa-solid fa-droplet text-rose-600 text-sm"></i>
                                        <span class="text-[9px] font-black text-slate-700">রক্তের প্রয়োজন</span>
                                    </div>
                                    <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm flex flex-col items-center gap-1 text-center">
                                        <i class="fa-solid fa-bag-shopping text-emerald-600 text-sm"></i>
                                        <span class="text-[9px] font-black text-slate-700">মার্কেটপ্লেস</span>
                                    </div>
                                    <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm flex flex-col items-center gap-1 text-center">
                                        <i class="fa-solid fa-user-gear text-blue-600 text-sm"></i>
                                        <span class="text-[9px] font-black text-slate-700">এক্সপার্ট সেবা</span>
                                    </div>
                                </div>

                                <!-- Emergency Notification Mock -->
                                <div class="bg-rose-50 border border-rose-100 rounded-xl p-2 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-rose-600 animate-ping"></span>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[8px] font-black text-rose-800 uppercase">Emergency Alert</div>
                                        <div class="text-[8px] text-rose-700 truncate font-semibold">O+ Blood urgently needed</div>
                                    </div>
                                </div>
                                
                                <!-- Recent News Mock -->
                                <div class="bg-white border border-slate-100 rounded-xl p-2 space-y-1">
                                    <div class="text-[8px] font-black text-emerald-600 uppercase">District Update</div>
                                    <div class="text-[8px] text-slate-700 font-bold leading-snug">আপনার জেলার সরকারি ও স্থানীয় সব নোটিশ এখন অ্যাপে</div>
                                </div>
                            </div>
                            
                            <!-- App Bottom Navbar -->
                            <div class="bg-white border-t border-slate-100 px-4 py-2 flex items-center justify-between text-slate-400">
                                <span class="text-emerald-600 text-[10px] flex flex-col items-center"><i class="fa-solid fa-house"></i><span class="text-[6px] font-bold">Home</span></span>
                                <span class="text-[10px] flex flex-col items-center"><i class="fa-solid fa-store"></i><span class="text-[6px] font-bold">Zila Hat</span></span>
                                <span class="text-[10px] flex flex-col items-center"><i class="fa-solid fa-heart text-rose-500"></i><span class="text-[6px] font-bold">Blood</span></span>
                                <span class="text-[10px] flex flex-col items-center"><i class="fa-solid fa-user"></i><span class="text-[6px] font-bold">Account</span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Notification Box -->
                    <div class="hidden sm:flex absolute top-[28%] -right-8 lg:-right-14 bg-white p-3.5 rounded-2xl shadow-xl border border-slate-100 items-start gap-3 w-60 z-20 hover:scale-105 transition-all">
                        <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-droplet text-xs"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-black text-slate-800">Blood Request</span>
                                <span class="text-[8px] font-bold text-slate-400">Just now</span>
                            </div>
                            <p class="text-[9px] text-slate-500 font-bold leading-snug mt-0.5">O+ Blood urgently needed in your district.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics strip card -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl py-4">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm px-6 py-6 md:py-8 grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8 divide-y lg:divide-y-0 lg:divide-x divide-slate-100">
            @foreach($stats as $i => $stat)
                <div class="flex items-center gap-4 {{ $i > 1 ? 'pt-6 lg:pt-0' : ($i > 0 ? 'pt-0 lg:pt-0' : '') }} {{ $i % 2 != 0 ? 'pl-2 lg:pl-8' : 'lg:pl-8' }}">
                    <div class="w-12 h-12 rounded-2xl {{ $stat['color'] ?? 'bg-emerald-100 text-[#00a859]' }} flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="{{ $getFaIcon($stat['fa_icon'] ?? $stat['icon'] ?? '👥') }} text-lg"></i>
                    </div>
                    <div>
                        <div class="text-xl md:text-2xl font-black text-slate-900 leading-none">{{ $stat['value'] ?? '50K+' }}</div>
                        <div class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider mt-1.5">{{ $stat['label'] ?? 'Active Users' }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Features Section Grid -->
    <div class="py-6 md:py-10">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl space-y-8">
            <div class="text-center space-y-2">
                <span class="text-emerald-600 text-xs font-extrabold uppercase tracking-wider">WHY ZILA SEBA APP?</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900">কেন আমাদের অ্যাপটি ব্যবহার করবেন?</h2>
                <div class="w-10 h-1 bg-emerald-500 mx-auto rounded-full mt-2"></div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($features as $feat)
                    <div class="bg-white border border-slate-100 p-5 rounded-2xl flex flex-col items-center text-center gap-3 shadow-sm hover:shadow-md hover:border-emerald-500/40 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-2xl {{ $feat['color'] ?? 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform duration-300">
                            <i class="{{ $feat['fa_icon'] ?? $feat['icon'] ?? 'fa-solid fa-bolt' }} text-lg"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-sm font-black text-slate-800 leading-tight">{{ $feat['title'] ?? 'Feature' }}</h3>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">{{ $feat['desc'] ?? 'Description' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Bottom CTA banner strip -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl pb-4">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-3xl px-6 sm:px-10 py-6 sm:py-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl shadow-emerald-900/10 text-white">
            <div class="flex items-center gap-4 text-center md:text-left flex-col md:flex-row">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-md text-white flex items-center justify-center text-2xl border border-white/20 flex-shrink-0">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </div>
                <div>
                    <h3 class="text-xl sm:text-2xl font-black">এখনই অ্যাপটি ইনস্টল করুন!</h3>
                    <p class="text-xs sm:text-sm font-medium text-emerald-100 mt-1">আপনার জেলার জরুরি সেবা ও কেনাকাটা এক অ্যাপেই</p>
                </div>
            </div>

            <div class="flex items-center gap-3 flex-wrap justify-center">
                <a href="{{ $playStoreLink }}" target="_blank" class="flex items-center gap-2.5 bg-white text-slate-900 hover:bg-emerald-50 px-6 py-3 rounded-2xl font-black text-xs sm:text-sm transition-all shadow-md cursor-pointer whitespace-nowrap">
                    <i class="fa-brands fa-android text-base text-emerald-600"></i>
                    <span>Download for Android</span>
                </a>
                
                <a href="{{ $appStoreLink }}" target="_blank" class="flex items-center gap-2.5 bg-slate-900 text-white hover:bg-slate-800 border border-slate-700 px-6 py-3 rounded-2xl font-black text-xs sm:text-sm transition-all shadow-md cursor-pointer whitespace-nowrap">
                    <i class="fa-brands fa-apple text-base text-white"></i>
                    <span>App Store</span>
                </a>
            </div>
        </div>
    </div>
</div>
@else
<div class="cms-page">

    {{-- Hero --}}
    <div class="cms-hero">
        <div class="cms-hero-grid"></div>
        <div class="cms-hero-glow"></div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-3xl relative z-10">

            {{-- Breadcrumb --}}
            <div class="cms-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="current">{{ $page->title }}</span>
            </div>

            {{-- Title --}}
            <h1 class="cms-page-title">{{ $page->title }}</h1>

            {{-- Meta --}}
            <div class="cms-page-meta">
                <span class="dot"></span>
                <span>Official Publication</span>
                <span style="color:#334155">·</span>
                <span>Updated {{ $page->updated_at->format('d M Y') }}</span>
            </div>
        </div>

        {{-- Wave --}}
        <div class="cms-hero-wave">
            <svg viewBox="0 0 1440 64" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0 36 C360 0 1080 0 1440 36 L1440 64 L0 64Z" fill="#f8fafc"/>
            </svg>
        </div>
    </div>

    {{-- Content --}}
    <div class="cms-content-wrap">
        <div class="cms-card">
            <div class="cms-prose">
                {!! $page->content !!}
            </div>

            {{-- Footer row --}}
            <div class="cms-footer-row">
                <div class="cms-official-badge">
                    <i class="fa-solid fa-circle-check text-xs"></i>
                    Official Publication
                </div>
                <div class="cms-updated">
                    Last updated: <span>{{ $page->updated_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endif
@endsection
