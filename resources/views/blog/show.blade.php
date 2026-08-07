@extends('layouts.app')

@section('title', $post->title . ' - Zila Seba Blog')

@section('content')
<div class="bg-slate-50 min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Breadcrumbs -->
        <nav class="flex text-xs font-medium text-slate-400 mb-8 space-x-2">
            <a href="/" class="hover:text-primary">Home</a>
            <span>/</span>
            <a href="/blog" class="hover:text-primary">Blog</a>
            <span>/</span>
            <span class="text-slate-600 truncate max-w-[200px] inline-block">{{ $post->title }}</span>
        </nav>

        <article class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            @if($post->featured_image)
                <div class="w-full h-[400px]">
                    <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-8 md:p-12">
                <div class="flex items-center space-x-3 mb-6">
                    <span class="bg-primary/10 text-primary text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">{{ $post->category->name }}</span>
                    <span class="text-xs text-slate-400 font-medium">{{ $post->created_at->format('F d, Y') }}</span>
                    <span class="text-xs text-slate-400 font-medium">• By {{ $post->user->name ?? 'Admin' }}</span>
                </div>

                <h1 class="text-3xl md:text-5xl font-bold text-slate-800 leading-tight mb-8">{{ $post->title }}</h1>

                <div class="prose prose-slate prose-lg max-w-none prose-a:text-primary hover:prose-a:text-secondary prose-img:rounded-2xl">
                    {!! nl2br(e($post->content)) !!}
                </div>
            </div>
        </article>
    </div>
</div>
@endsection
