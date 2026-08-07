@extends('layouts.merchant')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Product Details</h1>
            <p class="text-xs text-slate-400 font-semibold mt-1">Detailed overview of your listed shop item</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('merchant.products.edit', $product->id) }}" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-primary hover:bg-primary/90 transition px-4 py-2.5 rounded-xl shadow-md shadow-primary/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                Edit Product
            </a>
            <a href="{{ route('merchant.products.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-primary transition bg-white px-4 py-2.5 rounded-xl border border-slate-200 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to List
            </a>
        </div>
    </div>

    <!-- Product Card -->
    <div class="glass-card p-8 md:p-10 rounded-[2.5rem] shadow-xl shadow-slate-100/50 space-y-8">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Featured Image -->
            <div class="flex-shrink-0 mx-auto md:mx-0">
                @if($product->featured_image)
                    <img src="{{ asset('storage/'.$product->featured_image) }}" class="w-56 h-56 rounded-[2rem] object-cover border border-slate-100 shadow-md bg-slate-50" alt="{{ $product->name }}">
                @else
                    <div class="w-56 h-56 bg-slate-100 rounded-[2rem] flex items-center justify-center text-slate-400 font-black text-6xl shadow-inner border border-slate-200">P</div>
                @endif
            </div>

            <!-- Details Info -->
            <div class="flex-1 space-y-6">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-[9px] font-black tracking-wide uppercase bg-[#e6f4ea] text-[#137333]">
                        {{ $product->category?->name ?? 'N/A' }}
                    </span>
                    <h2 class="text-3xl font-black text-slate-800 leading-tight mt-2">{{ $product->name }}</h2>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">SLUG: {{ $product->slug }}</p>
                </div>

                <div class="grid grid-cols-2 gap-6 pt-6 border-t border-slate-100/80">
                    <!-- Price -->
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Pricing</p>
                        <div class="mt-1.5 flex items-baseline gap-2">
                            @if($product->discount_price)
                                <span class="text-3xl font-black text-emerald-600">৳{{ number_format($product->discount_price, 0) }}</span>
                                <span class="text-sm text-slate-400 line-through font-bold">৳{{ number_format($product->base_price, 0) }}</span>
                            @else
                                <span class="text-3xl font-black text-emerald-600">৳{{ number_format($product->base_price, 0) }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Status Badges -->
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">Visibility & Status</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $product->is_active ? 'Published' : 'Hidden/Draft' }}
                            </span>
                            @if($product->is_featured)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800">
                                    Featured Product
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Creation Date -->
                    <div class="col-span-2">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Date Created</p>
                        <p class="text-sm font-bold text-slate-700 mt-1">{{ $product->created_at->format('F d, Y \a\t h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        @if($product->description)
            <div class="border-t border-slate-100/80 pt-6">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">Description</p>
                <div class="bg-slate-50/50 rounded-2xl p-6 border border-slate-100">
                    <p class="text-sm text-slate-600 leading-relaxed font-medium">{{ $product->description }}</p>
                </div>
            </div>
        @endif

        <!-- Image Gallery Grid -->
        @if(is_array($product->gallery) && count($product->gallery) > 0)
            <div class="border-t border-slate-100/80 pt-6">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-3">Product Gallery Images</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4">
                    @foreach($product->gallery as $img)
                        <div class="aspect-square rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 shadow-sm hover:scale-[1.03] transition-transform duration-200 cursor-zoom-in">
                            <img src="{{ asset('storage/'.$img) }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Form Actions -->
        <div class="border-t border-slate-100/80 pt-8 flex flex-col sm:flex-row gap-4">
            <a href="{{ route('merchant.products.edit', $product->id) }}" class="flex-1 text-center bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-2xl shadow-xl shadow-primary/10 hover:shadow-primary/20 transition-all duration-200">
                Edit Product details
            </a>
            <form action="{{ route('merchant.products.destroy', $product->id) }}" method="POST" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this product permanently?')" class="w-full px-8 py-4 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-2xl transition-all duration-200">
                    Delete Product
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
