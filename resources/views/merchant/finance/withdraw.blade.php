@extends('layouts.merchant')

@section('title', 'Withdraw Funds — Merchant Panel')

@section('content')
{{-- Google Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Hind+Siliguri:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.zs-withdraw-body {
    font-family: 'Outfit', 'Hind Siliguri', -apple-system, sans-serif;
}
.font-mono-jb {
    font-family: 'JetBrains Mono', monospace;
}
/* Shimmer loader style */
.loader-spin {
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top: 3px solid #ffffff;
    width: 18px;
    height: 18px;
    animation: spin 0.8s linear infinite;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Premium shine overlay animation */
@keyframes zs-shine {
    100% {
        left: 125%;
    }
}
.btn-shine-effect {
    position: relative;
    overflow: hidden;
}
.btn-shine-effect::after {
    content: '';
    position: absolute;
    top: 0;
    left: -50%;
    width: 30%;
    height: 100%;
    background: linear-gradient(
        to right,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.25) 50%,
        rgba(255, 255, 255, 0) 100%
    );
    transform: skewX(-25deg);
}
.btn-shine-effect:hover::after {
    animation: zs-shine 0.85s ease-out;
}
</style>

<div class="space-y-8 zs-withdraw-body" x-data="withdrawPage()" x-init="init()">

    {{-- ═══════════════════════════════════════════
         TOAST NOTIFICATIONS (TOP RIGHT)
    ═══════════════════════════════════════════ --}}
    <div class="fixed top-24 right-6 z-50 space-y-3 pointer-events-none">
        <div x-show="toast.show" 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display:none"
             class="max-w-md w-full bg-white shadow-2xl rounded-2xl pointer-events-auto border border-slate-100 flex items-center gap-3.5 p-4">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold"
                 :class="{'bg-emerald-50 text-emerald-500': toast.type === 'success', 'bg-rose-50 text-rose-500': toast.type === 'error'}">
                <i x-show="toast.type === 'success'" class="fas fa-check"></i>
                <i x-show="toast.type === 'error'" class="fas fa-times"></i>
            </div>
            <div class="flex-1 text-sm font-bold text-slate-700" x-text="toast.message"></div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         SUCCESS POPUP / MODAL
    ═══════════════════════════════════════════ --}}
    <div x-show="showSuccessPopup"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display:none"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-[2rem] shadow-2xl max-w-sm w-full p-10 text-center relative overflow-hidden border border-slate-100">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-t-[2rem]"></div>
            <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-5 border border-emerald-100 shadow-inner">
                <svg class="w-10 h-10 text-emerald-500" viewBox="0 0 52 52" fill="none">
                    <circle cx="26" cy="26" r="25" stroke="#10b981" stroke-width="2.5" fill="none"/>
                    <path stroke="#10b981" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" d="M14 27l8 8 16-16"/>
                </svg>
            </div>
            <h3 class="text-xl font-black text-slate-800 mb-2">Request Submitted!</h3>
            <p class="text-slate-500 text-sm leading-relaxed mb-6">
                Your withdrawal request has been received.<br>
                Payment will be sent within <strong class="text-emerald-600">3 hours</strong>.
            </p>
            <div class="text-xs text-slate-400 mb-6 bg-slate-50 py-2 rounded-xl border border-slate-100/50">Auto-refreshing in <span class="font-bold text-slate-600 font-mono-jb" x-text="popupTimer"></span>s…</div>
            <button @click="window.location.reload()"
                    class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-black py-4 rounded-2xl hover:opacity-90 shadow-lg shadow-emerald-500/20 active:scale-95 transition transform duration-150">
                Got It!
            </button>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         HEADER BANNER
    ═══════════════════════════════════════════ --}}
    <div class="bg-gradient-to-tr from-slate-900 via-slate-800 to-indigo-950 rounded-[2rem] p-8 text-white shadow-xl relative overflow-hidden border border-slate-800">
        <div class="absolute top-0 right-0 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-56 h-56 bg-teal-500/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/4 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 bg-indigo-500/20 border border-indigo-500/30 text-indigo-300 text-[10px] font-black uppercase tracking-widest px-3.5 py-1 rounded-full backdrop-blur-md">
                        Financial Hub
                    </span>
                </div>
                <h1 class="text-3xl font-black tracking-tight leading-none">Withdrawal Portal</h1>
                <p class="text-slate-400 text-sm">Disburse your earnings securely to mobile wallets or bank accounts.</p>
            </div>
            <div class="bg-white/5 border border-white/10 rounded-3xl py-4 px-6 backdrop-blur-md text-right min-w-[200px]">
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-wider">Available Balance</p>
                <p class="text-3xl font-black mt-1 text-emerald-400 font-mono-jb">
                    ৳{{ number_format($availableBalance, 2) }}
                </p>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         STATS GRID
    ═══════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-100 rounded-3xl p-5 shadow-sm hover:shadow-md transition">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 flex items-center gap-1.5"><i class="fa-solid fa-wallet text-indigo-500 text-xs"></i> Total Earned</p>
            <h3 class="text-xl font-black text-slate-800 font-mono-jb">৳{{ number_format($totalEarned, 0) }}</h3>
            <p class="text-xs text-slate-400 mt-1">From processed sales</p>
        </div>
        <div class="bg-white border border-slate-100 rounded-3xl p-5 shadow-sm hover:shadow-md transition">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i> Total Disbursed</p>
            <h3 class="text-xl font-black text-emerald-600 font-mono-jb">৳{{ number_format($totalApproved, 0) }}</h3>
            <p class="text-xs text-slate-400 mt-1">Approved payouts</p>
        </div>
        <div class="bg-white border border-slate-100 rounded-3xl p-5 shadow-sm hover:shadow-md transition">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 flex items-center gap-1.5"><i class="fa-solid fa-hourglass-half text-amber-500 text-xs animate-pulse"></i> Locked Funds</p>
            <h3 class="text-xl font-black text-amber-500 font-mono-jb">৳{{ number_format($totalPending, 0) }}</h3>
            <p class="text-xs text-slate-400 mt-1">Pending queue</p>
        </div>
        <div class="bg-white border border-slate-100 rounded-3xl p-5 shadow-sm hover:shadow-md transition">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 flex items-center gap-1.5"><i class="fa-solid fa-circle-xmark text-rose-500 text-xs"></i> Rejected Requests</p>
            <h3 class="text-xl font-black text-rose-500 font-mono-jb">৳{{ number_format($totalRejected, 0) }}</h3>
            <p class="text-xs text-slate-400 mt-1">Declined payouts</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

        {{-- ═══════════════════════════════════════════
             LEFT: FORM OR COOLDOWN LOCK
        ═══════════════════════════════════════════ --}}
        <div class="lg:col-span-2 space-y-6">

            @if($activeLock)
            {{-- PROCESSING LOCK CARD --}}
            <div class="bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-200 rounded-[2rem] p-8 text-center shadow-lg shadow-amber-500/5 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/5 rounded-full blur-xl pointer-events-none"></div>
                <div class="w-20 h-20 mx-auto mb-5 relative">
                    <svg class="w-20 h-20 -rotate-90 absolute inset-0" viewBox="0 0 80 80">
                        <circle cx="40" cy="40" r="34" fill="none" stroke="#fde68a" stroke-width="5"/>
                        <circle cx="40" cy="40" r="34" fill="none" stroke="#f59e0b" stroke-width="5"
                                stroke-dasharray="213" stroke-dashoffset="53" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <i class="fas fa-hourglass-half text-amber-500 text-2xl animate-pulse"></i>
                    </div>
                </div>
                <h3 class="text-lg font-black text-amber-800 mb-2">Request Processing</h3>
                <p class="text-amber-700 text-xs leading-relaxed mb-6">Your latest request is currently in queue. Payouts are dispatched within 3 hours.</p>
                <div class="bg-white border border-amber-200/60 rounded-2xl py-4 px-6 mb-5 shadow-inner">
                    <p class="text-[9px] text-amber-500 font-bold uppercase tracking-widest mb-1">Time Remaining</p>
                    <p class="text-3xl font-black text-amber-600 font-mono-jb" x-text="formattedCountdown">--:--:--</p>
                </div>
                <div class="text-left text-xs bg-amber-100/50 p-4 rounded-xl border border-amber-200/50 space-y-1.5">
                    <div class="flex justify-between"><span class="text-amber-700 font-medium">Amount:</span><strong class="text-amber-900 font-mono-jb">৳{{ number_format($activeLock->amount, 0) }}</strong></div>
                    <div class="flex justify-between"><span class="text-amber-700 font-medium">Method:</span><strong class="text-amber-900 capitalize">{{ $activeLock->payment_method }}</strong></div>
                    <div class="flex justify-between"><span class="text-amber-700 font-medium">Details:</span><strong class="text-amber-900 font-mono-jb truncate max-w-[200px]" title="{{ $activeLock->payment_details }}">{{ $activeLock->payment_details }}</strong></div>
                </div>
            </div>

            @else
            {{-- WITHDRAW FORM --}}
            <div class="bg-white border border-slate-100 rounded-[2rem] shadow-xl shadow-slate-100/40 overflow-hidden">
                <div class="bg-gradient-to-tr from-indigo-950 via-indigo-900 to-purple-950 p-7 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 flex justify-between items-center">
                        <div>
                            <h2 class="text-white font-extrabold text-lg tracking-tight">New Withdraw Request</h2>
                            <p class="text-indigo-300 text-[10px] mt-1">Min. Withdrawal Amount: <strong class="text-white font-bold">৳1</strong></p>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-indigo-300 font-bold uppercase tracking-widest block">Available</span>
                            <span class="text-lg font-black text-emerald-400 font-mono-jb">৳{{ number_format($availableBalance, 2) }}</span>
                        </div>
                    </div>
                </div>
                <form @submit.prevent="submitForm" class="p-7 space-y-6">
                    
                    {{-- Amount --}}
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Withdraw Amount (৳) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 font-extrabold text-lg">৳</span>
                            <input type="number" x-model="amount"
                                   min="1" max="{{ $availableBalance }}" step="1"
                                   placeholder="1 – {{ number_format($availableBalance, 0) }}"
                                   {{ $availableBalance < 1 ? 'disabled' : '' }}
                                   class="w-full pl-11 pr-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none font-bold text-slate-800 transition shadow-inner text-sm"
                                   :class="{'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500': errors.amount}"/>
                        </div>
                        <template x-if="errors.amount">
                            <p class="text-rose-500 text-xs mt-1 ml-1" x-text="errors.amount[0]"></p>
                        </template>
                    </div>

                    {{-- Payment Method (Fintech-style Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Payment Method <span class="text-rose-500">*</span></label>
                        
                        <!-- Selected Button -->
                        <button type="button" @click="open = !open" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 flex items-center justify-between text-slate-800 hover:border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-300 outline-none text-sm font-bold shadow-inner"
                                :class="{'border-indigo-500 ring-2 ring-indigo-500/20': open}">
                            <div class="flex items-center gap-3.5">
                                <!-- selected bkash -->
                                <template x-if="paymentMethod === 'bkash'">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center shadow-sm flex-shrink-0">
                                            <svg viewBox="125 0 125 115" class="w-5 h-5">
                                                <polygon fill="#d12053" points="170.62 54.14 177.65 85.74 223.65 62.45 170.62 54.14"/>
                                                <polygon fill="#e2136e" points="183.69 6.93 170.63 54.15 223.65 62.45 183.69 6.93"/>
                                                <polygon fill="#d12053" points="127.52 0 182.35 6.55 169.39 53.51 127.52 0"/>
                                                <polygon fill="#9e1638" points="127.07 9.24 133.19 9.24 150.32 31.15 127.07 9.24"/>
                                                <polygon fill="#d12053" points="225.12 62.15 209.17 40.09 234.96 35.46 225.12 62.15"/>
                                                <polygon fill="#e2136e" points="222.45 68.63 224.07 63.7 183.84 84.14 222.45 68.63"/>
                                                <polygon fill="#9e1638" points="169.5 55.39 177.89 93.14 152.96 113.41 169.5 55.39"/>
                                                <polygon fill="#e2136e" points="232.44 46.69 247.08 46.45 236.5 35.67 232.44 46.69"/>
                                            </svg>
                                        </div>
                                        <div class="text-left leading-tight">
                                            <span class="block text-slate-800 font-extrabold text-sm">bKash</span>
                                        </div>
                                    </div>
                                </template>
                                
                                <!-- selected nagad -->
                                <template x-if="paymentMethod === 'nagad'">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center shadow-sm flex-shrink-0">
                                            <svg viewBox="0 0 60 55" class="w-5 h-5">
                                                <path d="M53.2 28.1c0 .7 0 1.3-.1 1.9-.2 2.8-.9 5.4-2 7.8-.4 1-.9 1.9-1.5 2.8-4.2 6.6-11.6 11-20 11-3.6 0-7-.8-10-2.2C11.6 45.7 6 37.5 6 28.1 6 18.8 11.4 10.8 19.1 7c-.6.8-1.2 1.6-1.7 2.5 0 .1-.1.1-.1.2-.3.3-.6.5-.9.8-.4.3-.7.7-1.1 1l-.2.2-.2.2c-.1.1-.2.3-.4.4-.2.3-.5.6-.7.9-1 1.3-1.8 2.7-2.4 4.2-.1.1-.1.3-.2.4-.1.2-.1.4-.2.5 0 .1-.1.2-.1.3-.1.3-.2.5-.3.8-.1.2-.1.4-.2.5 0 .1-.1.2-.1.3 0 .2-.1.4-.1.6l-.3 1.8c0 .2 0 .3-.1.5v2.4c0 6.4 2.9 12.2 7.6 15.9 3.6 2.9 8.1 4.7 13 4.7 4.5 0 8.6-1.4 12-3.9 2.5-1.8 4.5-4.1 6-6.8.2-.4.4-.7.6-1.1 1.2-2.5 1.9-5.2 1.9-8.1v-.7c0-.7 0-1.3-.1-2l.1.1c.3.3.6.5.9.8.3-.5.6-.9.9-1.4.2.9.3 1.8.4 2.8.1.9.1 1.6.1 2.3z" fill="#eb2329"/>
                                                <path d="M32.4 9.2L28 1.1c-7.3 3.3-12.3 10.6-12.3 19.1 0 4.3 1.3 8.3 3.5 11.6-.2-1.1-.2-2.2-.2-3.4.1-8.7 5.6-16.1 13.4-19.2z" fill="#f89621"/>
                                                <path d="M35.9 13.2c1.8-.5 3.8-.7 5.7-.7 1.2 0 2.5.1 3.6.3l-.1-3.6-.2-7.2c-.8-.1-1.7-.2-2.6-.2-4 0-7.7 1.3-10.7 3.4L34 9.6c-4.3 1.5-7.8 4.5-10 8.4-1.1 1.9-1.9 4.1-2.2 6.4.6-1.2 1.3-2.3 2.1-3.3 2.9-3.8 7.1-6.7 12-7.9z" fill="#eb2329"/>
                                                <path d="M46.4 9.1l.2 5.1c-1.7-.5-3.4-.8-5.3-.8-3.5 0-6.8 1-9.7 2.7-3.6 2.2-6.4 5.7-7.8 9.8 1.4-1.9 3.1-3.6 5.1-4.9 2.9-1.9 6.4-3 10.1-3 2.8 0 5.4.6 7.8 1.7 1.8.8 3.4 1.9 4.8 3.3l2.8-4.2 3.6-5.5c-3.2-2.6-7.2-4.2-11.6-4.2z" fill="#f89621"/>
                                                <path d="M50.9 25.7v.7c0 4.2-1.7 7.7-1.9 8.1-.2.4-.4.7-.6 1.1-1.5 2.7-3.5 5-6 6.8-3.4 2.4-7.5 3.9-12 3.9-4.9 0-9.5-1.7-13-4.7-4.6-3.8-7.6-9.5-7.6-15.9v-2.4c0-.2 0-.3.1-.5l.3-1.8c0-.2.1-.4.1-.6 0-.1.1-.2.1-.3.1-.2.1-.4.2-.5.1-.3.2-.6.3-.8 0-.1.1-.2.1-.3.1-.2.1-.4.2-.5.1-.1.1-.3.2-.4.6-1.5 1.5-2.9 2.4-4.2.2-.3.5-.6.7-.9.1-.1.2-.3.4-.4.1-.1.1-.2.2-.2.1-.1.1-.2.2-.2.3-.4.7-.7 1.1-1 .3-.3.6-.5.9-.8 0 .1-.1.1-.1.2s-.1.2-.1.2c-1.2 2.4-2 5.3-2.3 8.3-.1.8-.1 1.6-.1 2.5 0 10.8 6.3 19.5 14.1 19.5h.8c1.1 0 2.2-.2 3.3-.4 5.3-1.4 9.2-6.3 9.2-12v-.3c-.1-3.4-1.5-6.5-3.8-8.6 1.6 0 3.2.3 4.7.7 2.9.7 5.5 2.1 7.8 3.9l.1.1c-.1.4 0 1.1 0 1.7z" fill="#f89621"/>
                                                <path d="M50.9 25.7v.7c0 4.4-2 8.2-2 8.2-.2.4-.4.7-.6 1.1-1.5 2.7-3.6 5-6.1 6.8-3.5 2.6-7.7 3.9-12.1 3.9-4.8 0-9.4-1.7-13.1-4.7-4.8-3.9-7.6-9.8-7.6-16 0-6.2 2.7-11.9 7.5 15.9 3.6 3 8.3 4.6 13 4.6 4.3 0 8.5-1.3 12-3.9 2.5-1.8 4.5-4.1 6-6.8.2-.4.4-.7.5-1.1 0 0 2-3.7 2-8.1v-.7c0-.7 0-1.3-.1-2v-.1l.1.1.1.1c.2.8.2 1.4.2 2z" fill="#f89621"/>
                                            </svg>
                                        </div>
                                        <div class="text-left leading-tight">
                                            <span class="block text-slate-800 font-extrabold text-sm">Nagad</span>
                                        </div>
                                    </div>
                                </template>

                                <!-- selected rocket -->
                                <template x-if="paymentMethod === 'rocket'">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center shadow-sm flex-shrink-0">
                                            <svg viewBox="85 0 85 85" class="w-5 h-5">
                                                <path fill="#8C3494" d="M 148.546875 16.363281 L 119.070312 45.933594 L 121.101562 62.507812 L 126.5625 51.128906 L 143.367188 72.621094 L 166.894531 0 L 88.542969 32.660156 L 109.757812 43.824219 Z"/>
                                            </svg>
                                        </div>
                                        <div class="text-left leading-tight">
                                            <span class="block text-slate-800 font-extrabold text-sm">Rocket</span>
                                        </div>
                                    </div>
                                </template>

                                <!-- selected upay -->
                                <template x-if="paymentMethod === 'upay'">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center shadow-sm flex-shrink-0">
                                            <svg viewBox="0 0 150 135" class="w-5 h-5">
                                                <!-- Yellow Circle -->
                                                <path fill="#FBC503" d="M 44.441406 19.875 C 44.441406 9.078125 35.652344 0.324219 24.8125 0.324219 C 13.96875 0.324219 5.179688 9.078125 5.179688 19.875 C 5.179688 30.671875 13.96875 39.421875 24.8125 39.421875 C 35.652344 39.421875 44.441406 30.671875 44.441406 19.875 Z"/>
                                                <!-- Blue Circle -->
                                                <path fill="#0D56A3" d="M 144.289062 19.875 C 144.289062 9.078125 135.5 0.324219 124.65625 0.324219 C 113.816406 0.324219 105.027344 9.078125 105.027344 19.875 C 105.027344 30.671875 113.816406 39.421875 124.65625 39.421875 C 135.5 39.421875 144.289062 30.671875 144.289062 19.875 Z"/>
                                                <!-- Blue U Loop -->
                                                <path fill="#0D56A3" d="M 57.878906 114.09375 C 57.316406 119.863281 59.648438 125.152344 63.671875 128.675781 C 66.648438 131.320312 70.671875 132.921875 75.015625 133.003906 C 85.234375 133.164062 95.691406 131.960938 105.589844 128.597656 C 130.851562 120.265625 144.691406 98.710938 144.527344 72.59375 C 144.527344 70.832031 144.527344 67.386719 144.527344 63.859375 C 144.527344 61.296875 143.5625 58.894531 142.035156 57.050781 C 140.105469 54.726562 137.128906 53.285156 133.910156 53.285156 C 128.761719 53.285156 123.53125 53.285156 118.382812 53.285156 C 115.003906 53.285156 112.023438 54.808594 110.09375 57.210938 C 108.566406 59.054688 107.679688 61.375 107.679688 63.941406 L 107.679688 67.386719 C 107.679688 68.585938 107.679688 71.472656 107.679688 72.511719 C 107.679688 76.917969 106.714844 82.046875 104.625 85.574219 C 102.050781 90.058594 98.429688 92.785156 93.28125 94.867188 C 87.164062 97.269531 80.726562 98.3125 74.132812 98.710938 C 70.109375 98.953125 66.488281 100.554688 63.589844 103.117188 C 60.375 105.683594 58.28125 109.609375 57.878906 114.09375 Z"/>
                                                <!-- Yellow U Loop -->
                                                <path fill="#FBC503" d="M 91.671875 114.09375 C 92.234375 119.863281 89.898438 125.152344 85.878906 128.675781 C 82.902344 131.320312 78.878906 132.921875 74.535156 133.003906 C 64.316406 133.164062 53.855469 131.960938 43.960938 128.597656 C 18.699219 120.265625 4.859375 98.710938 5.019531 72.59375 C 5.019531 70.832031 5.019531 67.386719 5.019531 63.859375 C 5.019531 61.296875 5.984375 58.894531 7.515625 57.050781 C 9.445312 54.726562 12.421875 53.285156 15.640625 53.285156 C 20.789062 53.285156 26.019531 53.285156 31.167969 53.285156 C 34.546875 53.285156 37.523438 54.808594 39.453125 57.210938 C 40.984375 59.054688 41.867188 61.375 41.867188 63.941406 L 41.867188 67.386719 C 41.867188 68.585938 41.867188 71.472656 41.867188 72.511719 C 41.867188 76.917969 42.835938 82.046875 44.925781 85.574219 C 47.5 90.058594 51.121094 92.785156 56.269531 94.867188 C 62.382812 97.269531 68.820312 98.3125 75.417969 98.710938 C 79.441406 98.953125 83.0625 100.554688 85.957031 103.117188 C 89.175781 105.683594 91.269531 109.609375 91.671875 114.09375 Z"/>
                                            </svg>
                                        </div>
                                        <div class="text-left leading-tight">
                                            <span class="block text-slate-800 font-extrabold text-sm">Upay</span>
                                        </div>
                                    </div>
                                </template>

                                <!-- selected bank -->
                                <template x-if="paymentMethod === 'bank'">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-900 flex items-center justify-center text-emerald-400 shadow-sm flex-shrink-0">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 21h18M3 10h18M5 10v11M19 10v11M9 10v11M15 10v11M4 6l8-4 8 4M12 12v3"/>
                                            </svg>
                                        </div>
                                        <div class="text-left leading-tight">
                                            <span class="block text-slate-800 font-extrabold text-sm">Bank Transfer</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown List Options -->
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200 transform"
                             x-transition:enter-start="opacity-0 -translate-y-4 scale-[0.98]"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150 transform"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 -translate-y-4 scale-[0.98]"
                             style="display:none"
                             class="absolute z-20 left-0 right-0 mt-3 bg-white/95 backdrop-blur-xl border border-slate-200/50 rounded-[1.5rem] shadow-[0_20px_40px_rgba(0,0,0,0.12)] overflow-hidden p-2 space-y-1">
                            
                            <!-- bKash Option -->
                            <button type="button" @click="paymentMethod = 'bkash'; open = false; resetErrors();"
                                    class="w-full text-left p-3 rounded-2xl flex items-center justify-between transition-all duration-200 border border-transparent cursor-pointer group"
                                    :class="paymentMethod === 'bkash' ? 'bg-[#E2136E]/5 border-[#E2136E]/20 shadow-sm shadow-[#E2136E]/5' : 'hover:bg-slate-50'">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center shadow-sm flex-shrink-0 transition-transform duration-300 group-hover:scale-105"
                                         :class="paymentMethod === 'bkash' ? 'ring-4 ring-[#E2136E]/20 shadow-md shadow-[#E2136E]/10' : ''">
                                        <svg viewBox="125 0 125 115" class="w-7 h-7">
                                            <polygon fill="#d12053" points="170.62 54.14 177.65 85.74 223.65 62.45 170.62 54.14"/>
                                            <polygon fill="#e2136e" points="183.69 6.93 170.63 54.15 223.65 62.45 183.69 6.93"/>
                                            <polygon fill="#d12053" points="127.52 0 182.35 6.55 169.39 53.51 127.52 0"/>
                                            <polygon fill="#9e1638" points="127.07 9.24 133.19 9.24 150.32 31.15 127.07 9.24"/>
                                            <polygon fill="#d12053" points="225.12 62.15 209.17 40.09 234.96 35.46 225.12 62.15"/>
                                            <polygon fill="#e2136e" points="222.45 68.63 224.07 63.7 183.84 84.14 222.45 68.63"/>
                                            <polygon fill="#9e1638" points="169.5 55.39 177.89 93.14 152.96 113.41 169.5 55.39"/>
                                            <polygon fill="#e2136e" points="232.44 46.69 247.08 46.45 236.5 35.67 232.44 46.69"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block font-extrabold text-sm leading-tight text-slate-800">bKash</span>
                                        <span class="block text-slate-400 text-[10px] font-bold mt-0.5">Instant mobile wallet payout</span>
                                    </div>
                                </div>
                                <span x-show="paymentMethod === 'bkash'" class="text-[#E2136E] pr-2">
                                    <i class="fas fa-check-circle text-lg"></i>
                                </span>
                            </button>

                            <!-- Nagad Option -->
                            <button type="button" @click="paymentMethod = 'nagad'; open = false; resetErrors();"
                                    class="w-full text-left p-3 rounded-2xl flex items-center justify-between transition-all duration-200 border border-transparent cursor-pointer group"
                                    :class="paymentMethod === 'nagad' ? 'bg-[#F15A22]/5 border-[#F15A22]/20 shadow-sm shadow-[#F15A22]/5' : 'hover:bg-slate-50'">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center shadow-sm flex-shrink-0 transition-transform duration-300 group-hover:scale-105"
                                         :class="paymentMethod === 'nagad' ? 'ring-4 ring-[#F15A22]/20 shadow-md shadow-[#F15A22]/10' : ''">
                                        <svg viewBox="0 0 60 55" class="w-7 h-7">
                                            <path d="M53.2 28.1c0 .7 0 1.3-.1 1.9-.2 2.8-.9 5.4-2 7.8-.4 1-.9 1.9-1.5 2.8-4.2 6.6-11.6 11-20 11-3.6 0-7-.8-10-2.2C11.6 45.7 6 37.5 6 28.1 6 18.8 11.4 10.8 19.1 7c-.6.8-1.2 1.6-1.7 2.5 0 .1-.1.1-.1.2-.3.3-.6.5-.9.8-.4.3-.7.7-1.1 1l-.2.2-.2.2c-.1.1-.2.3-.4.4-.2.3-.5.6-.7.9-1 1.3-1.8 2.7-2.4 4.2-.1.1-.1.3-.2.4-.1.2-.1.4-.2.5 0 .1-.1.2-.1.3-.1.3-.2.5-.3.8-.1.2-.1.4-.2.5 0 .1-.1.2-.1.3 0 .2-.1.4-.1.6l-.3 1.8c0 .2 0 .3-.1.5v2.4c0 6.4 2.9 12.2 7.6 15.9 3.6 2.9 8.1 4.7 13 4.7 4.5 0 8.6-1.4 12-3.9 2.5-1.8 4.5-4.1 6-6.8.2-.4.4-.7.6-1.1 1.2-2.5 1.9-5.2 1.9-8.1v-.7c0-.7 0-1.3-.1-2l.1.1c.3.3.6.5.9.8.3-.5.6-.9.9-1.4.2.9.3 1.8.4 2.8.1.9.1 1.6.1 2.3z" fill="#eb2329"/>
                                            <path d="M32.4 9.2L28 1.1c-7.3 3.3-12.3 10.6-12.3 19.1 0 4.3 1.3 8.3 3.5 11.6-.2-1.1-.2-2.2-.2-3.4.1-8.7 5.6-16.1 13.4-19.2z" fill="#f89621"/>
                                            <path d="M35.9 13.2c1.8-.5 3.8-.7 5.7-.7 1.2 0 2.5.1 3.6.3l-.1-3.6-.2-7.2c-.8-.1-1.7-.2-2.6-.2-4 0-7.7 1.3-10.7 3.4L34 9.6c-4.3 1.5-7.8 4.5-10 8.4-1.1 1.9-1.9 4.1-2.2 6.4.6-1.2 1.3-2.3 2.1-3.3 2.9-3.8 7.1-6.7 12-7.9z" fill="#eb2329"/>
                                            <path d="M46.4 9.1l.2 5.1c-1.7-.5-3.4-.8-5.3-.8-3.5 0-6.8 1-9.7 2.7-3.6 2.2-6.4 5.7-7.8 9.8 1.4-1.9 3.1-3.6 5.1-4.9 2.9-1.9 6.4-3 10.1-3 2.8 0 5.4.6 7.8 1.7 1.8.8 3.4 1.9 4.8 3.3l2.8-4.2 3.6-5.5c-3.2-2.6-7.2-4.2-11.6-4.2z" fill="#f89621"/>
                                            <path d="M50.9 25.7v.7c0 4.2-1.7 7.7-1.9 8.1-.2.4-.4.7-.6 1.1-1.5 2.7-3.5 5-6 6.8-3.4 2.4-7.5 3.9-12 3.9-4.9 0-9.5-1.7-13-4.7-4.6-3.8-7.6-9.5-7.6-15.9v-2.4c0-.2 0-.3.1-.5l.3-1.8c0-.2.1-.4.1-.6 0-.1.1-.2.1-.3.1-.2.1-.4.2-.5.1-.3.2-.6.3-.8 0-.1.1-.2.1-.3.1-.2.1-.4.2-.5.1-.1.1-.3.2-.4.6-1.5 1.5-2.9 2.4-4.2.2-.3.5-.6.7-.9.1-.1.2-.3.4-.4.1-.1.1-.2.2-.2.1-.1.1-.2.2-.2.3-.4.7-.7 1.1-1 .3-.3.6-.5.9-.8 0 .1-.1.1-.1.2s-.1.2-.1.2c-1.2 2.4-2 5.3-2.3 8.3-.1.8-.1 1.6-.1 2.5 0 10.8 6.3 19.5 14.1 19.5h.8c1.1 0 2.2-.2 3.3-.4 5.3-1.4 9.2-6.3 9.2-12v-.3c-.1-3.4-1.5-6.5-3.8-8.6 1.6 0 3.2.3 4.7.7 2.9.7 5.5 2.1 7.8 3.9l.1.1c-.1.4 0 1.1 0 1.7z" fill="#f89621"/>
                                            <path d="M50.9 25.7v.7c0 4.4-2 8.2-2 8.2-.2.4-.4.7-.6 1.1-1.5 2.7-3.6 5-6.1 6.8-3.5 2.6-7.7 3.9-12.1 3.9-4.8 0-9.4-1.7-13.1-4.7-4.8-3.9-7.6-9.8-7.6-16 0-6.2 2.7-11.9 7.5 15.9 3.6 3 8.3 4.6 13 4.6 4.3 0 8.5-1.3 12-3.9 2.5-1.8 4.5-4.1 6-6.8.2-.4.4-.7.5-1.1 0 0 2-3.7 2-8.1v-.7c0-.7 0-1.3-.1-2v-.1l.1.1.1.1c.2.8.2 1.4.2 2z" fill="#f89621"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block font-extrabold text-sm leading-tight text-slate-800">Nagad</span>
                                        <span class="block text-slate-400 text-[10px] font-bold mt-0.5">Fast mobile banking transfer</span>
                                    </div>
                                </div>
                                <span x-show="paymentMethod === 'nagad'" class="text-[#F15A22] pr-2">
                                    <i class="fas fa-check-circle text-lg"></i>
                                </span>
                            </button>

                            <!-- Rocket Option -->
                            <button type="button" @click="paymentMethod = 'rocket'; open = false; resetErrors();"
                                    class="w-full text-left p-3 rounded-2xl flex items-center justify-between transition-all duration-200 border border-transparent cursor-pointer group"
                                    :class="paymentMethod === 'rocket' ? 'bg-[#8C3494]/5 border-[#8C3494]/20 shadow-sm shadow-[#8C3494]/5' : 'hover:bg-slate-50'">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center shadow-sm flex-shrink-0 transition-transform duration-300 group-hover:scale-105"
                                         :class="paymentMethod === 'rocket' ? 'ring-4 ring-[#8C3494]/20 shadow-md shadow-[#8C3494]/10' : ''">
                                        <svg viewBox="85 0 85 85" class="w-7 h-7">
                                            <path fill="#8C3494" d="M 148.546875 16.363281 L 119.070312 45.933594 L 121.101562 62.507812 L 126.5625 51.128906 L 143.367188 72.621094 L 166.894531 0 L 88.542969 32.660156 L 109.757812 43.824219 Z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block font-extrabold text-sm leading-tight text-slate-800">Rocket</span>
                                        <span class="block text-slate-400 text-[10px] font-bold mt-0.5">DBBL mobile banking wallet</span>
                                    </div>
                                </div>
                                <span x-show="paymentMethod === 'rocket'" class="text-[#8C3494] pr-2">
                                    <i class="fas fa-check-circle text-lg"></i>
                                </span>
                            </button>

                            <!-- Upay Option -->
                            <button type="button" @click="paymentMethod = 'upay'; open = false; resetErrors();"
                                    class="w-full text-left p-3 rounded-2xl flex items-center justify-between transition-all duration-200 border border-transparent cursor-pointer group"
                                    :class="paymentMethod === 'upay' ? 'bg-[#005C97]/5 border-[#005C97]/20 shadow-sm shadow-[#005C97]/5' : 'hover:bg-slate-50'">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center shadow-sm flex-shrink-0 transition-transform duration-300 group-hover:scale-105"
                                         :class="paymentMethod === 'upay' ? 'ring-4 ring-[#005C97]/20 shadow-md shadow-[#005C97]/10' : ''">
                                        <svg viewBox="0 0 150 135" class="w-7 h-7">
                                            <!-- Yellow Circle -->
                                            <path fill="#FBC503" d="M 44.441406 19.875 C 44.441406 9.078125 35.652344 0.324219 24.8125 0.324219 C 13.96875 0.324219 5.179688 9.078125 5.179688 19.875 C 5.179688 30.671875 13.96875 39.421875 24.8125 39.421875 C 35.652344 39.421875 44.441406 30.671875 44.441406 19.875 Z"/>
                                            <!-- Blue Circle -->
                                            <path fill="#0D56A3" d="M 144.289062 19.875 C 144.289062 9.078125 135.5 0.324219 124.65625 0.324219 C 113.816406 0.324219 105.027344 9.078125 105.027344 19.875 C 105.027344 30.671875 113.816406 39.421875 124.65625 39.421875 C 135.5 39.421875 144.289062 30.671875 144.289062 19.875 Z"/>
                                            <!-- Blue U Loop -->
                                            <path fill="#0D56A3" d="M 57.878906 114.09375 C 57.316406 119.863281 59.648438 125.152344 63.671875 128.675781 C 66.648438 131.320312 70.671875 132.921875 75.015625 133.003906 C 85.234375 133.164062 95.691406 131.960938 105.589844 128.597656 C 130.851562 120.265625 144.691406 98.710938 144.527344 72.59375 C 144.527344 70.832031 144.527344 67.386719 144.527344 63.859375 C 144.527344 61.296875 143.5625 58.894531 142.035156 57.050781 C 140.105469 54.726562 137.128906 53.285156 133.910156 53.285156 C 128.761719 53.285156 123.53125 53.285156 118.382812 53.285156 C 115.003906 53.285156 112.023438 54.808594 110.09375 57.210938 C 108.566406 59.054688 107.679688 61.375 107.679688 63.941406 L 107.679688 67.386719 C 107.679688 68.585938 107.679688 71.472656 107.679688 72.511719 C 107.679688 76.917969 106.714844 82.046875 104.625 85.574219 C 102.050781 90.058594 98.429688 92.785156 93.28125 94.867188 C 87.164062 97.269531 80.726562 98.3125 74.132812 98.710938 C 70.109375 98.953125 66.488281 100.554688 63.589844 103.117188 C 60.375 105.683594 58.28125 109.609375 57.878906 114.09375 Z"/>
                                            <!-- Yellow U Loop -->
                                            <path fill="#FBC503" d="M 91.671875 114.09375 C 92.234375 119.863281 89.898438 125.152344 85.878906 128.675781 C 82.902344 131.320312 78.878906 132.921875 74.535156 133.003906 C 64.316406 133.164062 53.855469 131.960938 43.960938 128.597656 C 18.699219 120.265625 4.859375 98.710938 5.019531 72.59375 C 5.019531 70.832031 5.019531 67.386719 5.019531 63.859375 C 5.019531 61.296875 5.984375 58.894531 7.515625 57.050781 C 9.445312 54.726562 12.421875 53.285156 15.640625 53.285156 C 20.789062 53.285156 26.019531 53.285156 31.167969 53.285156 C 34.546875 53.285156 37.523438 54.808594 39.453125 57.210938 C 40.984375 59.054688 41.867188 61.375 41.867188 63.941406 L 41.867188 67.386719 C 41.867188 68.585938 41.867188 71.472656 41.867188 72.511719 C 41.867188 76.917969 42.835938 82.046875 44.925781 85.574219 C 47.5 90.058594 51.121094 92.785156 56.269531 94.867188 C 62.382812 97.269531 68.820312 98.3125 75.417969 98.710938 C 79.441406 98.953125 83.0625 100.554688 85.957031 103.117188 C 89.175781 105.683594 91.269531 109.609375 91.671875 114.09375 Z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block font-extrabold text-sm leading-tight text-slate-800">Upay</span>
                                        <span class="block text-slate-400 text-[10px] font-bold mt-0.5">UCB mobile banking wallet</span>
                                    </div>
                                </div>
                                <span x-show="paymentMethod === 'upay'" class="text-[#005C97] pr-2">
                                    <i class="fas fa-check-circle text-lg"></i>
                                </span>
                            </button>

                            <!-- Bank Option -->
                            <button type="button" @click="paymentMethod = 'bank'; open = false; resetErrors();"
                                    class="w-full text-left p-3 rounded-2xl flex items-center justify-between transition-all duration-200 border border-transparent cursor-pointer group"
                                    :class="paymentMethod === 'bank' ? 'bg-slate-900/5 border-slate-900/20 shadow-sm' : 'hover:bg-slate-50'">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-emerald-400 shadow-sm flex-shrink-0 transition-transform duration-300 group-hover:scale-105"
                                         :class="paymentMethod === 'bank' ? 'ring-4 ring-slate-950/20' : ''">
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 21h18M3 10h18M5 10v11M19 10v11M9 10v11M15 10v11M4 6l8-4 8 4M12 12v3"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block font-extrabold text-sm leading-tight text-slate-950">Bank Transfer</span>
                                        <span class="block text-slate-400 text-[10px] font-bold mt-0.5">Direct to any local bank account</span>
                                    </div>
                                </div>
                                <span x-show="paymentMethod === 'bank'" class="text-slate-900 pr-2">
                                    <i class="fas fa-check-circle text-lg"></i>
                                </span>
                            </button>
                        </div>
                    </div>

                    {{-- Dynamic Mobile Fields --}}
                    <div x-show="paymentMethod !== 'bank'" class="space-y-4" x-transition>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Mobile Account Number <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="mobileAccountNumber" placeholder="e.g. 017XXXXXXXX"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none text-slate-800 font-bold transition shadow-inner text-sm font-mono-jb"
                                   :class="{'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500': errors.account_number}"/>
                            <template x-if="errors.account_number">
                                <p class="text-rose-500 text-xs mt-1 ml-1" x-text="errors.account_number[0]"></p>
                            </template>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Account Type <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-2 gap-3">
                                <template x-for="type in ['personal', 'agent']">
                                    <button type="button" @click="mobileAccountType = type"
                                            class="border rounded-2xl py-3 text-center transition font-black text-xs capitalize tracking-wider outline-none active:scale-95 duration-100"
                                            :class="{'border-indigo-500 bg-indigo-50 text-indigo-700': mobileAccountType === type, 'border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700': mobileAccountType !== type}">
                                        <span x-text="type"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- Dynamic Bank Fields --}}
                    <div x-show="paymentMethod === 'bank'" class="space-y-4" x-transition>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Bank Name <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="bankName" placeholder="e.g. Islami Bank Bangladesh PLC"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none text-slate-800 font-bold transition shadow-inner text-sm"
                                   :class="{'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500': errors.bank_name}"/>
                            <template x-if="errors.bank_name">
                                <p class="text-rose-500 text-xs mt-1 ml-1" x-text="errors.bank_name[0]"></p>
                            </template>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Account Name <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="accountName" placeholder="e.g. Shaik Alve Rajun"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none text-slate-800 font-bold transition shadow-inner text-sm"
                                   :class="{'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500': errors.account_name}"/>
                            <template x-if="errors.account_name">
                                <p class="text-rose-500 text-xs mt-1 ml-1" x-text="errors.account_name[0]"></p>
                            </template>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Account Number <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="bankAccountNumber" placeholder="e.g. 2050XXXXXXXXXXXXX"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none text-slate-800 font-bold transition shadow-inner text-sm font-mono-jb"
                                   :class="{'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500': errors.account_number}"/>
                            <template x-if="errors.account_number">
                                <p class="text-rose-500 text-xs mt-1 ml-1" x-text="errors.account_number[0]"></p>
                            </template>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Branch Name <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="branchName" placeholder="e.g. Khulna Branch"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none text-slate-800 font-bold transition shadow-inner text-sm"
                                   :class="{'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500': errors.branch_name}"/>
                            <template x-if="errors.branch_name">
                                <p class="text-rose-500 text-xs mt-1 ml-1" x-text="errors.branch_name[0]"></p>
                            </template>
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">Notes <span class="font-normal text-slate-400">(optional)</span></label>
                        <textarea x-model="notes" rows="2" placeholder="Any additional info for admin…"
                                  class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none resize-none transition text-sm shadow-inner"></textarea>
                    </div>

                    @if($availableBalance < 1)
                    <div class="bg-amber-50 border border-amber-200 text-amber-700 px-5 py-4 rounded-2xl text-xs font-bold flex items-start gap-2.5">
                        <i class="fas fa-exclamation-triangle mt-0.5"></i>
                        <span>Your available balance (৳{{ number_format($availableBalance, 2) }}) is below the minimum withdrawal limit of ৳1.</span>
                    </div>
                    @endif

                    <button type="submit"
                            :disabled="loading || {{ $availableBalance < 1 ? 'true' : 'false' }}"
                            class="w-full group btn-shine-effect bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-700 text-white font-extrabold py-4 rounded-2xl transition-all duration-300 shadow-xl shadow-indigo-500/25 hover:shadow-indigo-500/40 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.99] flex items-center justify-center gap-3 active:scale-[0.98] transform cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed border border-indigo-500/30 shadow-[inset_0_1px_2px_rgba(255,255,255,0.25)]">
                        <span x-show="!loading" class="flex items-center gap-2.5 text-sm font-extrabold uppercase tracking-widest">
                            <i class="fas fa-wallet text-indigo-200 transition-colors duration-300 group-hover:text-white group-hover:scale-110 transform"></i>
                            <span>Submit Withdraw Request</span>
                            <i class="fas fa-arrow-right text-xs text-indigo-200 transition-transform duration-300 group-hover:translate-x-1.5 transform"></i>
                        </span>
                        <span x-show="loading" class="flex items-center gap-2.5 text-sm font-extrabold uppercase tracking-widest">
                            <span class="loader-spin"></span>
                            <span>Processing Request...</span>
                        </span>
                    </button>
                </form>
            </div>
            @endif

            <div class="bg-white border border-slate-100 rounded-[2rem] p-6 shadow-md shadow-slate-100/50">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-1.5"><i class="fa-solid fa-lightbulb text-amber-400"></i> Balance Breakdown</h4>
                <div class="space-y-3.5 text-xs font-bold text-slate-700">
                    <div class="flex justify-between items-center py-2.5 border-b border-slate-50">
                        <span class="text-slate-400">Total Earned Revenue</span>
                        <span class="text-slate-800 font-mono-jb">৳{{ number_format($totalEarned, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-slate-50">
                        <span class="text-slate-400">Settled Withdrawals</span>
                        <span class="text-emerald-600 font-mono-jb">− ৳{{ number_format($totalApproved, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-slate-50">
                        <span class="text-slate-400">Locked In Progress</span>
                        <span class="text-amber-500 font-mono-jb">− ৳{{ number_format($totalPending, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 pt-2">
                        <span class="font-extrabold text-slate-800">Available Payout Balance</span>
                        <span class="font-black text-lg font-mono-jb {{ $availableBalance > 0 ? 'text-indigo-600' : 'text-slate-400' }}">
                            ৳{{ number_format($availableBalance, 2) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════
             RIGHT: HISTORY TABLE
        ═══════════════════════════════════════════ --}}
        <div class="lg:col-span-3">
            <div class="bg-white border border-slate-100 rounded-[2rem] shadow-md shadow-slate-100/50 overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                    <div>
                        <h2 class="font-black text-slate-800 text-lg">Withdrawal Activity</h2>
                        <p class="text-slate-400 text-sm mt-0.5">Records of payouts requested from your account.</p>
                    </div>
                    <div class="text-right text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1.5 rounded-full border border-slate-100/50">
                        {{ $withdrawRequests->total() }} entries
                    </div>
                </div>

                @if($withdrawRequests->isEmpty())
                <div class="py-20 text-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100/50">
                        <i class="fas fa-money-bill-transfer text-slate-300 text-2xl"></i>
                    </div>
                    <p class="text-slate-500 font-bold text-sm">No withdrawals recorded</p>
                    <p class="text-slate-400 text-xs mt-1">Submit your first request using the form on the left.</p>
                </div>
                @else
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-slate-400 text-[10px] font-black uppercase tracking-wider">Date</th>
                                <th class="px-6 py-4 text-slate-400 text-[10px] font-black uppercase tracking-wider">Method</th>
                                <th class="px-6 py-4 text-slate-400 text-[10px] font-black uppercase tracking-wider">Payment Details</th>
                                <th class="px-6 py-4 text-slate-400 text-[10px] font-black uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-4 text-slate-400 text-[10px] font-black uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-slate-400 text-[10px] font-black uppercase tracking-wider">Txn ID</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($withdrawRequests as $req)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 text-slate-500 text-xs whitespace-nowrap">
                                    <span class="font-bold text-slate-700">{{ $req->created_at->format('d M Y') }}</span><br>
                                    <span class="text-slate-400 font-mono-jb">{{ $req->created_at->format('h:i A') }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                    $methodColors = [
                                        'bkash'  => 'bg-pink-50 text-pink-700 border-pink-200',
                                        'nagad'  => 'bg-orange-50 text-orange-700 border-orange-200',
                                        'rocket' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'upay'   => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'bank'   => 'bg-slate-900 text-slate-300 border-slate-800',
                                    ];
                                    @endphp
                                    <span class="px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $methodColors[$req->payment_method] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ $req->payment_method }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600 text-xs font-semibold max-w-[200px] truncate" title="{{ $req->payment_details }}">
                                    {{ $req->payment_details }}
                                </td>
                                <td class="px-6 py-4 font-black text-slate-800 font-mono-jb">৳{{ number_format($req->amount, 0) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                    $statusMap = [
                                        'pending'   => ['class' => 'bg-amber-50 text-amber-700 border-amber-200',   'icon' => 'fa-solid fa-hourglass-half'],
                                        'approved'  => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'icon' => 'fa-solid fa-circle-check'],
                                        'completed' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'icon' => 'fa-solid fa-circle-check'],
                                        'rejected'  => ['class' => 'bg-rose-50 text-rose-700 border-rose-200',       'icon' => 'fa-solid fa-circle-xmark'],
                                    ];
                                    $sm = $statusMap[$req->status] ?? ['class' => 'bg-slate-100 text-slate-600 border-slate-200', 'icon' => 'fa-solid fa-circle-notch'];
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $sm['class'] }}">
                                        <i class="{{ $sm['icon'] }} text-[9px]"></i>
                                        <span>{{ $req->status }}</span>
                                    </span>
                                    @if($req->admin_note)
                                    <p class="text-xs text-slate-400 mt-1 max-w-[150px] truncate" title="{{ $req->admin_note }}">
                                        <i class="fa-solid fa-comment-dots text-slate-400 mr-1"></i> {{ $req->admin_note }}
                                    </p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 font-mono-jb">
                                    {{ $req->transaction_id ?: '—' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($withdrawRequests->hasPages())
                <div class="p-4 border-t border-slate-50">
                    {{ $withdrawRequests->links() }}
                </div>
                @endif
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function withdrawPage() {
    return {
        // Popups and countdowns
        showSuccessPopup: false,
        popupTimer: 5,
        countdown: {{ $activeLock ? $activeLock->processingSecondsRemaining() : 0 }},
        
        // Form fields
        amount: '',
        paymentMethod: 'bkash',
        mobileAccountNumber: '{{ $merchant->bkash_number ?? $merchant->nagad_number ?? "" }}',
        mobileAccountType: 'personal',
        bankName: '',
        accountName: '',
        bankAccountNumber: '',
        branchName: '',
        notes: '',
        
        // Form states
        loading: false,
        errors: {},
        toast: { show: false, type: 'success', message: '' },

        getMethodEmoji(method) {
            const emojis = { bkash: '💳', nagad: '📱', rocket: '🚀', upay: '⚡', bank: '🏦' };
            return emojis[method] || '💳';
        },
        getMethodLabel(method) {
            const labels = { bkash: 'bKash', nagad: 'Nagad', rocket: 'Rocket', upay: 'Upay', bank: 'Bank' };
            return labels[method] || 'bKash';
        },
        resetErrors() {
            this.errors = {};
        },
        showToast(type, message) {
            this.toast.type = type;
            this.toast.message = message;
            this.toast.show = true;
            setTimeout(() => { this.toast.show = false; }, 4000);
        },
        get formattedCountdown() {
            if (this.countdown <= 0) return '00:00:00';
            const h = Math.floor(this.countdown / 3600);
            const m = Math.floor((this.countdown % 3600) / 60);
            const s = this.countdown % 60;
            return [h, m, s].map(v => String(v).padStart(2, '0')).join(':');
        },
        init() {
            if (this.countdown > 0) {
                const ct = setInterval(() => {
                    if (this.countdown > 0) {
                        this.countdown--;
                    } else {
                        clearInterval(ct);
                    }
                }, 1000);
            }
        },
        async submitForm() {
            this.loading = true;
            this.errors = {};

            const payload = {
                amount: this.amount,
                payment_method: this.paymentMethod,
                notes: this.notes
            };

            if (this.paymentMethod === 'bank') {
                payload.bank_name = this.bankName;
                payload.account_name = this.accountName;
                payload.account_number = this.bankAccountNumber;
                payload.branch_name = this.branchName;
            } else {
                payload.account_number = this.mobileAccountNumber;
                payload.account_type = this.mobileAccountType;
            }

            try {
                const response = await fetch('{{ route("merchant.finance.withdraw.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    this.showToast('success', data.message);
                    this.showSuccessPopup = true;
                    this.amount = '';
                    this.notes = '';
                    this.bankName = '';
                    this.accountName = '';
                    this.bankAccountNumber = '';
                    this.branchName = '';
                    
                    // Countdown auto-close and reload
                    const t = setInterval(() => {
                        this.popupTimer--;
                        if (this.popupTimer <= 0) {
                            clearInterval(t);
                            this.showSuccessPopup = false;
                            window.location.reload();
                        }
                    }, 1000);
                } else {
                    this.loading = false;
                    if (data.errors) {
                        this.errors = data.errors;
                        this.showToast('error', 'Please correct the highlighted validation errors.');
                    } else {
                        this.showToast('error', data.message || 'An error occurred during submission.');
                    }
                }
            } catch (err) {
                this.loading = false;
                this.showToast('error', 'Network error. Please try again.');
            }
        }
    }
}
</script>
@endsection
