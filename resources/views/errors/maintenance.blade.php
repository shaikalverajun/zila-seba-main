<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Under Maintenance - {{ \App\Models\Setting::get('site_name', 'Zila Seba') }}</title>
    @php
        $siteFaviconSetting = \App\Models\Setting::get('site_favicon');
        $favIconUrl = $siteFaviconSetting ? Storage::url($siteFaviconSetting) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">

    <!-- Google Fonts: Outfit + Hind Siliguri (for clean Bengali text layout) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#059669',
                        secondary: '#10B981',
                    },
                    fontFamily: {
                        sans: ['Hind Siliguri', 'Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body {
            background: radial-gradient(circle at 50% 50%, #f4fdf9 0%, #e6f9f0 100%);
            font-family: 'Hind Siliguri', 'Outfit', sans-serif;
        }

        /* Enforce absolute non-scroll on desktop screens */
        @media (min-width: 768px) {
            body {
                height: 100vh;
                overflow: hidden;
            }
        }
        @media (max-width: 767px) {
            body {
                min-height: 100vh;
                overflow-y: auto;
            }
        }

        /* Dot pattern overlays */
        .dots-pattern {
            position: absolute;
            z-index: 0;
            pointer-events: none;
            opacity: 0.18;
        }

        /* Custom rotation */
        .class-spin-custom {
            animation: spin 8s linear infinite;
        }

        /* Floating mockup window animation */
        @keyframes float-mockup {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }
        .class-float-custom {
            animation: float-mockup 4s ease-in-out infinite;
        }

        /* Wrench wiggle animation */
        @keyframes wrench-wiggle {
            0%, 100% {
                transform: rotate(0deg);
            }
            25% {
                transform: rotate(-12deg);
            }
            75% {
                transform: rotate(12deg);
            }
        }
        .class-wrench-custom {
            animation: wrench-wiggle 2.5s ease-in-out infinite;
            transform-origin: bottom left;
        }
    </style>
</head>
<body class="flex flex-col justify-between p-4 md:p-6 text-slate-800 antialiased relative h-screen overflow-hidden">
    
    <!-- Visual background blobs simulating the curves in the corners -->
    <div class="absolute -top-32 -left-32 w-80 h-80 rounded-full bg-emerald-100/20 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 rounded-full bg-emerald-100/20 blur-3xl pointer-events-none"></div>

    <!-- Vector dot decorations matching layout -->
    <div class="dots-pattern top-8 right-8 hidden sm:block">
        <svg width="50" height="50" viewBox="0 0 80 80">
            <g fill="#10B981">
                @for($r = 0; $r < 5; $r++)
                    @for($c = 0; $c < 5; $c++)
                        <circle cx="{{ 8 + $c * 16 }}" cy="{{ 8 + $r * 16 }}" r="2" />
                    @endfor
                @endfor
            </g>
        </svg>
    </div>
    <div class="dots-pattern bottom-24 left-8 hidden sm:block">
        <svg width="50" height="50" viewBox="0 0 80 80">
            <g fill="#10B981">
                @for($r = 0; $r < 5; $r++)
                    @for($c = 0; $c < 5; $c++)
                        <circle cx="{{ 8 + $c * 16 }}" cy="{{ 8 + $r * 16 }}" r="2" />
                    @endfor
                @endfor
            </g>
        </svg>
    </div>

    @php
        $logoPath = \App\Models\Setting::get('site_logo');

        $title = \App\Models\Setting::get('maintenance_title', 'আমরা সাময়িকভাবে রক্ষণাবেক্ষণের কাজে ব্যস্ত');
        if ($title === 'Under Maintenance' || str_contains(strtolower($title), 'maintenance mood')) {
            $title = 'আমরা সাময়িকভাবে রক্ষণাবেক্ষণের কাজে ব্যস্ত';
        }

        $message = \App\Models\Setting::get('maintenance_message', 'আরও উন্নত, দ্রুত ও নিরাপদ সেবা প্রদানের জন্য সিস্টেম আপডেট চলছে।');
        if (str_contains($message, 'unavailable') || str_contains($message, 'online') || str_contains(strtolower($message), 'kisu din pora')) {
            $message = 'আরও উন্নত, দ্রুত ও নিরাপদ সেবা প্রদানের জন্য সিস্টেম আপডেট চলছে।';
        }

        $endTime = \App\Models\Setting::get('maintenance_end_time');
        $formattedEndTime = null;
        if ($endTime) {
            try {
                $formattedEndTime = \Carbon\Carbon::parse($endTime)->locale('bn')->translatedFormat('d F Y • \র\া\ত h:i');
            } catch(\Exception $e) {
                $formattedEndTime = \Carbon\Carbon::parse($endTime)->format('d M, Y | h:i A');
            }
        }

        $email = \App\Models\Setting::get('maintenance_contact_email') ?: \App\Models\Setting::get('support_email');
        $phone = \App\Models\Setting::get('maintenance_contact_phone') ?: \App\Models\Setting::get('support_phone');
        $supportLink = \App\Models\Setting::get('maintenance_support_link');
        $siteName = \App\Models\Setting::get('site_name', 'Zila Seba');
    @endphp

    {{-- ── TOP-LEFT MAIN SITE LOGO ── --}}
    <a href="/" class="absolute top-4 left-4 md:top-6 md:left-8 flex items-center space-x-2 z-30 hover:opacity-90 active:scale-95 transition-all duration-200 group">
        @if($logoPath)
            <img src="{{ Storage::url($logoPath) }}" alt="{{ $siteName }}" class="h-10 md:h-12 w-auto object-contain transition-transform group-hover:scale-105 duration-300">
        @else
            <div class="w-8 h-8 md:w-10 md:h-10 bg-primary rounded-lg flex items-center justify-center text-white shadow-lg transition-transform group-hover:scale-105 duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
        @endif
        <span class="text-xl md:text-2xl font-bold tracking-tight text-slate-800">{{ \App\Models\Setting::get('site_name', 'Zila Seba') }}</span>
    </a>

    <!-- Empty top spacer to balance layout -->
    <div class="hidden md:block h-6"></div>

    {{-- ── CENTRAL PREMIUM CARD CONTAINER ── --}}
    <main class="w-full max-w-xl mx-auto flex flex-col items-center justify-center z-10 py-4 min-h-0 flex-1">
        
        <!-- White shadow-card container -->
        <div class="bg-white border border-slate-100/90 rounded-[2.5rem] shadow-[0_20px_50px_rgba(5,150,105,0.05)] px-6 py-6 md:px-10 md:py-8 w-full flex flex-col items-center text-center">
            
            <!-- SVG illustration representing the gears/wrench browser mockup -->
            <div class="relative w-40 h-24 flex items-center justify-center mb-5">
                <!-- Glow background circle -->
                <div class="absolute inset-0 bg-gradient-to-tr from-emerald-100 to-teal-50 rounded-full blur-2xl opacity-90 pointer-events-none scale-125"></div>
                
                <!-- Browser mockup frame -->
                <div class="relative w-32 h-18 bg-white border border-slate-100 rounded-2xl shadow-[0_8px_30px_rgba(0,0,0,0.02)] p-2 flex flex-col justify-between z-10 class-float-custom">
                    <!-- Browser header dots -->
                    <div class="flex gap-1 border-b border-slate-50 pb-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    </div>
                    <!-- Gear in center -->
                    <div class="flex-1 flex items-center justify-center pb-0.5">
                        <svg class="w-8 h-8 text-emerald-600 class-spin-custom" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.43 12.98c.04-.32.07-.64.07-.98s-.03-.66-.07-.98l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1c-.52-.4-1.08-.73-1.69-.98l-.38-2.65C14.46 2.18 14.25 2 14 2h-4c-.25 0-.46.18-.49.42l-.38 2.65c-.61.25-1.17.59-1.69.98l-2.49-1c-.23-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.04.32-.07.65-.07.98s.03.66.07.98l-2.11 1.65c-.19.15-.24.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1c.52.4 1.08.73 1.69.98l.38 2.65c.03.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.59 1.69-.98l2.49 1c.23.09.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.65zM12 15.5c-1.93 0-3.5-1.57-3.5-3.5s1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5-1.57 3.5-3.5 3.5z"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Overlapping circular wrench badge -->
                <div class="absolute bottom-1 right-2 w-8 h-8 bg-emerald-500 rounded-full border-[3px] border-white shadow flex items-center justify-center text-white z-20 class-wrench-custom">
                    <i class="fa-solid fa-wrench text-[9px]"></i>
                </div>
            </div>

            <!-- Heading -->
            <h1 class="text-xl sm:text-2xl md:text-[26px] font-black text-slate-800 tracking-tight mb-2 leading-tight">
                {{ $title }}
            </h1>
            
            <!-- Divider strip -->
            <div class="w-10 h-1 bg-emerald-500 rounded-full mx-auto mb-3.5"></div>

            <!-- Sub-description -->
            <p class="text-slate-500 text-xs sm:text-sm font-bold max-w-sm mx-auto leading-relaxed mb-4.5 whitespace-pre-line">
                {{ $message }}
            </p>

            <!-- Countdown Timer -->
            @if($endTime)
            <div class="flex items-center justify-center gap-2.5 py-0.5 mb-3.5" id="countdown-section">
                <!-- Days -->
                <div class="flex flex-col items-center">
                    <div class="bg-slate-50/50 hover:bg-white border border-slate-100 rounded-xl w-11 h-11 sm:w-13 sm:h-13 flex items-center justify-center shadow-sm transition-all duration-300">
                        <span class="text-base sm:text-lg font-black text-slate-800 font-mono tracking-tight" id="days">00</span>
                    </div>
                    <span class="text-[8px] sm:text-[9.5px] font-bold text-slate-400 mt-1">দিন</span>
                </div>
                <span class="text-xs font-bold text-slate-300 pb-4.5">:</span>
                <!-- Hours -->
                <div class="flex flex-col items-center">
                    <div class="bg-slate-50/50 hover:bg-white border border-slate-100 rounded-xl w-11 h-11 sm:w-13 sm:h-13 flex items-center justify-center shadow-sm transition-all duration-300">
                        <span class="text-base sm:text-lg font-black text-slate-800 font-mono tracking-tight" id="hours">00</span>
                    </div>
                    <span class="text-[8px] sm:text-[9.5px] font-bold text-slate-400 mt-1">ঘণ্টা</span>
                </div>
                <span class="text-xs font-bold text-slate-300 pb-4.5">:</span>
                <!-- Minutes -->
                <div class="flex flex-col items-center">
                    <div class="bg-slate-50/50 hover:bg-white border border-slate-100 rounded-xl w-11 h-11 sm:w-13 sm:h-13 flex items-center justify-center shadow-sm transition-all duration-300">
                        <span class="text-base sm:text-lg font-black text-slate-800 font-mono tracking-tight" id="minutes">00</span>
                    </div>
                    <span class="text-[8px] sm:text-[9.5px] font-bold text-slate-400 mt-1">মিনিট</span>
                </div>
                <span class="text-xs font-bold text-slate-300 pb-4.5">:</span>
                <!-- Seconds -->
                <div class="flex flex-col items-center">
                    <div class="bg-slate-50/50 hover:bg-white border border-emerald-500/20 rounded-xl w-11 h-11 sm:w-13 sm:h-13 flex items-center justify-center shadow-sm shadow-emerald-500/5 transition-all duration-300">
                        <span class="text-base sm:text-lg font-black text-emerald-600 font-mono tracking-tight" id="seconds">00</span>
                    </div>
                    <span class="text-[8px] sm:text-[9.5px] font-bold text-emerald-600 mt-1">সেকেন্ড</span>
                </div>
            </div>
            @endif

            <!-- Unified support info floating block inside card -->
            <div class="relative mt-8 pt-7 pb-4 px-4 bg-gradient-to-br from-white/95 to-[#F8FAF9]/95 border border-slate-200/40 rounded-[2rem] shadow-[0_12px_32px_rgba(0,0,0,0.015)] w-full">
                <!-- Reopen Details (Centered and overlapping the top border) -->
                @if($formattedEndTime)
                <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 inline-flex items-center gap-1.5 text-[9.5px] sm:text-[10.5px] text-emerald-700 bg-gradient-to-r from-[#E6F9F0] to-[#F0FDF4] border border-emerald-200/60 rounded-full px-4.5 py-1.5 font-black shadow-[0_4px_12px_rgba(5,150,105,0.06)] whitespace-nowrap z-10">
                    <i class="fa-regular fa-clock text-emerald-500 animate-pulse text-[10px]"></i>
                    <span>পুনরায় চালু হবে: <strong class="font-extrabold text-emerald-800">{{ $formattedEndTime }}</strong></span>
                </div>
                @endif

                <div class="flex items-center justify-between gap-1 sm:gap-2">
                    <!-- Phone Support -->
                    @if($phone)
                    <a href="tel:{{ $phone }}" class="flex-1 flex items-center justify-center gap-2.5 py-2 px-1.5 sm:px-3 hover:bg-emerald-500/5 rounded-2xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 group">
                        <div class="w-8 h-8 sm:w-9.5 sm:h-9.5 bg-gradient-to-tr from-emerald-50 to-teal-50/50 border border-emerald-100/40 text-emerald-600 rounded-full flex items-center justify-center shadow-sm flex-shrink-0 group-hover:bg-gradient-to-tr group-hover:from-emerald-500 group-hover:to-teal-400 group-hover:text-white group-hover:scale-105 group-hover:rotate-12 transition-all duration-300">
                            <i class="fa-solid fa-phone text-[11px] sm:text-xs"></i>
                        </div>
                        <div class="text-left leading-tight">
                            <span class="text-[10px] sm:text-[13px] font-bold text-slate-800 tracking-tight block group-hover:text-emerald-600 transition-colors duration-200">{{ $phone }}</span>
                            <span class="text-slate-400 text-[8.5px] sm:text-[9.5px] font-bold block mt-0.5 sm:mt-1">কল করুন</span>
                        </div>
                    </a>
                    @endif

                    <!-- Divider -->
                    @if($phone && $email)
                    <div class="w-px h-10 bg-gradient-to-b from-transparent via-slate-200/60 to-transparent self-center"></div>
                    @endif

                    <!-- Email Support -->
                    @if($email)
                    <a href="mailto:{{ $email }}" class="flex-1 flex items-center justify-center gap-2.5 py-2 px-1.5 sm:px-3 hover:bg-emerald-500/5 rounded-2xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 group">
                        <div class="w-8 h-8 sm:w-9.5 sm:h-9.5 bg-gradient-to-tr from-emerald-50 to-teal-50/50 border border-emerald-100/40 text-emerald-600 rounded-full flex items-center justify-center shadow-sm flex-shrink-0 group-hover:bg-gradient-to-tr group-hover:from-emerald-500 group-hover:to-teal-400 group-hover:text-white group-hover:scale-105 group-hover:rotate-12 transition-all duration-300">
                            <i class="fa-solid fa-envelope text-[11px] sm:text-xs"></i>
                        </div>
                        <div class="text-left leading-tight">
                            <span class="text-[10px] sm:text-[13px] font-bold text-slate-800 tracking-tight block group-hover:text-emerald-600 transition-colors duration-200">{{ $email }}</span>
                            <span class="text-slate-400 text-[8.5px] sm:text-[9.5px] font-bold block mt-0.5 sm:mt-1">ইমেইল করুন</span>
                        </div>
                    </a>
                    @endif
                </div>
                
                <!-- Bottom text inside contact block -->
                <div class="flex items-center justify-center gap-1.5 text-slate-400 text-[9.5px] sm:text-[10px] font-bold mt-3.5 pt-3.5 border-t border-slate-200/50">
                    <i class="fa-solid fa-headset text-emerald-500 text-[10.5px]"></i>
                    <span>আমাদের টিম আপনার প্রশ্নের উত্তর দিতে প্রস্তুত।</span>
                </div>
            </div>
        </div>
    </main>

    {{-- ── FOOTER ── --}}
    <footer class="w-full text-center pb-2 z-10 flex-shrink-0">
        <div class="flex items-center justify-center gap-1 text-[9.5px] sm:text-[10px] text-slate-500 font-bold">
            <span class="text-emerald-500">💚</span>
            <span>ধন্যবাদ আমাদের সাথে থাকার জন্য</span>
        </div>
    </footer>

    <!-- Real-time Countdown Timer Script -->
    @if($endTime)
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const endTimeStr = "{{ \Carbon\Carbon::parse($endTime)->toIso8601String() }}";
            if (!endTimeStr) return;

            const targetDate = new Date(endTimeStr).getTime();

            const updateTimer = () => {
                const now = new Date().getTime();
                const difference = targetDate - now;

                if (difference <= 0) {
                    const section = document.getElementById('countdown-section');
                    if (section) {
                        section.innerHTML = `
                            <div class="px-4 py-2 bg-emerald-50 border border-emerald-500/30 rounded-xl flex items-center gap-1">
                                <span class="text-base">🚀</span>
                                <span class="text-[9px] font-extrabold text-emerald-600">ওয়েবসাইট পুনরায় চালু হচ্ছে...</span>
                            </div>
                        `;
                    }
                    setTimeout(() => { window.location.reload(); }, 1500);
                    return;
                }

                const days = Math.floor(difference / (1000 * 60 * 60 * 24));
                const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((difference % (1000 * 60)) / 1000);

                const daysEl = document.getElementById('days');
                const hoursEl = document.getElementById('hours');
                const minsEl = document.getElementById('minutes');
                const secsEl = document.getElementById('seconds');

                if (daysEl) daysEl.innerText = String(days).padStart(2, '0');
                if (hoursEl) hoursEl.innerText = String(hours).padStart(2, '0');
                if (minsEl) minsEl.innerText = String(minutes).padStart(2, '0');
                if (secsEl) secsEl.innerText = String(seconds).padStart(2, '0');
            };

            updateTimer();
            setInterval(updateTimer, 1000);
        });
    </script>
    @endif

    {{-- ── FLOATING LIVE CHAT WIDGET ── --}}
    @if($supportLink)
    <div class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-50 group">
        <!-- Pulse effect ring -->
        <span class="absolute inset-0 rounded-full bg-emerald-500/30 animate-ping pointer-events-none scale-110"></span>
        
        <!-- Live Chat Button -->
        <a href="{{ $supportLink }}" target="_blank" class="relative w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-tr from-emerald-600 to-teal-500 text-white rounded-full flex items-center justify-center shadow-[0_8px_30px_rgba(5,150,105,0.3)] hover:shadow-[0_12px_40px_rgba(5,150,105,0.45)] hover:scale-105 active:scale-95 transition-all duration-300 z-10">
            <i class="fa-solid fa-comments text-lg sm:text-xl"></i>
        </a>
        
        <!-- Tooltip Label -->
        <div class="absolute right-14 sm:right-16 top-1/2 -translate-y-1/2 bg-slate-900/95 backdrop-blur-sm text-white text-[10px] sm:text-[11px] font-bold px-3 py-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-300 pointer-events-none whitespace-nowrap shadow-lg translate-x-2 group-hover:translate-x-0">
            💬 সরাসরি চ্যাট করুন
        </div>
    </div>
    @endif
</body>
</html>
