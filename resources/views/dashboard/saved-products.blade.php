@extends('layouts.dashboard')

@section('title', 'Saved Products - Zila Seba')

@section('dashboard_content')
<div class="space-y-8">
    <div class="space-y-1">
        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Saved Products</h1>
        <p class="text-slate-500 font-medium">Products you have saved for later from Zila Hat.</p>
    </div>

    @if($products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group overflow-hidden flex flex-col relative">
                    <div class="relative w-full h-48 bg-slate-100 overflow-hidden">
                        @if($product->featured_image)
                            <img src="{{ Storage::url($product->featured_image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full bg-slate-50 text-slate-300 flex items-center justify-center">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex-grow">
                            <h3 class="font-bold text-slate-900 group-hover:text-primary transition line-clamp-2 leading-tight mb-2">
                                <a href="/zila-hat/{{ $product->slug }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg before:absolute before:inset-0 before:z-10">{{ $product->name }}</a>
                            </h3>
                            <div class="flex items-center space-x-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">
                                <span>{{ $product->merchant->shop_name ?? 'Zila Merchant' }}</span>
                            </div>
                        </div>
                        <div class="flex items-end justify-between mt-auto relative z-20">
                            <div>
                                <span class="text-2xl font-black text-primary">৳{{ number_format($product->base_price, 0) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @else
        <div class="bg-white p-16 rounded-3xl text-center border border-slate-100 shadow-sm max-w-2xl mx-auto space-y-6">
            <div class="w-24 h-24 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center mx-auto border border-slate-100 shadow-inner">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
            </div>
            <div class="space-y-2">
                <h3 class="text-2xl font-black text-slate-800 tracking-tight">No Saved Products</h3>
                <p class="text-slate-400 max-w-sm mx-auto leading-relaxed">You haven't saved any products yet. Browse Zila Hat and click the heart icon to save items.</p>
            </div>
            <div class="pt-4">
                <a href="{{ route('shop.index') }}" class="inline-block bg-primary hover:bg-secondary text-white px-8 py-4 rounded-xl font-black text-sm transition shadow-lg shadow-primary/20">
                    Browse Zila Hat
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
