@extends('layouts.app')

@section('title', 'Payment Failed - Zila Seba')

@section('content')
<div class="min-h-screen bg-slate-50 py-12 flex items-center justify-center font-sans">
    <div class="container mx-auto px-4 max-w-lg">
        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 text-center">
            <div class="w-20 h-20 bg-rose-100 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
            
            <h1 class="text-3xl font-extrabold text-slate-800 mb-2">Payment Failed!</h1>
            <p class="text-slate-600 mb-6">We're sorry, but the online payment transaction could not be processed successfully. Please try again or choose a different payment method.</p>
            
            @if($order)
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 mb-8 text-left">
                    <div class="grid grid-cols-2 gap-y-3 text-sm">
                        <span class="text-slate-500">Order ID:</span>
                        <span class="font-bold text-slate-800">#ORD-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                        
                        <span class="text-slate-500">Total Amount:</span>
                        <span class="font-bold text-slate-800">{{ number_format($order->total_amount, 0) }} ৳</span>

                        <span class="text-slate-500">Payment Status:</span>
                        <span class="font-bold text-rose-600 uppercase">{{ $order->payment_status }}</span>
                    </div>
                </div>
            @elseif($merchantTransactionId)
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 mb-8 text-left">
                    <div class="grid grid-cols-2 gap-y-3 text-sm">
                        <span class="text-slate-500">Transaction ID:</span>
                        <span class="font-bold text-slate-800 break-all">{{ $merchantTransactionId }}</span>
                    </div>
                </div>
            @endif
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('checkout.index') }}" class="px-6 py-3.5 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl shadow-md transition-all">
                    Retry Checkout
                </a>
                <a href="/support" class="px-6 py-3.5 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl shadow-sm hover:bg-slate-50 transition-all">
                    Contact Support
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
