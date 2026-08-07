@extends('layouts.merchant')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Welcome, {{ Auth::user()->shop_name ?? Auth::user()->name }}</h1>
            <p class="text-slate-500 mt-1">Manage your shop and products.</p>
        </div>
        <div class="flex items-center space-x-3">
            @if(Auth::user()->is_verified_merchant)
                <span class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-full text-sm font-bold border border-emerald-100 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                    Verified Store
                </span>
            @else
                <span class="px-4 py-2 bg-amber-50 text-amber-600 rounded-full text-sm font-bold border border-amber-100 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"></path></svg>
                    Pending Verification
                </span>
            @endif
        </div>
    </div>

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-100 text-rose-600 px-6 py-4 rounded-2xl font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-card p-6 rounded-2xl shadow-sm">
            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Total Products</p>
            <h3 class="text-4xl font-extrabold text-slate-900 mt-2">{{ \App\Models\Product::where('user_id', Auth::id())->count() }}</h3>
        </div>
        <div class="glass-card p-6 rounded-2xl shadow-sm">
            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Store Status</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-2">{{ Auth::user()->is_verified_merchant ? 'Active' : 'Awaiting Approval' }}</h3>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-8 border-dashed border-2 border-slate-200 flex flex-col items-center justify-center text-center space-y-4">
        <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-500">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        </div>
        <div>
            <h3 class="text-lg font-bold text-slate-900">Add your first product</h3>
            <p class="text-slate-500 max-w-sm">Start selling to the Zila Seba community today.</p>
        </div>
        <a href="{{ route('merchant.products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg shadow-indigo-100">
            Create Product
        </a>
    </div>
</div>
@endsection
