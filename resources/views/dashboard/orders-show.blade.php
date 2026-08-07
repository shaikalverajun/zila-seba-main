@extends('layouts.dashboard')

@section('title', 'Order #' . $order->id . ' - Zila Seba')

@section('dashboard_content')
<div class="bg-slate-50 min-h-screen py-12 md:py-20">
    <div class="container mx-auto px-4 max-w-5xl">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div class="space-y-1">
                <div class="flex items-center space-x-3 text-sm text-slate-500 font-bold uppercase tracking-widest">
                    <a href="{{ route('dashboard') }}" class="hover:text-primary transition">Dashboard</a>
                    <span>/</span>
                    <span>Order Details</span>
                </div>
                <h1 class="text-4xl font-black text-slate-800 tracking-tight">Order #{{ $order->id }}</h1>
                <p class="text-slate-500 font-medium">Placed on {{ $order->created_at->format('d M, Y') }} at {{ $order->created_at->format('h:i A') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-6 py-2 rounded-full font-black text-xs uppercase tracking-widest shadow-sm border
                    @if($order->status == 'completed') bg-emerald-50 text-emerald-600 border-emerald-100
                    @elseif($order->status == 'pending') bg-amber-50 text-amber-600 border-amber-100
                    @elseif($order->status == 'cancelled') bg-red-50 text-red-600 border-red-100
                    @else bg-blue-50 text-blue-600 border-blue-100 @endif">
                    Status: {{ ucfirst($order->status) }}
                </span>
                <span class="px-6 py-2 rounded-full font-black text-xs uppercase tracking-widest shadow-sm border
                    @if($order->payment_status == 'paid') bg-emerald-50 text-emerald-600 border-emerald-100
                    @else bg-slate-50 text-slate-500 border-slate-100 @endif">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Order Items -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                    <div class="p-8 md:p-10 border-b border-slate-50">
                        <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest mb-2">Order Items</h3>
                        <p class="text-slate-400 text-xs">A list of all products included in this order.</p>
                    </div>
                    <div class="divide-y divide-slate-50">
                        @foreach($order->items as $item)
                            <div class="p-8 md:p-10 flex items-center gap-8 group">
                                <div class="w-24 h-24 bg-slate-50 rounded-3xl overflow-hidden flex-none border border-slate-100 p-2">
                                    @if($item->product->featured_image)
                                        <img src="{{ Storage::url($item->product->featured_image) }}" class="w-full h-full object-contain group-hover:scale-110 transition duration-500">
                                    @else
                                        <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">📦</div>
                                    @endif
                                </div>
                                <div class="flex-1 space-y-1">
                                    <h4 class="font-black text-slate-800 text-lg hover:text-primary transition cursor-pointer">
                                        {{ $item->product->name }}
                                    </h4>
                                    @if($item->variant)
                                        <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">
                                            Variant: {{ implode(' / ', $item->variant->attributes) }}
                                        </p>
                                    @endif
                                    <div class="flex items-center space-x-4 pt-2">
                                        <span class="text-slate-400 text-sm font-bold">{{ $item->quantity }} × ৳{{ number_format($item->price, 0) }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-xl font-black text-slate-800">৳{{ number_format($item->price * $item->quantity, 0) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="p-8 md:p-10 bg-slate-50/50 space-y-4">
                        <div class="flex justify-between items-center text-slate-500 font-bold">
                            <span>Subtotal</span>
                            <span>৳{{ number_format($order->total_amount, 0) }}</span>
                        </div>
                        <div class="flex justify-between items-center text-slate-500 font-bold">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t border-slate-200">
                            <span class="text-xl font-black text-slate-800">Total Amount</span>
                            <span class="text-3xl font-black text-primary">৳{{ number_format($order->total_amount, 0) }}</span>
                        </div>
                    </div>
                </div>

                @if($order->notes)
                    <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Order Notes</h3>
                        <p class="text-slate-600 italic leading-relaxed">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Customer & Shipping Details -->
            <div class="space-y-8">
                <div class="bg-slate-900 rounded-[2.5rem] p-10 text-white shadow-2xl shadow-slate-900/20">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-8">Shipping Address</h3>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-none">📍</div>
                            <div class="space-y-1">
                                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Address</p>
                                <p class="text-sm font-bold leading-relaxed">{{ $order->shipping_address }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-none">📞</div>
                            <div class="space-y-1">
                                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Phone Number</p>
                                <p class="text-sm font-bold leading-relaxed">{{ $order->phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-8">Payment Method</h3>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-xl">💳</div>
                        <div>
                            <p class="font-black text-slate-800">{{ strtoupper($order->payment_method) }}</p>
                            <p class="text-xs text-slate-400 font-bold">Transaction Secured</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <a href="{{ route('shop.index') }}" class="block w-full bg-white border-2 border-slate-100 text-slate-600 font-black py-5 rounded-[2rem] text-center hover:bg-slate-50 transition">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
