@extends('layouts.merchant')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-slate-900">Customers</h1>
    </div>

    <div class="glass-card rounded-2xl overflow-hidden shadow-sm border border-slate-100">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left min-w-[700px]">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase text-slate-500 font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Customer Name</th>
                        <th class="px-6 py-4">Phone Number</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Total Orders</th>
                        <th class="px-6 py-4">Total Spent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @forelse($customers as $customer)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                @if($customer->profile_image)
                                    <img src="{{ Storage::url($customer->profile_image) }}" class="w-8 h-8 rounded-full object-cover">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">{{ substr($customer->name, 0, 1) }}</div>
                                @endif
                                <span class="font-bold text-slate-900">{{ $customer->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600 font-semibold">{{ $customer->phone }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $customer->email }}</td>
                        <td class="px-6 py-4 font-bold text-slate-900">{{ $customer->total_orders }}</td>
                        <td class="px-6 py-4 font-extrabold text-emerald-600">৳{{ number_format($customer->total_spent, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                            No customers found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
