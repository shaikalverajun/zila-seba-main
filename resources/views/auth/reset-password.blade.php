@extends('layouts.app')

@section('title', 'নতুন পাসওয়ার্ড সেট করুন - Zila Seba BD')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');
    .rp-bn { font-family: 'Noto Sans Bengali', sans-serif; }
    .rp-en { font-family: 'Plus Jakarta Sans', sans-serif; }
    @keyframes blobFloat {
        0%, 100% { transform: scale(1); }
        50%       { transform: scale(1.08); }
    }
    .blob-1 { animation: blobFloat 7s ease-in-out infinite; }
    .blob-2 { animation: blobFloat 7s ease-in-out 3.5s infinite; }
    .rp-input { transition: border-color .2s, box-shadow .2s; }
    .rp-input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,.2); }
    .rp-btn { background: linear-gradient(135deg, #10b981, #0d9488, #059669); box-shadow: 0 6px 22px rgba(16,185,129,0.28); transition: all .2s; }
    .rp-btn:hover { box-shadow: 0 10px 30px rgba(16,185,129,0.4); transform: translateY(-1px); }
    .rp-back { color: #64748b; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07); transition: all .2s; }
    .rp-back:hover { color: #10b981; border-color: rgba(16,185,129,0.35); }
</style>

<div class="relative flex items-center justify-center px-4 py-10 overflow-hidden bg-slate-900"
     style="min-height: calc(100vh - 110px);">

    <!-- Ambient Background Blobs -->
    <div class="blob-1 absolute -top-32 -right-32 w-[28rem] h-[28rem] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(16,185,129,0.15) 0%, transparent 70%); filter: blur(60px);"></div>
    <div class="blob-2 absolute -bottom-32 -left-32 w-[24rem] h-[24rem] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(20,184,166,0.12) 0%, transparent 70%); filter: blur(60px);"></div>

    <!-- Main Container Card -->
    <div class="relative z-10 w-full" style="max-width: 440px;">
        <div class="relative rounded-3xl overflow-hidden px-7 pt-8 pb-7"
             style="background: rgba(15,23,42,0.85); backdrop-filter: blur(24px); border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 28px 56px rgba(0,0,0,0.6);">

            <!-- Top Accent Line -->
            <div class="absolute top-0 left-0 right-0" style="height: 3px; background: linear-gradient(90deg, #10b981, #14b8a6, #06b6d4);"></div>

            <!-- Header Icon & Titles -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-3"
                     style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(20,184,166,0.08)); border: 1px solid rgba(16,185,129,0.22); box-shadow: 0 6px 20px rgba(16,185,129,0.12);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="#10b981" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
                <h1 class="rp-en text-2xl font-extrabold text-white tracking-tight">Set New Password</h1>
                <p class="rp-bn mt-1.5 text-[13px] leading-relaxed px-2" style="color: #94a3b8;">
                    আপনার অ্যাকাউন্টের জন্য একটি নতুন ও নিরাপদ পাসওয়ার্ড লিখুন।
                </p>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
            <div class="rp-bn p-3.5 rounded-xl mb-5 text-xs font-semibold space-y-1"
                 style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); color: #fca5a5;">
                @foreach ($errors->all() as $err)
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="#f87171" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ $err }}</span>
                    </div>
                @endforeach
            </div>
            @endif

            <!-- Reset Password Form -->
            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email (Readonly) -->
                <div>
                    <label class="rp-bn block text-xs font-semibold mb-1.5" style="color: #94a3b8;">
                        ইমেইল ঠিকানা
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" style="color: #475569;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <input type="email" name="email" value="{{ old('email', $email) }}" required readonly
                               class="rp-input w-full pl-10 pr-10 py-3 rounded-xl text-sm font-medium cursor-not-allowed"
                               style="background: rgba(30,41,59,0.7); border: 1px solid rgba(255,255,255,0.08); color: #cbd5e1;">
                        <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none" style="color: #10b981;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- New Password -->
                <div>
                    <label class="rp-bn block text-xs font-semibold mb-1.5" style="color: #cbd5e1;">
                        নতুন পাসওয়ার্ড <span class="text-emerald-400">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" style="color: #64748b;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input type="password" id="new_password" name="password" required autofocus placeholder="••••••••"
                               class="rp-input w-full pl-10 pr-11 py-3 rounded-xl text-sm font-medium text-white placeholder-slate-500"
                               style="background: rgba(30,41,59,0.9); border: 1px solid rgba(255,255,255,0.12);">
                        <button type="button" onclick="toggleVisibility('new_password', 'eye_icon_1')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-emerald-400 transition-colors">
                            <svg id="eye_icon_1" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="rp-bn block text-xs font-semibold mb-1.5" style="color: #cbd5e1;">
                        নতুন পাসওয়ার্ড নিশ্চিত করুন <span class="text-emerald-400">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" style="color: #64748b;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                        <input type="password" id="confirm_password" name="password_confirmation" required placeholder="••••••••"
                               class="rp-input w-full pl-10 pr-11 py-3 rounded-xl text-sm font-medium text-white placeholder-slate-500"
                               style="background: rgba(30,41,59,0.9); border: 1px solid rgba(255,255,255,0.12);">
                        <button type="button" onclick="toggleVisibility('confirm_password', 'eye_icon_2')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-emerald-400 transition-colors">
                            <svg id="eye_icon_2" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Password hint -->
                <div class="rp-bn flex items-center gap-2 p-2.5 rounded-lg text-[11px]" style="background: rgba(255,255,255,0.03); color: #94a3b8; border: 1px solid rgba(255,255,255,0.05);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের এবং অক্ষর ও সংখ্যার সংমিশ্রণে হওয়া বাঞ্ছনীয়।</span>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="rp-bn rp-btn w-full py-3.5 px-4 rounded-xl text-white font-bold text-sm tracking-wide flex items-center justify-center gap-2">
                        <span>পাসওয়ার্ড আপডেট করুন</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Back Link -->
            <div class="mt-6 pt-5 text-center" style="border-top: 1px solid rgba(255,255,255,0.06);">
                <a href="{{ route('login') }}" class="rp-bn rp-back inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>লগইন পেজে ফিরে যান</span>
                </a>
            </div>

        </div>
    </div>
</div>

<script>
    function toggleVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.025 10.025 0 014.122-.963c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m-4.692-4.692a3 3 0 00-4.243-4.243m4.243 4.243L3 3l18 18" />';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
        }
    }
</script>
@endsection
