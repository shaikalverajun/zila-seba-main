<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - Zila Seba')</title>
    @php
        $siteFaviconSetting = \App\Models\Setting::get('site_favicon');
        $favIconUrl = $siteFaviconSetting ? Storage::url($siteFaviconSetting) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $favIconUrl }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $favIconUrl }}">

    <!-- Google Fonts: Outfit (English) + Noto Sans Bengali (বাংলা) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#059669', // Emerald 600
                        secondary: '#10B981', // Emerald 500
                        emergency: '#DC2626', // Red 600
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                        bangla: ['Noto Sans Bengali', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Dark Mode Init -->
    <script>
        if (localStorage.getItem('dashboard-theme') === 'dark' || (!('dashboard-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
        /* বাংলা টেক্সটের জন্য Noto Sans Bengali */
        .font-bangla, [lang="bn"], :lang(bn) { font-family: 'Noto Sans Bengali', sans-serif; }

        /* Firefox-safe dynamic sidebar positioning */
        :root { --header-h: 76px; }
        #dashboard-sidebar {
            top: var(--header-h);
            bottom: 0;
            height: auto;
        }
        #dashboard-main-wrap {
            padding-top: 0;
        }
    </style>
    @yield('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-950 font-sans antialiased text-slate-800 dark:text-slate-200" x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('theme') === 'dark', mobileMenuOpen: false }" :class="{ 'dark': darkMode }">

    <!-- Mobile Bottom Tab Bar -->
    <div class="fixed bottom-0 left-0 right-0 z-50 lg:hidden bg-white/80 dark:bg-slate-900/80 backdrop-blur-lg border-t border-slate-100 dark:border-slate-800 px-6 py-3 shadow-[0_-4px_20px_rgba(0,0,0,0.05)] print:hidden">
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

    <!-- Exact Frontend Header -->
    <div id="dashboard-header" class="sticky top-0 z-50">
        <x-frontend-header />
    </div>

    <!-- Ambient Background Gradients -->
    <div class="fixed top-0 right-0 w-[600px] h-[600px] bg-primary/5 dark:bg-primary/10 rounded-full blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed bottom-0 left-0 w-[500px] h-[500px] bg-indigo-500/5 dark:bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none z-0"></div>

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden" @click="sidebarOpen = false" x-cloak></div>

    <!-- Sidebar -->
    <aside id="dashboard-sidebar" class="fixed left-0 z-40 w-72 bg-white dark:bg-slate-900 border-r border-slate-100 dark:border-slate-800 transition-transform duration-300 transform lg:translate-x-0 flex flex-col" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" style="top: var(--header-h); bottom: 0;">
        
        <!-- Mobile Sidebar Header (hidden on desktop since we have top header) -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-100 dark:border-slate-800 lg:hidden">
            <a href="/" class="flex items-center gap-3 group">
                @php $siteLogo = \App\Models\Setting::get('site_logo'); @endphp
                @if($siteLogo)
                    <img src="{{ Storage::url($siteLogo) }}" alt="{{ \App\Models\Setting::get('site_name', 'Zila Seba') }}" class="h-10 w-auto">
                @else
                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-emerald-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-primary/30 group-hover:scale-105 transition-transform">
                        <i class="fas fa-layer-group"></i>
                    </div>
                @endif
                @php
                    $siteName = \App\Models\Setting::get('site_name', 'Zila Seba BD');
                    $hasBd = str_ends_with(strtoupper($siteName), 'BD');
                    $mainName = $hasBd ? trim(substr($siteName, 0, -2)) : $siteName;
                @endphp
                <span class="text-xl font-black tracking-tight dark:text-white leading-tight">
                    {{ $mainName }}@if($hasBd)<span class="text-[11px] font-black text-slate-500 dark:text-slate-400 block mt-0.5 leading-none">BD</span>@endif
                </span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Sidebar User Profile Info Removed -->

        <!-- Sidebar Navigation Links -->
        <div class="flex-1 overflow-y-auto p-4 space-y-6 scrollbar-none">
            
            <!-- Dashboard Menu Group -->
            <div>
                <p class="px-3 text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Overview</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard') ? 'bg-primary/10 text-primary dark:bg-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-home w-5 text-center"></i> Dashboard
                    </a>
                    <a href="{{ route('dashboard.profile') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard.profile') ? 'bg-primary/10 text-primary dark:bg-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-user-edit w-5 text-center"></i> My Profile
                    </a>
                </div>
            </div>

            <!-- Activities Group -->
            <div>
                <p class="px-3 text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Activities</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard.orders') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard.orders*') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-shopping-bag w-5 text-center"></i> Orders
                    </a>
                    <a href="{{ route('dashboard.my-applications') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard.my-applications') ? 'bg-blue-50 text-blue-600 dark:bg-blue-500/20 dark:text-blue-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-file-alt w-5 text-center"></i> Job Applications
                    </a>
                    <a href="{{ route('dashboard.job-requests') }}" @click="sidebarOpen = false" class="flex items-center justify-between px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard.job-requests') ? 'bg-teal-50 text-teal-600 dark:bg-teal-500/20 dark:text-teal-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-clipboard-list w-5 text-center"></i> Job Requests
                        </div>
                        @php $reqs = \App\Models\JobApplication::where('status', 'pending')->whereHas('jobPost', function($q) { $q->where('user_id', auth()->id()); })->count(); @endphp
                        @if($reqs > 0)<span class="bg-teal-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $reqs }}</span>@endif
                    </a>
                    <a href="{{ route('dashboard.ads') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard.ads') ? 'bg-purple-50 text-purple-600 dark:bg-purple-500/20 dark:text-purple-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-bullhorn w-5 text-center"></i> Marketplace Ads
                    </a>
                    <a href="{{ route('dashboard.events.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard.events*') ? 'bg-amber-50 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-calendar-alt w-5 text-center"></i> Events
                    </a>
                    <a href="{{ route('blood.my-requests') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('blood.my-requests') ? 'bg-rose-50 text-rose-600 dark:bg-rose-500/20 dark:text-rose-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-tint w-5 text-center text-rose-500"></i> Blood Requests
                    </a>
                </div>
            </div>

            <!-- Collections Group -->
            <div>
                <p class="px-3 text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Collections</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard.saved_products') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard.saved_products') ? 'bg-rose-50 text-rose-600 dark:bg-rose-500/20 dark:text-rose-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-heart w-5 text-center"></i> Saved Products
                    </a>
                    <a href="{{ route('dashboard.saved_jobs') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all {{ request()->routeIs('dashboard.saved_jobs') ? 'bg-rose-50 text-rose-600 dark:bg-rose-500/20 dark:text-rose-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                        <i class="fas fa-bookmark w-5 text-center"></i> Saved Jobs
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-100 dark:border-slate-800 space-y-2">
            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirmLogout(event, this);">
                @csrf
                <button type="submit" class="flex items-center justify-center gap-2 w-full text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/30 px-4 py-2.5 rounded-xl font-bold transition-all text-sm cursor-pointer">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div id="dashboard-main-wrap" class="lg:ml-72 flex flex-col relative z-10 transition-all duration-300 pb-20 lg:pb-0">
        
        <!-- Main Content -->
        <main class="flex-1 p-4 lg:p-8 w-full max-w-7xl mx-auto">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-4 flex items-center gap-3 text-emerald-700 dark:text-emerald-400 text-sm font-bold shadow-sm mb-6 animate-fade-in">
                    <i class="fas fa-check-circle text-lg"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 dark:bg-rose-500/10 border border-rose-500/20 rounded-2xl p-4 flex items-center gap-3 text-rose-700 dark:text-rose-400 text-sm font-bold shadow-sm mb-6 animate-fade-in">
                    <i class="fas fa-exclamation-circle text-lg"></i> {{ session('error') }}
                </div>
            @endif

            @yield('dashboard_content')
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="p-6 text-center border-t border-slate-100 dark:border-slate-800 text-slate-500 text-xs font-semibold">
            &copy; {{ date('Y') }} Zila Seba . All rights reserved. Built for community resilience.
        </footer>
    </div>

    <!-- Theme + Dynamic Header Height Script -->
    <script>
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('dashboard-theme', 'light');
                const icon = document.getElementById('theme-icon');
                if (icon) icon.className = 'fas fa-moon';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('dashboard-theme', 'dark');
                const icon = document.getElementById('theme-icon');
                if (icon) icon.className = 'fas fa-sun';
            }
        }

        /* ── Fix Firefox sidebar top position ─────────────────────────── */
        function syncHeaderHeight() {
            var hdr = document.getElementById('dashboard-header');
            if (!hdr) return;
            var h = hdr.getBoundingClientRect().height;
            if (h > 0) {
                document.documentElement.style.setProperty('--header-h', h + 'px');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            syncHeaderHeight();
            // Re-sync on resize (orientation change, zoom, etc.)
            window.addEventListener('resize', syncHeaderHeight);

            // Also sync after fonts/images finish loading
            window.addEventListener('load', syncHeaderHeight);

            const icon = document.getElementById('theme-icon');
            if (icon && document.documentElement.classList.contains('dark')) {
                icon.className = 'fas fa-sun';
            }
        });
    </script>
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
</body>
</html>
