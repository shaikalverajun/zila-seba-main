@extends('layouts.app')

@section('title', 'Merchant Guidelines & Terms - Zila Seba')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800&display=swap');
    
    body, h1, h2, h3, h4, h5, h6, p, span, a, div, button {
        font-family: 'Noto Sans Bengali', 'Outfit', sans-serif;
    }

    @keyframes slideInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    
    .animate-slide-up {
        opacity: 0;
        animation: slideInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Custom Checkbox Design */
    .custom-checkbox {
        position: relative;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        border: 2px solid rgba(255, 255, 255, 0.4);
        background: rgba(255, 255, 255, 0.1);
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
    }
    
    .agree-checkbox:checked + .custom-checkbox {
        background: #ffffff;
        border-color: #ffffff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        transform: scale(1.05);
    }
    
    .agree-checkbox:checked + .custom-checkbox svg {
        opacity: 1;
        transform: scale(1) rotate(0deg);
        color: #2563eb; /* Royal Blue color for checkmark */
    }

    /* Accordion transitions */
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out, padding 0.3s ease-out;
    }

    .faq-item.active .faq-answer {
        max-height: 200px;
        padding-top: 12px;
        transition: max-height 0.3s ease-in, padding 0.3s ease-in;
    }

    .faq-item .faq-icon {
        transition: transform 0.3s ease;
    }

    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }

    /* Clean PDF & Print Styles */
    @media print {
        header, footer, .no-print, .back-btn, .notice-banner, .how-it-works, .faqs-section, .agree-bottom-banner, .pt-4.mt-4.border-t.border-slate-50 {
            display: none !important;
        }
        
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            background: #ffffff !important;
            color: #0f172a !important;
            font-size: 11pt !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .print-full {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
            background: white !important;
        }

        /* Print Hero Banner */
        .hero-banner-print {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
            border-radius: 16px !important;
            padding: 24px !important;
            margin-bottom: 24px !important;
            color: #ffffff !important;
        }

        .hero-banner-print h1 {
            color: #ffffff !important;
            font-size: 22pt !important;
        }

        .hero-banner-print p {
            color: #cbd5e1 !important;
            font-size: 11pt !important;
        }

        /* Clean Guideline Grid for PDF/Print */
        .guideline-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 16px !important;
        }

        .guideline-card {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 14px !important;
            padding: 16px !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            margin-bottom: 12px !important;
        }
    }
</style>

@php
    $iconMap = [
        'user' => 'fas fa-user-check',
        'shield-check' => 'fas fa-user-shield',
        'document-text' => 'fas fa-file-signature',
        'no-symbol' => 'fas fa-ban',
        'shopping-bag' => 'fas fa-store',
        'truck' => 'fas fa-shipping-fast',
        'arrow-path' => 'fas fa-exchange-alt',
        'banknotes' => 'fas fa-wallet',
        'exclamation-triangle' => 'fas fa-exclamation-triangle',
        'user-group' => 'fas fa-handshake',
        'clipboard-document-list' => 'fas fa-clipboard-list',
        'check-badge' => 'fas fa-award',
        'book-open' => 'fas fa-book-reader',
    ];

    $colorMap = [
        'user' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100', 'icon-bg' => 'bg-emerald-100/50'],
        'shopping-bag' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'border' => 'border-blue-100', 'icon-bg' => 'bg-blue-100/50'],
        'banknotes' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'border' => 'border-amber-100', 'icon-bg' => 'bg-amber-100/50'],
        'truck' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'border' => 'border-purple-100', 'icon-bg' => 'bg-purple-100/50'],
        'shield-check' => ['bg' => 'bg-teal-50', 'text' => 'text-teal-600', 'border' => 'border-teal-100', 'icon-bg' => 'bg-teal-100/50'],
        'no-symbol' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'border' => 'border-rose-100', 'icon-bg' => 'bg-rose-100/50'],
        'user-group' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-indigo-100', 'icon-bg' => 'bg-indigo-100/50'],
        'document-text' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100', 'icon-bg' => 'bg-emerald-100/50'],
    ];
@endphp

<div x-data="{ 
    agreed: false,
    showNotice: true,
    activeFaq: null,
    activeSection: 0,
    scrollPercent: 0,
    scrollToSection(index) {
        const el = document.getElementById('guideline-' + index);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    },
    scrollToForm() {
        const el = document.getElementById('agree-bottom');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            // Flash highlight effect
            el.classList.add('ring-4', 'ring-emerald-400', 'ring-offset-2');
            setTimeout(() => {
                el.classList.remove('ring-4', 'ring-emerald-400', 'ring-offset-2');
            }, 1500);
        }
    },
    init() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.activeSection = parseInt(entry.target.dataset.index);
                }
            });
        }, {
            root: null,
            threshold: 0.4,
            rootMargin: '-10% 0px -40% 0px'
        });
        document.querySelectorAll('.guideline-card').forEach(el => observer.observe(el));

        window.addEventListener('scroll', () => {
            const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            this.scrollPercent = height > 0 ? (winScroll / height) * 100 : 0;
        });
    }
}" class="bg-[#f8fafc] py-6 sm:py-10 relative">

    <!-- Top Sticky Scroll Progress Bar -->
    <div class="fixed top-0 left-0 w-full h-1.5 bg-slate-100 z-50 no-print">
        <div class="h-full bg-gradient-to-r from-blue-600 to-emerald-500 transition-all duration-100" :style="'width: ' + scrollPercent + '%'"></div>
    </div>

    <div class="container mx-auto px-4 max-w-6xl relative z-10 animate-slide-up print-full">
        
        <!-- Back Navigation Button -->
        <div class="mb-5 no-print flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="back-btn inline-flex items-center gap-2 text-slate-500 hover:text-slate-800 text-sm font-bold transition">
                <i class="fas fa-arrow-left text-xs"></i> ড্যাশবোর্ডে ফিরে যান
            </a>
            
            <div class="hidden sm:flex items-center gap-2 text-xs font-bold text-slate-400">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                মার্চেন্ট রেজিস্ট্রেশন গাইডলাইন
            </div>
        </div>

        <!-- Hero Section with Premium Design -->
        <div class="hero-banner-print relative overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 mb-6 text-white shadow-xl">
            <!-- Background Glow Circles -->
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-blue-600/20 rounded-full blur-[60px] pointer-events-none"></div>
            <div class="absolute -left-10 -bottom-10 w-48 h-48 bg-emerald-500/10 rounded-full blur-[60px] pointer-events-none"></div>
            
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
                <!-- Left Details -->
                <div class="flex-1 space-y-4 text-left">
                    <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 px-3.5 py-1.5 rounded-full text-xs font-bold text-blue-300">
                        <i class="fas fa-store-alt text-[10px]"></i> মার্চেন্ট অনবোর্ডিং পোর্টাল
                    </div>
                    
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                        মার্চেন্ট নির্দেশিকা ও নীতিমালা
                    </h1>
                    
                    <p class="text-slate-300 text-base sm:text-lg font-medium leading-relaxed max-w-2xl">
                        আপনাদের ব্যবসা নিরাপদ, বিশ্বস্ত ও সফল করতে অনুগ্রহ করে নিচের নির্দেশনাগুলো গুরুত্ব সহকারে পড়ুন।
                    </p>

                    <!-- Stats Badges -->
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <span class="inline-flex items-center gap-1.5 bg-white/10 text-white text-xs font-bold px-3 py-1.5 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-book-open text-blue-400"></i> ৮টি মূল বিভাগ
                        </span>
                        <span class="inline-flex items-center gap-1.5 bg-white/10 text-white text-xs font-bold px-3 py-1.5 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-clock text-amber-400"></i> ৭ মিনিট পড়ার সময়
                        </span>
                        <span class="inline-flex items-center gap-1.5 bg-white/10 text-white text-xs font-bold px-3 py-1.5 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-shield-alt text-emerald-400"></i> ১০০% নিরাপদ ব্যবসা
                        </span>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-1 no-print">
                        <button @click="scrollToForm" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-xs px-6 py-3.5 rounded-xl shadow-lg shadow-blue-500/15 hover:shadow-blue-500/25 transition-all duration-300 transform active:scale-95">
                            <i class="fas fa-check-double text-[10px]"></i> আমি পড়তে প্রস্তুত
                        </button>
                        <button onclick="window.print()" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white border border-white/10 font-extrabold text-xs px-6 py-3.5 rounded-xl transition-all duration-300 active:scale-95">
                            <i class="fas fa-download text-[10px] text-slate-300"></i> গাইডলাইন PDF ডাউনলোড
                        </button>
                    </div>
                </div>

                <!-- Right Side Illustration (Wrapped in a Premium Card) -->
                <div class="w-full md:w-[240px] h-36 md:h-44 bg-white rounded-3xl p-2 shadow-2xl border border-white/10 flex-shrink-0 flex items-center justify-center relative overflow-hidden no-print">
                    @if(file_exists(public_path('images/merchant-guidelines-hero.png')))
                        <img src="{{ asset('images/merchant-guidelines-hero.png') }}" alt="Merchant Illustration" class="max-h-full max-w-full object-contain rounded-2xl">
                    @else
                        <!-- Elegant SVG Illustration fallback if file not exists -->
                        <svg class="w-full h-full text-indigo-400" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="100" cy="100" r="80" fill="url(#grad)" fill-opacity="0.1"/>
                            <rect x="60" y="50" width="80" height="100" rx="8" fill="white" fill-opacity="0.1" stroke="currentColor" stroke-width="3"/>
                            <line x1="75" y1="75" x2="125" y2="75" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            <line x1="75" y1="95" x2="115" y2="95" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            <line x1="75" y1="115" x2="105" y2="115" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="140" cy="140" r="25" fill="#10B981" />
                            <path d="M133 140 L138 145 L148 135" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <defs>
                                <radialGradient id="grad" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" transform="translate(100 100) rotate(90) scale(80)">
                                    <stop stop-color="#3B82F6"/>
                                    <stop offset="1" stop-color="#1D4ED8" stop-opacity="0"/>
                                </radialGradient>
                            </defs>
                        </svg>
                    @endif
                </div>
            </div>
        </div>

        <!-- Warning Notice Banner -->
        <div x-show="showNotice" x-transition class="notice-banner p-4 bg-amber-50/80 border border-amber-200 text-amber-900 text-xs sm:text-sm font-semibold rounded-2xl flex items-center justify-between gap-4 mb-8 no-print shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-700 flex items-center justify-center flex-shrink-0 text-xs">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <span><strong class="text-amber-800">জরুরী নোটিশ:</strong> সঠিক তথ্য প্রদান করা এবং আমাদের গাইডলাইন মেনে চলা আপনার মার্চেন্ট অ্যাকাউন্ট দ্রুত অনুমোদন এবং নিরাপদ পরিচালনায় অত্যন্ত সাহায্য করবে।</span>
            </div>
            <button @click="showNotice = false" class="text-amber-500 hover:text-amber-800 transition p-1.5 rounded-lg hover:bg-amber-100 flex-shrink-0">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <!-- 3. Guidelines Main Split Layout -->
        <div class="lg:grid lg:grid-cols-12 lg:gap-8 mb-10 items-start">
            
            <!-- LEFT COLUMN: Sticky Navigation / Progress Tracker (Desktop Only) -->
            <div class="hidden lg:block lg:col-span-4 sticky top-6 no-print">
                <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-6">
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-black text-slate-800 font-sans">নির্দেশিকা সূচী</h3>
                        <p class="text-xs text-slate-400 font-bold">পড়ার অগ্রগতি দেখতে প্রতিটি ধাপে স্ক্রোল করুন</p>
                    </div>

                    <!-- Progress Indicator Circle / Bar -->
                    <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                        <div class="relative w-14 h-14 flex items-center justify-center flex-shrink-0">
                            <!-- SVG Circular Progress -->
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                <path class="text-slate-200" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-blue-600 transition-all duration-300 ease-out" :stroke-dasharray="scrollPercent + ', 100'" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>
                            <span class="absolute text-xs font-black text-slate-700" x-text="Math.round(scrollPercent) + '%'"></span>
                        </div>
                        <div class="text-left leading-tight text-sans">
                            <span class="text-xs font-bold text-slate-400 block">মোট অগ্রগতি</span>
                            <span class="text-sm font-extrabold text-slate-800" x-text="scrollPercent >= 95 ? 'সব পড়া শেষ!' : 'পড়ছেন...'">পড়ছেন...</span>
                        </div>
                    </div>

                    <!-- Timeline Navigation Links -->
                    <div class="relative pl-1">
                        <div class="absolute left-[15px] top-2 bottom-2 w-0.5 bg-slate-100"></div>
                        
                        <div class="space-y-3">
                            @if($latestVersion && !empty($latestVersion->guidelines_snapshot))
                                @foreach($latestVersion->guidelines_snapshot as $index => $guideline)
                                    @php
                                        $iconName = trim($guideline['icon'] ?? 'book-open');
                                        $iconClass = $iconMap[$iconName] ?? 'fas fa-book-open';
                                        $styles = $colorMap[$iconName] ?? ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100'];
                                    @endphp
                                    <button @click="scrollToSection({{ $index }})" 
                                            class="w-full flex items-center gap-3.5 p-2.5 rounded-2xl text-left transition-all duration-300 outline-none"
                                            :class="activeSection === {{ $index }} ? 'bg-blue-50/80 text-blue-900 border border-blue-100 shadow-sm translate-x-1' : 'hover:bg-slate-50 text-slate-500 border border-transparent'">
                                        
                                        <!-- Step Marker Icon -->
                                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 transition-all duration-300"
                                             :class="activeSection === {{ $index }} ? 'bg-blue-600 text-white scale-105' : 'bg-slate-100 text-slate-400'">
                                            <i class="{{ $iconClass }} text-xs"></i>
                                        </div>
                                        
                                        <div class="flex-1 min-w-0 font-sans">
                                            <span class="text-[10px] font-black tracking-widest block uppercase" :class="activeSection === {{ $index }} ? 'text-blue-600' : 'text-slate-400'">ধাপ {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                            <span class="text-xs sm:text-sm font-extrabold truncate block" :class="activeSection === {{ $index }} ? 'text-blue-900' : 'text-slate-700'">
                                                {{ $guideline['title'] ?? '' }}
                                            </span>
                                        </div>
                                    </button>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Detailed Guidelines Content -->
            <div class="lg:col-span-8 space-y-6">
                
                <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight leading-none mb-4 flex items-center gap-2">
                    <i class="fas fa-clipboard-list text-blue-600 text-lg"></i> নির্দেশিকা সমূহ
                </h2>

                <div class="space-y-6 guideline-grid">
                    @if($latestVersion && !empty($latestVersion->guidelines_snapshot))
                        @foreach($latestVersion->guidelines_snapshot as $index => $guideline)
                            @php
                                $iconName = trim($guideline['icon'] ?? 'book-open');
                                $iconClass = $iconMap[$iconName] ?? 'fas fa-book-open';
                                $styles = $colorMap[$iconName] ?? ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100', 'icon-bg' => 'bg-emerald-100/50'];
                                $delay = $index * 0.05;

                                // Parse bullet list items from HTML
                                preg_match_all('/<li>(.*?)<\/li>/i', $guideline['content'], $liMatches);
                                $bulletPoints = $liMatches[1] ?? [];

                                // Strip the HTML bullet tags to extract clean paragraph text for inline info block
                                $cleanContent = preg_replace('/<ul[^>]*>.*?<\/ul>/is', '', $guideline['content']);
                                $cleanContent = trim(strip_tags($cleanContent, '<p><br><strong><b><i>'));
                            @endphp
                            
                            <!-- Guideline Card -->
                            <div id="guideline-{{ $index }}" 
                                 data-index="{{ $index }}"
                                 class="guideline-card bg-white rounded-3xl border border-slate-100 p-6 flex flex-col justify-between shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group animate-slide-up" 
                                 style="animation-delay: {{ $delay }}s;"
                                 :class="activeSection === {{ $index }} ? 'ring-2 ring-blue-500/20 border-blue-200' : ''">
                                
                                <div class="space-y-4">
                                    <!-- Card Header -->
                                    <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-2xl {{ $styles['bg'] }} {{ $styles['text'] }} flex items-center justify-center relative shadow-sm border {{ $styles['border'] }}">
                                                <i class="{{ $iconClass }} text-sm"></i>
                                            </div>
                                            <div class="text-left">
                                                <span class="text-[10px] font-black text-slate-400 block tracking-wider uppercase">ধাপ {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                                <h3 class="font-extrabold text-slate-800 text-base tracking-tight">
                                                    {{ $guideline['title'] ?? '' }}
                                                </h3>
                                            </div>
                                        </div>
                                        <span class="text-[10px] font-black text-slate-300">SECTION {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>

                                    <!-- Parsed Bullet Points List -->
                                    <ul class="space-y-2.5">
                                        @foreach($bulletPoints as $bullet)
                                            <li class="flex items-start gap-3 text-slate-700 text-[15px] font-bold leading-relaxed text-left">
                                                <span class="w-5.5 h-5.5 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm border border-emerald-100">
                                                    <i class="fas fa-check text-[10px]"></i>
                                                </span>
                                                <span>{!! $bullet !!}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <!-- Detailed Description Block (Shown Inline, No Modals!) -->
                                    @if(!empty($cleanContent))
                                        <div class="mt-4 p-4 bg-slate-50/80 rounded-2xl border border-slate-100 flex items-start gap-3 text-left">
                                            <div class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                                <i class="fas fa-info-circle text-[11px]"></i>
                                            </div>
                                            <p class="text-slate-500 text-sm leading-relaxed font-semibold">
                                                {!! $cleanContent !!}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- 4. How it Works Banner Section -->
        <div class="how-it-works bg-blue-50/50 border border-blue-100 rounded-3xl p-6 md:p-8 mb-8 flex flex-col lg:flex-row items-center justify-between gap-6 no-print shadow-sm">
            <div class="text-left space-y-1.5 lg:w-1/4 flex-shrink-0">
                <h3 class="text-lg md:text-xl font-black text-slate-800 tracking-tight">কিভাবে এটি কাজ করে</h3>
                <p class="text-xs md:text-sm text-slate-500 font-extrabold leading-relaxed">
                    সহজ ৪টি ধাপে সম্পন্ন করুন আপনার অনবোর্ডিং প্রসেস
                </p>
            </div>

            <!-- Steps Progress Row -->
            <div class="flex-1 w-full flex items-center justify-between px-2 md:px-6 overflow-x-auto pb-1 flex-nowrap gap-4">
                <!-- Step 1 -->
                <div class="flex flex-col items-center text-center flex-shrink-0">
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-blue-500/15 flex items-center justify-center">
                        <div class="w-10 h-10 md:w-11 h-11 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-md">
                            <i class="fas fa-user text-xs md:text-sm"></i>
                        </div>
                    </div>
                    <span class="text-xs font-black text-slate-800 mt-2">০১</span>
                    <span class="text-[10px] md:text-xs font-black text-slate-500 mt-1">রেজিস্ট্রেশন করুন</span>
                </div>
                
                <!-- Separator -->
                <div class="flex-1 border-t-2 border-dashed border-slate-200/80 mx-2 self-center mt-[-30px] md:mt-[-35px] min-w-[20px]"></div>
                
                <!-- Step 2 -->
                <div class="flex flex-col items-center text-center flex-shrink-0">
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-emerald-500/15 flex items-center justify-center">
                        <div class="w-10 h-10 md:w-11 h-11 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-md">
                            <i class="fas fa-file-alt text-xs md:text-sm"></i>
                        </div>
                    </div>
                    <span class="text-xs font-black text-slate-800 mt-2">০২</span>
                    <span class="text-[10px] md:text-xs font-black text-slate-500 mt-1">তথ্য জমা দিন</span>
                </div>
                
                <!-- Separator -->
                <div class="flex-1 border-t-2 border-dashed border-slate-200/80 mx-2 self-center mt-[-30px] md:mt-[-35px] min-w-[20px]"></div>
                
                <!-- Step 3 -->
                <div class="flex flex-col items-center text-center flex-shrink-0">
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-orange-500/15 flex items-center justify-center">
                        <div class="w-10 h-10 md:w-11 h-11 rounded-full bg-orange-500 text-white flex items-center justify-center shadow-md">
                            <i class="fas fa-check text-xs md:text-sm font-bold"></i>
                        </div>
                    </div>
                    <span class="text-xs font-black text-slate-800 mt-2">০৩</span>
                    <span class="text-[10px] md:text-xs font-black text-slate-500 mt-1">ভেরিফিকেশন সম্পন্ন</span>
                </div>
                
                <!-- Separator -->
                <div class="flex-1 border-t-2 border-dashed border-slate-200/80 mx-2 self-center mt-[-30px] md:mt-[-35px] min-w-[20px]"></div>
                
                <!-- Step 4 -->
                <div class="flex flex-col items-center text-center flex-shrink-0">
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-purple-500/15 flex items-center justify-center">
                        <div class="w-10 h-10 md:w-11 h-11 rounded-full bg-purple-600 text-white flex items-center justify-center shadow-md">
                            <i class="fas fa-chart-bar text-xs md:text-sm"></i>
                        </div>
                    </div>
                    <span class="text-xs font-black text-slate-800 mt-2">০৪</span>
                    <span class="text-[10px] md:text-xs font-black text-slate-500 mt-1">ব্যবসা শুরু করুন</span>
                </div>
            </div>
        </div>

        <!-- 5. Frequently Asked Questions Section -->
        <div class="faqs-section space-y-5 mb-8 no-print">
            <div class="flex items-center justify-between">
                <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                    <i class="fas fa-question-circle text-blue-600"></i> সচরাচর জিজ্ঞাসিত প্রশ্নাবলী (FAQs)
                </h2>
                <a href="{{ route('faqs') }}" class="text-xs sm:text-sm font-extrabold text-blue-600 hover:text-blue-750 flex items-center gap-1 transition">
                    সকল FAQ দেখুন <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Two-Column Accordion List -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if(!empty($faqs))
                    <!-- Left Column FAQs -->
                    <div class="space-y-3">
                        @foreach($faqs as $index => $faq)
                            @if($index % 2 === 0)
                                <div class="faq-item bg-white border border-slate-100 rounded-2xl p-4 cursor-pointer transition-all duration-300"
                                     :class="activeFaq === {{ $faq->id }} ? 'active border-blue-200 shadow-sm' : 'hover:border-slate-200'"
                                     @click="activeFaq = (activeFaq === {{ $faq->id }} ? null : {{ $faq->id }})">
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs flex-shrink-0 font-bold font-sans">?</span>
                                            <h4 class="text-sm font-extrabold text-slate-800 text-left">{{ $faq->question }}</h4>
                                        </div>
                                        <i class="fas fa-chevron-down faq-icon text-slate-400 text-xs flex-shrink-0"></i>
                                    </div>
                                    <div class="faq-answer text-xs sm:text-sm text-slate-500 font-semibold leading-relaxed pl-9">
                                        {!! $faq->answer !!}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Right Column FAQs -->
                    <div class="space-y-3">
                        @foreach($faqs as $index => $faq)
                            @if($index % 2 !== 0)
                                <div class="faq-item bg-white border border-slate-100 rounded-2xl p-4 cursor-pointer transition-all duration-300"
                                     :class="activeFaq === {{ $faq->id }} ? 'active border-blue-200 shadow-sm' : 'hover:border-slate-200'"
                                     @click="activeFaq = (activeFaq === {{ $faq->id }} ? null : {{ $faq->id }})">
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs flex-shrink-0 font-bold font-sans">?</span>
                                            <h4 class="text-sm font-extrabold text-slate-800 text-left">{{ $faq->question }}</h4>
                                        </div>
                                        <i class="fas fa-chevron-down faq-icon text-slate-400 text-xs flex-shrink-0"></i>
                                    </div>
                                    <div class="faq-answer text-xs sm:text-sm text-slate-500 font-semibold leading-relaxed pl-9">
                                        {!! $faq->answer !!}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Acceptance Form Banner -->
        <div id="agree-bottom" class="agree-bottom-banner bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl no-print border border-slate-800 transition-all duration-300">
            <!-- Left Side Title & Icon -->
            <div class="flex items-center gap-5 text-left w-full md:w-auto">
                <svg class="w-16 h-16 md:w-20 md:h-20 flex-shrink-0 drop-shadow-lg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="50,6 90,26 90,74 50,94 10,74 10,26" fill="white"/>
                    <path d="M50,22 C55,22 70,20 70,20 C70,20 73,45 70,60 C66,73 50,78 50,78 C50,78 34,73 30,60 C27,45 30,20 30,20 C30,20 45,22 50,22 Z" fill="#2563eb"/>
                    <path d="M42,50 L48,56 L60,42" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                
                <div class="space-y-1">
                    <h4 class="text-lg md:text-xl font-black text-white leading-tight">নির্দেশিকা মেনে চলুন, নিরাপদে ব্যবসা করুন</h4>
                    <p class="text-xs md:text-sm text-slate-300 font-bold leading-relaxed max-w-md">
                        আমাদের নীতিমালা মেনে চললে আপনার ব্যবসা হবে নিরাপদ, গ্রাহক হবে সন্তুষ্ট এবং আপনি পাবেন আমাদের পূর্ণ সহযোগিতা।
                    </p>
                </div>
            </div>

            <!-- Vertical Separator Line -->
            <div class="hidden md:block w-[1px] h-16 bg-white/10 mx-4 self-center flex-shrink-0"></div>

            <!-- Form -->
            <form action="{{ route('merchant.guidelines.accept') }}" method="POST" class="w-full md:flex-1 flex flex-col gap-4 text-left justify-center">
                @csrf
                
                <!-- Checkbox container -->
                <label for="agree" class="flex items-center gap-3.5 cursor-pointer select-none">
                    <div class="relative flex-shrink-0">
                        <input type="checkbox" name="agree" id="agree" value="1" class="agree-checkbox sr-only" x-model="agreed">
                        <div class="custom-checkbox w-6.5 h-6.5 rounded-lg flex items-center justify-center border-2 border-white/60 bg-white/10 shadow-sm transition-all duration-300">
                            <svg class="w-4 h-4 opacity-0 transform scale-50 transition-all duration-300 ease-out" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                    <span class="text-sm font-extrabold text-white leading-tight">
                        আমি উপরের সকল নির্দেশিকা পড়েছি এবং মেনে চলতে সম্মত
                    </span>
                </label>

                <!-- Proceed Button -->
                <button type="submit" 
                        :disabled="!agreed"
                        :class="agreed ? 'bg-white text-blue-900 hover:bg-slate-50 hover:shadow-xl hover:scale-[1.01] shadow-white/10' : 'bg-white/15 text-white/30 cursor-not-allowed border border-white/5'"
                        class="w-full py-3.5 font-black text-sm sm:text-base rounded-2xl transition duration-300 text-center flex items-center justify-center gap-2">
                    সামনে অগ্রসর হোন <i class="fas fa-arrow-right text-xs"></i>
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
