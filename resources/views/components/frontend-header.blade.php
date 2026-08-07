    <!-- Main Navigation -->
    <nav class="sticky top-0 z-50 glass shadow-sm print:hidden bg-white/80 dark:bg-slate-900/80 backdrop-blur-md">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <!-- Hamburger Menu Icon (Mobile) -->
                <button @click="typeof sidebarOpen !== 'undefined' ? sidebarOpen = !sidebarOpen : mobileMenuOpen = true" class="lg:hidden p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition text-slate-600 dark:text-slate-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <a href="/" class="flex items-center space-x-2">
                    @php $siteLogo = \App\Models\Setting::get('site_logo'); @endphp
                    @if($siteLogo)
                        <img src="{{ Storage::url($siteLogo) }}" alt="{{ \App\Models\Setting::get('site_name', 'Zila Seba') }}" class="h-10 md:h-12 w-auto">
                    @else
                        <div class="w-8 h-8 md:w-10 md:h-10 bg-primary rounded-lg flex items-center justify-center text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    @endif
                    <span class="text-xl md:text-2xl font-bold tracking-tight text-slate-800 dark:text-white">{{ \App\Models\Setting::get('site_name', 'Zila Seba') }}</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-2 font-medium text-slate-600 dark:text-slate-300">
                <a href="/zila-hat" class="px-3 py-2 rounded-xl {{ request()->is('zila-hat*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-primary font-bold' : 'hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-primary transition' }}">Zila Hat</a>
                <a href="/marketplace" class="px-3 py-2 rounded-xl {{ request()->is('marketplace*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-primary font-bold' : 'hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-primary transition' }}">Marketplace</a>
                <a href="/services" class="px-3 py-2 rounded-xl {{ request()->is('services*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-primary font-bold' : 'hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-primary transition' }}">Experts</a>
                <a href="/jobs" class="px-3 py-2 rounded-xl {{ request()->is('jobs*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-primary font-bold' : 'hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-primary transition' }}">Jobs</a>
                <a href="/events" class="px-3 py-2 rounded-xl {{ request()->is('events*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-primary font-bold' : 'hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-primary transition' }}">Events</a>
                
                <!-- More Dropdown -->
                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" type="button" class="flex items-center px-3 py-2 rounded-xl {{ request()->is('blood*') || request()->is('krishi-barta*') || request()->is('helicopter-seba*') || request()->is('notices*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-primary font-bold' : 'hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-primary transition' }} focus:outline-none cursor-pointer select-none">
                        <span>More</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute top-full left-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 py-2 z-50 text-slate-700 dark:text-slate-300" x-cloak>
                        <a href="/blood" @click="open = false" class="block px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition">Blood Bank</a>
                        <a href="/krishi-barta" @click="open = false" class="block px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition">Krishi Barta</a>
                        <a href="/info-bd" @click="open = false" class="block px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition">InfoBD</a>
                        <a href="/helicopter-seba" @click="open = false" class="block px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition">Helicopter Seba</a>
                        <a href="/notices" @click="open = false" class="block px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition">Notices</a>
                    </div>
                </div>
            </div>

            <!-- District Selector & Search -->
            <div class="flex items-center space-x-4">
                <button @click="locationModalOpen = true; fetchDivisions()" class="flex items-center space-x-1 bg-slate-100 dark:bg-slate-800 px-4 py-2 rounded-full text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition hidden sm:flex">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-sm font-semibold">{{ session('district_name', 'Select District') }}</span>
                </button>
                
                <a href="/cart" class="relative p-2 text-slate-600 dark:text-slate-300 hover:text-primary transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="absolute top-0 right-0 bg-emergency text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">{{ count((array) session('cart')) }}</span>
                </a>

                @auth
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" type="button" class="flex items-center space-x-2 bg-primary/10 text-primary px-3 sm:px-4 py-2 rounded-xl font-bold hover:bg-primary hover:text-white transition group focus:outline-none cursor-pointer select-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary group-hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="text-sm hidden md:inline">Dashboard</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <!-- Dropdown Menu for Roles/Panels -->
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 py-3 z-50 text-slate-700 dark:text-slate-300" x-cloak>
                            <div class="px-4 pb-2 mb-2 border-b border-slate-100 dark:border-slate-700">
                                <p class="text-[10px] text-slate-400 font-black uppercase tracking-wider">Access Dashboards</p>
                            </div>
                            <a href="/dashboard" @click="open = false" class="flex items-center space-x-2 px-4 py-2.5 text-sm hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition font-bold">
                                <span>👤</span> <span>User Dashboard</span>
                            </a>
                            
                            @if(auth()->user()->user_type === 'merchant' || auth()->user()->hasAnyRole(['merchant', 'martchen']))
                                <a href="/merchant" @click="open = false" class="flex items-center space-x-2 px-4 py-2.5 text-sm hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition font-bold">
                                    <span>🏪</span> <span>Merchant Panel</span>
                                </a>
                            @endif
                            @if(auth()->user()->user_type === 'moderator' || auth()->user()->hasRole('moderator'))
                                <a href="/moderator" @click="open = false" class="flex items-center space-x-2 px-4 py-2.5 text-sm hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition font-bold">
                                    <span>🛡️</span> <span>Moderator Panel</span>
                                </a>
                            @endif
                            @if(auth()->user()->user_type === 'admin' || auth()->user()->hasRole('super_admin') || str_ends_with(auth()->user()->email, '@admin.com'))
                                <a href="/admin" @click="open = false" class="flex items-center space-x-2 px-4 py-2.5 text-sm hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-primary transition font-bold">
                                    <span>⚙️</span> <span>Admin Panel</span>
                                </a>
                            @endif
                            
                            <hr class="border-slate-100 dark:border-slate-700 my-2">
                            <form action="/logout" method="POST" class="block w-full" onsubmit="return confirmLogout(event, this);">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 transition font-bold flex items-center space-x-2 cursor-pointer">
                                    <span>🚪</span> <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login" class="bg-slate-800 text-white px-6 py-2 rounded-xl font-bold hover:bg-slate-900 transition text-sm">Login</a>
                @endauth
            </div>
        </div>
    </nav>
