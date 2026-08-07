<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $rawTitle = html_entity_decode(trim(strip_tags($__env->yieldContent('title'))), ENT_QUOTES, 'UTF-8');
        $siteName = \App\Models\Setting::get('site_name', 'Zila Seba');
        if ($rawTitle) {
            $parts = preg_split('/\s*(?:\-|\||—|–|&mdash;|&ndash;|।)\s*/u', $rawTitle);
            $cleanTitle = !empty($parts[0]) ? trim($parts[0]) : '';
            if ($cleanTitle !== '' && strcasecmp($cleanTitle, $siteName) !== 0) {
                $cleanTitle = $cleanTitle . ' | ' . $siteName;
            } else {
                $cleanTitle = $siteName . ' - Community Service Portal';
            }
        } else {
            $cleanTitle = $siteName . ' - Community Service Portal';
        }
    @endphp
    <title>{{ $cleanTitle }}</title>
    @php
        $siteFaviconSetting = \App\Models\Setting::get('site_favicon');
        $favIconUrl = $siteFaviconSetting ? Storage::url($siteFaviconSetting) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $favIconUrl }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $favIconUrl }}">

    <!-- Google Fonts: Outfit (English) + Hind Siliguri & Noto Sans Bengali (বাংলা) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#059669', // Emerald 600
                        secondary: '#10B981', // Emerald 500
                        emergency: '#DC2626', // Red 600
                    },
                    fontFamily: {
                        sans: ['Hind Siliguri', 'Noto Sans Bengali', 'Outfit', 'sans-serif'],
                        bangla: ['Hind Siliguri', 'Noto Sans Bengali', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body, button, input, select, textarea, h1, h2, h3, h4, h5, h6, p, span, a, label {
            font-family: 'Hind Siliguri', 'Noto Sans Bengali', 'Outfit', system-ui, -apple-system, sans-serif;
        }
    </style>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        /* বাংলা টেক্সটের জন্য Noto Sans Bengali */
        .font-bangla,
        [lang="bn"],
        :lang(bn) {
            font-family: 'Noto Sans Bengali', sans-serif;
        }
    </style>
    @yield('styles')
</head>
<body class="@yield('body_bg', 'bg-slate-50') text-slate-900 font-sans antialiased pb-20 md:pb-0" 
      x-data="{ 
        mobileMenuOpen: false, 
        locationModalOpen: false, 
        divisions: [], 
        districts: [], 
        selectedDivision: null, 
        loading: false,
        async fetchDivisions() {
            if (this.divisions.length > 0) return;
            this.loading = true;
            const res = await fetch('/api/divisions');
            this.divisions = await res.json();
            this.loading = false;
        },
        async fetchDistricts(divId) {
            this.selectedDivision = divId;
            this.loading = true;
            const res = await fetch('/api/districts/' + divId);
            this.districts = await res.json();
            this.loading = false;
        },
        async selectDistrict(distId) {
            const res = await fetch('/location/set', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ district_id: distId })
            });
            if (res.ok) {
                window.location.reload();
            }
        }
      }">

    <!-- Location Selection Modal -->
    <div x-show="locationModalOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-[110] flex items-center justify-center p-4" x-cloak>
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-md" @click="locationModalOpen = false"></div>
        
        <!-- Modal Content -->
        <div class="relative w-full max-w-2xl bg-white rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-primary to-emerald-700 text-white">
                <div>
                    <h2 class="text-2xl font-black tracking-tight">Select Your Location</h2>
                    <p class="text-emerald-100 text-sm">Personalize your experience by selecting your district</p>
                </div>
                <button @click="locationModalOpen = false" class="p-2 hover:bg-white/10 rounded-full transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-8">
                <!-- Step 1: Divisions -->
                <div x-show="!selectedDivision" x-transition>
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Step 1: Choose Division</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <template x-for="division in divisions" :key="division.id">
                            <button @click="fetchDistricts(division.id)" 
                                    class="p-6 rounded-3xl border border-slate-100 bg-slate-50 hover:bg-primary hover:text-white transition flex flex-col items-center space-y-3 group">
                                <span class="text-2xl group-hover:scale-125 transition">🏛️</span>
                                <span class="font-bold text-sm" x-text="division.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Step 2: Districts -->
                <div x-show="selectedDivision" x-transition x-cloak>
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Step 2: Select District</h3>
                        <button @click="selectedDivision = null; districts = []" class="text-primary font-bold text-xs hover:underline flex items-center space-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>Back to Divisions</span>
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <template x-for="district in districts" :key="district.id">
                            <button @click="selectDistrict(district.id)" 
                                    class="p-4 rounded-2xl border border-slate-100 bg-slate-50 hover:bg-emerald-50 hover:border-primary hover:text-primary transition font-bold text-sm text-left flex justify-between items-center group">
                                <span x-text="district.name"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-0 group-hover:opacity-100 transition translate-x-[-10px] group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Loading State -->
                <div x-show="loading" class="absolute inset-0 bg-white/60 backdrop-blur-[1px] flex items-center justify-center z-20" x-cloak>
                    <div class="w-12 h-12 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Side Menu (Drawer) -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="fixed inset-0 z-[100] lg:hidden" x-cloak>
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
        
        <!-- Menu Content -->
        <div class="relative w-80 max-w-full h-full bg-white shadow-2xl flex flex-col">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-primary text-white">
                <div class="flex items-center space-x-3">
                    @php $siteLogo = \App\Models\Setting::get('site_logo'); @endphp
                    @if($siteLogo)
                        <img src="{{ Storage::url($siteLogo) }}" alt="{{ \App\Models\Setting::get('site_name', 'Zila Seba') }}" class="h-8 w-auto">
                    @else
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    @endif
                    <span class="text-xl font-bold tracking-tight">{{ \App\Models\Setting::get('site_name', 'Zila Seba') }}</span>
                </div>
                <button @click="mobileMenuOpen = false" class="p-2 hover:bg-white/10 rounded-full transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto py-8 px-6 space-y-8">
                <div class="space-y-4">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] ml-2">Main Menu</p>
                    <nav class="space-y-1">
                        <a href="/" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('/') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>🏠</span> <span>Home</span>
                        </a>
                        <a href="/zila-hat" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('zila-hat*') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>🛍️</span> <span>Zila Hat</span>
                        </a>
                        <a href="/marketplace" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('marketplace*') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>📢</span> <span>Marketplace</span>
                        </a>
                        <a href="/blood" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('blood') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>🩸</span> <span>Blood Bank</span>
                        </a>
                        <a href="/krishi-barta" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('krishi-barta') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>🌱</span> <span>Krishi Barta</span>
                        </a>
                        <a href="/info-bd" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('info-bd*') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>ℹ️</span> <span>InfoBD</span>
                        </a>
                        <a href="/helicopter-seba" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('helicopter-seba') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>🚁</span> <span>Helicopter Seba</span>
                        </a>
                        <a href="/services" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('services*') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>👷</span> <span>Experts</span>
                        </a>
                        <a href="/jobs" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('jobs*') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>💼</span> <span>Jobs</span>
                        </a>
                        <a href="/events" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('events*') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>📅</span> <span>Events</span>
                        </a>
                        <a href="/notices" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->is('notices*') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-600 hover:bg-slate-50' }} transition">
                            <span>📢</span> <span>Notices</span>
                        </a>
                    </nav>
                </div>

                <div class="space-y-4">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] ml-2">Account</p>
                    <nav class="space-y-1">
                        @auth
                            <a href="/dashboard" class="flex items-center space-x-4 p-4 rounded-2xl bg-slate-50 text-slate-900 font-bold">
                                <span>👤</span> <span>My Dashboard</span>
                            </a>
                            <form action="/logout" method="POST" class="w-full" onsubmit="return confirm('আপনি কি নিশ্চিত যে আপনি লগআউট করতে চান?');">
                                @csrf
                                <button type="submit" class="flex items-center space-x-4 p-4 rounded-2xl text-emergency w-full text-left hover:bg-red-50 transition font-bold">
                                    <span>🚪</span> <span>Logout</span>
                                </button>
                            </form>
                        @else
                            <a href="/login" class="flex items-center space-x-4 p-4 rounded-2xl bg-primary text-white font-bold shadow-lg shadow-primary/20">
                                <span>🔑</span> <span>Login / Sign Up</span>
                            </a>
                        @endauth
                    </nav>
                </div>
            </div>
            
            <div class="p-6 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-400">&copy; {{ date('Y') }} ZilaSeba Community</p>
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Tab Bar -->
    <div class="fixed bottom-0 left-0 right-0 z-50 lg:hidden bg-white/80 backdrop-blur-lg border-t border-slate-100 px-6 py-3 shadow-[0_-4px_20px_rgba(0,0,0,0.05)] print:hidden">
        <div class="flex justify-between items-center max-w-md mx-auto">
            <a href="/" class="flex flex-col items-center space-y-1 {{ request()->is('/') ? 'text-primary' : 'text-slate-400' }} group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 {{ request()->is('/') ? 'scale-110' : '' }} transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-[10px] font-bold">Home</span>
                @if(request()->is('/')) <div class="w-1 h-1 bg-primary rounded-full"></div> @endif
            </a>
            <a href="/zila-hat" class="flex flex-col items-center space-y-1 {{ request()->is('zila-hat*') ? 'text-primary' : 'text-slate-400' }} group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 {{ request()->is('zila-hat*') ? 'scale-110' : '' }} transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span class="text-[10px] font-bold">Zila Hat</span>
                @if(request()->is('zila-hat*')) <div class="w-1 h-1 bg-primary rounded-full"></div> @endif
            </a>
            <a href="/marketplace" class="flex flex-col items-center space-y-1 {{ request()->is('marketplace*') ? 'text-primary' : 'text-slate-400' }} group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 {{ request()->is('marketplace*') ? 'scale-110' : '' }} transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
                <span class="text-[10px] font-bold">Market</span>
                @if(request()->is('marketplace*')) <div class="w-1 h-1 bg-primary rounded-full"></div> @endif
            </a>
            <a href="/blood" class="flex flex-col items-center space-y-1 {{ request()->is('blood*') ? 'text-primary' : 'text-slate-400' }} group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 {{ request()->is('blood*') ? 'scale-110' : '' }} transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <span class="text-[10px] font-bold">Blood Bank</span>
                @if(request()->is('blood*')) <div class="w-1 h-1 bg-primary rounded-full"></div> @endif
            </a>
            <a href="/dashboard" class="flex flex-col items-center space-y-1 {{ request()->is('dashboard*') ? 'text-primary' : 'text-slate-400' }} group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 {{ request()->is('dashboard*') ? 'scale-110' : '' }} transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-[10px] font-bold">Account</span>
                @if(request()->is('dashboard*')) <div class="w-1 h-1 bg-primary rounded-full"></div> @endif
            </a>
        </div>
    </div>

    <!-- Top Bar -->
    <div class="bg-primary text-white py-2 text-sm print:hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span class="hidden sm:inline">📞 Support: 01700-000000</span>
                <span class="hidden md:inline">🇧🇩 Serving all 64 Districts</span>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-[10px] sm:text-xs">Current District: <strong>{{ session('district_name', 'Not Selected') }}</strong></span>
            </div>
        </div>
    </div>

    <x-frontend-header />

    <!-- Main Content -->
    <main>
        @unless(View::hasSection('custom_alerts'))
            @if(session('success'))
                <div class="mx-4 lg:mx-auto max-w-7xl mt-4">
                    <div class="bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-500/30 rounded-2xl p-4 flex items-center gap-3 text-emerald-800 dark:text-emerald-300 text-sm font-semibold shadow-sm animate-fade-in">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mx-4 lg:mx-auto max-w-7xl mt-4">
                    <div class="bg-red-50 dark:bg-red-950/30 border border-red-500/30 rounded-2xl p-4 flex items-center gap-3 text-red-800 dark:text-red-300 text-sm font-semibold shadow-sm animate-fade-in">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
        @endunless

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 pt-6 pb-4 {{ View::hasSection('no_footer_margin') ? 'mt-0' : 'mt-8' }} relative overflow-hidden border-t border-slate-900 print:hidden">
        <!-- Subtle Glow Effects -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-emerald-500/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6 lg:gap-4 pb-2">
                <!-- Brand Column -->
                <div class="lg:col-span-4 space-y-4 pr-0 lg:pr-8">
                    <div class="flex items-center space-x-3 text-white">
                        @php $siteLogo = \App\Models\Setting::get('site_logo'); @endphp
                        @if($siteLogo)
                            <img src="{{ Storage::url($siteLogo) }}" alt="{{ \App\Models\Setting::get('site_name', 'Zila Seba') }}" class="h-10 w-auto object-contain transition-transform hover:scale-105 duration-300">
                        @else
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-emerald-400 rounded-xl flex items-center justify-center shadow-lg shadow-primary/20 transition-transform hover:scale-105 duration-300">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        @endif
                        <span class="text-2xl font-black tracking-tight bg-gradient-to-r from-white to-slate-200 bg-clip-text text-transparent">{{ \App\Models\Setting::get('site_name', 'Zila Seba BD') }}</span>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-400">
                        Empowering local districts through digital community services. Everything you need to thrive, connect, and grow—right in your Zila.
                    </p>
                    
                    <!-- App Store Links with badge images -->
                    @if(\App\Models\Setting::get('app_download_link') || \App\Models\Setting::get('app_store_link'))
                        <div class="flex flex-wrap gap-2 pt-1">
                            @if($googlePlay = \App\Models\Setting::get('app_download_link'))
                                <a href="{{ $googlePlay }}" target="_blank" rel="noopener noreferrer" title="Get it on Google Play"
                                   class="transition-opacity duration-300 hover:opacity-80">
                                    <img src="{{ asset('images/google-play-badge.png') }}" alt="Get it on Google Play"
                                         class="h-9 w-auto object-contain">
                                </a>
                            @endif
                            @if($appStore = \App\Models\Setting::get('app_store_link'))
                                <a href="javascript:void(0)" onclick="alert('Apple App Store version is coming soon! Stay tuned.')"
                                   title="Download on the App Store" class="transition-opacity duration-300 hover:opacity-80">
                                    <img src="{{ asset('images/app-store-badge.png') }}" alt="Download on the App Store"
                                         class="h-9 w-auto object-contain">
                                </a>
                            @endif
                        </div>
                    @endif
                    
                    <!-- Social icons row with animations -->
                    <div class="flex items-center space-x-2 pt-1">
                        @if($facebook = \App\Models\Setting::get('social_facebook'))
                            <a href="{{ $facebook }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center hover:bg-primary/10 hover:border-primary/40 text-slate-400 hover:text-primary transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/5" title="Facebook">
                                <i class="fab fa-facebook-f text-sm"></i>
                            </a>
                        @endif
                        @if($twitter = \App\Models\Setting::get('social_twitter'))
                            <a href="{{ $twitter }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center hover:bg-primary/10 hover:border-primary/40 text-slate-400 hover:text-primary transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/5" title="Twitter">
                                <i class="fab fa-twitter text-sm"></i>
                            </a>
                        @endif
                        @if($instagram = \App\Models\Setting::get('social_instagram'))
                            <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center hover:bg-primary/10 hover:border-primary/40 text-slate-400 hover:text-primary transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/5" title="Instagram">
                                <i class="fab fa-instagram text-sm"></i>
                            </a>
                        @endif
                        @if($linkedin = \App\Models\Setting::get('social_linkedin'))
                            <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center hover:bg-primary/10 hover:border-primary/40 text-slate-400 hover:text-primary transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/5" title="LinkedIn">
                                <i class="fab fa-linkedin-in text-sm"></i>
                            </a>
                        @endif
                    </div>

                    @if(\App\Models\Setting::get('greeting_card_enabled'))
                    <!-- Greeting Card Button -->
                    <div class="pt-2">
                        <a href="{{ route('greeting-card') }}"
                           class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-400 border border-emerald-500/30 bg-emerald-500/10 hover:bg-emerald-500/20 hover:text-emerald-300 transition-all duration-300"
                           title="শুভেচ্ছা কার্ড তৈরি করুন">
                            <i class="fas fa-gift text-[10px]"></i>
                            Greeting Card
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Links Column 1: Platform -->
                <div class="lg:col-span-2">
                    <h4 class="text-white font-bold mb-4 uppercase text-[11px] tracking-[0.2em] text-slate-200">Platform</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/zila-hat" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> Zila Hat</a></li>
                        <li><a href="/marketplace" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> Community Market</a></li>
                        <li><a href="/blood" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> Blood Requests</a></li>
                        <li><a href="/services" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> Expert Directory</a></li>
                        <li><a href="/jobs" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> Local Jobs</a></li>
                    </ul>
                </div>

                <!-- Links Column 2: Resources — auto-populated from Pages admin -->
                <div class="lg:col-span-2">
                    <h4 class="text-white font-bold mb-4 uppercase text-[11px] tracking-[0.2em] text-slate-200">Resources</h4>
                    <ul class="space-y-2 text-sm">
                        {{-- Always show Official Notices --}}
                        <li><a href="/notices" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> Official Notices</a></li>
                        {{-- Always show Help Center --}}
                        <li><a href="{{ route('help-center') }}" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> Help Center</a></li>
                        {{-- Always show FAQs --}}
                        <li><a href="{{ route('faqs') }}" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> FAQs</a></li>
                        {{-- Dynamic pages from admin — all published, excluding bottom-bar legal pages --}}
                        @foreach(\App\Models\Page::where('status', 'published')
                            ->whereNotIn('slug', ['privacy-policy', 'terms-of-service', 'media-partner', 'refund-policy', 'help-center'])
                            ->orderBy('title')
                            ->get() as $footerPage)
                            @php
                                $specialSlugs = ['about-us', 'app-download', 'support'];
                                $pageUrl = in_array($footerPage->slug, $specialSlugs) ? '/' . $footerPage->slug : '/p/' . $footerPage->slug;
                            @endphp
                            <li><a href="{{ $pageUrl }}" class="text-slate-400 hover:text-primary transition-all duration-300 flex items-center group hover:translate-x-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-800 mr-2 group-hover:bg-primary transition-colors duration-300"></span> {{ $footerPage->title }}</a></li>
                        @endforeach
                    </ul>
                </div>


                <!-- Newsletter & Support Column -->
                <div class="lg:col-span-4 space-y-5">
                    <!-- Glass Card Newsletter Form -->
                    <div class="bg-slate-900/40 rounded-3xl p-5 border border-slate-900 shadow-sm relative overflow-hidden backdrop-blur-md">
                        <h4 class="text-white font-bold mb-2 uppercase text-[11px] tracking-[0.2em] text-slate-200 flex items-center gap-2">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Newsletter
                        </h4>
                        <p class="text-xs text-slate-400 mb-5 leading-relaxed">Get the latest updates and notices from your district in your inbox.</p>
                        <form id="footer-newsletter-form" class="relative flex flex-col w-full">
                            <div class="relative flex items-center w-full">
                                <input type="email" id="footer-newsletter-email" placeholder="Your email address..." class="bg-slate-950/80 border border-slate-800 rounded-xl px-4 py-3 text-xs w-full text-white placeholder-slate-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all duration-300 pr-12" required>
                                <button type="submit" id="footer-newsletter-btn" class="absolute right-1 bg-primary text-white p-2 rounded-lg hover:bg-emerald-500 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950 focus:ring-primary flex items-center justify-center min-w-[28px] min-h-[28px]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </button>
                            </div>
                            <p id="footer-newsletter-status" style="display:none;font-size:11px;margin-top:8px;font-weight:600;text-align:center;line-height:1.4;"></p>
                        </form>
                    </div>

                    <!-- Direct Support Contacts -->
                    <div class="space-y-2.5 pl-2 text-xs">
                        @if($phone = \App\Models\Setting::get('support_phone'))
                            <div class="flex items-center text-slate-400 hover:text-slate-200 transition-colors duration-200">
                                <div class="w-7 h-7 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center mr-3 text-primary">
                                    <i class="fas fa-phone-alt text-[10px]"></i>
                                </div>
                                <span>{{ $phone }}</span>
                            </div>
                        @endif
                        @if($email = \App\Models\Setting::get('support_email'))
                            <div class="flex items-center text-slate-400 hover:text-slate-200 transition-colors duration-200">
                                <div class="w-7 h-7 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center mr-3 text-primary">
                                    <i class="fas fa-envelope text-[10px]"></i>
                                </div>
                                <span>{{ $email }}</span>
                            </div>
                        @endif
                        @if($address = \App\Models\Setting::get('address'))
                            <div class="flex items-start text-slate-400 hover:text-slate-200 transition-colors duration-200">
                                <div class="w-7 h-7 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center mr-3 text-primary flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-[10px]"></i>
                                </div>
                                <span class="leading-relaxed mt-0.5">{{ $address }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom Line (Copyright, Status, and Legal) -->
            <div class="mt-4 pt-4 border-t border-slate-900/60 flex flex-col lg:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <div class="flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                    <span>&copy; {{ date('Y') }} <span class="text-slate-300">{{ \App\Models\Setting::get('site_name', 'Zila Seba') }} </span>. All rights reserved.</span>
                    <!-- Pulse Status Pill -->
                    <div class="flex items-center gap-2 px-3 py-1 bg-slate-900/60 border border-slate-800/80 rounded-full">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-[10px] text-slate-400 font-semibold tracking-wide">All systems operational</span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 justify-center lg:justify-end">
                    <a href="{{ route('help-center') }}" class="hover:text-primary transition-colors duration-200 flex items-center gap-1.5"><i class="fa-solid fa-circle-question text-[10px]"></i> Help Center</a>
                    @if(\App\Models\Setting::get('greeting_card_enabled'))
                    <a href="{{ route('greeting-card') }}" class="hover:text-emerald-400 transition-colors duration-200 flex items-center gap-1.5"><i class="fas fa-gift text-[10px]"></i> Greeting Card</a>
                    @endif
                    <a href="/p/media-partner" class="hover:text-primary transition-colors duration-200">Media Partner</a>
                    <a href="/p/refund-policy" class="hover:text-primary transition-colors duration-200">Refund Policy</a>
                    <a href="/p/privacy-policy" class="hover:text-primary transition-colors duration-200">Privacy Policy</a>
                    <a href="/p/terms-of-service" class="hover:text-primary transition-colors duration-200">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <x-login-modal />
    @yield('scripts')
    
    <style>@keyframes spin { to { transform: rotate(360deg); } }</style>
    <script>
    (function () {
        function initFooterNewsletter() {
            var form = document.getElementById('footer-newsletter-form');
            if (!form || form.dataset.nlBound) return;
            form.dataset.nlBound = '1';

            var emailInput = document.getElementById('footer-newsletter-email');
            var btn = document.getElementById('footer-newsletter-btn');
            var statusEl = document.getElementById('footer-newsletter-status');

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                e.stopPropagation();

                // Reset status
                statusEl.style.display = 'none';
                statusEl.textContent = '';

                var email = emailInput.value.trim();
                if (!email) return;

                // Disable & show spinner
                btn.disabled = true;
                emailInput.disabled = true;
                var origHTML = btn.innerHTML;
                btn.innerHTML = '<svg style="animation:spin 1s linear infinite;width:14px;height:14px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle style="opacity:0.25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path style="opacity:0.75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

                fetch('/newsletter/subscribe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ email: email, source: 'footer' })
                })
                .then(function (res) { return res.json().then(function(d){ return {ok: res.ok, data: d}; }); })
                .then(function (result) {
                    if (result.ok && result.data.success) {
                        emailInput.value = '';
                        statusEl.textContent = result.data.message || 'সফলভাবে সাবস্ক্রাইব হয়েছে!';
                        statusEl.style.display = 'block';
                        statusEl.style.color = '#34d399';
                        setTimeout(function(){ statusEl.style.display = 'none'; }, 6000);
                    } else {
                        var msg = (result.data.errors && result.data.errors.email && result.data.errors.email[0])
                            || result.data.message || 'সাবস্ক্রাইব করতে ব্যর্থ হয়েছে।';
                        statusEl.textContent = msg;
                        statusEl.style.display = 'block';
                        statusEl.style.color = '#f87171';
                    }
                })
                .catch(function () {
                    statusEl.textContent = 'সার্ভার সংযোগে ত্রুটি ঘটেছে।';
                    statusEl.style.display = 'block';
                    statusEl.style.color = '#f87171';
                })
                .finally(function () {
                    btn.disabled = false;
                    emailInput.disabled = false;
                    btn.innerHTML = origHTML;
                });

                return false;
            });
        }

        // Try immediately, then also on DOMContentLoaded as fallback
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initFooterNewsletter);
        } else {
            initFooterNewsletter();
        }
        // Extra safety: also bind after window load
        window.addEventListener('load', initFooterNewsletter);
    })();
    </script>
    {{-- 📢 Custom Popup Notice --}}
    @php
        $popupEnabled = \App\Models\Setting::get('popup_notice_enabled', false);
        $showPopup = false;
        if ($popupEnabled) {
            $popupTitle = \App\Models\Setting::get('popup_notice_title');
            $popupMessage = \App\Models\Setting::get('popup_notice_message');
            
            if (!empty($popupTitle) && !empty($popupMessage)) {
                $selectedPagesJson = \App\Models\Setting::get('popup_notice_pages');
                $selectedPages = [];
                if (!empty($selectedPagesJson)) {
                    $selectedPages = json_decode($selectedPagesJson, true) ?: [];
                }
                
                $customPathsRaw = \App\Models\Setting::get('popup_notice_custom_paths', '');
                $customPaths = [];
                if (!empty($customPathsRaw)) {
                    $customPaths = array_map('trim', explode(',', $customPathsRaw));
                }

                if (in_array('all', $selectedPages)) {
                    $showPopup = true;
                } else {
                    // Match predefined pages
                    foreach ($selectedPages as $page) {
                        if ($page === 'home' && (request()->is('/') || request()->routeIs('home'))) {
                            $showPopup = true;
                        } elseif ($page === 'services' && request()->is('services*')) {
                            $showPopup = true;
                        } elseif ($page === 'zila-hat' && (request()->is('zila-hat*') || request()->is('shop*'))) {
                            $showPopup = true;
                        } elseif ($page === 'blood' && request()->is('blood*')) {
                            $showPopup = true;
                        } elseif ($page === 'marketplace' && request()->is('marketplace*')) {
                            $showPopup = true;
                        } elseif ($page === 'jobs' && request()->is('jobs*')) {
                            $showPopup = true;
                        } elseif ($page === 'events' && request()->is('events*')) {
                            $showPopup = true;
                        } elseif ($page === 'info-bd' && request()->is('info-bd*')) {
                            $showPopup = true;
                        } elseif ($page === 'blog' && request()->is('blog*')) {
                            $showPopup = true;
                        } elseif ($page === 'notices' && request()->is('notices*')) {
                            $showPopup = true;
                        } elseif ($page === 'help-center' && request()->is('help-center*')) {
                            $showPopup = true;
                        } elseif ($page === 'greeting-card' && request()->is('greeting-card*')) {
                            $showPopup = true;
                        }
                    }
                    
                    // Match custom paths
                    if (!$showPopup && !empty($customPaths)) {
                        foreach ($customPaths as $path) {
                            $trimmedPath = trim($path, '/');
                            if (request()->is($trimmedPath) || request()->is($trimmedPath . '/*')) {
                                $showPopup = true;
                                break;
                            }
                        }
                    }
                }
            }
        }
    @endphp

    @if($showPopup)
        @php
            $popupBtnText = \App\Models\Setting::get('popup_notice_btn_text');
            $popupBtnLink = \App\Models\Setting::get('popup_notice_btn_link');
            $popupType = \App\Models\Setting::get('popup_notice_type', 'info');
            $noticeHash = md5($popupTitle . $popupMessage . $popupBtnText . $popupBtnLink . $popupType . ($selectedPagesJson ?? '') . ($customPathsRaw ?? ''));

            // Set dynamic icon and styling based on type
            $theme = match($popupType) {
                'warning' => [
                    'badgeText' => 'বিশেষ সতর্কতা',
                    'badgeClass' => 'bg-amber-500/10 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400 border-amber-500/20',
                    'iconSvg' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
                    'iconBg' => 'from-amber-500 to-red-500 shadow-amber-500/30',
                    'glowingOrb' => 'bg-amber-500/15',
                    'btnBg' => 'background: linear-gradient(135deg, #f59e0b, #ef4444);',
                    'btnShadow' => 'hover:shadow-amber-500/30',
                    'ringColor' => 'ring-amber-500/20',
                    'lineColor' => 'from-amber-500 via-orange-500 to-red-500',
                    'titleGradient' => 'from-amber-600 to-red-600 dark:from-amber-400 dark:to-red-400',
                ],
                'offer' => [
                    'badgeText' => 'ধামাকা অফার',
                    'badgeClass' => 'bg-rose-500/10 text-rose-600 dark:bg-rose-500/20 dark:text-rose-400 border-rose-500/20',
                    'iconSvg' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" /></svg>',
                    'iconBg' => 'from-rose-500 to-pink-500 shadow-rose-500/30',
                    'glowingOrb' => 'bg-rose-500/15',
                    'btnBg' => 'background: linear-gradient(135deg, #f43f5e, #ec4899);',
                    'btnShadow' => 'hover:shadow-rose-500/30',
                    'ringColor' => 'ring-rose-500/20',
                    'lineColor' => 'from-rose-500 via-pink-500 to-purple-500',
                    'titleGradient' => 'from-rose-600 to-pink-600 dark:from-rose-400 dark:to-pink-400',
                ],
                'bell' => [
                    'badgeText' => 'গুরুত্বপূর্ণ নোটিশ',
                    'badgeClass' => 'bg-indigo-500/10 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-400 border-indigo-500/20',
                    'iconSvg' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>',
                    'iconBg' => 'from-indigo-500 to-blue-500 shadow-indigo-500/30',
                    'glowingOrb' => 'bg-indigo-500/15',
                    'btnBg' => 'background: linear-gradient(135deg, #6366f1, #3b82f6);',
                    'btnShadow' => 'hover:shadow-indigo-500/30',
                    'ringColor' => 'ring-indigo-500/20',
                    'lineColor' => 'from-indigo-500 via-blue-500 to-cyan-500',
                    'titleGradient' => 'from-indigo-600 to-blue-600 dark:from-indigo-400 dark:to-blue-400',
                ],
                default => [ // info
                    'badgeText' => 'জরুরি বিজ্ঞপ্তি',
                    'badgeClass' => 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400 border-emerald-500/20',
                    'iconSvg' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>',
                    'iconBg' => 'from-emerald-500 to-teal-500 shadow-emerald-500/30',
                    'glowingOrb' => 'bg-emerald-500/15',
                    'btnBg' => 'background: linear-gradient(135deg, #10b981, #0d9488);',
                    'btnShadow' => 'hover:shadow-emerald-500/30',
                    'ringColor' => 'ring-emerald-500/20',
                    'lineColor' => 'from-emerald-500 via-teal-500 to-cyan-500',
                    'titleGradient' => 'from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400',
                ],
            };
        @endphp

        <style>
            @keyframes zs-ring-pulse {
                0%, 100% { transform: scale(1); opacity: 0.25; }
                50% { transform: scale(1.15); opacity: 0.08; }
            }
            .zs-animate-ring {
                animation: zs-ring-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }
        </style>
        
        <!-- Backdrop (Soft Translucent Overlay, Light Blur) -->
        <div id="zs-popup-backdrop" class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-950/40 backdrop-blur-[3px] opacity-0 pointer-events-none transition-opacity duration-300">
            <!-- Modal Box -->
            <div id="zs-popup-modal" class="relative bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2rem] p-6 sm:p-7 max-w-sm sm:max-w-md w-[calc(100%-2rem)] mx-4 shadow-2xl transition-all duration-300 ease-out transform scale-95 opacity-0 overflow-hidden">
                <!-- Top Accent Line -->
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r {{ $theme['lineColor'] }} rounded-t-[2rem]"></div>

                <!-- Close Button -->
                <button type="button" onclick="closeZSPopup()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition-all duration-200 flex items-center justify-center hover:rotate-90 z-20 cursor-pointer" aria-label="Close Notice">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Modal Content -->
                <div class="text-center relative z-10 pt-1">
                    <!-- Icon Header -->
                    <div class="relative mx-auto w-16 h-16 mb-4">
                        <div class="relative w-16 h-16 bg-gradient-to-br {{ $theme['iconBg'] }} text-white rounded-2xl flex items-center justify-center shadow-lg transition-transform hover:scale-105 duration-200">
                            {!! $theme['iconSvg'] !!}
                        </div>
                    </div>

                    <!-- Category Badge -->
                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full border text-[11px] font-black uppercase tracking-wider mb-2.5 {{ $theme['badgeClass'] }}" style="font-family:'Hind Siliguri', sans-serif;">
                        <span>{{ $theme['badgeText'] }}</span>
                    </div>

                    <!-- Title -->
                    <h3 class="text-xl sm:text-2xl font-black text-slate-800 dark:text-white tracking-tight mb-3 leading-snug" style="font-family:'Hind Siliguri', sans-serif;">
                        {!! e($popupTitle) !!}
                    </h3>

                    <!-- Message Body (Formatted Card Container) -->
                    <div class="bg-slate-50/80 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800/80 rounded-2xl p-4 mb-6 text-slate-600 dark:text-slate-300 text-sm leading-relaxed whitespace-pre-line font-semibold text-center" style="font-family:'Hind Siliguri', sans-serif;">
                        {!! $popupMessage !!}
                    </div>

                    <!-- Buttons Row -->
                    <div class="flex items-center gap-3 justify-center">
                        @if(!empty($popupBtnText) && !empty($popupBtnLink))
                            <a href="{{ $popupBtnLink }}" class="flex-1 py-3 px-5 rounded-2xl font-black text-xs sm:text-sm uppercase tracking-wider text-white text-center shadow-lg transition-all duration-200 active:scale-[0.98]" style="{{ $theme['btnBg'] }}">
                                {{ $popupBtnText }}
                            </a>
                            <button type="button" onclick="closeZSPopup()" class="py-3 px-5 rounded-2xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs sm:text-sm hover:bg-slate-50 dark:hover:bg-slate-800 transition cursor-pointer">
                                বন্ধ করুন
                            </button>
                        @elseif(!empty($popupBtnText))
                            <button type="button" onclick="closeZSPopup()" class="flex-1 max-w-[220px] py-3.5 px-6 rounded-2xl font-black text-xs sm:text-sm uppercase tracking-wider text-white text-center shadow-lg transition-all duration-200 active:scale-[0.98] cursor-pointer" style="{{ $theme['btnBg'] }}">
                                {{ $popupBtnText }}
                            </button>
                        @else
                            <button type="button" onclick="closeZSPopup()" class="flex-1 max-w-[220px] py-3.5 px-6 rounded-2xl font-black text-xs sm:text-sm uppercase tracking-wider text-white text-center shadow-lg transition-all duration-200 active:scale-[0.98] cursor-pointer" style="{{ $theme['btnBg'] }}">
                                ঠিক আছে
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <script>
            function showZSPopup() {
                const backdrop = document.getElementById('zs-popup-backdrop');
                const modal = document.getElementById('zs-popup-modal');
                if (backdrop && modal) {
                    backdrop.classList.remove('opacity-0', 'pointer-events-none');
                    backdrop.classList.add('opacity-100');
                    modal.classList.remove('scale-90', 'opacity-0');
                    modal.classList.add('scale-100', 'opacity-100');
                    document.body.classList.add('overflow-hidden');
                }
            }

            function closeZSPopup() {
                const backdrop = document.getElementById('zs-popup-backdrop');
                const modal = document.getElementById('zs-popup-modal');
                if (backdrop && modal) {
                    backdrop.classList.remove('opacity-100');
                    backdrop.classList.add('opacity-0', 'pointer-events-none');
                    modal.classList.remove('scale-100', 'opacity-100');
                    modal.classList.add('scale-90', 'opacity-0');
                    document.body.classList.remove('overflow-hidden');
                    localStorage.setItem('zs_popup_dismissed_hash', '{{ $noticeHash }}');
                }
            }

            // Show after a short delay
            document.addEventListener('DOMContentLoaded', function() {
                const currentHash = '{{ $noticeHash }}';
                const savedHash = localStorage.getItem('zs_popup_dismissed_hash');
                
                if (savedHash !== currentHash) {
                    setTimeout(showZSPopup, 800);
                }
            });

            // Close modal on backdrop click
            document.getElementById('zs-popup-backdrop').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeZSPopup();
                }
            });
        </script>
    @endif

    <!-- Unregister any cached PWA ServiceWorker -->
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(function(registrations) {
                for (let registration of registrations) {
                    registration.unregister();
                }
            });
        }
        if ('caches' in window) {
            caches.keys().then(function(names) {
                for (let name of names) {
                    caches.delete(name);
                }
            });
        }
    </script>
    @if(request()->is('help-center') || request()->is('merchant/merchant-help-line'))
    <!-- Start of Tawk.to Script -->
    <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    Tawk_API.customStyle = {
        visibility : {
            desktop : {
                position : 'br',
                xOffset : 15,
                yOffset : 20
            },
            mobile : {
                position : 'br',
                xOffset : 12,
                yOffset : 78
            }
        }
    };
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/67d01e3a80f6ba190ddb9261/1im2fc5of';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
    </script>
    <!-- End of Tawk.to Script -->
    @endif

    <!-- SweetAlert2 for Premium Modals -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmLogout(event, targetForm) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            Swal.fire({
                title: 'লগআউট নিশ্চিতকরণ',
                text: 'আপনি কি নিশ্চিত যে আপনি আপনার অ্যাকাউন্ট থেকে লগআউট করতে চান?',
                icon: 'warning',
                iconColor: '#ef4444',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'হ্যাঁ, লগআউট করুন',
                cancelButtonText: 'বাতিল করুন',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-[2rem] p-6 font-sans border border-slate-100 shadow-2xl',
                    title: 'font-extrabold text-slate-800 text-xl',
                    htmlContainer: 'font-semibold text-slate-600 text-sm',
                    confirmButton: 'px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-red-500/20 cursor-pointer',
                    cancelButton: 'px-6 py-3 rounded-2xl font-bold text-sm cursor-pointer'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (targetForm) {
                        targetForm.submit();
                    } else {
                        const defaultForm = document.getElementById('global-logout-form');
                        if (defaultForm) defaultForm.submit();
                    }
                }
            });
            return false;
        }
    </script>
    <form id="global-logout-form" action="/logout" method="POST" class="hidden">
        @csrf
    </form>
</body>
</html>
