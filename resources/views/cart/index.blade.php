@extends('layouts.app')

@section('title', 'Shopping Cart - Zila Seba')

@section('content')
    <!-- Background subtle design elements -->
    <div class="relative min-h-screen bg-slate-55/30 dark:bg-slate-950/30 py-12">
        <div class="container mx-auto px-4 max-w-6xl">
            
            <!-- Premium Header -->
            <div class="flex items-center gap-4 mb-10">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-650 dark:text-emerald-400 flex items-center justify-center shadow-sm border border-emerald-100/20">
                    <svg xmlns="http://www.w3.org/2050/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-black text-slate-800 dark:text-white tracking-tight">Shopping Cart</h1>
                    <p class="text-sm text-slate-400 dark:text-slate-500 font-semibold mt-1">Manage items before checkout</p>
                </div>
            </div>

            @if(count($cart) > 0)
                <div class="flex flex-col lg:flex-row gap-8 items-start">
                    <!-- Cart Items List (Cards) -->
                    <div class="w-full lg:w-2/3 space-y-4">
                        @foreach($cart as $key => $item)
                            @php
                                $product = \App\Models\Product::find($item['product_id']);
                                $productUrl = $product ? "/zila-hat/{$product->slug}" : "#";
                            @endphp
                            <div class="group relative bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800/80 p-4 sm:p-5 shadow-sm hover:shadow-xl hover:shadow-slate-150/40 dark:hover:shadow-none hover:-translate-y-0.5 hover:border-emerald-500/20 dark:hover:border-emerald-500/30 transition-all duration-300 flex items-start gap-4">
                                
                                <!-- Full Card Absolute Clickable Link -->
                                <a href="{{ $productUrl }}" class="absolute inset-0 rounded-3xl z-10" aria-label="View {{ $item['name'] }} details"></a>
                                
                                <!-- Product Image -->
                                <div class="relative z-20 w-16 h-16 sm:w-24 sm:h-24 bg-slate-50 dark:bg-slate-950 rounded-2xl overflow-hidden border border-slate-100/80 dark:border-slate-800 flex-none pointer-events-none">
                                    <img src="{{ Storage::url($item['image']) }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" alt="{{ $item['name'] }}">
                                    <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>
                                
                                <!-- Info and Price Container -->
                                <div class="relative z-20 flex-grow flex flex-col sm:flex-row sm:items-center justify-between gap-4 self-stretch">
                                    <!-- Product Info -->
                                    <div class="flex-grow flex flex-col justify-center pointer-events-none">
                                        <h3 class="font-bold text-slate-850 dark:text-slate-100 text-base sm:text-lg leading-snug group-hover:text-primary transition-colors duration-300 line-clamp-2 sm:line-clamp-1">
                                            {{ $item['name'] }}
                                        </h3>
                                        
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                            @if($product && $product->unit_value)
                                                <span class="inline-flex items-center gap-1 bg-emerald-50/60 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 text-[10px] font-black px-2 py-0.5 rounded border border-emerald-100/20">
                                                    {{ $product->unit_value }} {{ $product->unit_type }}
                                                </span>
                                            @endif
                                            
                                            @if($product && $product->category)
                                                <span class="inline-flex items-center bg-slate-50 dark:bg-slate-805 text-slate-400 dark:text-slate-500 text-[10px] font-bold px-2 py-0.5 rounded border border-slate-100/40">
                                                    {{ $product->category->name }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-3 text-[10px] font-black text-slate-400 group-hover:text-primary transition-colors duration-300 inline-flex items-center gap-0.5">
                                            <span>View Details</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 transform group-hover:translate-x-0.5 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                            </svg>
                                        </div>
                                    </div>
                                    
                                    <!-- Pricing & Action Buttons -->
                                    <div class="flex items-center justify-between sm:justify-end gap-4 sm:gap-8 pt-3 sm:pt-0 border-t border-slate-50 sm:border-t-0 dark:border-slate-800 w-full sm:w-auto shrink-0">
                                        <!-- Price & Qty Block -->
                                        <div class="text-left sm:text-right pointer-events-none">
                                            <div class="text-[9px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
                                                Price
                                            </div>
                                            <div class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 font-bold mt-0.5">
                                                {{ number_format($item['price'], 0) }} ৳ <span class="text-slate-400 mx-0.5">×</span> <span class="bg-slate-55 dark:bg-slate-850 text-slate-700 dark:text-slate-300 px-1.5 py-0.5 rounded font-black text-[10px]">{{ $item['quantity'] }}</span>
                                            </div>
                                        </div>

                                        <!-- Subtotal Block -->
                                        <div class="text-right pointer-events-none">
                                            <div class="text-[9px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
                                                Subtotal
                                            </div>
                                            <div class="text-base sm:text-lg font-black text-primary mt-0.5">
                                                {{ number_format($item['price'] * $item['quantity'], 0) }} ৳
                                            </div>
                                        </div>

                                        <!-- Remove Button -->
                                        <form action="/cart/remove/{{ $key }}" method="POST" class="relative z-30">
                                            @csrf
                                            <button type="submit" class="w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center rounded-xl sm:rounded-2xl bg-rose-50/40 hover:bg-rose-55 dark:bg-rose-950/10 dark:hover:bg-rose-950/20 text-rose-500 dark:text-rose-455 hover:text-rose-600 transition-all duration-300 border border-rose-100/30 dark:border-rose-900/30 hover:border-rose-200 group/btn shadow-sm" title="Remove item">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 transform group-hover/btn:scale-110 transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Summary Column -->
                    <div class="w-full lg:w-1/3">
                        <div class="bg-gradient-to-b from-slate-900 to-slate-950 rounded-[2rem] p-6 sm:p-8 text-white space-y-8 sticky top-24 shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-800">
                            <h3 class="text-xl font-bold tracking-tight">Order Summary</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between text-slate-400 font-medium">
                                    <span>Subtotal</span>
                                    <span class="text-white font-bold">{{ number_format($total, 0) }} ৳</span>
                                </div>
                                <div class="flex justify-between text-slate-400 font-medium">
                                    <span>Shipping</span>
                                    <span class="text-emerald-400 font-bold">Calculated at checkout</span>
                                </div>
                                <hr class="border-white/10">
                                <div class="flex justify-between items-center text-lg">
                                    <span>Total</span>
                                    <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent font-black text-2xl">
                                        {{ number_format($total, 0) }} ৳
                                    </span>
                                </div>
                            </div>
                            
                            <div class="space-y-4">
                                <a href="/checkout" class="flex w-full bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white py-4 rounded-2xl font-bold items-center justify-center gap-2 transition-all duration-300 hover:scale-[1.02] shadow-lg shadow-emerald-500/20 active:scale-[0.98]">
                                    <span>Proceed to Checkout</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                                <a href="/zila-hat" class="flex items-center justify-center gap-1.5 text-center text-xs text-slate-400 hover:text-white py-1 transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                    <span>Back to Zila Hat</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart State -->
                <div class="py-20 text-center space-y-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm max-w-2xl mx-auto">
                    <div class="w-24 h-24 bg-slate-50 dark:bg-slate-950 rounded-full flex items-center justify-center mx-auto text-4xl shadow-inner">🛒</div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Your cart is empty</h2>
                        <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">Looks like you haven't added anything to your cart yet.</p>
                    </div>
                    <a href="/zila-hat" class="inline-flex bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white px-10 py-4 rounded-2xl font-bold transition-all duration-300 hover:scale-[1.02] shadow-lg shadow-emerald-500/20 active:scale-[0.98]">
                        Browse Zila Hat
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
