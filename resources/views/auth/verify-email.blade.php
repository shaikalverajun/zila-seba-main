<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Email Verification - {{ \App\Models\Setting::get('site_name', 'Zila Seba') }}</title>
    @php
        $siteFaviconSetting = \App\Models\Setting::get('site_favicon');
        $favIconUrl = $siteFaviconSetting ? Storage::url($siteFaviconSetting) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#10b981', dark: '#0d9488' },
                    fontFamily: { sans: ['Outfit', 'sans-serif'] }
                }
            }
        }
    </script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html {
            min-height: 100%;
        }

        body {
            font-family: 'Hind Siliguri', 'Outfit', sans-serif;
            background-color: #f1f5f9;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 22px 22px;
            /* Firefox-safe centering: min-height + flex, no overflow:hidden */
            min-height: 100vh;
            min-height: 100dvh; /* modern browsers including Firefox */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .page-wrapper {
            width: 100%;
            max-width: 860px;
        }

        .card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.07), 0 4px 12px rgba(0,0,0,0.04);
            border: 1px solid #f1f5f9;
            overflow: hidden;
            display: flex;
            flex-direction: row;
            min-height: 420px;
        }

        .left-column {
            width: 50%;
            border-right: 1px solid #f1f5f9;
            display: flex;
        }

        .right-column {
            width: 50%;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .page-wrapper { max-width: 420px; }
            .card { flex-direction: column; min-height: unset; }
            .left-column { display: none !important; }
            .right-column { width: 100%; }
        }

        /* OTP input boxes */
        .otp-digit-input {
            width: 2.9rem;
            height: 3.2rem;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 800;
            border: 2px solid #e2e8f0;
            background: #ffffff;
            border-radius: 12px;
            transition: all 0.22s ease;
            color: #0f172a;
            font-family: 'Outfit', monospace;
        }
        .otp-digit-input:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 4px rgba(13,148,136,0.12);
            outline: none;
        }
        .otp-digit-input.filled {
            border-color: #10b981;
            background: #f0fdf4;
        }
        .bn { font-family: 'Hind Siliguri', sans-serif; }
    </style>
</head>
<body>
    <div class="page-wrapper">

        <!-- Main Two-Column Card -->
        <div class="card">
            
            <!-- LEFT COLUMN: Illustration + Description (Desktop only) -->
            <div class="left-column" style="padding:28px 28px; flex-direction:column; align-items:center; justify-content:center; text-align:center; background:white;">
                
                <!-- SVG Illustration -->
                <div style="width:150px; height:150px; margin-bottom:14px; position:relative;">
                    <svg viewBox="0 0 200 200" style="width:100%; height:100%;">
                        <path d="M25 130 Q45 160 65 140 T 100 125" stroke="#cbd5e1" stroke-width="2.5" stroke-dasharray="5 4" fill="none"/>
                        <polygon points="20,128 42,118 34,140" fill="#10b981" opacity="0.65"/>
                        <rect x="32" y="72" width="136" height="92" rx="14" fill="#a7f3d0" opacity="0.5"/>
                        <polygon points="32,72 100,118 168,72" fill="#34d399" opacity="0.5"/>
                        <path d="M73,72 L73,106 C73,128 100,140 100,140 C100,140 127,128 127,106 L127,72 Z" fill="#0d9488"/>
                        <path d="M88,91 L88,84 A12 12 0 0 1 112,84 L112,91" stroke="white" stroke-width="3" fill="none" stroke-linecap="round"/>
                        <rect x="86" y="91" width="28" height="20" rx="5" fill="white"/>
                        <circle cx="100" cy="103" r="3.5" fill="#0d9488"/>
                        <circle cx="143" cy="126" r="11" fill="#10b981"/>
                        <path d="M138,126 L142,130 L150,120" stroke="white" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
                
                <h1 class="bn" style="font-size:1.5rem; font-weight:700; color:#0f172a; line-height:1.3; margin-bottom:8px;">ইমেল ভেরিফিকেশন</h1>
                
                <p class="bn" style="font-size:0.8rem; color:#64748b; line-height:1.6; max-width:240px; margin-bottom:16px;">
                    আমরা আপনার ইমেল ঠিকানায় ৬ সংখ্যার একটি ওটিপি (OTP) কোড পাঠিয়েছি। কোডটি ডানে বসিয়ে ভেরিফিকেশন সম্পন্ন করুন।
                </p>

                <!-- Status message -->
                @if (session('status'))
                    <div class="bn" style="display:flex; align-items:center; gap:8px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:10px 12px; text-align:left; max-width:260px;">
                        <div style="width:22px; height:22px; background:#10b981; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="white"><path d="M2 6 L5 9 L10 3" stroke="white" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
                        </div>
                        <span style="font-size:0.72rem; font-weight:600; color:#166534; line-height:1.5;">{{ session('status') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bn" style="display:flex; align-items:center; gap:8px; background:#fef2f2; border:1px solid #fecaca; border-radius:12px; padding:10px 12px; text-align:left; max-width:260px;">
                        <div style="width:22px; height:22px; background:#ef4444; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-weight:900; color:white; font-size:12px;">!</div>
                        <span style="font-size:0.72rem; font-weight:600; color:#991b1b; line-height:1.5;">{{ session('error') }}</span>
                    </div>
                @endif
            </div>

            <!-- RIGHT COLUMN: OTP Form -->
            <div class="right-column" style="padding:28px 32px; display:flex; flex-direction:column; align-items:center; justify-content:center; background:white;">
                
                <div style="width:100%; max-width:300px;">

                    <!-- Envelope icon small -->
                    <div style="width:38px; height:38px; border-radius:50%; background:#ecfdf5; display:flex; align-items:center; justify-content:center; margin:0 auto 10px;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:18px; height:18px;" fill="none" viewBox="0 0 24 24" stroke="#0d9488" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <div style="text-align:center; margin-bottom:14px;">
                        <p class="bn" style="font-size:0.65rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.12em; margin-bottom:5px;">ইমেল ঠিকানা</p>
                        @if(session('email') || session('verification_email'))
                            <span class="bn" style="font-size:0.75rem; font-weight:700; color:#0d9488; background:#f0fdf4; border:1px solid #d1fae5; padding:3px 12px; border-radius:100px; display:inline-block; max-width:240px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                {{ session('email') ?? session('verification_email') }}
                            </span>
                        @endif
                    </div>

                    <!-- OTP Form -->
                    <form action="{{ route('verification.verify') }}" method="POST" id="otp-form">
                        @csrf
                        <input type="hidden" name="code" id="hidden-otp-code">

                        <div style="margin-bottom:14px;">
                            <p class="bn" style="font-size:0.65rem; font-weight:700; color:#64748b; text-align:center; margin-bottom:10px; letter-spacing:0.05em;">
                                🔒 ইমেল থেকে ৬ সংখ্যার কোডটি দিন
                            </p>
                            
                            <div id="otp-inputs-container" style="display:flex; justify-content:center; gap:8px;">
                                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric" class="otp-digit-input" required autofocus>
                                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric" class="otp-digit-input" required>
                                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric" class="otp-digit-input" required>
                                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric" class="otp-digit-input" required>
                                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric" class="otp-digit-input" required>
                                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric" class="otp-digit-input" required>
                            </div>

                            @error('code')
                                <p class="bn" style="color:#ef4444; font-size:0.7rem; font-weight:700; text-align:center; margin-top:6px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="bn" style="width:100%; background:linear-gradient(135deg, #10b981, #0d9488); color:white; font-weight:800; font-size:0.85rem; padding:13px 16px; border-radius:14px; border:none; cursor:pointer; box-shadow:0 6px 20px rgba(13,148,136,0.25); transition:all 0.2s; display:flex; align-items:center; justify-content:center; gap:6px;">
                            <span>ভেরিফাই করুন</span>
                            <span>→</span>
                        </button>
                    </form>

                    <!-- Timer Banner -->
                    <div style="margin-top:12px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:9px 14px; display:flex; align-items:center; justify-content:center; gap:6px;">
                        <span style="font-size:13px;">🕒</span>
                        <span class="bn" style="font-size:0.72rem; color:#64748b; font-weight:600;">কোডের মেয়াদ শেষ হবে:</span>
                        <span id="timer" style="font-size:0.75rem; font-weight:800; color:#0d9488; font-family:'Outfit', monospace;">02:00</span>
                        <span class="bn" style="font-size:0.72rem; color:#64748b; font-weight:600;">মিনিট</span>
                    </div>

                    <!-- Divider + Resend -->
                    <div style="margin-top:14px; padding-top:12px; border-top:1px solid #f1f5f9; text-align:center;">
                        <p class="bn" style="font-size:0.68rem; color:#94a3b8; font-weight:600; margin-bottom:6px;">অথবা</p>
                        <form action="{{ route('verification.resend') }}" method="POST" id="resend-form" style="display:inline;">
                            @csrf
                            <div style="display:flex; align-items:center; justify-content:center; gap:6px;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                                <span id="countdown-wrapper" class="bn" style="font-size:0.72rem; color:#94a3b8; font-weight:600;">
                                    কোড পাননি? আবার পাঠান
                                </span>
                                <button type="submit" id="resend-btn" class="bn" style="display:none; font-size:0.72rem; font-weight:800; color:#0d9488; background:none; border:none; cursor:pointer; text-decoration:underline;">
                                    কোড পাননি? আবার পাঠান
                                </button>
                            </div>
                        </form>
                        
                        <a href="{{ route('login') }}" class="bn" style="display:inline-block; margin-top:8px; font-size:0.68rem; color:#94a3b8; font-weight:600; text-decoration:none;">
                            ← লগইন পেজে ফিরুন
                        </a>
                    </div>

                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="text-align:center; margin-top:10px; display:flex; align-items:center; justify-content:center; gap:5px;">
            <span style="font-size:13px;">🛡️</span>
            <span class="bn" style="font-size:0.68rem; color:#94a3b8; font-weight:600;">আপনার তথ্য সম্পূর্ণ নিরাপদ এবং গোপনীয়</span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('otp-inputs-container');
            const inputs = container.querySelectorAll('.otp-digit-input');
            const hiddenInput = document.getElementById('hidden-otp-code');
            const form = document.getElementById('otp-form');

            inputs.forEach((input, index) => {
                input.addEventListener('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    if (this.value.length === 1) {
                        this.classList.add('filled');
                        if (index < inputs.length - 1) inputs[index + 1].focus();
                    } else {
                        this.classList.remove('filled');
                    }
                    combineOtp();
                });

                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Backspace') {
                        if (this.value.length === 0 && index > 0) {
                            inputs[index - 1].focus();
                            inputs[index - 1].value = '';
                            inputs[index - 1].classList.remove('filled');
                            combineOtp();
                        } else {
                            this.classList.remove('filled');
                        }
                    }
                });

                input.addEventListener('paste', function (e) {
                    e.preventDefault();
                    const data = e.clipboardData.getData('text').trim();
                    if (/^[0-9]{6}$/.test(data)) {
                        inputs.forEach((inp, i) => {
                            inp.value = data[i];
                            inp.classList.add('filled');
                        });
                        inputs[inputs.length - 1].focus();
                        combineOtp();
                    }
                });
            });

            function combineOtp() {
                hiddenInput.value = Array.from(inputs).map(i => i.value).join('');
            }

            form.addEventListener('submit', function (e) {
                combineOtp();
                if (hiddenInput.value.length !== 6) {
                    e.preventDefault();
                    alert('অনুগ্রহ করে ৬ সংখ্যার ওটিপি কোডটি সম্পূর্ণ করুন।');
                }
            });

            // Countdown Timer
            let t = 120;
            const timerEl = document.getElementById('timer');
            const countdownWrapper = document.getElementById('countdown-wrapper');
            const resendBtn = document.getElementById('resend-btn');

            const iv = setInterval(() => {
                t--;
                const m = Math.floor(t / 60).toString().padStart(2, '0');
                const s = (t % 60).toString().padStart(2, '0');
                timerEl.textContent = `${m}:${s}`;
                if (t <= 0) {
                    clearInterval(iv);
                    countdownWrapper.style.display = 'none';
                    resendBtn.style.display = 'inline';
                }
            }, 1000);
        });
    </script>
</body>
</html>
