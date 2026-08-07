@extends('layouts.app')

@section('title', 'কৃষি বার্তা - স্মার্ট প্রযুক্তিতে আধুনিক কৃষি ও ফসল সমাধান | Zila Seba BD')
@section('meta_description', 'বাংলাদেশের ৬৪ জেলার কৃষকদের জন্য ফসলের বালাইনাশক ও যত্ন, আবহাওয়ার রিয়েল-টাইম পূর্বাভাস, দৈনিক বাজারদর এবং অভিজ্ঞ কৃষিবিদদের পরামর্শ সেবা।')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800;900&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .krishi-page {
        font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif;
    }
    .krishi-page h1,
    .krishi-page h2,
    .krishi-page h3,
    .krishi-page h4 {
        font-family: 'Noto Sans Bengali', 'Hind Siliguri', sans-serif;
    }

    @keyframes floatSlow {
        0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
        50% { transform: translateY(-10px) rotate(3deg) scale(1.05); }
    }
    @keyframes floatReverse {
        0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
        50% { transform: translateY(-8px) rotate(-3deg) scale(1.05); }
    }
    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }
    @keyframes comingSoonPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.5); }
        50% { box-shadow: 0 0 0 10px rgba(16,185,129,0); }
    }

    .animate-float-1 { animation: floatSlow 5s ease-in-out infinite; }
    .animate-float-2 { animation: floatReverse 7s ease-in-out 1s infinite; }
    .coming-soon-badge { animation: comingSoonPulse 2.5s ease-out infinite; }

    /* Premium Arch Frame */
    .farmer-arch {
        border-radius: 200px 200px 32px 32px;
        box-shadow: 0 32px 64px -16px rgba(4, 120, 87, 0.4), 0 0 0 6px rgba(255,255,255,0.9), 0 0 0 8px rgba(16,185,129,0.2);
    }
    .dark .farmer-arch {
        box-shadow: 0 32px 64px -16px rgba(4, 120, 87, 0.5), 0 0 0 6px rgba(15,23,42,0.9), 0 0 0 8px rgba(16,185,129,0.25);
    }

    /* Premium Phone Frame Mockup */
    .phone-mockup {
        background: linear-gradient(170deg, #0f172a 0%, #1a2744 50%, #0f172a 100%);
        border: 3px solid rgba(16,185,129,0.6);
        box-shadow:
            0 0 0 1px rgba(255,255,255,0.07) inset,
            0 32px 64px rgba(0,0,0,0.6),
            0 0 40px rgba(16,185,129,0.15);
        position: relative;
    }
    .phone-mockup::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 24px;
        background: #0f172a;
        border-radius: 0 0 14px 14px;
        border: 3px solid rgba(16,185,129,0.6);
        border-top: none;
        z-index: 10;
    }
    .phone-mockup::after {
        content: '';
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: rgba(16,185,129,0.5);
        border-radius: 4px;
    }
    /* Coming Soon stamp */
    @keyframes stampIn {
        0% { transform: rotate(-15deg) scale(0.5); opacity:0; }
        60% { transform: rotate(-15deg) scale(1.1); opacity:1; }
        100% { transform: rotate(-15deg) scale(1); opacity:1; }
    }
    .coming-soon-stamp {
        animation: stampIn 0.6s ease-out 0.5s both;
        transform: rotate(-15deg);
    }

    /* Shimmer text */
    .shimmer-text {
        background: linear-gradient(90deg, #10b981, #34d399, #6ee7b7, #34d399, #10b981);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmer 3s linear infinite;
    }

    /* Glass Feature Cards */
    .feat-card {
        background: rgba(255,255,255,0.95);
        border: 1px solid rgba(209,250,229,0.8);
        backdrop-filter: blur(12px);
        transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
    }
    .dark .feat-card {
        background: rgba(15,23,42,0.95);
        border-color: rgba(6,78,59,0.5);
    }
    .feat-card:hover {
        transform: translateY(-5px);
        border-color: rgba(16,185,129,0.6);
        box-shadow: 0 16px 32px -8px rgba(16,185,129,0.2);
    }

    /* Mini shortcut cards */
    .shortcut-card {
        background: rgba(255,255,255,0.96);
        border: 1.5px solid rgba(209,250,229,0.9);
        transition: all 0.25s ease;
    }
    .dark .shortcut-card {
        background: rgba(15,23,42,0.96);
        border-color: rgba(6,78,59,0.6);
    }
    .shortcut-card:hover {
        border-color: #10b981;
        box-shadow: 0 8px 20px -4px rgba(16,185,129,0.25);
    }
</style>
@endsection

@section('content')
<div class="krishi-page bg-gradient-to-b from-emerald-50/60 via-white to-white dark:from-slate-950 dark:via-slate-950 dark:to-slate-950 min-h-screen pb-6">

    <!-- Ambient background glow -->
    <div class="fixed top-0 left-0 right-0 h-[600px] bg-gradient-to-b from-emerald-100/40 to-transparent dark:from-emerald-950/30 pointer-events-none -z-0"></div>

    {{-- ── COMING SOON Badge ── --}}
    <div class="pt-4 pb-2 text-center relative z-10">
        <span class="coming-soon-badge inline-flex items-center gap-2.5 px-8 py-2.5 rounded-full font-black text-sm tracking-[0.2em] uppercase text-white shadow-xl"
              style="background: linear-gradient(135deg, #059669 0%, #10b981 40%, #34d399 70%, #059669 100%); background-size: 200% auto;">
            <svg class="w-4 h-4 animate-spin" style="animation-duration:3s" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l14 9-14 9V3z"/></svg>
            COMING SOON
            <svg class="w-4 h-4 animate-spin" style="animation-duration:3s;animation-direction:reverse" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l14 9-14 9V3z"/></svg>
        </span>
    </div>

    {{-- ── Hero Section ── --}}
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10 pt-2 pb-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            {{-- Left: Text + Features --}}
            <div class="lg:col-span-6 space-y-5 text-center lg:text-left">

                <!-- Pill sub-badge -->
                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 border border-emerald-300 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs font-bold tracking-wide shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    স্মার্ট প্রযুক্তি &bull; উন্নত কৃষি &bull; সমৃদ্ধ বাংলাদেশ
                </div>

                <!-- Main Headline -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 dark:text-white tracking-tight" style="line-height:1.2">
                    আধুনিক প্রযুক্তিতে<br>
                    <span class="shimmer-text">স্মার্ট কৃষি ও</span><br>
                    <span class="shimmer-text">ফসল সমাধান</span>
                </h1>

                <!-- Description -->
                <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed max-w-lg mx-auto lg:mx-0" style="font-weight:500">
                    বাংলাদেশের ৬৪ জেলার কৃষকদের জন্য ফসলের বালাইনাশক ও যত্ন, আবহাওয়ার রিয়েল-টাইম পূর্বাভাস, দৈনিক বাজারদর এবং অভিজ্ঞ কৃষিবিদদের তাৎক্ষণিক পরামর্শ সেবা।
                </p>

                <!-- 4 Quick Shortcut Cards Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="shortcut-card p-3 rounded-2xl text-center space-y-2">
                        <div class="w-11 h-11 rounded-xl bg-emerald-100 dark:bg-emerald-900/60 flex items-center justify-center text-2xl mx-auto">🌱</div>
                        <p class="text-[11px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 leading-tight">ফসলের যত্ন<br>& বালাইনাশক</p>
                    </div>
                    <div class="shortcut-card p-3 rounded-2xl text-center space-y-2">
                        <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-900/60 flex items-center justify-center text-2xl mx-auto">🌦️</div>
                        <p class="text-[11px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 leading-tight">আবহাওয়ার<br>রিয়েল-টাইম</p>
                    </div>
                    <div class="shortcut-card p-3 rounded-2xl text-center space-y-2">
                        <div class="w-11 h-11 rounded-xl bg-amber-100 dark:bg-amber-900/60 flex items-center justify-center text-2xl mx-auto">📈</div>
                        <p class="text-[11px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 leading-tight">দৈনিক<br>বাজারদর</p>
                    </div>
                    <div class="shortcut-card p-3 rounded-2xl text-center space-y-2">
                        <div class="w-11 h-11 rounded-xl bg-teal-100 dark:bg-teal-900/60 flex items-center justify-center text-2xl mx-auto">👨‍🌾</div>
                        <p class="text-[11px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 leading-tight">কৃষিবিদ<br>পরামর্শ</p>
                    </div>
                </div>
            </div>

            {{-- Right: Premium Phone Mockup with Field Background --}}
            <div class="lg:col-span-6 relative flex justify-center items-center py-6 lg:py-0">

                <!-- Outer Card: Green Paddy Field Background -->
                <div class="relative w-full max-w-sm rounded-[2rem] overflow-visible"
                     style="background:linear-gradient(145deg,#d1fae5 0%,#a7f3d0 30%,#6ee7b7 60%,#34d399 100%); padding:2.5rem 2rem 2rem; box-shadow:0 32px 80px rgba(4,120,87,0.3), 0 0 0 1px rgba(255,255,255,0.5);">

                    <!-- Background field image overlay -->
                    <div class="absolute inset-0 rounded-[2rem] overflow-hidden">
                        <img src="{{ asset('images/krishi_farmer.png') }}" alt="Paddy Field"
                             class="w-full h-full object-cover object-center opacity-30">
                        <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(209,250,229,0.85) 0%,rgba(52,211,153,0.7) 50%,rgba(16,185,129,0.6) 100%);"></div>
                    </div>

                    <!-- COMING SOON Ribbon Badge -->
                    <div class="absolute -top-3 left-6 z-30">
                        <div class="flex items-center gap-1.5 px-4 py-2 rounded-full font-black text-xs tracking-[0.12em] uppercase text-white shadow-xl"
                             style="background:linear-gradient(135deg,#059669,#10b981); border:2px solid rgba(255,255,255,0.4); box-shadow:0 6px 20px rgba(16,185,129,0.5);">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.3 2.4-7.4L2 9.4h7.6z"/></svg>
                            COMING SOON
                        </div>
                    </div>

                    <!-- Phone Mockup -->
                    <div class="relative z-10 mx-auto" style="width:220px;">

                        <!-- Phone outer frame -->
                        <div class="relative rounded-[2.2rem] overflow-hidden"
                             style="background:linear-gradient(170deg,#0f172a 0%,#1e293b 100%); border:3px solid #1e293b; box-shadow:0 24px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.08) inset, 0 0 30px rgba(16,185,129,0.15); padding-top:0;">

                            <!-- Phone notch -->
                            <div class="absolute top-0 left-1/2 -translate-x-1/2 z-20 flex items-center justify-center"
                                 style="width:90px; height:22px; background:#0f172a; border-radius:0 0 16px 16px;">
                                <div style="width:8px; height:8px; background:#1e293b; border-radius:50%; border:2px solid #334155;"></div>
                            </div>

                            <!-- Screen content -->
                            <div class="px-3 pt-8 pb-4">

                                <!-- Status bar -->
                                <div class="flex items-center justify-between mb-2.5 px-0.5">
                                    <span class="text-[9px] font-black text-emerald-400">কৃষি বার্তা</span>
                                    <div class="flex items-center gap-1">
                                        <svg class="w-2.5 h-2.5 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M1.5 8.5a13 13 0 0121 0M5.5 12.5a8 8 0 0113 0M9.5 16.5a4 4 0 015 0M12 21h.01"/></svg>
                                        <span class="text-[9px] text-slate-400 font-medium">৯:৪১</span>
                                    </div>
                                </div>

                                <!-- Weather Card -->
                                <div class="rounded-2xl p-3 mb-2 text-center relative overflow-hidden"
                                     style="background:linear-gradient(135deg,#022c22,#064e3b,#065f46); border:1px solid rgba(16,185,129,0.3);">
                                    <div class="absolute top-1 right-2 text-2xl" style="opacity:0.2">🌤</div>
                                    <div class="flex items-center justify-center gap-1 mb-0.5">
                                        <svg class="w-2.5 h-2.5" fill="#6ee7b7" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                                        <span class="text-[9px] font-bold" style="color:#6ee7b7;">দিনাজপুর • রংপুর</span>
                                    </div>
                                    <div class="text-3xl font-black text-white leading-none my-0.5">২৮°C</div>
                                    <p class="text-[8px] font-medium" style="color:#a7f3d0;">🌧 হালকা বৃষ্টি &nbsp;|&nbsp; 💨 ১২ কিমি/ঘণ্টা</p>
                                </div>

                                <!-- Market Prices -->
                                <div class="space-y-1.5 mb-2">
                                    <div class="flex items-center gap-1 mb-1">
                                        <div style="width:3px;height:10px;background:#10b981;border-radius:2px;"></div>
                                        <span class="text-[8px] font-black uppercase tracking-widest text-slate-300">বাজারদর আজ</span>
                                    </div>
                                    <div class="flex justify-between items-center px-2 py-1.5 rounded-lg" style="background:rgba(30,41,59,0.95); border:1px solid rgba(51,65,85,0.7);">
                                        <span class="text-[9px] font-semibold text-slate-200">🌾 ধান</span>
                                        <span class="text-[9px] font-black" style="color:#34d399;">৳২৬/কেজি</span>
                                    </div>
                                    <div class="flex justify-between items-center px-2 py-1.5 rounded-lg" style="background:rgba(30,41,59,0.95); border:1px solid rgba(51,65,85,0.7);">
                                        <span class="text-[9px] font-semibold text-slate-200">🥔 আলু</span>
                                        <span class="text-[9px] font-black" style="color:#fbbf24;">৳২২/কেজি</span>
                                    </div>
                                    <div class="flex justify-between items-center px-2 py-1.5 rounded-lg" style="background:rgba(30,41,59,0.95); border:1px solid rgba(51,65,85,0.7);">
                                        <span class="text-[9px] font-semibold text-slate-200">🧅 পেঁয়াজ</span>
                                        <span class="text-[9px] font-black" style="color:#34d399;">৳৩০/কেজি</span>
                                    </div>
                                </div>

                                <!-- Expert Advice -->
                                <div class="flex items-center gap-2 px-2 py-2 rounded-xl"
                                     style="background:rgba(6,78,59,0.6); border:1px solid rgba(16,185,129,0.35);">
                                    <div class="w-7 h-7 rounded-full flex-shrink-0 flex items-center justify-center text-sm"
                                         style="background:linear-gradient(135deg,#059669,#0d9488);">
                                        👨‍🌾
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[8px] font-black" style="color:#fbbf24;">কৃষিবিদদের পরামর্শ</p>
                                        <p class="text-[8px] text-slate-300 truncate">ধানের পাতা হলুদ হওয়া রোধ...</p>
                                    </div>
                                    <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="#34d399" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>

                            </div>

                            <!-- Phone bottom home bar -->
                            <div class="flex justify-center pb-2">
                                <div style="width:50px;height:4px;background:rgba(100,116,139,0.5);border-radius:4px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Analytics Badge (left side) -->
                    <div class="absolute -left-4 top-1/2 -translate-y-1/2 z-30 animate-float-1">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-2xl"
                             style="background:#fff; border:2px solid rgba(16,185,129,0.2); box-shadow:0 8px 24px rgba(16,185,129,0.2);">
                            <svg class="w-8 h-8" viewBox="0 0 32 32" fill="none">
                                <rect x="4" y="16" width="6" height="12" rx="2" fill="#10b981"/>
                                <rect x="13" y="10" width="6" height="18" rx="2" fill="#34d399"/>
                                <rect x="22" y="4" width="6" height="24" rx="2" fill="#6ee7b7"/>
                            </svg>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    {{-- ── "কি কি আসছে?" Feature Grid ── --}}
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl pt-2 pb-4">

        <div class="text-center mb-4">
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight flex items-center justify-center gap-3">
                <span class="h-px flex-1 max-w-[60px] bg-gradient-to-r from-transparent to-emerald-400 dark:to-emerald-600 rounded-full"></span>
                <span>🌱 কি কি আসছে?</span>
                <span class="h-px flex-1 max-w-[60px] bg-gradient-to-l from-transparent to-emerald-400 dark:to-emerald-600 rounded-full"></span>
            </h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">

            <div class="feat-card p-4 rounded-2xl text-center space-y-2.5">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/70 flex items-center justify-center text-2xl mx-auto">🌿</div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-snug">ফসলের রোগ<br>ও সমাধান</p>
            </div>

            <div class="feat-card p-4 rounded-2xl text-center space-y-2.5">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/70 flex items-center justify-center text-2xl mx-auto">🧴</div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-snug">বালাইনাশক<br>ও সার পরামর্শ</p>
            </div>

            <div class="feat-card p-4 rounded-2xl text-center space-y-2.5">
                <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/70 flex items-center justify-center text-2xl mx-auto">☀️</div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-snug">রিয়েল-টাইম<br>আবহাওয়া</p>
            </div>

            <div class="feat-card p-4 rounded-2xl text-center space-y-2.5">
                <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/70 flex items-center justify-center text-2xl mx-auto">🏪</div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-snug">দৈনিক বাজারদর<br>আপডেট</p>
            </div>

            <div class="feat-card p-4 rounded-2xl text-center space-y-2.5">
                <div class="w-12 h-12 rounded-xl bg-teal-100 dark:bg-teal-900/70 flex items-center justify-center text-2xl mx-auto">👨‍🌾</div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-snug">কৃষিবিদের সাথে<br>চ্যাট পরামর্শ</p>
            </div>

            <div class="feat-card p-4 rounded-2xl text-center space-y-2.5">
                <div class="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/70 flex items-center justify-center text-2xl mx-auto">📖</div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-snug">কৃষি বিষয়ক<br>আর্টিকেল</p>
            </div>

        </div>
    </section>

    {{-- ── Email Subscription Bar ── --}}
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl pb-10">
        <div class="rounded-3xl text-white relative overflow-hidden"
             style="background: linear-gradient(135deg, #022c22 0%, #064e3b 40%, #065f46 70%, #022c22 100%);">

            <!-- Glow orbs -->
            <div class="absolute -top-16 -right-16 w-56 h-56 bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-teal-400/10 rounded-full blur-2xl pointer-events-none"></div>

            <!-- Top border accent -->
            <div class="absolute top-0 left-0 right-0 h-0.5" style="background:linear-gradient(90deg,transparent,rgba(52,211,153,0.6),transparent);"></div>

            <div class="relative z-10 p-6 sm:p-8">
                <!-- Header row -->
                <div class="flex items-start gap-4 mb-5">
                    <!-- Mail Icon -->
                    <div class="w-12 h-12 rounded-xl flex-shrink-0 flex items-center justify-center"
                         style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2);">
                        <svg class="w-6 h-6" fill="none" stroke="#6ee7b7" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <!-- Text -->
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-white leading-snug">
                            আপডেট পেতে আমাদের সাথে থাকুন
                        </h3>
                        <p class="text-sm text-emerald-200 mt-0.5 font-medium">
                            লঞ্চের সাথে সাথে আপডেট পেতে আপনার ইমেইল দিন
                        </p>
                    </div>
                </div>

                <!-- Form -->
                <form id="krishi-newsletter-bottom-form">
                    @csrf
                    <input type="hidden" name="source" value="krishi-barta">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="email" id="krishi-bottom-email"
                               placeholder="আপনার ইমেইল লিখুন"
                               required
                               class="flex-1 bg-white/95 border-0 rounded-xl text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-emerald-300 px-4 py-3 text-sm font-medium outline-none"
                               style="min-width: 0;">
                        <button type="submit" id="krishi-bottom-btn"
                                class="flex-shrink-0 flex items-center justify-center gap-2 font-bold px-6 py-3 rounded-xl text-white text-sm transition-all duration-200"
                                style="background:linear-gradient(135deg,#059669,#10b981); white-space:nowrap; box-shadow:0 4px 14px rgba(16,185,129,0.35);">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            নোটিফাই করুন
                        </button>
                    </div>
                    <p id="krishi-bottom-status" class="hidden text-xs font-semibold mt-3 text-emerald-300 text-center"></p>
                </form>
            </div>
        </div>
    </section>

</div>
@endsection

@section('scripts')
<script>
    const bottomForm = document.getElementById('krishi-newsletter-bottom-form');
    const bottomEmail = document.getElementById('krishi-bottom-email');
    const bottomBtn = document.getElementById('krishi-bottom-btn');
    const bottomStatus = document.getElementById('krishi-bottom-status');

    if (bottomForm) {
        bottomForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            bottomStatus.classList.add('hidden');
            const originalHTML = bottomBtn.innerHTML;
            bottomBtn.disabled = true;
            bottomBtn.innerHTML = 'অপেক্ষা করুন...';

            try {
                const response = await fetch('{{ route("newsletter.subscribe") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ email: bottomEmail.value, source: 'krishi-barta' }),
                });
                const data = await response.json();
                if (response.ok && data.success) {
                    bottomEmail.value = '';
                    bottomStatus.textContent = data.is_new ? 'আপনার ইমেইল সফলভাবে নিবন্ধিত হয়েছে! ✅' : 'আপনি ইতোমধ্যে নিবন্ধিত রয়েছেন।';
                } else {
                    bottomStatus.textContent = data.errors?.email?.[0] || data.message || 'একটি ত্রুটি ঘটেছে।';
                }
                bottomStatus.classList.remove('hidden');
            } catch (err) {
                bottomStatus.textContent = 'নেটওয়ার্ক সমস্যা। আবার চেষ্টা করুন।';
                bottomStatus.classList.remove('hidden');
            } finally {
                bottomBtn.disabled = false;
                bottomBtn.innerHTML = originalHTML;
            }
        });
    }
</script>
@endsection
