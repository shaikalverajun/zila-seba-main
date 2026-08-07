@extends('layouts.merchant')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-slate-900">Sales History</h1>
        <a href="{{ route('merchant.finance.withdraw') }}" class="bg-primary hover:bg-emerald-700 text-white font-bold py-2 px-6 rounded-xl transition-all shadow-md">
            Withdraw Funds
        </a>
    </div>

    <div class="glass-card rounded-2xl overflow-hidden shadow-sm border border-slate-100">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left min-w-[800px]">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase text-slate-500 font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Order ID</th>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Qty</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @forelse($orderItems as $item)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-500">{{ $item->created_at->format('d M, Y h:i A') }}</td>
                        <td class="px-6 py-4 font-bold text-primary">#ORD-{{ str_pad($item->order_id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 font-bold text-slate-900">{{ optional($item->product)->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-slate-600">৳{{ number_format($item->price, 2) }}</td>
                        <td class="px-6 py-4 font-extrabold text-emerald-600">৳{{ number_format($item->price * $item->quantity, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $item->order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ $item->order->payment_status === 'paid' ? 'Paid' : 'Delivered' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                            No sales history found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orderItems->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $orderItems->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
