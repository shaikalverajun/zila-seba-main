@extends('layouts.app')

@section('title', 'Page Not Found - 404')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center bg-slate-50 py-12 px-4">
    <div class="text-center max-w-lg">
        <div class="text-[150px] font-black text-slate-200 leading-none mb-4 select-none">404</div>
        <h1 class="text-3xl font-bold text-slate-800 mb-4">Oops! Page not found</h1>
        <p class="text-slate-500 mb-8">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
        <a href="/" class="bg-primary text-white px-8 py-3 rounded-full font-bold hover:bg-emerald-600 transition shadow-lg shadow-primary/20 inline-flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            <span>Back to Homepage</span>
        </a>
    </div>
</div>
@endsection
