@extends('layouts.app')

@section('title', $page->title . ' | ' . \App\Models\Setting::get('site_name', 'Zila Seba'))

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .about-page {
        font-family: 'Hind Siliguri', 'Outfit', sans-serif;
        background-color: #ffffff;
    }

    /* ===== BANNER ===== */
    .about-banner {
        background: linear-gradient(135deg, #059669 0%, #0f766e 60%, #0369a1 100%);
        position: relative;
        overflow: hidden;
    }
    .about-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='40' cy='40' r='30' fill='none' stroke='%23ffffff' stroke-width='1' stroke-opacity='0.06'/%3E%3C/svg%3E") repeat;
        pointer-events: none;
    }
    .about-banner::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 36px;
        background: #ffffff;
        clip-path: ellipse(60% 100% at 50% 100%);
    }
    @media (min-width: 768px) {
        .about-banner::after {
            height: 60px;
            clip-path: ellipse(55% 100% at 50% 100%);
        }
    }
    .banner-icon-circle {
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.12);
        border: 3px solid rgba(255,255,255,0.25);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(8px);
        animation: floatBubble 4s ease-in-out infinite;
    }
    @keyframes floatBubble {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    /* ===== SECTION TITLE ===== */
    .section-title-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }
    .section-title-wrapper .line {
        display: none !important;
    }
    @media (min-width: 768px) {
        .section-title-wrapper {
            gap: 16px;
            margin-bottom: 20px;
        }
        .section-title-wrapper .line {
            display: block !important;
            flex: 1;
            height: 1.5px;
            background: linear-gradient(to right, transparent, #cbd5e1, transparent);
        }
    }
    .section-title-wrapper h2 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1e293b;
        white-space: normal;
        text-align: center;
        width: 100%;
        letter-spacing: -0.3px;
        margin: 0;
    }
    @media (min-width: 768px) {
        .section-title-wrapper h2 {
            font-size: 1.5rem;
            white-space: nowrap;
            width: auto;
            text-align: left;
        }
    }

    /* ===== STORY SECTION ===== */
    .story-card {
        background: transparent;
        padding: 4px 0 8px;
    }
    .story-content p {
        font-size: 0.95rem;
        color: #475569;
        line-height: 1.75;
        margin-bottom: 0.65rem;
    }
    @media (min-width: 768px) {
        .story-content p {
            font-size: 1.0rem;
            line-height: 1.85;
            margin-bottom: 1.0rem;
        }
    }
    .story-content h1, .story-content h2, .story-content h3 {
        font-weight: 800;
        color: #1e293b;
        margin-top: 0.85rem;
        margin-bottom: 0.35rem;
    }

    /* ===== PARTNER SECTION ===== */
    .partners-section {
        padding: 8px 0 12px;
    }
    .partners-section .section-title-wrapper h2 {
        font-size: 1.35rem;
        font-weight: 900;
        color: #0f172a;
    }
    @media (min-width: 768px) {
        .partners-section .section-title-wrapper h2 {
            font-size: 1.7rem;
        }
    }

    .partner-logo-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }
    .partner-logo-item img {
        height: 40px;
        width: auto;
        max-width: 110px;
        object-fit: contain;
        filter: grayscale(40%) opacity(0.85);
        transition: filter 0.3s, transform 0.3s;
    }
    @media (min-width: 768px) {
        .partner-logo-item img {
            height: 48px;
            max-width: 140px;
        }
    }
    .partner-logo-item:hover img {
        filter: grayscale(0%) opacity(1);
        transform: scale(1.08);
    }
    .partner-logo-name {
        font-size: 0.72rem;
        color: #64748b;
        font-weight: 600;
        white-space: nowrap;
    }

    /* ===== DIRECTORS SECTION ===== */
    .directors-section {
        padding: 8px 0 16px;
    }
    .director-card {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 10px;
        text-align: center;
        transition: transform 0.3s, border-color 0.3s, background 0.3s;
    }
    .director-card:hover {
        transform: translateY(-4px);
        border-color: #6ee7b7;
        background: #ffffff;
    }
    .director-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 8px;
        border: 3px solid #d1fae5;
        background: #f1f5f9;
        transition: border-color 0.3s, transform 0.3s;
    }
    @media (min-width: 768px) {
        .director-avatar {
            width: 88px;
            height: 88px;
            margin-bottom: 10px;
        }
    }
    .director-card:hover .director-avatar {
        border-color: #059669;
        transform: scale(1.06);
    }
    .director-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .director-name {
        font-size: 0.85rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }
    .director-role {
        font-size: 0.7rem;
        color: #059669;
        font-weight: 600;
        background: #d1fae5;
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
    }
</style>
@endsection

@section('content')
<div class="about-page min-h-screen">

    {{-- ===== BANNER ===== --}}
    <div class="about-banner flex items-center justify-between px-5 sm:px-12 md:px-20 pt-8 pb-12 sm:pt-12 sm:pb-20 relative">
        <div class="relative z-10">
            <p class="text-emerald-200 text-xs sm:text-sm font-semibold uppercase tracking-widest mb-1 sm:mb-2">আমাদের সম্পর্কে</p>
            <h1 class="text-2xl sm:text-5xl font-black text-white drop-shadow-lg leading-tight">
                {{ $page->title }}
            </h1>
            <p class="text-emerald-100 mt-1.5 text-xs sm:text-base max-w-md opacity-90">
                জেলা পর্যায়ে ডিজিটাল সেবা নিশ্চিত করতে আমরা প্রতিশ্রুতিবদ্ধ।
            </p>
        </div>
        <div class="hidden md:block relative z-10">
            <div class="banner-icon-circle">
                <i class="fa-solid fa-users text-white text-4xl sm:text-5xl drop-shadow-lg"></i>
            </div>
        </div>
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl pb-8 space-y-3 sm:space-y-6" style="margin-top: -15px; position: relative; z-index: 10;">

        {{-- STORY SECTION --}}
        <div class="story-card">
            <div class="section-title-wrapper">
                <div class="line"></div>
                <h2><i class="fa-solid fa-book-open text-emerald-500 mr-2 text-lg sm:text-xl"></i>{{ $page->title }} এর গল্প</h2>
                <div class="line"></div>
            </div>
            <div class="story-content">
                {!! $page->content !!}
            </div>
        </div>

        {{-- PARTNERS SECTION --}}
        @if(count($partners) > 0)
        <div class="partners-section">
            <div class="section-title-wrapper justify-center">
                <div class="line"></div>
                <h2>পার্টনার সমূহ</h2>
                <div class="line"></div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-4 sm:gap-x-12 sm:gap-y-6 pt-2 sm:pt-4">
                @foreach($partners as $partner)
                    @if(!empty($partner['logo']))
                        <div class="partner-logo-item">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($partner['logo']) }}"
                                 alt="{{ $partner['name'] ?? 'Partner' }}"
                                 title="{{ $partner['name'] ?? '' }}"
                            />
                            @if(!empty($partner['name']))
                                <span class="partner-logo-name">{{ $partner['name'] }}</span>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        {{-- DIRECTORS SECTION --}}
        @if(count($directors) > 0)
        <div class="directors-section">
            <div class="section-title-wrapper">
                <div class="line"></div>
                <h2><i class="fa-solid fa-award text-amber-500 mr-2 text-lg sm:text-xl"></i>পরিচালনা পর্ষদ</h2>
                <div class="line"></div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-5">
                @foreach($directors as $director)
                <div class="director-card">
                    <div class="director-avatar">
                        @if(!empty($director['avatar']))
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($director['avatar']) }}"
                                 alt="{{ $director['name'] }}" />
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <i class="fa-solid fa-user text-2xl sm:text-3xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="director-name">{{ $director['name'] }}</div>
                    @if(!empty($director['designation']))
                        <span class="director-role">{{ $director['designation'] }}</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endsection


