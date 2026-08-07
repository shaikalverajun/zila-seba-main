<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Panel - Zila Seba</title>
    @php
        $siteFaviconSetting = \App\Models\Setting::get('site_favicon');
        $favIconUrl = $siteFaviconSetting ? Storage::url($siteFaviconSetting) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $favIconUrl }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $favIconUrl }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        /* বাংলা টেক্সটের জন্য */
        .font-bangla, [lang="bn"], :lang(bn) { font-family: 'Noto Sans Bengali', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .sidebar-link.active { background: #4f46e5; color: white; }
    </style>
</head>
<body class="bg-slate-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-72 bg-slate-900 text-white flex flex-col fixed h-full">
            <div class="p-8">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center font-bold text-xl">S</div>
                    <span class="text-xl font-extrabold tracking-tight">Merchant<span class="text-indigo-400">Hub</span></span>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
                <a href="/merchant" class="flex items-center px-4 py-3 {{ request()->is('merchant') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('filament.merchant.resources.products.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('filament.merchant.resources.products.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    My Products
                </a>
                <a href="{{ route('filament.merchant.resources.orders.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('filament.merchant.resources.orders.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span>Orders</span>
                    @php
                        $unreadOrdersCount = auth()->user() ? auth()->user()->unreadNotifications()
                            ->where('type', \App\Notifications\OrderPlacedNotification::class)
                            ->count() : 0;
                    @endphp
                    <span id="merchant-orders-badge" class="ml-auto px-2 py-0.5 text-[10px] font-black bg-rose-500 text-white rounded-full shadow-sm shadow-rose-500/30 {{ $unreadOrdersCount > 0 ? '' : 'hidden' }}">
                        {{ $unreadOrdersCount }}
                    </span>
                </a>
                <a href="{{ route('merchant.support') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('merchant.support') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Help & Support
                </a>
            </nav>

            <div class="p-4 bg-slate-800/50 mt-auto border-t border-slate-800">
                <div class="flex items-center p-3 rounded-xl bg-slate-900">
                    @if(Auth::user()->profile_image)
                        <img src="{{ asset('storage/'.Auth::user()->profile_image) }}" class="w-10 h-10 rounded-lg object-cover mr-3" alt="">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-indigo-500 flex items-center justify-center mr-3 font-bold">{{ substr(Auth::user()->name, 0, 1) }}</div>
                    @endif
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->shop_name ?? 'Merchant' }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-4" onsubmit="return confirmLogout(event, this);">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-400 hover:text-rose-300 transition-colors cursor-pointer">Sign Out</button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-72 p-8">
            @yield('content')
            @include('filament.merchant-notifications')
        </main>
    </div>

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
                    }
                }
            });
            return false;
        }
    </script>
</body>
</html>
