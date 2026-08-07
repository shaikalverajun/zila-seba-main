@extends('layouts.merchant')

@section('styles')
<style>
    @keyframes pulse-ring {
        0% { transform: scale(0.95); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
        100% { transform: scale(0.95); opacity: 0.5; }
    }
    .pulsing-dot {
        animation: pulse-ring 2s infinite ease-in-out;
    }
    
    /* Sleek card animations */
    .dashboard-stat-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .dashboard-stat-card:hover {
        transform: translateY(-4px);
    }

    /* Glow highlights for new/unread orders */
    .glow-new-row {
        position: relative;
        background: rgba(244, 63, 94, 0.02) !important;
        box-shadow: 
            inset 3px 0 0 0 #f43f5e,
            0 10px 20px -10px rgba(244, 63, 94, 0.05);
    }
    .glow-new-row:hover {
        background: rgba(244, 63, 94, 0.04) !important;
    }
    
    .glow-new-card {
        border-color: rgba(244, 63, 94, 0.3) !important;
        box-shadow: 
            0 15px 30px -10px rgba(244, 63, 94, 0.08),
            0 0 0 1px rgba(244, 63, 94, 0.05);
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(244, 63, 94, 0.02) 100%);
    }

    /* Custom layout styling */
    .custom-select-trigger {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1rem;
    }

    /* Custom scrollbar for table container */
    .custom-scrollbar::-webkit-scrollbar {
        height: 6px;
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up" x-data="orderFilterConsole()">



    {{-- ═══════════════════════════════════════════
         ADVANCED FILTERS CONSOLE
    ═══════════════════════════════════════════ --}}
    <div class="bg-white border border-slate-200/60 rounded-[2.2rem] p-6 shadow-sm">
        <form x-ref="filterForm" @submit.prevent="submitFilters()" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                
                <!-- Search bar -->
                <div class="relative col-span-1 md:col-span-2">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="text" 
                           name="search"
                           value="{{ request('search') }}"
                           @input.debounce.400ms="submitFilters()"
                           placeholder="Search by Order ID, name, or phone..." 
                           class="w-full bg-slate-50/50 hover:bg-slate-50 border border-slate-200/80 rounded-2xl py-3 pl-11 pr-4 text-sm font-bold text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:bg-white focus:border-emerald-500 transition-all shadow-inner">
                </div>

                <!-- Status Selector -->
                <div class="relative">
                    <select name="status" 
                            @change="submitFilters()"
                            class="custom-select-trigger w-full bg-slate-50/50 hover:bg-slate-50 border border-slate-200/80 rounded-2xl py-3 px-4 text-sm font-bold text-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:bg-white focus:border-emerald-500 transition-all shadow-inner cursor-pointer">
                        <option value="">All Statuses</option>
                        <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New Orders 🆕</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Payment Status Selector -->
                <div class="relative">
                    <select name="payment_status" 
                            @change="submitFilters()"
                            class="custom-select-trigger w-full bg-slate-50/50 hover:bg-slate-50 border border-slate-200/80 rounded-2xl py-3 px-4 text-sm font-bold text-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:bg-white focus:border-emerald-500 transition-all shadow-inner cursor-pointer">
                        <option value="">All Payments</option>
                        <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    </select>
                </div>

                <!-- Sort By Selector -->
                <div class="relative">
                    <select name="sort_by" 
                            @change="submitFilters()"
                            class="custom-select-trigger w-full bg-slate-50/50 hover:bg-slate-50 border border-slate-200/80 rounded-2xl py-3 px-4 text-sm font-bold text-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:bg-white focus:border-emerald-500 transition-all shadow-inner cursor-pointer">
                        <option value="latest" {{ request('sort_by', 'latest') === 'latest' ? 'selected' : '' }}>Date: Newest First</option>
                        <option value="oldest" {{ request('sort_by') === 'oldest' ? 'selected' : '' }}>Date: Oldest First</option>
                        <option value="amount_high" {{ request('sort_by') === 'amount_high' ? 'selected' : '' }}>Amount: High to Low</option>
                        <option value="amount_low" {{ request('sort_by') === 'amount_low' ? 'selected' : '' }}>Amount: Low to High</option>
                    </select>
                </div>
            </div>

            <!-- Date Range & Clear console -->
            <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Date Range</span>
                    <input type="date" 
                           name="date_from" 
                           value="{{ request('date_from') }}"
                           @change="submitFilters()"
                           class="bg-slate-50/50 border border-slate-200/80 rounded-xl py-2 px-3 text-xs font-bold text-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500 shadow-inner">
                    <span class="text-slate-300 font-bold">to</span>
                    <input type="date" 
                           name="date_to" 
                           value="{{ request('date_to') }}"
                           @change="submitFilters()"
                           class="bg-slate-50/50 border border-slate-200/80 rounded-xl py-2 px-3 text-xs font-bold text-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500 shadow-inner">
                </div>
                
                <button type="button" 
                        @click="clearFilters()" 
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-800 text-xs font-black rounded-xl transition shadow-sm">
                    Clear All Filters
                </button>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════
         ORDERS LIST & TABLE OVERHAUL
    ═══════════════════════════════════════════ --}}
    <div id="orders-list-wrapper" class="space-y-6">
        
        <!-- Desktop view Table -->
        <div class="bg-white border border-slate-200/60 rounded-[2.5rem] overflow-x-auto custom-scrollbar hidden lg:block shadow-sm">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-150/40 text-[10px] font-black uppercase tracking-widest text-slate-400">
                        <th class="px-4 py-4">Order ID</th>
                        <th class="px-4 py-4">Customer</th>
                        <th class="px-4 py-4">Items Purchased</th>
                        <th class="px-4 py-4">Amount</th>
                        <th class="px-4 py-4">Payment</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/70 font-bold text-slate-700 bg-white">
                    @php $lastDate = null; @endphp
                    @forelse($orders as $order)
                        @php
                            $currentDate = $order->created_at->format('Y-m-d');
                            $isUnread = in_array($order->id, $unreadOrderIds);
                        @endphp
                        
                        @if($lastDate !== $currentDate && !request('search') && !request('status') && !request('payment_status') && !request('date_from'))
                            <tr class="bg-slate-50/50 border-y border-slate-100/80">
                                <td colspan="7" class="px-4 py-3.5 text-xs font-black text-slate-500 uppercase tracking-widest">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-regular fa-calendar-check text-[11px] text-slate-400"></i>
                                        <span>{{ $order->created_at->format('l, d F Y') }}</span>
                                    </div>
                                </td>
                            </tr>
                            @php $lastDate = $currentDate; @endphp
                        @endif
                        
                        <tr id="order-row-{{ $order->id }}" class="hover:bg-slate-50/40 transition duration-200 {{ ($isUnread && $order->status === 'pending') ? 'glow-new-row' : '' }}">
                            <!-- Order ID -->
                            <td class="px-4 py-4 cursor-pointer" @click="viewOrder({{ $order->id }})">
                                <div class="flex items-center gap-2.5">
                                    <span class="text-slate-800 font-extrabold font-mono hover:text-indigo-600 transition">
                                        #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>
                                    @if($isUnread && $order->status === 'pending')
                                        <span id="new-badge-{{ $order->id }}" class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-rose-500 text-white tracking-widest shadow-md shadow-rose-500/25 border-none inline-flex items-center gap-0.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white pulsing-dot"></span> New
                                        </span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-400 font-bold block mt-1 tracking-tight">
                                    Placed: {{ $order->created_at->format('h:i A') }}
                                </span>
                            </td>

                            <!-- Customer info -->
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-white flex items-center justify-center font-black text-xs shadow-md">
                                        {{ substr(optional($order->user)->name ?: 'U', 0, 1) }}
                                    </div>
                                    <div class="leading-tight">
                                        <p class="text-slate-800 font-black text-sm">{{ optional($order->user)->name ?: 'Unknown' }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold tracking-tight mt-0.5">{{ $order->phone }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Items Purchased -->
                            <td class="px-4 py-4 text-slate-600 font-semibold max-w-[200px] truncate" title="@foreach($order->items as $item){{ $item->quantity }}x {{ optional($item->product)->name }}, @endforeach">
                                @foreach($order->items as $item)
                                    <div class="truncate text-xs text-slate-600">{{ $item->quantity }}x {{ optional($item->product)->name }}</div>
                                @endforeach
                            </td>

                            <!-- Amount -->
                            <td class="px-4 py-4 text-slate-800 font-extrabold font-mono text-sm">
                                @php
                                    $total = $order->items->sum(function($item) { return $item->price * $item->quantity; });
                                @endphp
                                ৳{{ number_format($total, 2) }}
                            </td>

                            <!-- Payment status -->
                            <td class="px-4 py-4">
                                @php
                                    $payColors = [
                                        'paid' => 'bg-emerald-50 text-emerald-600 border-emerald-100 shadow-[0_2px_8px_rgba(16,185,129,0.02)]',
                                        'pending' => 'bg-amber-50 text-amber-600 border-amber-100 shadow-[0_2px_8px_rgba(245,158,11,0.02)]',
                                        'unpaid' => 'bg-slate-50 text-slate-600 border-slate-100',
                                        'failed' => 'bg-rose-50 text-rose-600 border-rose-100 shadow-[0_2px_8px_rgba(244,63,94,0.02)]',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $payColors[$order->payment_status] ?? 'bg-slate-50 text-slate-600 border-slate-100' }}">
                                    {{ $order->payment_status }}
                                </span>
                            </td>

                            <!-- Order Status -->
                            <td class="px-4 py-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-50 text-amber-600 border-amber-150',
                                        'confirmed' => 'bg-blue-50 text-blue-600 border-blue-150',
                                        'shipped' => 'bg-indigo-50 text-indigo-600 border-indigo-150',
                                        'delivered' => 'bg-emerald-50 text-emerald-600 border-emerald-150',
                                        'cancelled' => 'bg-rose-50 text-rose-600 border-rose-150',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $statusColors[$order->status] ?? 'bg-slate-50 text-slate-600' }}">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <!-- Action Buttons -->
                            <td class="px-4 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="viewOrder({{ $order->id }})" class="bg-white hover:bg-slate-50 text-slate-700 px-2.5 py-1.5 rounded-lg text-xs font-extrabold transition flex items-center gap-1 border border-slate-200 shadow-sm transform hover:-translate-y-0.5 duration-200">
                                        <i class="fa-solid fa-eye text-[10px] text-slate-400"></i> View
                                    </button>
                                    <a href="{{ route('merchant.orders.print', $order) }}" target="_blank" class="bg-white hover:bg-slate-50 text-slate-700 px-2.5 py-1.5 rounded-lg text-xs font-extrabold transition flex items-center gap-1 border border-slate-200 shadow-sm transform hover:-translate-y-0.5 duration-200">
                                        <i class="fa-solid fa-print text-[10px] text-slate-400"></i> Print
                                    </a>
                                    
                                    @if($order->status === 'pending')
                                        <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-2.5 py-1.5 rounded-lg text-xs font-extrabold transition shadow-md shadow-emerald-500/10 transform hover:-translate-y-0.5 duration-200 flex items-center gap-1">
                                                <i class="fa-solid fa-check text-[9px]"></i> Confirm
                                            </button>
                                        </form>
                                        <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 px-2.5 py-1.5 rounded-lg text-xs font-extrabold transition border border-rose-200 transform hover:-translate-y-0.5 duration-200 flex items-center gap-1">
                                                <i class="fa-solid fa-ban text-[9px]"></i> Cancel
                                            </button>
                                        </form>
                                    @elseif($order->status === 'confirmed')
                                        <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="shipped">
                                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-2.5 py-1.5 rounded-lg text-xs font-extrabold transition shadow-md shadow-indigo-500/10 transform hover:-translate-y-0.5 duration-200 flex items-center gap-1">
                                                <i class="fa-solid fa-truck-fast text-[9px]"></i> Ship
                                            </button>
                                        </form>
                                        <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 px-2.5 py-1.5 rounded-lg text-xs font-extrabold transition border border-rose-200 transform hover:-translate-y-0.5 duration-200 flex items-center gap-1">
                                                <i class="fa-solid fa-ban text-[9px]"></i> Cancel
                                            </button>
                                        </form>
                                    @elseif($order->status === 'shipped')
                                        <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="delivered">
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1.5 rounded-lg text-xs font-extrabold transition shadow-md shadow-emerald-600/15 transform hover:-translate-y-0.5 duration-200 flex items-center gap-1">
                                                <i class="fa-solid fa-house-chimney-user text-[9px]"></i> Deliver
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-16 text-center text-slate-400 font-semibold bg-white">
                                <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100 shadow-inner">
                                    <i class="fa-solid fa-box-open text-slate-300 text-xl"></i>
                                </div>
                                <p class="text-sm">No orders found matching the filter criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile / Tablet Grid View -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:hidden">
            @forelse($orders as $order)
                @php
                    $isUnread = in_array($order->id, $unreadOrderIds);
                @endphp
                <div id="order-card-{{ $order->id }}" class="bg-white border border-slate-200/60 rounded-3xl p-5 shadow-sm space-y-4 hover:border-slate-300 transition duration-200 relative overflow-hidden {{ ($isUnread && $order->status === 'pending') ? 'glow-new-card' : '' }}">
                    @if($isUnread && $order->status === 'pending')
                        <div id="new-badge-bar-mobile-{{ $order->id }}" class="absolute top-0 left-0 h-full w-1.5 bg-rose-500 transition duration-300"></div>
                    @endif
                    
                    <!-- Header of card -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span @click="viewOrder({{ $order->id }})" class="text-sm font-black text-slate-800 font-mono hover:text-indigo-600 transition cursor-pointer">
                                #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                            @if($isUnread && $order->status === 'pending')
                                <span id="new-badge-mobile-{{ $order->id }}" class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-rose-500 text-white tracking-widest shadow-sm">New</span>
                            @endif
                        </div>
                        <span class="text-[10px] text-slate-400 font-bold">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                    </div>

                    <!-- Client Profile -->
                    <div class="flex items-center gap-3 bg-slate-50/50 p-3 rounded-2xl border border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center font-black text-xs">
                            {{ substr(optional($order->user)->name ?: 'U', 0, 1) }}
                        </div>
                        <div class="leading-tight">
                            <p class="text-slate-800 font-extrabold text-xs">{{ optional($order->user)->name ?: 'Unknown' }}</p>
                            <p class="text-[9px] text-slate-400 font-semibold mt-0.5">{{ $order->phone }}</p>
                        </div>
                    </div>

                    <!-- Details stats -->
                    <div class="grid grid-cols-2 gap-4 text-xs font-bold leading-tight">
                        <div>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Amount</span>
                            <span class="text-slate-800 font-black font-mono">
                                @php
                                    $total = $order->items->sum(function($item) { return $item->price * $item->quantity; });
                                @endphp
                                ৳{{ number_format($total, 2) }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Payment</span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border {{ $payColors[$order->payment_status] ?? 'bg-slate-50 text-slate-600' }}">
                                {{ $order->payment_status }}
                            </span>
                        </div>
                    </div>

                    <!-- Items purchases -->
                    <div class="text-[11px] text-slate-500 font-semibold border-t border-slate-100 pt-3">
                        @foreach($order->items as $item)
                            <div>{{ $item->quantity }}x {{ optional($item->product)->name }}</div>
                        @endforeach
                    </div>

                    <!-- Status and actions -->
                    <div class="flex items-center justify-between border-t border-slate-100 pt-3 gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $statusColors[$order->status] ?? 'bg-slate-50 text-slate-600' }}">
                            {{ $order->status }}
                        </span>
                        
                        <div class="flex items-center gap-1.5">
                            <button @click="viewOrder({{ $order->id }})" class="p-2 bg-slate-50 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-100 hover:text-slate-800 transition" title="View details">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </button>
                            <a href="{{ route('merchant.orders.print', $order) }}" target="_blank" class="p-2 bg-slate-50 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-100 hover:text-slate-800 transition" title="Print invoice">
                                <i class="fa-solid fa-print text-xs"></i>
                            </a>
                            
                            @if($order->status === 'pending')
                                <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="p-2 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition shadow" title="Confirm order">
                                        <i class="fa-solid fa-check text-xs"></i>
                                    </button>
                                </form>
                                <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="p-2 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl hover:bg-rose-100 transition" title="Cancel order">
                                        <i class="fa-solid fa-ban text-xs"></i>
                                    </button>
                                </form>
                            @elseif($order->status === 'confirmed')
                                <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="shipped">
                                    <button type="submit" class="p-2 bg-indigo-500 text-white rounded-xl hover:bg-indigo-600 transition shadow" title="Ship order">
                                        <i class="fa-solid fa-truck-fast text-xs"></i>
                                    </button>
                                </form>
                                <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="p-2 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl hover:bg-rose-100 transition" title="Cancel order">
                                        <i class="fa-solid fa-ban text-xs"></i>
                                    </button>
                                </form>
                            @elseif($order->status === 'shipped')
                                <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="delivered">
                                    <button type="submit" class="p-2 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition shadow" title="Deliver order">
                                        <i class="fa-solid fa-house-chimney-user text-xs"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-slate-200/60 rounded-3xl p-8 text-center text-slate-400 font-semibold">
                    <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100 shadow-inner">
                        <i class="fa-solid fa-box-open text-slate-300 text-xl"></i>
                    </div>
                    <p class="text-sm">No orders found matching the filter criteria.</p>
                </div>
            @endforelse
        </div>

        @if($orders->hasPages())
        <!-- Pagination Section -->
        <div class="bg-white border border-slate-200/60 rounded-[2.5rem] p-5 shadow-sm text-sm font-semibold text-slate-500">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    function orderFilterConsole() {
        return {
            submitFilters() {
                const form = this.$refs.filterForm;
                const formData = new FormData(form);
                const searchParams = new URLSearchParams();
                
                for (let [key, val] of formData.entries()) {
                    if (val) {
                        searchParams.append(key, val);
                    }
                }
                
                const url = `${window.location.pathname}?${searchParams.toString()}`;
                window.history.pushState(null, '', url);
                
                this.fetchAndSwap(url);
            },
            
            clearFilters() {
                this.$refs.filterForm.reset();
                this.$refs.filterForm.querySelectorAll('input[type="date"]').forEach(el => el.value = '');
                this.$refs.filterForm.querySelectorAll('select').forEach(el => el.value = '');
                this.$refs.filterForm.querySelector('input[type="text"]').value = '';
                
                const url = window.location.pathname;
                window.history.pushState(null, '', url);
                this.fetchAndSwap(url);
            },
            
            fetchAndSwap(url) {
                const wrapper = document.getElementById('orders-list-wrapper');
                if (wrapper) {
                    wrapper.classList.add('opacity-50', 'pointer-events-none', 'transition-all', 'duration-300');
                }
                
                fetch(url)
                    .then(res => res.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');

                        
                        // Swap orders list/table content
                        const oldWrapper = document.getElementById('orders-list-wrapper');
                        const newWrapper = doc.getElementById('orders-list-wrapper');
                        if (oldWrapper && newWrapper) {
                            oldWrapper.innerHTML = newWrapper.innerHTML;
                            oldWrapper.classList.remove('opacity-50', 'pointer-events-none');
                        }
                    })
                    .catch(err => {
                        console.error('Filtering swap failed:', err);
                        if (wrapper) wrapper.classList.remove('opacity-50', 'pointer-events-none');
                    });
            }
        };
    }

    // Dynamic real-time order received trigger
    window.addEventListener('new-order-received', () => {
        // Swap the elements dynamically inside the page without page refresh
        const filterForm = document.querySelector('form');
        const formData = new FormData(filterForm);
        const searchParams = new URLSearchParams();
        
        for (let [key, val] of formData.entries()) {
            if (val) searchParams.append(key, val);
        }
        
        const url = `${window.location.pathname}?${searchParams.toString()}`;
        
        fetch(url)
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                
                // Swap orders content
                const oldWrapper = document.getElementById('orders-list-wrapper');
                const newWrapper = doc.getElementById('orders-list-wrapper');
                if (oldWrapper && newWrapper) oldWrapper.innerHTML = newWrapper.innerHTML;
            })
            .catch(err => console.error('Fragment swap failed:', err));
    });
</script>
@endsection
