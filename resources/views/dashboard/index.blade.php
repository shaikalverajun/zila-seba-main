@extends('layouts.dashboard')

@section('title', 'My Dashboard - Zila Seba')

@section('content')
<div class="space-y-6">

    <!-- Welcome Hero Section -->
    <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-8 relative overflow-hidden shadow-sm">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-primary/10 to-transparent dark:from-primary/5 rounded-full blur-[80px] pointer-events-none"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-emerald-500/10 dark:bg-emerald-500/5 rounded-full blur-[60px] pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex flex-col sm:flex-row items-center sm:items-start md:items-center gap-5 text-center sm:text-left">
                <div class="relative group shrink-0">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary via-emerald-500 to-teal-400 rounded-[1.5rem] flex items-center justify-center text-white text-3xl font-black shadow-lg shadow-emerald-500/20 group-hover:scale-105 group-hover:-rotate-3 transition-transform duration-300">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-emerald-400 border-[3px] border-white dark:border-slate-900 rounded-full shadow-sm animate-pulse"></div>
                </div>
                <div class="space-y-3">
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-800 dark:text-white tracking-tight leading-tight">
                        Welcome back, {{ explode(' ', $user->name)[0] }}! <span class="text-xl">👋</span>
                    </h1>
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <span class="text-slate-500 dark:text-slate-400 font-semibold bg-slate-50 dark:bg-slate-800 px-3.5 py-1.5 rounded-xl text-xs border border-slate-100 dark:border-slate-700 flex items-center gap-2 shadow-sm">
                            <i class="fas fa-envelope text-slate-400"></i> {{ $user->email }}
                        </span>
                        <span class="bg-primary/10 dark:bg-primary/20 text-primary dark:text-emerald-400 px-3.5 py-1.5 rounded-xl font-bold uppercase tracking-widest text-[9px] flex items-center gap-1.5 border border-primary/10 shadow-sm">
                            <i class="fas fa-shield-alt"></i> {{ str_replace('_', ' ', $user->user_type) }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto shrink-0">
                <a href="/profile/edit" class="w-full sm:w-auto justify-center bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 px-5 py-3 rounded-xl font-bold transition-all border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md flex items-center justify-center gap-2 text-sm">
                    <i class="fas fa-cog"></i> Settings
                </a>
                @php
                    $merchantApp = \App\Models\Merchant::where('user_id', $user->id)->first();
                @endphp
                
                @if(!$merchantApp)
                    <a href="/merchant/apply" class="w-full sm:w-auto justify-center bg-primary hover:bg-emerald-700 text-white px-5 py-3 rounded-xl font-bold transition-all shadow-md shadow-primary/20 flex items-center justify-center gap-2 text-sm">
                        <i class="fas fa-store"></i> Become a Merchant
                    </a>
                @elseif($merchantApp->verification_status === 'pending')
                    <a href="/merchant/apply" class="w-full sm:w-auto justify-center bg-amber-500 hover:bg-amber-600 text-white px-5 py-3 rounded-xl font-bold transition-all shadow-md shadow-amber-500/20 flex items-center justify-center gap-2 text-sm">
                        <i class="fas fa-clock"></i> Application Pending
                    </a>
                @elseif($merchantApp->verification_status === 'verified')
                    <a href="/merchant" class="w-full sm:w-auto justify-center bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-3 rounded-xl font-bold transition-all shadow-md shadow-emerald-500/20 flex items-center justify-center gap-2 text-sm">
                        <i class="fas fa-store"></i> GO Merchant
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Key Statistics Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <!-- Total Orders -->
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-5 rounded-3xl shadow-sm hover:shadow-md hover:border-blue-200 dark:hover:border-blue-900/50 transition-all group relative overflow-hidden">
            <div class="absolute -right-4 -top-4 text-6xl text-blue-500/5 dark:text-blue-500/10 group-hover:rotate-12 transition-transform"><i class="fas fa-shopping-bag"></i></div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ $stats['total_orders'] }}</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Total Orders</p>
        </div>

        <!-- Active Ads -->
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-5 rounded-3xl shadow-sm hover:shadow-md hover:border-indigo-200 dark:hover:border-indigo-900/50 transition-all group relative overflow-hidden">
            <div class="absolute -right-4 -top-4 text-6xl text-indigo-500/5 dark:text-indigo-500/10 group-hover:rotate-12 transition-transform"><i class="fas fa-bullhorn"></i></div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-bullhorn"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ $stats['active_ads'] }}</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Active Ads</p>
        </div>

        <!-- Job Applications -->
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-5 rounded-3xl shadow-sm hover:shadow-md hover:border-teal-200 dark:hover:border-teal-900/50 transition-all group relative overflow-hidden">
            <div class="absolute -right-4 -top-4 text-6xl text-teal-500/5 dark:text-teal-500/10 group-hover:rotate-12 transition-transform"><i class="fas fa-briefcase"></i></div>
            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-file-alt"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ $stats['job_applications'] }}</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Applications</p>
        </div>

        <!-- Blood Requests -->
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-5 rounded-3xl shadow-sm hover:shadow-md hover:border-rose-200 dark:hover:border-rose-900/50 transition-all group relative overflow-hidden">
            <div class="absolute -right-4 -top-4 text-6xl text-rose-500/5 dark:text-rose-500/10 group-hover:-rotate-12 transition-transform"><i class="fas fa-tint"></i></div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-tint"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ $stats['blood_requests'] }}</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Blood Requests</p>
        </div>

        <!-- Saved Items -->
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-5 rounded-3xl shadow-sm hover:shadow-md hover:border-amber-200 dark:hover:border-amber-900/50 transition-all group relative overflow-hidden">
            <div class="absolute -right-4 -top-4 text-6xl text-amber-500/5 dark:text-amber-500/10 group-hover:rotate-12 transition-transform"><i class="fas fa-bookmark"></i></div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-bookmark"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ $stats['saved_items'] }}</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Saved Items</p>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Chart & Quick Actions -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Analytics Chart -->
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2rem] p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2">
                            <i class="fas fa-chart-line text-primary"></i> Activity Overview
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Your platform engagement over the last 7 days</p>
                    </div>
                    <select class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option>Last 7 Days</option>
                        <option>This Month</option>
                    </select>
                </div>
                
                <div class="h-64 w-full">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>

            <!-- Dashboard Portals Switcher -->
            @if($user->user_type === 'merchant' || $user->hasAnyRole(['merchant', 'martchen']) || $user->user_type === 'moderator' || $user->hasRole('moderator') || $user->user_type === 'admin' || $user->hasRole('super_admin'))
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2rem] p-6 shadow-sm">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <i class="fas fa-layer-group text-slate-300"></i> Platform Portals
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @if($user->user_type === 'merchant' || $user->hasAnyRole(['merchant', 'martchen']))
                        <a href="/merchant" class="bg-indigo-50/50 dark:bg-indigo-900/10 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 p-4 rounded-2xl font-bold text-sm transition-all border border-indigo-100 dark:border-indigo-800 flex items-center gap-3 group">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 group-hover:bg-indigo-200 dark:group-hover:bg-indigo-800 flex items-center justify-center transition-colors shadow-sm"><i class="fas fa-store"></i></div>
                            Merchant Panel
                        </a>
                    @endif
                    @if($user->user_type === 'moderator' || $user->hasRole('moderator'))
                        <a href="/moderator" class="bg-teal-50/50 dark:bg-teal-900/10 hover:bg-teal-50 dark:hover:bg-teal-900/30 text-teal-700 dark:text-teal-400 p-4 rounded-2xl font-bold text-sm transition-all border border-teal-100 dark:border-teal-800 flex items-center gap-3 group">
                            <div class="w-10 h-10 rounded-xl bg-teal-100 dark:bg-teal-900/50 group-hover:bg-teal-200 dark:group-hover:bg-teal-800 flex items-center justify-center transition-colors shadow-sm"><i class="fas fa-shield-alt"></i></div>
                            Moderator Panel
                        </a>
                    @endif
                    @if($user->user_type === 'admin' || $user->hasRole('super_admin') || str_ends_with($user->email, '@admin.com'))
                        <a href="/admin" class="bg-amber-50/50 dark:bg-amber-900/10 hover:bg-amber-50 dark:hover:bg-amber-900/30 text-amber-700 dark:text-amber-400 p-4 rounded-2xl font-bold text-sm transition-all border border-amber-100 dark:border-amber-800 flex items-center gap-3 group">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/50 group-hover:bg-amber-200 dark:group-hover:bg-amber-800 flex items-center justify-center transition-colors shadow-sm"><i class="fas fa-cog"></i></div>
                            Admin Panel
                        </a>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column: Recent Activities Timeline -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2rem] p-6 shadow-sm h-full flex flex-col">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-history text-slate-400"></i> Recent Activities
                    </h2>
                </div>

                @if($recentActivities->count() > 0)
                    <div class="flex-1 overflow-y-auto pr-2 space-y-5 scrollbar-none relative">
                        <!-- Vertical line -->
                        <div class="absolute left-4 top-2 bottom-2 w-px bg-slate-100 dark:bg-slate-800 z-0"></div>
                        
                        @foreach($recentActivities as $activity)
                            <div class="relative z-10 flex items-start gap-4 group">
                                <div class="w-8 h-8 rounded-full bg-{{ $activity->color }}-50 dark:bg-{{ $activity->color }}-900/20 text-{{ $activity->color }}-500 dark:text-{{ $activity->color }}-400 flex items-center justify-center shrink-0 border-2 border-white dark:border-slate-900 shadow-sm group-hover:scale-110 transition-transform">
                                    <i class="fas {{ $activity->icon }} text-xs"></i>
                                </div>
                                <div class="pt-1.5 flex-1 pb-1">
                                    <p class="text-sm font-bold text-slate-800 dark:text-slate-200 leading-tight group-hover:text-primary transition-colors">{{ $activity->title }}</p>
                                    <p class="text-[10px] font-semibold text-slate-400 mt-1 flex items-center gap-1">
                                        <i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($activity->date)->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="flex-1 flex flex-col items-center justify-center text-center p-6">
                        <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center text-2xl mb-4 border border-slate-100 dark:border-slate-700">
                            💤
                        </div>
                        <h4 class="font-bold text-slate-800 dark:text-white mb-1">No recent activity</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Your recent interactions on the platform will appear here.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
    
    <!-- User Posts Grid -->
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Marketplace Posts -->
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2rem] p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-bullhorn text-indigo-500"></i> My Active Ads
                </h2>
                <a href="/marketplace/create" class="text-xs font-bold text-primary hover:text-emerald-700 transition flex items-center gap-1">
                    Post New <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            @if(isset($marketplacePosts) && $marketplacePosts->count() > 0)
                <div class="space-y-4 flex-1">
                    @foreach($marketplacePosts->take(3) as $post)
                        <div class="flex items-center gap-4 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 hover:shadow-md transition bg-slate-50/50 dark:bg-slate-800/50 group">
                            <div class="w-16 h-16 rounded-xl bg-slate-200 dark:bg-slate-700 overflow-hidden shrink-0 relative">
                                @if($post->primaryImage)
                                    <img src="{{ asset('storage/' . $post->primaryImage->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                                        <i class="fas fa-image text-xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-800 dark:text-white truncate group-hover:text-primary transition">{{ $post->title }}</h4>
                                <p class="text-primary font-black text-sm my-0.5">৳{{ number_format($post->price, 2) }}</p>
                                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                    <span class="{{ $post->status === 'active' ? 'text-emerald-500' : 'text-amber-500' }} flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $post->status === 'active' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $post->status }}
                                    </span>
                                    <span>•</span>
                                    <span>{{ \Carbon\Carbon::parse($post->created_at)->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="shrink-0 flex gap-2">
                                <a href="/marketplace/edit/{{ $post->id }}" class="w-8 h-8 rounded-lg bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 flex items-center justify-center text-slate-400 hover:text-primary hover:border-primary transition shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-4 mt-auto">
                    <a href="/dashboard/ads" class="block w-full py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 text-center text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition">View All Ads</a>
                </div>
            @else
                <div class="py-8 text-center bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 my-auto">
                    <div class="w-12 h-12 bg-white dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                        <i class="fas fa-bullhorn text-slate-400 text-lg"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 dark:text-white text-sm">No Ads Yet</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Start selling by posting your first ad.</p>
                </div>
            @endif
        </div>

        <!-- Job Posts -->
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2rem] p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-briefcase text-teal-500"></i> My Job Postings
                </h2>
                <a href="/jobs/create" class="text-xs font-bold text-primary hover:text-emerald-700 transition flex items-center gap-1">
                    Post Job <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            @if(isset($jobPosts) && $jobPosts->count() > 0)
                <div class="space-y-4 flex-1">
                    @foreach($jobPosts->take(3) as $job)
                        <div class="flex items-center gap-4 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 hover:shadow-md transition bg-slate-50/50 dark:bg-slate-800/50 group">
                            <div class="w-14 h-14 rounded-2xl bg-teal-50 dark:bg-teal-900/20 text-teal-600 dark:text-teal-400 flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-building"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-800 dark:text-white truncate group-hover:text-primary transition">{{ $job->title }}</h4>
                                <p class="text-slate-500 dark:text-slate-400 text-xs my-0.5 truncate">{{ $job->company_name }}</p>
                                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                                    <span class="bg-teal-100/50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 px-2 py-0.5 rounded-md">
                                        {{ $job->employment_type }}
                                    </span>
                                    <span>•</span>
                                    <span>{{ $job->applications()->count() }} Apps</span>
                                </div>
                            </div>
                            <div class="shrink-0 flex gap-2">
                                <a href="/jobs/{{ $job->id }}" class="w-8 h-8 rounded-lg bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 flex items-center justify-center text-slate-400 hover:text-teal-500 hover:border-teal-500 transition shadow-sm">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-4 mt-auto">
                    <a href="/dashboard/jobs" class="block w-full py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 text-center text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition">View All Jobs</a>
                </div>
            @else
                <div class="py-8 text-center bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 my-auto">
                    <div class="w-12 h-12 bg-white dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                        <i class="fas fa-briefcase text-slate-400 text-lg"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 dark:text-white text-sm">No Jobs Posted</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Looking to hire? Post a job here.</p>
                </div>
            @endif
        </div>
        
        <!-- Blood Requests -->
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2rem] p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-tint text-rose-500"></i> My Blood Requests
                </h2>
                <a href="/blood/request/create" class="text-xs font-bold text-primary hover:text-emerald-700 transition flex items-center gap-1">
                    Request <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            @if(isset($bloodRequests) && $bloodRequests->count() > 0)
                <div class="space-y-4 flex-1">
                    @foreach($bloodRequests->take(3) as $request)
                        <div class="flex items-center gap-4 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 hover:shadow-md transition bg-slate-50/50 dark:bg-slate-800/50 group">
                            <div class="w-14 h-14 rounded-2xl {{ $request->urgency === 'critical' ? 'bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400' : 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' }} flex flex-col items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                <span class="text-xs uppercase font-black leading-none opacity-80 mt-1">Group</span>
                                <span class="text-xl font-black">{{ $request->blood_group }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-800 dark:text-white truncate group-hover:text-primary transition">{{ $request->hospital_name }}</h4>
                                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                                    <span class="{{ $request->status === 'open' ? 'text-emerald-500' : 'text-slate-500' }} flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $request->status === 'open' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $request->status }}
                                    </span>
                                    <span>•</span>
                                    <span>{{ $request->required_date ? \Carbon\Carbon::parse($request->required_date)->format('M d') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-4 mt-auto">
                    <a href="/blood/my-requests" class="block w-full py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 text-center text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition">Manage Requests</a>
                </div>
            @else
                <div class="py-8 text-center bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 my-auto">
                    <div class="w-12 h-12 bg-white dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                        <i class="fas fa-tint text-slate-400 text-lg"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 dark:text-white text-sm">No Requests</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">You don't have any active blood requests.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('activityChart').getContext('2d');
        
        // Dynamic Theme Colors for Chart
        const isDark = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        const textColor = isDark ? '#94a3b8' : '#64748b'; // slate-400 / slate-500

        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.2)'); // Emerald 500 at 20%
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Engagement Score',
                    data: [12, 19, 15, 25, 22, 30, 28], // Mock data for visual appeal
                    borderColor: '#10B981', // Emerald 500
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#10B981',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: isDark ? '#1e293b' : '#ffffff',
                        titleColor: isDark ? '#f8fafc' : '#0f172a',
                        bodyColor: isDark ? '#cbd5e1' : '#475569',
                        borderColor: isDark ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) { return context.parsed.y + ' interactions'; }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor, drawBorder: false },
                        ticks: { color: textColor, font: { family: 'Outfit', size: 10 } }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { color: textColor, font: { family: 'Outfit', size: 11 } }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });
    });
</script>
@endsection
