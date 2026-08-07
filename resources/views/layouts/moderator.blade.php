<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderator Panel - Zila Seba</title>
    @php
        $siteFaviconSetting = \App\Models\Setting::get('site_favicon');
        $favIconUrl = $siteFaviconSetting ? Storage::url($siteFaviconSetting) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $favIconUrl }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $favIconUrl }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* বাংলা টেক্সটের জন্য */
        .font-bangla, [lang="bn"], :lang(bn) { font-family: 'Noto Sans Bengali', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden lg:flex flex-col">
            <div class="p-6">
                <h1 class="text-xl font-bold tracking-tight text-indigo-400">Zila Seba</h1>
                <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-semibold">Moderator Panel</p>
            </div>
            
            <nav class="mt-6 flex-1 px-4 space-y-1">
                <a href="{{ route('moderator.dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('moderator.dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('moderator.marketplace.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('moderator.marketplace.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Marketplace
                </a>
                <a href="{{ route('moderator.donors.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('moderator.donors.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    Blood Donors
                </a>
                <a href="{{ route('moderator.blood-requests.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('moderator.blood-requests.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Blood Requests
                </a>
                <a href="{{ route('moderator.blog.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('moderator.blog.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    District Blog
                </a>
                <a href="{{ route('moderator.notices.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('moderator.notices.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    Notices
                </a>
            </nav>

            <div class="p-6 border-t border-slate-800">
                <form action="{{ route('moderator.logout') }}" method="POST" onsubmit="return confirmLogout(event, this);">
                    @csrf
                    <button type="submit" class="flex items-center text-gray-400 hover:text-white w-full cursor-pointer">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 bg-gray-50 overflow-y-auto">
            <header class="h-16 flex items-center justify-between px-8 bg-white border-b border-gray-200 flex-shrink-0 sticky top-0 z-10">
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ Auth::user()->district?->name ?? 'Zila' }} Moderator
                </h2>
                <div class="flex items-center space-x-4">
                    <div class="flex flex-col items-end">
                        <span class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</span>
                        <span class="text-xs text-gray-500">{{ Auth::user()->email }}</span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff" class="w-10 h-10 rounded-full border-2 border-indigo-100" alt="Avatar">
                </div>
            </header>

            <div class="p-8">
                @yield('content')
            </div>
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
