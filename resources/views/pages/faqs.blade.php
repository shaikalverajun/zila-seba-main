@extends('layouts.app')

@section('title', 'Frequently Asked Questions — ' . $siteName)
@section('meta_description', 'Browse frequently asked questions and get answers about district services, payments, orders, and merchant guidelines.')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;900&display=swap" rel="stylesheet">
<style>
    #faq-page {
        font-family: 'Noto Sans Bengali', 'Outfit', sans-serif;
    }
    
    .banner-bg-pattern {
        background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
        position: relative;
    }
    
    .banner-bg-pattern::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Ctext x='50%25' y='50%25' font-size='24' font-weight='900' fill='%23ffffff' fill-opacity='0.05' text-anchor='middle' alignment-baseline='middle'%3E?%3C/text%3E%3C/svg%3E");
        opacity: 0.8;
        pointer-events: none;
    }

    .bubble-3d {
        background: linear-gradient(135deg, #34d399, #059669);
        border: 8px solid #ffffff;
        border-radius: 50% 50% 50% 12%;
        box-shadow: 
            0 15px 30px rgba(5, 150, 105, 0.25),
            inset 0 -10px 0 rgba(0, 0, 0, 0.12),
            inset 0 10px 0 rgba(255, 255, 255, 0.2);
    }

    @keyframes floatBubble {
        0%, 100% { transform: translateY(0) rotate(-8deg); }
        50% { transform: translateY(-6px) rotate(-6deg); }
    }
    
    .animate-float {
        animation: floatBubble 4s ease-in-out infinite;
    }
</style>
@endsection

@section('content')@php
$catMeta = [
    'getting-started' => 'সাধারণ জিজ্ঞাসা',
    'general'         => 'সাধারণ জিজ্ঞাসা',
    'orders'          => 'অর্ডার ও ডেলিভারি',
    'payments'        => 'পেমেন্ট ও রিফান্ড',
    'merchant'        => 'মার্চেন্ট সেকশন',
    'safety'          => 'নিরাপত্তা ও ট্রাস্ট',
    'account'         => 'অ্যাকাউন্ট ও সেটিংস',
    'blood'           => 'রক্তদান সেবা',
    'helicopter'      => 'হেলিকপ্টার সেবা',
    'services'        => 'এক্সপার্ট সেবা',
    'marketplace'     => 'মার্কেটপ্লেস ও কেনাকাটা',
];

$sections = [];

if (isset($groupedFaqs) && count($groupedFaqs) > 0) {
    foreach ($groupedFaqs as $catKey => $items) {
        $metaLabel = $catMeta[strtolower($catKey)] ?? ucwords(str_replace(['-', '_'], ' ', $catKey));

        $sections[$catKey] = [
            'label' => $metaLabel,
            'items' => []
        ];

        foreach ($items as $f) {
            $sections[$catKey]['items'][] = [
                'q' => $f->question,
                'a' => nl2br($f->answer)
            ];
        }
    }
} else {
    $sections = [
        'getting-started' => [
            'label' => 'সাধারণ জিজ্ঞাসা',
            'items' => [
                ['q'=>'What is '.$siteName.'?',
                 'a'=>$siteName.' is a district-level digital community platform connecting local buyers and sellers, job seekers, blood donors, expert service providers, and official notices — all tailored for your Zila (district). <a href="/" class="text-primary hover:underline font-bold">Explore the home page →</a>'],
                ['q'=>'How do I create an account?',
                 'a'=>'Click <a href="/register" class="text-primary hover:underline font-bold">Register</a> in the top navigation. Fill in your name, phone number, email and password.'],
                ['q'=>'Is '.$siteName.' free to use?',
                 'a'=>'Yes! Browsing, buying, blood requests, job listings and most features are completely free for users.'],
            ],
        ],
    ];
}

// Flatten with category tag
$allFaqs = [];
foreach($sections as $catKey => $sec) {
    foreach($sec['items'] as $item) {
        $allFaqs[] = array_merge($item, ['cat' => $catKey]);
    }
}
$totalCount = count($allFaqs);
@endphp

<div id="faq-page" class="bg-white min-h-screen pb-16"
     x-data="{
         searchQuery: '',
         activeCategory: 'all',
         faqs: [
             @foreach($allFaqs as $idx => $faq)
             {
                 id: {{ $idx }},
                 q: @js($faq['q']),
                 a: @js(strip_tags($faq['a'])),
                 cat: '{{ $faq['cat'] }}'
             },
             @endforeach
         ],
         get visibleCount() {
             let q = this.searchQuery.toLowerCase().trim();
             return this.faqs.filter(f => {
                 let matchCat = this.activeCategory === 'all' || f.cat === this.activeCategory;
                 let matchQuery = !q || f.q.toLowerCase().includes(q) || f.a.toLowerCase().includes(q);
                 return matchCat && matchQuery;
             }).length;
         }
     }">

    <!-- Green Brand Banner with Overlapping 3D Speech Bubble -->
    <div class="banner-bg-pattern relative h-36 md:h-44 flex items-center shadow-md mb-10 overflow-visible">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl flex items-center justify-between relative h-full">
            <!-- Banner Title -->
            <h2 class="text-3xl sm:text-5xl md:text-6xl font-black text-yellow-300 drop-shadow-[0_4px_8px_rgba(0,0,0,0.35)] select-none">
                সাধারণ জিজ্ঞাসা
            </h2>
            
            <!-- Overlapping Speech Bubble -->
            <div class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-20">
                <div class="bubble-3d w-28 h-28 md:w-36 md:h-36 flex items-center justify-center drop-shadow-[0_12px_24px_rgba(0,0,0,0.3)] select-none animate-float">
                    <span class="text-white text-5xl md:text-7xl font-black font-sans leading-none drop-shadow-[0_3px_5px_rgba(0,0,0,0.2)]">?</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content Container -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl relative z-10">
        <!-- Breadcrumb -->
        <div class="text-xs text-slate-500 flex items-center gap-1.5 mb-6 font-medium">
            <span>হেল্প</span>
            <i class="fa-solid fa-chevron-right text-[8px] text-slate-400"></i>
            <span class="text-slate-800 font-bold">সাধারণ জিজ্ঞাসা</span>
        </div>

        <!-- Search & Category Filters -->
        <div class="flex flex-col sm:flex-row gap-4 mb-8">
            <!-- Search field -->
            <div class="flex-1 flex border border-slate-200 rounded-lg overflow-hidden bg-white shadow-sm hover:border-slate-300 focus-within:border-primary transition-all duration-200">
                <input 
                    type="text" 
                    x-model="searchQuery" 
                    placeholder="কীওয়ার্ড দিয়ে খুঁজুন" 
                    class="flex-1 px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none"
                />
                <button class="px-5 border-l border-slate-200 text-primary hover:bg-slate-50 transition">
                    <i class="fa-solid fa-magnifying-glass text-base"></i>
                </button>
            </div>
            
            <!-- Category Dropdown -->
            <div class="relative w-full sm:w-64">
                <select 
                    x-model="activeCategory" 
                    class="w-full px-4 py-3 bg-white border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary appearance-none cursor-pointer shadow-sm pr-10 hover:border-slate-300 transition-all duration-200"
                >
                    <option value="all">ক্যাটাগরি: সব</option>
                    @foreach($sections as $catKey => $sec)
                        <option value="{{ $catKey }}">{{ $sec['label'] }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <i class="fa-solid fa-chevron-down text-xs"></i>
                </div>
            </div>
        </div>

        <!-- FAQs Accordion List -->
        <div class="divide-y divide-slate-100 border-t border-slate-100">
            @foreach($allFaqs as $idx => $faq)
                <div 
                    x-data="{ isOpen: false }" 
                    x-show="(activeCategory === 'all' || activeCategory === '{{ $faq['cat'] }}') && 
                            (searchQuery === '' || $el.textContent.toLowerCase().includes(searchQuery.toLowerCase()))"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="py-4 border-b border-slate-100"
                >
                    <button 
                        @click="isOpen = !isOpen"
                        class="w-full flex items-start gap-3.5 text-left focus:outline-none py-1 group"
                    >
                        <!-- Primary color Diamond bullet icon -->
                        <span class="text-primary text-sm mt-1 flex-shrink-0 select-none">◆</span>
                        
                        <!-- Question Text -->
                        <span 
                            class="flex-1 font-bold text-slate-800 text-sm sm:text-base leading-snug group-hover:text-primary transition-colors duration-200"
                            :class="isOpen ? 'text-primary' : ''"
                        >
                            {{ $faq['q'] }}
                        </span>

                        <!-- Chevron Down icon -->
                        <div 
                            class="text-slate-400 transition-transform duration-300 ml-4 mt-1.5 flex-shrink-0"
                            :class="isOpen ? 'rotate-180 text-primary' : ''"
                        >
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </button>

                    <!-- Answer Block -->
                    <div 
                        x-show="isOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        class="pl-7 pr-4 mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed font-medium"
                        x-cloak
                    >
                        {!! $faq['a'] !!}
                    </div>
                </div>
            @endforeach

            <!-- Empty State -->
            <div 
                x-show="visibleCount === 0" 
                class="py-12 text-center"
                x-cloak
            >
                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-400 border border-slate-100">
                    <i class="fa-regular fa-face-frown-open text-2xl"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800 mb-1">কোনো জিজ্ঞাসা খুঁজে পাওয়া যায়নি</h3>
                <p class="text-xs text-slate-400 font-medium">অনুগ্রহ করে ভিন্ন কোনো কীওয়ার্ড অথবা ক্যাটাগরি দিয়ে চেষ্টা করুন।</p>
            </div>
        </div>

        <!-- Footer Call To Action (CTA) -->
        <div class="mt-16 bg-gradient-to-br from-emerald-50/60 via-teal-50/40 to-slate-50 border border-emerald-500/20 rounded-[2rem] p-6 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-6 relative overflow-hidden shadow-lg shadow-emerald-500/5">
            <!-- Glowing accent blob in background -->
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="relative z-10 text-center sm:text-left">
                <h4 class="text-lg sm:text-xl font-black text-slate-800 leading-tight">এখনো উত্তর খুঁজছেন?</h4>
                <p class="text-slate-600 text-xs sm:text-sm font-medium mt-1.5 max-w-md">আমাদের ডেডিকেটেড সাপোর্ট টিম আপনাকে যেকোনো মুহূর্তে সাহায্য করতে সর্বদা প্রস্তুত।</p>
            </div>
            
            <a href="{{ route('help-center') }}" class="flex-shrink-0 inline-flex items-center gap-2 px-8 py-4 bg-primary hover:bg-emerald-600 text-white rounded-2xl text-xs sm:text-sm font-bold shadow-lg shadow-primary/20 hover:shadow-primary/30 transition-all duration-300 hover:-translate-y-0.5 relative z-10">
                <i class="fa-solid fa-headset text-sm"></i>
                যোগাযোগ করুন
            </a>
        </div>

    </div>
</div>
@endsection
