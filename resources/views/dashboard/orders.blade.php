@extends('layouts.dashboard')

@section('title', 'My Orders - Zila Seba')

@section('dashboard_content')
@php
    $userId = auth()->id();
    $totalOrders = \App\Models\Order::where('user_id', $userId)->count();
    $totalSpent = \App\Models\Order::where('user_id', $userId)->where('status', '!=', 'cancelled')->sum('total_amount');
    $pendingOrders = \App\Models\Order::where('user_id', $userId)->where('status', 'pending')->count();
    $deliveredOrders = \App\Models\Order::where('user_id', $userId)->where('status', 'completed')->count();
@endphp

<div class="space-y-6">
    <!-- Hero / Header Section -->
    <div class="bg-[#f8faff] dark:bg-slate-900 rounded-[2rem] p-8 md:p-10 relative overflow-hidden border border-blue-50 dark:border-slate-800 shadow-sm">
        <!-- Background Decorations -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-100/50 dark:bg-blue-900/20 rounded-full blur-3xl -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-10 w-40 h-40 bg-indigo-100/50 dark:bg-indigo-900/20 rounded-full blur-2xl -mb-10"></div>
        
        <!-- Shopping Bag Illustration (CSS based) -->
        <div class="hidden md:block absolute right-40 bottom-0 opacity-80 pointer-events-none">
            <div class="relative w-40 h-40">
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 w-28 h-32 bg-indigo-200/50 dark:bg-indigo-800/30 rounded-2xl border-2 border-indigo-200 dark:border-indigo-700/50"></div>
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 w-24 h-28 bg-blue-200/50 dark:bg-blue-800/30 rounded-xl border-2 border-blue-200 dark:border-blue-700/50 flex items-center justify-center">
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                </div>
                <div class="absolute bottom-34 left-1/2 -translate-x-1/2 w-12 h-16 border-4 border-b-0 border-indigo-200 dark:border-indigo-700/50 rounded-t-full -mb-2"></div>
                <div class="absolute right-0 bottom-8 w-10 h-16 bg-purple-200/60 dark:bg-purple-800/40 rounded-xl"></div>
                <div class="absolute left-4 bottom-2 w-12 h-12 bg-blue-100/80 dark:bg-blue-900/50 rounded-full blur-sm"></div>
            </div>
        </div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-start justify-between gap-6">
            <div class="space-y-2">
                <h1 class="text-[2.25rem] font-black text-slate-800 dark:text-white tracking-tight leading-none">My Orders</h1>
                <p class="text-slate-500 dark:text-slate-400 font-medium text-[15px]">Manage and track your regional purchases on Zila Hat</p>
            </div>
            <div>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 bg-[#059669] hover:bg-[#047857] text-white px-7 py-3.5 rounded-xl font-bold text-sm transition-all shadow-[0_8px_16px_rgba(5,150,105,0.2)] hover:shadow-[0_8px_20px_rgba(5,150,105,0.3)] hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0z" />
                    </svg>
                    <span>Go to Zila Hat</span>
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="relative z-10 grid grid-cols-2 md:grid-cols-4 gap-4 mt-10">
            <!-- Total Orders -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 flex items-center justify-between border border-slate-100 dark:border-slate-700 shadow-[0_4px_20px_rgba(0,0,0,0.03)] group transition-all hover:shadow-[0_8px_24px_rgba(0,0,0,0.06)]">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#eff4ff] dark:bg-blue-900/30 text-[#3b82f6] flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mb-0.5">Total Orders</p>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white leading-none">{{ sprintf('%02d', $totalOrders) }}</h3>
                    </div>
                </div>
                <div class="flex items-center gap-1 text-[10px] font-bold text-emerald-500 self-end mb-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                    +20%
                </div>
            </div>

            <!-- Total Spent -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 flex items-center justify-between border border-slate-100 dark:border-slate-700 shadow-[0_4px_20px_rgba(0,0,0,0.03)] group transition-all hover:shadow-[0_8px_24px_rgba(0,0,0,0.06)]">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#ecfdf5] dark:bg-emerald-900/30 text-[#10b981] flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mb-0.5">Total Spent</p>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white leading-none"><span class="text-lg">৳</span>{{ number_format($totalSpent, 0) }}</h3>
                    </div>
                </div>
                <div class="flex items-center gap-1 text-[10px] font-bold text-emerald-500 self-end mb-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                    +15%
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 flex items-center justify-between border border-slate-100 dark:border-slate-700 shadow-[0_4px_20px_rgba(0,0,0,0.03)] group transition-all hover:shadow-[0_8px_24px_rgba(0,0,0,0.06)]">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#fffbeb] dark:bg-amber-900/30 text-[#f59e0b] flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mb-0.5">Pending Orders</p>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white leading-none">{{ sprintf('%02d', $pendingOrders) }}</h3>
                    </div>
                </div>
                <div class="flex items-center gap-1 text-[10px] font-bold text-amber-500 self-end mb-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                    +2
                </div>
            </div>

            <!-- Delivered Orders -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 flex items-center justify-between border border-slate-100 dark:border-slate-700 shadow-[0_4px_20px_rgba(0,0,0,0.03)] group transition-all hover:shadow-[0_8px_24px_rgba(0,0,0,0.06)]">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#f5f3ff] dark:bg-purple-900/30 text-[#8b5cf6] flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mb-0.5">Delivered Orders</p>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white leading-none">{{ sprintf('%02d', $deliveredOrders) }}</h3>
                    </div>
                </div>
                <div class="flex items-center gap-1 text-[10px] font-bold text-emerald-500 self-end mb-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                    +3
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-100 dark:border-slate-800 p-8 shadow-sm">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-[17px] font-black text-slate-800 dark:text-white flex items-center gap-2">
                <div class="w-6 h-6 rounded-lg bg-[#eff4ff] text-[#3b82f6] flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
                </div>
                Recent Orders
            </h2>
            <a href="#" class="text-xs font-bold text-[#3b82f6] hover:text-[#2563eb] transition flex items-center gap-1">
                View All Orders 
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
            </a>
        </div>

        @if(count($orders) > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    @php
                        // Determine icon and colors based on status/payment
                        $iconClass = "fa-shopping-basket";
                        $iconBg = "bg-[#eff4ff] text-[#3b82f6]";
                        
                        if ($order->status == 'completed') {
                            $iconClass = "fa-truck";
                            $iconBg = "bg-[#f5f3ff] text-[#8b5cf6]";
                        } elseif ($order->payment_method == 'Bank') {
                            $iconClass = "fa-university";
                            $iconBg = "bg-[#ecfdf5] text-[#10b981]";
                        }

                        // Badges
                        $statusBadgeClass = match($order->status) {
                            'completed', 'delivered' => 'bg-[#ecfdf5] text-[#10b981]',
                            'pending' => 'bg-[#fffbeb] text-[#f59e0b]',
                            'cancelled' => 'bg-rose-50 text-rose-500',
                            default => 'bg-slate-50 text-slate-500'
                        };
                    @endphp

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 p-5 rounded-[1.25rem] border border-slate-100 dark:border-slate-800 hover:border-slate-200 dark:hover:border-slate-700 transition-colors group">
                        <!-- Left: Icon & Order Info -->
                        <div class="flex items-center gap-5 min-w-[240px]">
                            <div class="w-[52px] h-[52px] rounded-2xl {{ $iconBg }} flex items-center justify-center text-[1.25rem] shrink-0 group-hover:scale-105 transition-transform duration-300">
                                <i class="fas {{ $iconClass }}"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1.5">
                                    <h4 class="text-[15px] font-black text-slate-800 dark:text-white">Order #{{ $order->id }}</h4>
                                    <span class="px-2.5 py-0.5 rounded-[5px] text-[9px] font-black uppercase tracking-wider {{ $statusBadgeClass }}">
                                        {{ $order->status }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 font-medium">
                                    <i class="far fa-calendar-alt text-slate-400"></i>
                                    {{ $order->created_at->format('M d, Y \a\t h:i A') }}
                                </div>
                            </div>
                        </div>

                        <!-- Middle: Payment & Items -->
                        <div class="flex items-center gap-3 lg:flex-1 lg:justify-center">
                            <div class="px-3 py-1.5 rounded-lg border border-slate-100 dark:border-slate-700 flex items-center gap-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-50 dark:bg-slate-800/50">
                                <i class="far fa-credit-card text-slate-400"></i>
                                {{ $order->payment_method ?: 'COD' }}
                            </div>
                            <div class="px-3 py-1.5 rounded-lg border border-slate-100 dark:border-slate-700 flex items-center gap-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-50 dark:bg-slate-800/50">
                                <i class="fas fa-box text-slate-400"></i>
                                {{ $order->items_count ?? count($order->items) }} ITEM{{ ((isset($order->items_count) && $order->items_count > 1) || count($order->items) > 1) ? 'S' : '' }}
                            </div>
                        </div>

                        <!-- Right: Price & Action -->
                        <div class="flex items-center justify-between lg:justify-end gap-6 min-w-[240px]">
                            <div class="text-right">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Total Amount</p>
                                <p class="text-lg font-black text-[#10b981]">৳{{ number_format($order->total_amount, 0) }}</p>
                            </div>
                            <a href="{{ route('dashboard.orders.show', $order->id) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary transition flex items-center gap-2">
                                View Details 
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @else
            <div class="py-16 text-center space-y-4">
                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 text-slate-400 rounded-full flex items-center justify-center mx-auto border border-slate-100 dark:border-slate-700">
                    <i class="fas fa-shopping-basket text-3xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-800 dark:text-white">No Orders Found</h3>
                    <p class="text-slate-500 text-sm mt-1">You haven't bought anything from the Zila Hat local store yet.</p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('shop.index') }}" class="inline-block bg-[#059669] hover:bg-[#047857] text-white px-6 py-3 rounded-xl font-bold text-sm transition">
                        Start Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
