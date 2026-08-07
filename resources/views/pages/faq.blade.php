@extends('layouts.app')

@section('title', $page->title . ' - Zila Seba')

@section('content')
    <!-- Page Header -->
    <div class="bg-slate-900 py-16 relative overflow-hidden text-center space-y-4">
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
        <div class="container mx-auto px-4 relative z-10">
            <h1 class="text-3xl md:text-5xl font-black text-white tracking-tight">{{ $page->title }}</h1>
            <p class="text-slate-400 max-w-xl mx-auto text-sm">{!! $page->content !!}</p>
        </div>
    </div>

    <div class="bg-slate-50 dark:bg-slate-950 min-h-screen py-16">
        <div class="container mx-auto px-4 max-w-4xl">
            <!-- Group FAQs by Category -->
            @php
                $groupedFaqs = $faqs->groupBy('category');
            @endphp
            
            <div class="mb-8">
                <h2 class="text-2xl md:text-[1.75rem] font-bold text-slate-800 dark:text-slate-200 mb-8 tracking-tight">জেলা সেবা বাংলাদেশ সম্পর্কিত সাধারণ জিজ্ঞাসা</h2>
                <form action="{{ url()->current() }}" method="GET" class="flex flex-col sm:flex-row gap-4 mb-8">
                    <div class="flex-grow flex border border-slate-200 dark:border-slate-700 rounded-sm bg-white dark:bg-slate-900 shadow-sm">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="কীওয়ার্ড দিয়ে খুঁজুন" class="w-full px-4 py-2.5 focus:outline-none text-slate-600 dark:text-slate-300 bg-transparent placeholder-slate-400">
                        <button type="submit" class="px-4 border-l border-slate-200 dark:border-slate-700 flex items-center justify-center bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            <svg class="w-5 h-5 text-[#00a859]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </div>
                    <div class="w-full sm:w-64 relative">
                        <select name="category" onchange="this.form.submit()" class="w-full border border-slate-200 dark:border-slate-700 px-4 py-2.5 rounded-sm focus:outline-none text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-900 appearance-none shadow-sm cursor-pointer pr-10">
                            <option value="all">ক্যাটাগরি</option>
                            @if(isset($categories))
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                                @endforeach
                            @endif
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                </form>
            </div>

            <div class="space-y-12">
                @forelse($groupedFaqs as $category => $categoryFaqs)
                    <div class="space-y-2">
                        @if($category && strtolower($category) !== 'general')
                            <h2 class="text-xl font-black text-slate-800 dark:text-slate-200 uppercase tracking-widest border-b border-slate-200 dark:border-slate-800 pb-3 mb-6">
                                {{ $category }}
                            </h2>
                        @endif
                        
                        <div class="border-t border-slate-100 dark:border-slate-800/60">
                            @foreach($categoryFaqs as $faq)
                                <div x-data="{ expanded: false }" class="border-b border-slate-100 dark:border-slate-800/60">
                                    <button @click="expanded = ! expanded" class="w-full flex items-center justify-between py-5 focus:outline-none transition-colors hover:bg-slate-50/50 dark:hover:bg-slate-900/50 group">
                                        <div class="flex items-center gap-4 pl-2">
                                            <div class="w-3 h-3 bg-[#00a859] transform rotate-45 shrink-0 transition-transform group-hover:scale-110"></div>
                                            <h3 class="text-[1.15rem] font-bold text-slate-800 dark:text-slate-200 text-left leading-tight">
                                                {{ $faq->question }}
                                            </h3>
                                        </div>
                                        <svg :class="{'rotate-180': expanded}" class="w-5 h-5 text-slate-500 transition-transform duration-300 shrink-0 ml-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div x-show="expanded" 
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 -translate-y-2"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         x-cloak>
                                        <div class="pb-6 pl-[2.5rem] md:pl-[2.75rem] pr-12 text-slate-600 dark:text-slate-400 text-[0.95rem] leading-relaxed">
                                            {{ $faq->answer }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-150 p-12 text-center text-slate-400">
                        <p class="font-extrabold">No FAQs available at the moment. Please check back later.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="pt-12 mt-12 border-t border-slate-200 dark:border-slate-800 text-center">
                <p class="text-xs text-slate-400 font-medium uppercase tracking-widest">Last updated: {{ $page->updated_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
@endsection
