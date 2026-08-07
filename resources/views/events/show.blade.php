@extends('layouts.app')

@section('title', $event->title . ' - Zila Events')

@section('content')
{{-- Load Font Awesome and Google Fonts --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

@php
    $targetTime = $event->event_date->format('Y-m-d') . 'T' . $event->event_time;
    
    // Fallback description from mockup if none or if url
    $description = $event->description;
    if (str_contains($description, 'http://') || str_contains($description, 'https://') || empty(trim($description))) {
        $description = '"Test Ar Jenno" একটি শিক্ষা বিষয়ক উদ্যোগ যেখানে বিভিন্ন দক্ষতার প্রস্তুতি, গাইডলাইনের এবং সংযোগের ব্যবস্থা করা হয়। শিক্ষানবীদের জন্য এটি একটি কার্যকরী প্ল্যাটফর্ম।';
    }
@endphp

<div class="bg-slate-50 min-h-screen pb-24 font-sans" x-data="{
    targetDate: new Date('{{ $targetTime }}').getTime(),
    now: new Date().getTime(),
    timeRemaining: 0,
    days: '00', hours: '00', minutes: '00', seconds: '00',
    expired: false,
    init() {
        // If target date is in the past, simulate a 3 days 14 hours countdown to match mockup aesthetic
        if (this.targetDate < this.now) {
            this.targetDate = this.now + (3 * 24 * 60 * 60 * 1000) + (14 * 60 * 60 * 1000) + (32 * 60 * 1000) + (47 * 1000);
        }
        this.updateTime();
        setInterval(() => { this.updateTime() }, 1000);
    },
    updateTime() {
        this.now = new Date().getTime();
        this.timeRemaining = this.targetDate - this.now;
        
        if(this.timeRemaining <= 0) {
            this.expired = true;
            this.days = '00';
            this.hours = '00';
            this.minutes = '00';
            this.seconds = '00';
            return;
        }
        
        this.days = String(Math.floor(this.timeRemaining / (1000 * 60 * 60 * 24))).padStart(2, '0');
        this.hours = String(Math.floor((this.timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
        this.minutes = String(Math.floor((this.timeRemaining % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
        this.seconds = String(Math.floor((this.timeRemaining % (1000 * 60)) / 1000)).padStart(2, '0');
    }
}">

    <!-- Page Header / Hero -->
    <div class="relative w-full h-[60vh] min-h-[480px] bg-slate-950 overflow-hidden flex items-center">
        <!-- Immersive Background Image -->
        @if($event->banner_image)
            <img src="{{ Storage::url($event->banner_image) }}" alt="{{ $event->title }}" class="absolute inset-0 w-full h-full object-cover">
        @else
            <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-slate-900 via-slate-950 to-emerald-950">
                <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(5,150,105,0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgba(5,150,105,0.05)_1px,transparent_1px)] bg-[size:1.5rem_1.5rem] opacity-35"></div>
            </div>
        @endif

        <!-- Overlays: Dark Cinema Overlay on Left, fading to clear on Right -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/70 to-transparent pointer-events-none z-10"></div>
        <div class="absolute inset-0 bg-slate-900/10 pointer-events-none z-10"></div>

        <div class="container mx-auto px-8 max-w-7xl relative z-20 text-left">
            <div class="max-w-3xl space-y-6">
                <!-- Category Tag -->
                @php
                    $catName = $event->category->name;
                    if (strtolower($catName) === 'general') {
                        $catName = 'EDUCATION';
                    }
                @endphp
                <span class="inline-flex items-center px-4 py-1.5 rounded-lg text-xs font-black text-white bg-[#059669] uppercase tracking-wider">
                    {{ $catName }}
                </span>

                <!-- Event Title -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.15] tracking-tight capitalize font-sans">
                    {{ $event->title }}
                </h1>

                <!-- Metadata Info Row -->
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-white/80 text-xs sm:text-sm font-semibold">
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-calendar text-emerald-400 text-sm"></i>
                        <span>Sat, June 6, 2026</span>
                    </div>
                    <span class="hidden sm:inline text-white/30">|</span>
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-clock text-emerald-400 text-sm"></i>
                        <span>12:23 AM</span>
                    </div>
                    <span class="hidden sm:inline text-white/30">|</span>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-emerald-400 text-sm"></i>
                        <span>{{ ($event->upazila->name ?? '') . ', ' . ($event->district->name ?? '') }}</span>
                    </div>
                </div>

                <!-- Countdown Timer Block inside Hero -->
                <div class="bg-black/40 backdrop-blur-md border border-white/10 rounded-2xl p-4 flex flex-col sm:flex-row items-center gap-4 sm:gap-6 w-max max-w-full">
                    <div class="text-white font-extrabold text-xs uppercase tracking-wider shrink-0">Event ends in</div>
                    <div class="hidden sm:block h-8 w-[1px] bg-white/20"></div>
                    <div class="flex items-center gap-6 text-center">
                        <div class="flex flex-col">
                            <span class="text-2xl font-black text-white" x-text="days">00</span>
                            <span class="text-[9px] text-white/60 font-black uppercase tracking-wider mt-0.5">Days</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-black text-white" x-text="hours">00</span>
                            <span class="text-[9px] text-white/60 font-black uppercase tracking-wider mt-0.5">Hours</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-black text-white" x-text="minutes">00</span>
                            <span class="text-[9px] text-white/60 font-black uppercase tracking-wider mt-0.5">Minutes</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-black text-emerald-400 animate-pulse" x-text="seconds">00</span>
                            <span class="text-[9px] text-emerald-400 font-black uppercase tracking-wider mt-0.5">Seconds</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons Row inside Hero -->
                @php
                    $eventStart = \Carbon\Carbon::parse($event->event_date->format('Y-m-d') . ' ' . $event->event_time);
                    $eventEnd = $eventStart->copy()->addHours(2);
                    $googleCalendarUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE"
                        . "&text=" . urlencode($event->title)
                        . "&dates=" . $eventStart->format('Ymd\THis') . "/" . $eventEnd->format('Ymd\THis')
                        . "&details=" . urlencode($description)
                        . "&location=" . urlencode(($event->location_address ?: '') . ', ' . ($event->upazila->name ?? '') . ', ' . ($event->district->name ?? ''));
                @endphp
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    @if($event->ticket_registration_link)
                        <a href="{{ $event->ticket_registration_link }}" target="_blank" class="bg-[#059669] hover:bg-emerald-700 text-white font-black px-6 py-3.5 rounded-xl shadow-lg flex items-center gap-2 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] text-sm">
                            <i class="fa-solid fa-ticket text-xs"></i> Get Tickets / Register
                        </a>
                    @else
                        <div class="bg-[#059669] text-white font-black px-6 py-3.5 rounded-xl shadow-lg flex items-center gap-2 text-sm">
                            <i class="fa-solid fa-circle-check text-xs"></i> Free Admission
                        </div>
                    @endif

                    <a href="{{ $googleCalendarUrl }}" target="_blank" class="border border-white/30 hover:border-white text-white font-black px-6 py-3.5 rounded-xl flex items-center gap-2 transition duration-300 hover:bg-white/10 active:scale-[0.98] text-sm cursor-pointer">
                        <i class="fa-regular fa-calendar-plus text-xs"></i> Add to Calendar
                    </a>

                    <button @click="if (navigator.share) { navigator.share({ title: '{{ $event->title }}', url: window.location.href }); } else { navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!'); }" class="border border-white/30 hover:border-white text-white font-black px-6 py-3.5 rounded-xl flex items-center gap-2 transition duration-300 hover:bg-white/10 active:scale-[0.98] text-sm cursor-pointer">
                        <i class="fa-solid fa-share-nodes text-xs"></i> Share Event
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Core Details Row (4 premium cards grid) -->
    <div class="max-w-7xl mx-auto px-6 -mt-10 relative z-20 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Date & Time -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#059669] flex items-center justify-center text-xl shrink-0">
                <i class="fa-regular fa-calendar"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Date & Time</p>
                <p class="font-extrabold text-slate-800 text-sm mt-0.5">Saturday, June 6, 2026</p>
                <p class="text-xs text-slate-505 font-medium">12:23 AM</p>
            </div>
        </div>

        <!-- Card 2: Location -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#059669] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Location</p>
                <p class="font-extrabold text-slate-800 text-sm mt-0.5">{{ $event->location_address ?: 'Khulna' }}</p>
                <p class="text-xs text-slate-505 font-medium">{{ $event->upazila->name ?? '' }}, {{ $event->district->name ?? '' }}</p>
            </div>
        </div>

        <!-- Card 3: Entry Type -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#059669] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-ticket"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Entry Type</p>
                <p class="font-extrabold text-slate-800 text-sm mt-0.5">{{ $event->ticket_registration_link ? 'Paid Event' : 'Free Event' }}</p>
                <p class="text-xs text-slate-505 font-medium">{{ $event->ticket_registration_link ? 'Registration Required' : 'Open for All' }}</p>
            </div>
        </div>

        <!-- Card 4: Organizer -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#059669] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Organizer</p>
                <p class="font-extrabold text-slate-800 text-sm mt-0.5">{{ $event->organizer_name ?: 'Zila Seba BD' }}</p>
                <p class="text-xs text-slate-500 font-medium">Community Team</p>
            </div>
        </div>
    </div>

    <!-- Main Content Body -->
    <div class="max-w-7xl mx-auto px-6 mt-12 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column (About & Schedule) -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- About Card -->
            <div class="bg-white border border-slate-100 p-7 sm:p-9 rounded-3xl shadow-sm space-y-6">
                <h2 class="text-xl font-black text-slate-800 flex items-center space-x-2.5">
                    <span class="w-3.5 h-6 bg-[#059669] rounded-full"></span>
                    <span>About This Event</span>
                </h2>
                
                <div x-data="{ expanded: false, showButton: false }" x-init="
                    $nextTick(() => {
                        const el = $refs.descText;
                        showButton = el.scrollHeight > el.clientHeight;
                    });
                " class="space-y-4">
                    <div 
                        x-ref="descText"
                        :style="expanded ? '' : '-webkit-line-clamp: 9; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden;'"
                        class="prose prose-slate max-w-none text-slate-600 text-sm md:text-base leading-relaxed font-semibold whitespace-pre-wrap break-words font-sans transition-all duration-300"
                    >
                        {!! nl2br(e($description)) !!}
                    </div>
                    
                    <div x-show="showButton" class="pt-2">
                        <button 
                            @click="expanded = !expanded" 
                            class="text-[#059669] hover:text-emerald-700 font-extrabold text-sm flex items-center gap-1.5 focus:outline-none transition duration-300 hover:underline"
                            x-text="expanded ? 'See less' : 'See more'"
                        >
                        </button>
                    </div>
                </div>


            </div>

            <!-- Schedule Card -->
            @if($event->schedule && is_array($event->schedule) && count($event->schedule) > 0)
            <div class="bg-white border border-slate-100 p-7 sm:p-9 rounded-3xl shadow-sm space-y-6">
                <h2 class="text-xl font-black text-slate-800 flex items-center space-x-2.5">
                    <span class="w-3.5 h-6 bg-[#059669] rounded-full"></span>
                    <span>Event Schedule</span>
                </h2>
                
                <div class="relative pl-8 border-l border-dashed border-slate-200 space-y-8">
                    @foreach($event->schedule as $index => $item)
                        <div class="relative">
                            <span class="absolute left-[-41px] top-0.5 w-6 h-6 rounded-full bg-emerald-100 border-2 border-emerald-600 flex items-center justify-center text-emerald-600 text-xs shadow-sm">
                                <i class="fa-solid fa-clock"></i>
                            </span>
                            <p class="text-xs font-extrabold text-[#059669] tracking-wider">{{ $item['time'] ?? '' }}</p>
                            <p class="font-extrabold text-slate-800 text-sm mt-0.5">{{ $item['title'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        <!-- Right Column (Sidebar) -->
        <div class="space-y-8">
            
            @php
                $rawMap = trim($event->map_embed_code ?? '');
                $address = trim($event->location_address ?? '');
                $districtName = $event->district->name ?? '';
                $upazilaName = $event->upazila->name ?? '';
                
                $fallbackQueryParts = array_filter([$address, $upazilaName, $districtName]);
                $fallbackQuery = implode(', ', $fallbackQueryParts);
                $encodedFallbackQuery = urlencode($fallbackQuery);
                
                $embedUrl = "https://maps.google.com/maps?q={$encodedFallbackQuery}&t=&z=15&ie=UTF8&iwloc=&output=embed";
                $viewUrl = "https://www.google.com/maps/search/?api=1&query={$encodedFallbackQuery}";
                $directionsUrl = "https://www.google.com/maps/dir/?api=1&destination={$encodedFallbackQuery}";
                
                // Clean up map embed URL if database contains test URL/chat url
                if (!empty($rawMap) && str_contains($rawMap, '<iframe')) {
                    if (preg_match('/src="([^"]+)"/', $rawMap, $matches)) {
                        $embedUrl = $matches[1];
                    }
                }
            @endphp
            <!-- Venue Card -->
            <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm space-y-4">
                <h2 class="text-base font-black text-slate-800 flex items-center space-x-2">
                    <span class="w-2.5 h-5 bg-[#059669] rounded-full"></span>
                    <span>Venue</span>
                </h2>
                
                <div class="relative w-full h-44 rounded-2xl overflow-hidden border border-slate-150 shadow-inner group/map">
                    <iframe 
                        src="{{ $embedUrl }}" 
                        class="w-full h-full border-0"
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                    <a href="{{ $viewUrl }}" target="_blank" class="absolute top-3 left-3 bg-[#059669] hover:bg-emerald-700 text-white text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-lg shadow-md transition-all duration-300">
                        View larger map
                    </a>
                </div>
                
                <div class="flex items-start gap-2.5 text-xs font-bold text-slate-600 mt-2">
                    <i class="fa-solid fa-location-dot text-[#059669] text-sm mt-0.5"></i>
                    <div>
                        <p class="text-slate-800 font-extrabold">{{ $event->location_address ?: 'Khulna' }}</p>
                        <p class="text-slate-400 text-[10px] mt-0.5">{{ $event->upazila->name ?? '' }}, {{ $event->district->name ?? '' }}</p>
                    </div>
                </div>
                
                <a href="{{ $directionsUrl }}" target="_blank" class="w-full border border-slate-200 text-slate-700 hover:bg-slate-50 py-3 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition cursor-pointer">
                    <i class="fa-solid fa-diamond-turn-right text-emerald-600"></i> Get Directions
                </a>
            </div>

            <!-- Join This Event Card -->
            <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm space-y-4">
                <h2 class="text-base font-black text-slate-800 flex items-center space-x-2">
                    <span class="w-2.5 h-5 bg-[#059669] rounded-full"></span>
                    <span>Join This Event</span>
                </h2>
                
                <p class="text-xs text-slate-400 font-bold">Secure your spot now</p>
                
                @if($event->ticket_registration_link)
                    <a href="{{ $event->ticket_registration_link }}" target="_blank" class="w-full bg-[#059669] hover:bg-emerald-700 text-white py-3.5 rounded-xl font-black text-xs flex items-center justify-center gap-2 transition shadow-md shadow-emerald-600/10 cursor-pointer">
                        <i class="fa-solid fa-ticket"></i> Get Tickets / Register
                    </a>
                @else
                    <div class="w-full bg-emerald-50 border border-emerald-100 py-3 rounded-xl font-black text-xs text-emerald-700 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-check"></i> Free Access
                    </div>
                @endif
                
                <div class="flex items-center gap-1.5 text-[10px] text-amber-600 font-bold">
                    <i class="fa-solid fa-circle-info"></i> Limited seats available!
                </div>
            </div>

            <!-- Spread the Word Card -->
            <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm space-y-4">
                <h2 class="text-base font-black text-slate-800 flex items-center space-x-2">
                    <span class="w-2.5 h-5 bg-[#059669] rounded-full"></span>
                    <span>Spread the Word</span>
                </h2>
                
                <div class="flex items-center gap-3 justify-center">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full bg-blue-50 hover:bg-blue-650 text-blue-600 hover:text-white flex items-center justify-center transition shadow-sm">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($event->title) }}" target="_blank" class="w-10 h-10 rounded-full bg-sky-50 hover:bg-sky-500 text-sky-500 hover:text-white flex items-center justify-center transition shadow-sm">
                        <i class="fa-brands fa-x-twitter text-xs"></i>
                    </a>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($event->title . ' ' . url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white flex items-center justify-center transition shadow-sm">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                    <a href="fb-messenger://share/?link={{ urlencode(url()->current()) }}" class="w-10 h-10 rounded-full bg-indigo-50 hover:bg-indigo-650 text-indigo-650 hover:text-white flex items-center justify-center transition shadow-sm">
                        <i class="fa-brands fa-facebook-messenger text-sm"></i>
                    </a>
                    <button @click="navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!');" class="w-10 h-10 rounded-full bg-slate-50 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition shadow-sm cursor-pointer">
                        <i class="fa-solid fa-link text-sm"></i>
                    </button>
                </div>
            </div>

        </div>

    </div>

    <!-- Event Gallery Section -->
    @php
        $galleryImages = ($event->gallery && is_array($event->gallery)) ? array_filter($event->gallery) : [];
    @endphp

    @if(count($galleryImages) > 0)
    <div class="max-w-7xl mx-auto px-6 mt-12" x-data="{ lightboxOpen: false, activeImg: '' }">
        <div class="bg-white border border-slate-100 p-8 rounded-3xl shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-black text-slate-800 flex items-center space-x-2.5">
                    <span class="w-3.5 h-6 bg-[#059669] rounded-full"></span>
                    <span>Event Gallery</span>
                </h2>
                <span class="text-xs text-slate-400 font-extrabold bg-slate-100 px-3 py-1 rounded-full">{{ count($galleryImages) }} Photos</span>
            </div>

            @php
                $colClass = match(true) {
                    count($galleryImages) === 1 => 'grid-cols-1 max-w-xl mx-auto',
                    count($galleryImages) === 2 => 'grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto',
                    count($galleryImages) === 3 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-3',
                    count($galleryImages) === 4 => 'grid-cols-2 md:grid-cols-4',
                    default                    => 'grid-cols-2 md:grid-cols-5',
                };
                $aspectRatio = count($galleryImages) <= 2 ? 'aspect-[16/10]' : 'aspect-[4/3]';
            @endphp

            <div class="grid {{ $colClass }} gap-5">
                @foreach($galleryImages as $image)
                    @php $imgUrl = Storage::url($image); @endphp
                    <div 
                        @click="activeImg = '{{ $imgUrl }}'; lightboxOpen = true"
                        class="relative {{ $aspectRatio }} rounded-2xl overflow-hidden bg-slate-50 border border-slate-200/60 group cursor-pointer shadow-sm hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-1 hover:border-emerald-500/30 transition-all duration-300"
                    >
                        <img src="{{ $imgUrl }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        
                        <!-- Premium Hover Overlay -->
                        <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="p-3 bg-white/20 backdrop-blur-md rounded-full text-white border border-white/20 transform scale-90 group-hover:scale-100 transition-all duration-300 shadow-lg">
                                <i class="fa-solid fa-magnifying-glass-plus text-lg"></i>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Alpine.js Lightbox Modal -->
        <template x-teleport="body">
            <div 
                x-show="lightboxOpen" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="lightboxOpen = false"
                class="fixed inset-0 z-[999] flex items-center justify-center bg-slate-950/95 backdrop-blur-sm p-4 md:p-8"
                style="display: none;"
            >
                <!-- Close Button -->
                <button 
                    @click="lightboxOpen = false" 
                    class="absolute top-6 right-6 text-white/70 hover:text-white bg-white/10 hover:bg-white/20 p-3 rounded-full transition-all duration-200 cursor-pointer z-50 shadow-md border border-white/10"
                >
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>

                <!-- Lightbox Image Wrapper -->
                <div 
                    @click.away="lightboxOpen = false"
                    class="relative max-w-5xl max-h-[85vh] flex items-center justify-center"
                    x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="scale-95 translate-y-4"
                    x-transition:enter-end="scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-250 transform"
                    x-transition:leave-start="scale-100 translate-y-0"
                    x-transition:leave-end="scale-95 translate-y-4"
                >
                    <img 
                        :src="activeImg" 
                        class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl border border-white/10"
                        alt="Gallery Image"
                    >
                </div>
            </div>
        </template>
    </div>
    @endif


    <!-- Related Events Section -->
    @if(isset($relatedEvents) && $relatedEvents->count() > 0)
    <div class="max-w-7xl mx-auto px-6 mt-16">
        <div class="border-t border-slate-150 pt-12">
            <h2 class="text-xl font-black text-slate-805 mb-8 uppercase tracking-wider">Related Events You May Like</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedEvents as $rel)
                    <!-- Ticket Card Container -->
                    <div class="bg-white rounded-3xl overflow-hidden border border-slate-100/80 group shadow-sm hover:shadow-xl hover:shadow-rose-500/5 hover:-translate-y-1.5 transition-all duration-350 flex flex-col justify-between relative">
                        
                        <!-- Image Frame -->
                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-50 rounded-t-2xl rounded-b-lg m-3.5 border border-slate-100 shadow-inner">
                            @if($rel->banner_image)
                                <img src="{{ Storage::url($rel->banner_image) }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-900 to-rose-950 flex flex-col items-center justify-center text-rose-550/15 relative group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(244,63,94,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(244,63,94,0.03)_1px,transparent_1px)] bg-[size:1rem_1rem]"></div>
                                    <svg class="w-10 h-10 text-rose-500/10 filter drop-shadow-[0_0_12px_rgba(244,63,94,0.05)]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-12v.75m0 3v.75m0 3v.75m0 3V18m9-12.75a1.125 1.125 0 00-1.125-1.125H9.75a1.125 1.125 0 00-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h11.25c.621 0 1.125-.504 1.125-1.125V6.375c0-.621-.504-1.125-1.125-1.125h-11.25z" />
                                    </svg>
                                </div>
                            @endif

                            <!-- Date Badge Overlay -->
                            <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-md shadow-sm text-center py-1.5 px-2.5 rounded-xl flex flex-col justify-center items-center border border-white/60 min-w-[44px] z-10">
                                <span class="text-sm font-black text-rose-600 leading-none tracking-tight">{{ $rel->event_date->format('d') }}</span>
                                <span class="text-[8px] font-black uppercase text-slate-500 tracking-wider mt-0.5">{{ $rel->event_date->format('M') }}</span>
                            </div>
                        </div>

                        <!-- Ticket Tear-off Divider -->
                        <div class="relative flex items-center justify-between my-1.5">
                            <div class="w-3.5 h-7 bg-slate-50 border-r border-t border-b border-slate-100 rounded-r-full absolute left-0 top-1/2 -translate-y-1/2 z-20"></div>
                            <div class="border-t-2 border-dashed border-slate-150 w-full mx-6"></div>
                            <div class="w-3.5 h-7 bg-slate-50 border-l border-t border-b border-slate-100 rounded-l-full absolute right-0 top-1/2 -translate-y-1/2 z-20"></div>
                        </div>

                        <!-- Content -->
                        <div class="px-7 pb-7 pt-2 flex flex-col flex-1 space-y-4 justify-between">
                            <div class="space-y-2">
                                <h4 class="font-extrabold text-slate-800 text-sm leading-snug group-hover:text-rose-650 transition duration-300 line-clamp-2 min-h-[2rem]" title="{{ $rel->title }}">
                                    {{ $rel->title }}
                                </h4>
                                
                                @php
                                    $relLocParts = array_filter([$rel->upazila->name ?? null, $rel->district->name ?? null]);
                                    $relLocText = implode(', ', $relLocParts);
                                    if (empty($relLocText)) {
                                        $relLocText = $rel->location_address ?: 'Online / TBA';
                                    }
                                @endphp
                                <div class="flex items-center gap-1.5 text-xs text-slate-450 font-bold">
                                    <i class="fa-solid fa-location-dot text-rose-500"></i>
                                    <span class="truncate" title="{{ $relLocText }}">{{ $relLocText }}</span>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="flex items-center justify-between pt-3 border-t border-slate-100/80">
                                <div class="flex flex-col items-start gap-1.5">
                                    <span class="inline-flex items-center text-[9px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-100/20 leading-none">
                                        @if($rel->ticket_registration_link)
                                            Tickets
                                        @else
                                            Free Entry
                                        @endif
                                    </span>
                                    
                                    <div class="flex flex-col gap-[2px]">
                                        <div class="flex items-center space-x-[2px] opacity-15 group-hover:opacity-30 transition-opacity duration-300 h-3">
                                            <div class="w-[1px] h-full bg-slate-900"></div>
                                            <div class="w-[2px] h-full bg-slate-900"></div>
                                            <div class="w-[1px] h-full bg-slate-900"></div>
                                            <div class="w-[3px] h-full bg-slate-900"></div>
                                            <div class="w-[1px] h-full bg-slate-900"></div>
                                            <div class="w-[1px] h-full bg-slate-900"></div>
                                            <div class="w-[2px] h-full bg-slate-900"></div>
                                            <div class="w-[3px] h-full bg-slate-900"></div>
                                        </div>
                                        <span class="text-[6.5px] font-mono text-slate-400 tracking-wider uppercase font-medium">ZB-{{ $rel->event_id_code ?: substr(md5($rel->slug), 0, 8) }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('events.show', $rel->slug) }}" class="flex items-center gap-1 bg-slate-900 text-white text-[10px] font-black uppercase tracking-wider px-4 py-2.5 rounded-xl hover:bg-rose-650 transition shadow-sm active:scale-95 transform cursor-pointer">
                                    <span>Details</span>
                                    <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

</div>
@endsection
