@extends('layouts.app')

@section('title', 'Local News & Blog - Zila Seba')

@section('content')
<div class="bg-indigo-700 py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white tracking-tight">Community Voices</h1>
        <p class="text-indigo-100 mt-2 text-lg">Stay updated with the latest news and stories from your district.</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($posts as $post)
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl transition group flex flex-col">
                <div class="h-48 bg-slate-100 relative overflow-hidden">
                    @if($post->featured_image)
                        <img src="{{ Storage::url($post->featured_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-4xl">📰</div>
                    @endif
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur text-primary text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                        {{ $post->category->name }}
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <div class="text-xs text-slate-400 mb-2">{{ $post->created_at->format('M d, Y') }}</div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-primary transition line-clamp-2">
                        <a href="/blog/{{ $post->slug }}">{{ $post->title }}</a>
                    </h3>
                    <p class="text-slate-500 text-sm line-clamp-3 mb-6 flex-1">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                    <div class="flex items-center justify-between border-t border-slate-50 pt-4 mt-auto">
                        <span class="text-xs font-bold text-slate-500">{{ $post->user->name ?? 'Admin' }}</span>
                        <a href="/blog/{{ $post->slug }}" class="text-xs font-bold text-primary hover:text-secondary transition">Read More →</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20 text-slate-400">
                <p>No blog posts found.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
</div>
@endsection
