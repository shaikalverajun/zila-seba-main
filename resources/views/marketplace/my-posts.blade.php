@extends('layouts.app')

@section('title', 'My Marketplace Ads - Zila Seba')

@section('content')
<div class="bg-slate-50 min-h-screen pt-20 pb-12">
    <div class="container mx-auto px-4">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-12 space-y-6 md:space-y-0">
            <div>
                <a href="/dashboard" class="text-primary hover:underline text-sm font-bold flex items-center space-x-2 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back to Dashboard</span>
                </a>
                <h1 class="text-4xl font-black text-slate-800 tracking-tight">My Marketplace Ads</h1>
                <p class="text-slate-500">Manage all your active and expired marketplace listings.</p>
            </div>
            <a href="/marketplace/create" class="bg-primary text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-primary/20 hover:bg-secondary transition-all transform hover:-translate-y-1 flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Post New Ad</span>
            </a>
        </div>

        @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($posts as $post)
                    <div class="bg-white rounded-[2rem] overflow-hidden border border-slate-100 group shadow-sm hover:shadow-2xl transition-all flex flex-col h-full">
                        <div class="relative h-48 overflow-hidden">
                            @if($post->primaryImage)
                                <img src="{{ Storage::url($post->primaryImage->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400 text-3xl">📦</div>
                            @endif
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur shadow-sm px-3 py-1 rounded-full text-[10px] font-black {{ $post->status === 'active' ? 'text-primary' : 'text-slate-500' }} uppercase">
                                {{ $post->status }}
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $post->category->name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="font-bold text-slate-800 group-hover:text-primary transition line-clamp-1 mb-4">{{ $post->title }}</h3>
                            <div class="mt-auto flex items-center justify-between">
                                <span class="text-xl font-black text-primary">{{ number_format($post->price, 2) }} ৳</span>
                                <div class="flex space-x-2">
                                    <a href="/marketplace/{{ $post->id }}" class="p-2 bg-slate-50 rounded-lg text-slate-400 hover:bg-primary hover:text-white transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @else
            <div class="bg-white rounded-[3rem] p-16 text-center shadow-xl shadow-slate-200/50 border border-slate-100">
                <div class="w-24 h-24 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center text-4xl mx-auto mb-6">📢</div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">No Ads Posted Yet</h3>
                <p class="text-slate-500 mb-8">You haven't listed any items on the marketplace yet.</p>
                <a href="/marketplace/create" class="inline-flex items-center space-x-3 bg-primary text-white px-10 py-5 rounded-[2rem] font-black shadow-xl shadow-primary/20 hover:bg-secondary transition-all transform hover:-translate-y-1">
                    <span>Post Your First Ad</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
