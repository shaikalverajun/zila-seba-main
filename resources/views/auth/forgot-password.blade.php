@extends('layouts.app')

@section('title', 'পাসওয়ার্ড ভুলে গেছেন? - Zila Seba BD')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');
    .fp-bn { font-family: 'Noto Sans Bengali', sans-serif; }
    .fp-en { font-family: 'Plus Jakarta Sans', sans-serif; }
    @keyframes blobFloat {
        0%, 100% { transform: scale(1); }
        50%       { transform: scale(1.08); }
    }
    .blob-1 { animation: blobFloat 7s ease-in-out infinite; }
    .blob-2 { animation: blobFloat 7s ease-in-out 3.5s infinite; }
    .fp-input { transition: border-color .2s, box-shadow .2s; }
    .fp-input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,.2); }
    .fp-btn { background: linear-gradient(135deg, #10b981, #0d9488, #059669); box-shadow: 0 6px 22px rgba(16,185,129,0.28); transition: all .2s; }
    .fp-btn:hover { box-shadow: 0 10px 30px rgba(16,185,129,0.4); transform: translateY(-1px); }
    .fp-back { color: #64748b; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07); transition: all .2s; }
    .fp-back:hover { color: #10b981; border-color: rgba(16,185,129,0.35); }
</style>

<div class="relative flex items-center justify-center px-4 overflow-hidden bg-slate-900"
     style="min-height: calc(100vh - 110px);">

    <!-- Ambient Blobs -->
    <div class="blob-1 absolute -top-32 -right-32 w-[28rem] h-[28rem] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(16,185,129,0.14) 0%, transparent 70%); filter: blur(60px);"></div>
    <div class="blob-2 absolute -bottom-32 -left-32 w-[24rem] h-[24rem] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(20,184,166,0.12) 0%, transparent 70%); filter: blur(60px);"></div>

    <!-- Card -->
    <div class="relative z-10 w-full" style="max-width: 420px;">
        <div class="relative rounded-3xl overflow-hidden px-7 pt-8 pb-7"
             style="background: rgba(15,23,42,0.85); backdrop-filter: blur(24px); border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 28px 56px rgba(0,0,0,0.6);">

            <!-- Top Accent Line -->
            <div class="absolute top-0 left-0 right-0" style="height: 3px; background: linear-gradient(90deg, #10b981, #14b8a6, #06b6d4);"></div>

            <!-- Icon & Title -->
            <div class="text-center mb-5">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-3"
                     style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(20,184,166,0.08)); border: 1px solid rgba(16,185,129,0.22); box-shadow: 0 6px 20px rgba(16,185,129,0.12);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="#10b981" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h1 class="fp-en text-2xl font-extrabold text-white tracking-tight">Forgot Password?</h1>
                <p class="fp-bn mt-1.5 text-[13px] leading-relaxed px-2" style="color: #94a3b8;">
                    নিবন্ধিত ইমেইল দিন — পাসওয়ার্ড রিসেটের লিংক পাঠিয়ে দেব।
                </p>
            </div>

            <!-- Status & Error Alert -->
            @if (session('status'))
            <div class="fp-bn flex items-start gap-3 p-3.5 rounded-xl mb-4 text-sm font-semibold"
                 style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #6ee7b7;">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="#10b981" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
            @endif

            @if (session('error'))
            <div class="fp-bn flex items-start gap-3 p-3.5 rounded-xl mb-4 text-sm font-semibold"
                 style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); color: #fca5a5;">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="#f87171" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            <!-- Form -->
            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="fp-bn block text-xs font-bold uppercase tracking-wider" style="color: #94a3b8;">ইমেইল ঠিকানা</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" style="color: #475569;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="fp-input w-full pl-11 pr-4 py-3 rounded-xl text-white text-sm font-semibold placeholder-slate-600"
                               style="background: rgba(2,8,23,0.7); border: 1px solid rgba(255,255,255,0.1);"
                               placeholder="your.email@example.com">
                    </div>
                    @error('email')
                    <p class="fp-bn text-xs font-bold mt-1 flex items-center gap-1" style="color: #f87171;">
                        <span>&#9888;</span><span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <button type="submit"
                        class="fp-btn fp-bn w-full font-extrabold py-3.5 px-6 rounded-xl text-white flex items-center justify-center gap-2 whitespace-nowrap text-sm">
                    <span>পাসওয়ার্ড রিসেট লিংক পাঠান</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <!-- Back to Login -->
            <div class="mt-5 pt-4 text-center" style="border-top: 1px solid rgba(255,255,255,0.06);">
                <a href="{{ route('login') }}"
                   class="fp-back fp-bn inline-flex items-center gap-2 text-sm font-semibold px-5 py-2 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    লগইন পেজে ফিরে যান
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
