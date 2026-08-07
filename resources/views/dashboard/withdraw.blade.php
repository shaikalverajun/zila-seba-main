@extends('layouts.dashboard')

@section('title', 'Withdraw Funds — Zila Seba')

@section('dashboard_content')
<div class="space-y-8" x-data="withdrawPage()" x-init="init()">

    {{-- ═══════════════════════════════════════════
         SUCCESS POPUP (submit)
    ═══════════════════════════════════════════ --}}
    <div x-show="showSubmitPopup"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display:none"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-10 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-t-3xl"></div>
            <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-emerald-500 checkmark-animate" viewBox="0 0 52 52" fill="none">
                    <circle cx="26" cy="26" r="25" stroke="#10b981" stroke-width="2" fill="none"/>
                    <path class="checkmark-path" stroke="#10b981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" d="M14 27l8 8 16-16"/>
                </svg>
            </div>
            <h3 class="text-2xl font-black text-slate-800 mb-3">Request Submitted!</h3>
            <p class="text-slate-500 leading-relaxed mb-6">Your withdraw request has been received. Payment will be sent within <strong class="text-emerald-600">3 hours</strong>.</p>
            <div class="text-xs text-slate-400 mb-6">Auto-closing in <span x-text="popupCountdown"></span>s…</div>
            <button @click="showSubmitPopup = false" class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold py-3 rounded-xl hover:opacity-90 transition">
                Got It!
            </button>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         APPROVAL POPUP (realtime)
    ═══════════════════════════════════════════ --}}
    <div x-show="showApprovalPopup"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display:none"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-10 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-green-400 to-emerald-500 rounded-t-3xl"></div>
            <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                <svg class="w-10 h-10 text-green-500" viewBox="0 0 52 52" fill="none">
                    <circle cx="26" cy="26" r="25" stroke="#22c55e" stroke-width="2" fill="#f0fdf4"/>
                    <path stroke="#22c55e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" d="M14 27l8 8 16-16"/>
                </svg>
            </div>
            <h3 class="text-2xl font-black text-slate-800 mb-3">Payment Sent!</h3>
            <p class="text-slate-500 leading-relaxed mb-4">Your withdraw request has been <strong class="text-green-600">approved</strong> and payment has been sent.</p>
            <div x-show="approvalAmount" class="bg-green-50 border border-green-100 rounded-2xl py-3 px-6 mb-6">
                <p class="text-2xl font-black text-green-600">৳<span x-text="approvalAmount"></span></p>
                <p class="text-xs text-green-500 mt-1" x-show="approvalTxnId">Txn: <span x-text="approvalTxnId"></span></p>
            </div>
            <button @click="showApprovalPopup = false; window.location.reload()" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold py-3 rounded-xl hover:opacity-90 transition">
                Awesome, Thanks!
            </button>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         HEADER BANNER
    ═══════════════════════════════════════════ --}}
    <div class="bg-gradient-to-tr from-slate-900 via-slate-800 to-teal-900 p-8 rounded-[2rem] text-white shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-72 h-72 bg-teal-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/4"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-teal-500/20 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-black tracking-tight">Withdraw Funds</h1>
                </div>
                <p class="text-slate-400 text-sm">Request a payout to your bKash, Nagad, Rocket, or Bank account.</p>
            </div>
            <div class="text-right">
                <p class="text-slate-400 text-xs uppercase tracking-widest mb-1">Total Approved</p>
                <p class="text-3xl font-black text-emerald-400">৳{{ number_format($stats['total_withdrawn'], 0) }}</p>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         STATS CARDS
    ═══════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm hover:shadow-md transition">
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2 flex items-center space-x-1">
                <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                </svg>
                <span>Approved</span>
            </p>
            <h3 class="text-2xl font-black text-emerald-600">৳{{ number_format($stats['total_withdrawn'], 0) }}</h3>
        </div>
        <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm hover:shadow-md transition">
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2 flex items-center space-x-1">
                <svg class="w-3.5 h-3.5 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                </svg>
                <span>Pending</span>
            </p>
            <h3 class="text-2xl font-black text-amber-500">৳{{ number_format($stats['total_pending'], 0) }}</h3>
        </div>
        <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm hover:shadow-md transition">
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2 flex items-center space-x-1">
                <svg class="w-3.5 h-3.5 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>Rejected</span>
            </p>
            <h3 class="text-2xl font-black text-rose-500">৳{{ number_format($stats['total_rejected'], 0) }}</h3>
        </div>
        <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm hover:shadow-md transition">
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2 flex items-center space-x-1">
                <svg class="w-3.5 h-3.5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <span>Last Payout</span>
            </p>
            <h3 class="text-sm font-black text-slate-700 leading-tight">
                @if($stats['last_withdraw'])
                    {{ \Carbon\Carbon::parse($stats['last_withdraw'])->format('d M Y') }}
                @else
                    —
                @endif
            </h3>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- ═══════════════════════════════════════════
             WITHDRAW FORM / PROCESSING BANNER
        ═══════════════════════════════════════════ --}}
        <div>
            @if($activeLock)
                {{-- PROCESSING MODE --}}
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-200 rounded-3xl p-8 text-center">
                    <div class="w-20 h-20 mx-auto mb-6 relative">
                        <svg class="w-20 h-20 -rotate-90" viewBox="0 0 80 80">
                            <circle cx="40" cy="40" r="36" fill="none" stroke="#fde68a" stroke-width="6"/>
                            <circle cx="40" cy="40" r="36" fill="none" stroke="#f59e0b" stroke-width="6"
                                    stroke-dasharray="226" stroke-dashoffset="56" stroke-linecap="round"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-8 h-8 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-black text-amber-800 mb-2">Processing…</h3>
                    <p class="text-amber-700 text-sm mb-6">Your request is being processed. Please wait <strong>3 hours</strong> for payment.</p>
                    <div class="bg-white border border-amber-200 rounded-2xl p-4 mb-4">
                        <p class="text-xs text-amber-600 font-bold uppercase tracking-widest mb-2">Time Remaining</p>
                        <p class="text-3xl font-black text-amber-600 font-mono" id="countdown-display" x-text="countdownDisplay">--:--:--</p>
                    </div>
                    <p class="text-xs text-amber-600">Amount: <strong>৳{{ number_format($activeLock->amount, 0) }}</strong> via <strong>{{ ucfirst($activeLock->payment_method) }}</strong></p>
                    <p class="text-xs text-amber-500 mt-1">Account: {{ $activeLock->payment_details }}</p>
                </div>
            @else
                {{-- WITHDRAW FORM --}}
                <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
                    <div class="bg-gradient-to-r from-teal-600 to-emerald-600 p-6">
                        <h2 class="text-white font-black text-lg">New Withdraw Request</h2>
                        <p class="text-teal-100 text-sm mt-1">Min: ৳1 &nbsp;·&nbsp; Max: ৳50,000</p>
                    </div>
                    <form action="{{ route('dashboard.withdraw.store') }}" method="POST" class="p-6 space-y-5">
                        @csrf

                        @if(session('error'))
                        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm font-semibold flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ session('error') }}
                        </div>
                        @endif

                        {{-- Amount --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Withdraw Amount (৳)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-lg">৳</span>
                                <input type="number" name="amount" min="1" max="50000" step="1"
                                       value="{{ old('amount') }}"
                                       placeholder="1 – 50,000"
                                       class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none font-bold text-slate-800 transition @error('amount') border-rose-400 @enderror"/>
                            </div>
                            @error('amount')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Payment Method --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Payment Method</label>
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                                @foreach(['bkash' => ['label' => 'bKash', 'icon' => '<svg viewBox="125 0 125 115" class="w-6 h-6 mx-auto"><polygon fill="#d12053" points="170.62 54.14 177.65 85.74 223.65 62.45 170.62 54.14"/><polygon fill="#e2136e" points="183.69 6.93 170.63 54.15 223.65 62.45 183.69 6.93"/><polygon fill="#d12053" points="127.52 0 182.35 6.55 169.39 53.51 127.52 0"/><polygon fill="#9e1638" points="127.07 9.24 133.19 9.24 150.32 31.15 127.07 9.24"/><polygon fill="#d12053" points="225.12 62.15 209.17 40.09 234.96 35.46 225.12 62.15"/><polygon fill="#e2136e" points="222.45 68.63 224.07 63.7 183.84 84.14 222.45 68.63"/><polygon fill="#9e1638" points="169.5 55.39 177.89 93.14 152.96 113.41 169.5 55.39"/><polygon fill="#e2136e" points="232.44 46.69 247.08 46.45 236.5 35.67 232.44 46.69"/></svg>'],
                                          'nagad' => ['label' => 'Nagad', 'icon' => '<svg viewBox="0 0 60 55" class="w-6 h-6 mx-auto"><path d="M53.2 28.1c0 .7 0 1.3-.1 1.9-.2 2.8-.9 5.4-2 7.8-.4 1-.9 1.9-1.5 2.8-4.2 6.6-11.6 11-20 11-3.6 0-7-.8-10-2.2C11.6 45.7 6 37.5 6 28.1 6 18.8 11.4 10.8 19.1 7c-.6.8-1.2 1.6-1.7 2.5 0 .1-.1.1-.1.2-.3.3-.6.5-.9.8-.4.3-.7.7-1.1 1l-.2.2-.2.2c-.1.1-.2.3-.4.4-.2.3-.5.6-.7.9-1 1.3-1.8 2.7-2.4 4.2-.1.1-.1.3-.2.4-.1.2-.1.4-.2.5 0 .1-.1.2-.1.3-.1.3-.2.5-.3.8-.1.2-.1.4-.2.5 0 .1-.1.2-.1.3 0 .2-.1.4-.1.6l-.3 1.8c0 .2 0 .3-.1.5v2.4c0 6.4 2.9 12.2 7.6 15.9 3.6 2.9 8.1 4.7 13 4.7 4.5 0 8.6-1.4 12-3.9 2.5-1.8 4.5-4.1 6-6.8.2-.4.4-.7.6-1.1 1.2-2.5 1.9-5.2 1.9-8.1v-.7c0-.7 0-1.3-.1-2l.1.1c.3.3.6.5.9.8.3-.5.6-.9.9-1.4.2.9.3 1.8.4 2.8.1.9.1 1.6.1 2.3z" fill="#eb2329"/><path d="M32.4 9.2L28 1.1c-7.3 3.3-12.3 10.6-12.3 19.1 0 4.3 1.3 8.3 3.5 11.6-.2-1.1-.2-2.2-.2-3.4.1-8.7 5.6-16.1 13.4-19.2z" fill="#f89621"/><path d="M35.9 13.2c1.8-.5 3.8-.7 5.7-.7 1.2 0 2.5.1 3.6.3l-.1-3.6-.2-7.2c-.8-.1-1.7-.2-2.6-.2-4 0-7.7 1.3-10.7 3.4L34 9.6c-4.3 1.5-7.8 4.5-10 8.4-1.1 1.9-1.9 4.1-2.2 6.4.6-1.2 1.3-2.3 2.1-3.3 2.9-3.8 7.1-6.7 12-7.9z" fill="#eb2329"/><path d="M46.4 9.1l.2 5.1c-1.7-.5-3.4-.8-5.3-.8-3.5 0-6.8 1-9.7 2.7-3.6 2.2-6.4 5.7-7.8 9.8 1.4-1.9 3.1-3.6 5.1-4.9 2.9-1.9 6.4-3 10.1-3 2.8 0 5.4.6 7.8 1.7 1.8.8 3.4 1.9 4.8 3.3l2.8-4.2 3.6-5.5c-3.2-2.6-7.2-4.2-11.6-4.2z" fill="#f89621"/><path d="M50.9 25.7v.7c0 4.2-1.7 7.7-1.9 8.1-.2.4-.4.7-.6 1.1-1.5 2.7-3.5 5-6 6.8-3.4 2.4-7.5 3.9-12 3.9-4.9 0-9.5-1.7-13-4.7-4.6-3.8-7.6-9.5-7.6-15.9v-2.4c0-.2 0-.3.1-.5l.3-1.8c0-.2.1-.4.1-.6 0-.1.1-.2.1-.3.1-.2.1-.4.2-.5.1-.3.2-.6.3-.8 0-.1.1-.2.1-.3.1-.2.1-.4.2-.5.1-.1.1-.3.2-.4.6-1.5 1.5-2.9 2.4-4.2.2-.3.5-.6.7-.9.1-.1.2-.3.4-.4.1-.1.1-.2.2-.2.1-.1.1-.2.2-.2.3-.4.7-.7 1.1-1 .3-.3.6-.5.9-.8 0 .1-.1.1-.1.2s-.1.2-.1.2c-1.2 2.4-2 5.3-2.3 8.3-.1.8-.1 1.6-.1 2.5 0 10.8 6.3 19.5 14.1 19.5h.8c1.1 0 2.2-.2 3.3-.4 5.3-1.4 9.2-6.3 9.2-12v-.3c-.1-3.4-1.5-6.5-3.8-8.6 1.6 0 3.2.3 4.7.7 2.9.7 5.5 2.1 7.8 3.9l.1.1c-.1.4 0 1.1 0 1.7z" fill="#f89621"/><path d="M50.9 25.7v.7c0 4.4-2 8.2-2 8.2-.2.4-.4.7-.6 1.1-1.5 2.7-3.6 5-6.1 6.8-3.5 2.6-7.7 3.9-12.1 3.9-4.8 0-9.4-1.7-13-4.7-4.8-3.9-7.6-9.8-7.6-16 0-6.2 2.7-11.9 7.5 15.9 3.6 3 8.3 4.6 13 4.6 4.3 0 8.5-1.3 12-3.9 2.5-1.8 4.5-4.1 6-6.8.2-.4.4-.7.5-1.1 0 0 2-3.7 2-8.1v-.7c0-.7 0-1.3-.1-2v-.1l.1.1.1.1c.2.8.2 1.4.2 2z" fill="#f89621"/></svg>'],
                                          'rocket' => ['label' => 'Rocket', 'icon' => '<svg viewBox="85 0 85 85" class="w-6 h-6 mx-auto"><path fill="#8C3494" d="M 148.546875 16.363281 L 119.070312 45.933594 L 121.101562 62.507812 L 126.5625 51.128906 L 143.367188 72.621094 L 166.894531 0 L 88.542969 32.660156 L 109.757812 43.824219 Z"/></svg>'],
                                          'upay' => ['label' => 'Upay', 'icon' => '<svg viewBox="0 0 150 135" class="w-6 h-6 mx-auto"><path fill="#FBC503" d="M 44.441406 19.875 C 44.441406 9.078125 35.652344 0.324219 24.8125 0.324219 C 13.96875 0.324219 5.179688 9.078125 5.179688 19.875 C 5.179688 30.671875 13.96875 39.421875 24.8125 39.421875 C 35.652344 39.421875 44.441406 30.671875 44.441406 19.875 Z"/><path fill="#0D56A3" d="M 144.289062 19.875 C 144.289062 9.078125 135.5 0.324219 124.65625 0.324219 C 113.816406 0.324219 105.027344 9.078125 105.027344 19.875 C 105.027344 30.671875 113.816406 39.421875 124.65625 39.421875 C 135.5 39.421875 144.289062 30.671875 144.289062 19.875 Z"/><path fill="#0D56A3" d="M 57.878906 114.09375 C 57.316406 119.863281 59.648438 125.152344 63.671875 128.675781 C 66.648438 131.320312 70.671875 132.921875 75.015625 133.003906 C 85.234375 133.164062 95.691406 131.960938 105.589844 128.597656 C 130.851562 120.265625 144.691406 98.710938 144.527344 72.59375 C 144.527344 70.832031 144.527344 67.386719 144.527344 63.859375 C 144.527344 61.296875 143.5625 58.894531 142.035156 57.050781 C 140.105469 54.726562 137.128906 53.285156 133.910156 53.285156 C 128.761719 53.285156 123.53125 53.285156 118.382812 53.285156 C 115.003906 53.285156 112.023438 54.808594 110.09375 57.210938 C 108.566406 59.054688 107.679688 61.375 107.679688 63.941406 L 107.679688 67.386719 C 107.679688 68.585938 107.679688 71.472656 107.679688 72.511719 C 107.679688 76.917969 106.714844 82.046875 104.625 85.574219 C 102.050781 90.058594 98.429688 92.785156 93.28125 94.867188 C 87.164062 97.269531 80.726562 98.3125 74.132812 98.710938 C 70.109375 98.953125 66.488281 100.554688 63.589844 103.117188 C 60.375 105.683594 58.28125 109.609375 57.878906 114.09375 Z"/><path fill="#FBC503" d="M 91.671875 114.09375 C 92.234375 119.863281 89.898438 125.152344 85.878906 128.675781 C 82.902344 131.320312 78.878906 132.921875 74.535156 133.003906 C 64.316406 133.164062 53.855469 131.960938 43.960938 128.597656 C 18.699219 120.265625 4.859375 98.710938 5.019531 72.59375 C 5.019531 70.832031 5.019531 67.386719 5.019531 63.859375 C 5.019531 61.296875 5.984375 58.894531 7.515625 57.050781 C 9.445312 54.726562 12.421875 53.285156 15.640625 53.285156 C 20.789062 53.285156 26.019531 53.285156 31.167969 53.285156 C 34.546875 53.285156 37.523438 54.808594 39.453125 57.210938 C 40.984375 59.054688 41.867188 61.375 41.867188 63.941406 L 41.867188 67.386719 C 41.867188 68.585938 41.867188 71.472656 41.867188 72.511719 C 41.867188 76.917969 42.835938 82.046875 44.925781 85.574219 C 47.5 90.058594 51.121094 92.785156 56.269531 94.867188 C 62.382812 97.269531 68.820312 98.3125 75.417969 98.710938 C 79.441406 98.953125 83.0625 100.554688 85.957031 103.117188 C 89.175781 105.683594 91.269531 109.609375 91.671875 114.09375 Z"/></svg>'],
                                          'bank' => ['label' => 'Bank', 'icon' => '<svg class="w-6 h-6 text-blue-600 mx-auto" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M3 22h18M5 10v10m4-10v10m4-10v10m4-10v10M2 10l10-8 10 8"/></svg>']] as $key => $method)
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_method" value="{{ $key }}" class="sr-only peer" {{ old('payment_method') === $key ? 'checked' : '' }}>
                                    <div class="border-2 border-slate-200 rounded-xl p-3 text-center transition peer-checked:border-teal-500 peer-checked:bg-teal-50 hover:border-teal-300">
                                        <span class="text-xl">{!! $method['icon'] !!}</span>
                                        <p class="font-bold text-sm text-slate-700 mt-1">{{ $method['label'] }}</p>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            @error('payment_method')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Account / Number --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Account Number / Bank Details</label>
                            <input type="text" name="payment_details"
                                   value="{{ old('payment_details') }}"
                                   placeholder="017XXXXXXXX or Bank Account No."
                                   class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('payment_details') border-rose-400 @enderror"/>
                            @error('payment_details')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Notes <span class="text-slate-400 font-normal">(optional)</span></label>
                            <textarea name="notes" rows="2" placeholder="Any additional info for admin…"
                                      class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none resize-none transition">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full bg-gradient-to-r from-teal-600 to-emerald-600 text-white font-black py-4 rounded-xl hover:opacity-90 transition shadow-lg shadow-teal-500/20 flex items-center justify-center gap-2 text-base">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Submit Withdraw Request
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- ═══════════════════════════════════════════
             RECENT HISTORY TABLE
        ═══════════════════════════════════════════ --}}
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-50">
                <h2 class="font-black text-slate-800 text-lg">Withdraw History</h2>
                <p class="text-slate-500 text-sm mt-0.5">All your past withdrawal requests.</p>
            </div>

            @if($withdrawRequests->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <p class="text-slate-500 font-semibold">No withdraw requests yet.</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="text-left px-4 py-3 text-slate-500 text-xs font-black uppercase tracking-wider">Amount</th>
                            <th class="text-left px-4 py-3 text-slate-500 text-xs font-black uppercase tracking-wider">Method</th>
                            <th class="text-left px-4 py-3 text-slate-500 text-xs font-black uppercase tracking-wider">Status</th>
                            <th class="text-left px-4 py-3 text-slate-500 text-xs font-black uppercase tracking-wider">Date</th>
                            <th class="text-left px-4 py-3 text-slate-500 text-xs font-black uppercase tracking-wider">Txn ID</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($withdrawRequests as $req)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-4 font-black text-slate-800">৳{{ number_format($req->amount, 0) }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                    @if($req->payment_method === 'bkash') bg-pink-50 text-pink-700
                                    @elseif($req->payment_method === 'nagad') bg-orange-50 text-orange-700
                                    @elseif($req->payment_method === 'rocket') bg-purple-50 text-purple-700
                                    @elseif($req->payment_method === 'upay') bg-sky-50 text-sky-700
                                    @else bg-blue-50 text-blue-700
                                    @endif">
                                    {{ ucfirst($req->payment_method) }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                @php
                                    $statusColors = [
                                        'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'approved'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'rejected'  => 'bg-rose-50 text-rose-700 border-rose-200',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $statusColors[$req->status] ?? 'bg-slate-50 text-slate-600' }}">
                                    @if($req->status === 'pending')
                                        <svg class="w-3 h-3 text-amber-500 mr-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                                        </svg>
                                    @elseif(in_array($req->status, ['approved','completed']))
                                        <svg class="w-3 h-3 text-emerald-600 mr-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                                        </svg>
                                    @else
                                        <svg class="w-3 h-3 text-rose-600 mr-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    @endif
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-slate-500 text-xs">{{ $req->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-4 text-slate-500 text-xs font-mono">{{ $req->transaction_id ?: '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($withdrawRequests->hasPages())
            <div class="p-4 border-t border-slate-50">
                {{ $withdrawRequests->links() }}
            </div>
            @endif
            @endif
        </div>
    </div>
</div>

<style>
.checkmark-path {
    stroke-dasharray: 60;
    stroke-dashoffset: 60;
    animation: drawCheck 0.6s 0.3s ease forwards;
}
@keyframes drawCheck {
    to { stroke-dashoffset: 0; }
}
</style>

<script>
function withdrawPage() {
    return {
        showSubmitPopup: {{ session('withdraw_success') ? 'true' : 'false' }},
        showApprovalPopup: false,
        popupCountdown: 5,
        approvalAmount: null,
        approvalTxnId: null,
        countdown: {{ $activeLock ? $activeLock->processingSecondsRemaining() : 'null' }},
        get countdownDisplay() {
            if (!this.countdown || this.countdown <= 0) return '00:00:00';
            const h = Math.floor(this.countdown / 3600);
            const m = Math.floor((this.countdown % 3600) / 60);
            const s = this.countdown % 60;
            return String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
        },
        init() {
            if (this.showSubmitPopup) {
                this.startPopupCountdown();
            }
            // Countdown timer tick
            if (this.countdown > 0) {
                setInterval(() => {
                    if (this.countdown > 0) this.countdown--;
                }, 1000);
            }
            // Poll for approval every 10s
            setInterval(() => this.pollStatus(), 10000);
        },
        startPopupCountdown() {
            const timer = setInterval(() => {
                this.popupCountdown--;
                if (this.popupCountdown <= 0) {
                    clearInterval(timer);
                    this.showSubmitPopup = false;
                }
            }, 1000);
        },
        async pollStatus() {
            try {
                const resp = await fetch('{{ route('dashboard.withdraw.status') }}', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await resp.json();

                if (data.approved && !this.showApprovalPopup) {
                    this.approvalAmount = data.approved_amount ? parseFloat(data.approved_amount).toLocaleString('en-BD') : null;
                    this.approvalTxnId  = data.transaction_id;
                    this.showApprovalPopup = true;
                    this.countdown = null;
                }

                if (data.countdown !== null) {
                    this.countdown = data.countdown;
                }
            } catch (e) {
                // Silently fail
            }
        }
    }
}
</script>
@endsection
