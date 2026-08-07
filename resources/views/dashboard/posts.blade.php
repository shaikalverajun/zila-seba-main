@extends('layouts.dashboard')

@section('title', 'My Posts - Zila Seba')

@section('dashboard_content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">My Blog Posts</h1>
            <p class="text-slate-500 font-medium">Manage your community articles and stories.</p>
        </div>
        <div>
            <a href="{{ route('moderator.blog.create') }}" class="inline-flex items-center bg-primary text-white px-8 py-3 rounded-xl font-black text-sm hover:shadow-lg transition">
                + Write Article
            </a>
        </div>
    </div>

    @if($posts->count() > 0)
        <div class="grid grid-cols-1 gap-6">
            @foreach($posts as $post)
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col md:flex-row gap-6 group">
                    <div class="w-full md:w-48 h-48 md:h-auto bg-slate-100 rounded-2xl overflow-hidden relative shrink-0">
                        @if($post->featured_image)
                            <img src="{{ Storage::url($post->featured_image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex-grow flex flex-col justify-center">
                        <div class="flex items-center space-x-3 mb-3">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-100 text-slate-600">{{ $post->category->name ?? 'General' }}</span>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest 
                                {{ $post->status == 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $post->status }}
                            </span>
                        </div>
                        <h4 class="font-black text-slate-900 text-xl leading-tight mb-2">
                            <a href="/blog/{{ $post->slug }}">{{ $post->title }}</a>
                        </h4>
                        <p class="text-slate-500 text-sm line-clamp-2 mb-4">{{ strip_tags($post->content) }}</p>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $post->created_at->format('M d, Y') }}</div>
                    </div>
                    
                    <div class="flex flex-row md:flex-col justify-center gap-3 shrink-0 border-t md:border-t-0 md:border-l border-slate-100 pt-6 md:pt-0 md:pl-6">
                        <a href="{{ route('moderator.blog.edit', $post->id) }}" class="flex-1 md:flex-none bg-slate-50 hover:bg-slate-100 text-slate-700 text-center px-6 py-3 rounded-xl font-bold text-sm transition">
                            Edit
                        </a>
                        <form action="{{ route('moderator.blog.destroy', $post->id) }}" method="POST" class="flex-1 md:flex-none" onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-rose-50 hover:bg-rose-100 text-rose-600 text-center px-6 py-3 rounded-xl font-bold text-sm transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    @else
        <div class="bg-white p-16 rounded-3xl text-center border border-slate-100 shadow-sm max-w-2xl mx-auto space-y-6">
            <div class="w-24 h-24 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center mx-auto border border-slate-100 shadow-inner">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
            </div>
            <div class="space-y-2">
                <h3 class="text-2xl font-black text-slate-800 tracking-tight">No Posts Published</h3>
                <p class="text-slate-400 max-w-sm mx-auto leading-relaxed">Share your local stories, news, or articles with the community.</p>
            </div>
            <div class="pt-4">
                <a href="{{ route('moderator.blog.create') }}" class="inline-block bg-primary hover:bg-secondary text-white px-8 py-4 rounded-xl font-black text-sm transition shadow-lg shadow-primary/20">
                    Write an Article
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
