@extends('layouts.dashboard')

@section('title', 'My Ads - Zila Seba')

@section('dashboard_content')
<div class="space-y-8">
    
    <!-- Top Header Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 md:p-8 relative overflow-hidden shadow-sm">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-primary/10 to-transparent dark:from-primary/5 rounded-full blur-[80px] pointer-events-none"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-emerald-500/10 dark:bg-emerald-500/5 rounded-full blur-[60px] pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-emerald-500 text-white flex items-center justify-center text-xl shadow-lg shadow-primary/20 shrink-0">
                    <i class="fas fa-bullhorn animate-pulse"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-black text-slate-800 dark:text-white tracking-tight">My Marketplace Ads</h1>
                    <p class="text-slate-500 dark:text-slate-400 font-medium text-sm mt-0.5">Manage and track your active community marketplace postings.</p>
                </div>
            </div>
            <div class="shrink-0">
                <a href="{{ route('marketplace.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-emerald-600 hover:from-primary/90 hover:to-emerald-700 text-white font-extrabold text-sm px-6 py-3.5 rounded-xl transition-all shadow-md shadow-primary/25 hover:scale-105 active:scale-95 hover:-translate-y-0.5">
                    <i class="fas fa-plus"></i> Post New Ad
                </a>
            </div>
        </div>
    </div>

    <!-- Active Ads Grid -->
    @if($ads->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($ads as $post)
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-4 shadow-sm hover:shadow-md hover:border-emerald-500/30 dark:hover:border-emerald-500/20 transition-all duration-300 flex flex-col group relative overflow-hidden">
                    
                    <!-- Image Wrapper -->
                    <div class="w-full h-40 bg-slate-100 dark:bg-slate-800 rounded-2xl mb-3 overflow-hidden relative shadow-inner">
                        @if($post->primaryImage)
                            <img src="{{ Storage::url($post->primaryImage->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 dark:text-slate-600 bg-slate-50 dark:bg-slate-800/50">
                                <i class="fas fa-image text-xl mb-1 text-slate-300 dark:text-slate-600"></i>
                                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">No Image</span>
                            </div>
                        @endif
                        
                        <!-- Badges -->
                        <div class="absolute top-2.5 left-2.5 z-10 flex flex-col gap-1.5">
                            @if($post->condition)
                                <span class="bg-white/95 dark:bg-slate-900/95 backdrop-blur-md px-2 py-0.5 rounded-md text-[9px] font-black uppercase text-slate-700 dark:text-slate-200 tracking-wider shadow-sm border border-white/20">
                                    {{ $post->condition }}
                                </span>
                            @endif
                        </div>
                        
                        <div class="absolute top-2.5 right-2.5 z-10">
                            @php
                                $statusColors = [
                                    'active'   => 'bg-emerald-500 text-white border-emerald-400/20',
                                    'pending'  => 'bg-amber-500 text-white border-amber-400/20',
                                    'sold'     => 'bg-slate-500 text-white border-slate-400/20',
                                    'inactive' => 'bg-slate-500 text-white border-slate-400/20',
                                ];
                                $colorClass = $statusColors[strtolower($post->status)] ?? 'bg-slate-500 text-white';
                            @endphp
                            <span class="{{ $colorClass }} backdrop-blur-md px-2.5 py-0.5 rounded-md text-[9px] font-black uppercase tracking-widest shadow-sm border">
                                {{ $post->status }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Content Block -->
                    <div class="flex-grow flex flex-col px-0.5">
                        <!-- Category Info -->
                        <div class="mb-1">
                            <span class="text-[9px] font-black text-primary dark:text-emerald-400 uppercase tracking-widest flex items-center gap-1">
                                <i class="fas fa-tag text-[8px]"></i> {{ $post->category->name ?? 'Marketplace' }}
                            </span>
                        </div>
                        
                        <!-- Title -->
                        <h4 class="font-black text-slate-800 dark:text-white text-base leading-snug group-hover:text-primary transition-colors line-clamp-1 mb-1">
                            <a href="{{ route('marketplace.show', $post->id) }}">{{ $post->title }}</a>
                        </h4>
                        
                        <!-- Location details -->
                        <div class="flex items-center gap-1 text-[11px] text-slate-400 dark:text-slate-500 font-semibold mb-3">
                            <i class="fas fa-map-marker-alt text-slate-300 dark:text-slate-700"></i>
                            <span class="truncate">{{ $post->upazila->name ?? '' }}, {{ $post->district->name ?? '' }}</span>
                        </div>
                        
                        <!-- Divider & Price details -->
                        <div class="flex items-end justify-between mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80">
                            <div>
                                <span class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest block mb-0.5">Price</span>
                                <span class="text-xl font-black text-slate-850 dark:text-white">৳{{ number_format($post->price, 0) }}</span>
                            </div>
                            <span class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider flex items-center gap-1 mb-1">
                                <i class="far fa-clock text-[8px]"></i> {{ $post->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Actions Row -->
                    <div class="flex items-center space-x-2 mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <a href="{{ route('marketplace.edit', $post->id) }}" class="flex-1 bg-slate-50 dark:bg-slate-850 hover:bg-emerald-50 dark:hover:bg-emerald-950/20 text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-emerald-400 text-center py-2 rounded-xl font-bold text-xs transition-all flex items-center justify-center gap-1">
                            <i class="fas fa-edit text-[10px]"></i> Edit Ad
                        </a>
                        <form action="{{ route('marketplace.destroy', $post->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this ad?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-slate-50 dark:bg-slate-850 hover:bg-rose-50 dark:hover:bg-rose-950/20 text-slate-600 dark:text-slate-300 hover:text-rose-600 dark:hover:text-rose-400 text-center py-2 rounded-xl font-bold text-xs transition-all flex items-center justify-center gap-1">
                                <i class="fas fa-trash-alt text-[10px]"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination Links -->
        @if($ads->hasPages())
            <div class="mt-10 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl p-4 shadow-sm">
                {{ $ads->links() }}
            </div>
        @endif
    @else
        <!-- Empty State Container -->
        <div class="bg-white dark:bg-slate-900 p-12 md:p-20 rounded-[2.5rem] text-center border border-slate-100 dark:border-slate-800 shadow-sm max-w-2xl mx-auto space-y-6">
            <div class="w-24 h-24 bg-slate-50 dark:bg-slate-800/50 text-slate-400 dark:text-slate-600 rounded-3xl flex items-center justify-center mx-auto border border-slate-100 dark:border-slate-800 shadow-inner group-hover:scale-110 transition-transform">
                <i class="fas fa-bullhorn text-3xl"></i>
            </div>
            <div class="space-y-2">
                <h3 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">No Marketplace Ads Posted</h3>
                <p class="text-slate-400 dark:text-slate-500 max-w-sm mx-auto leading-relaxed text-sm font-medium">You haven't posted any advertisements in the marketplace yet. Sell your unused goods to the community easily.</p>
            </div>
            <div class="pt-4">
                <a href="{{ route('marketplace.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-emerald-600 hover:from-primary/90 hover:to-emerald-700 text-white font-extrabold px-8 py-4 rounded-2xl transition shadow-lg shadow-primary/20 hover:scale-105 active:scale-95 hover:-translate-y-0.5">
                    <i class="fas fa-plus"></i> Post Your First Ad
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
