@extends('layouts.moderator')

@section('content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 mt-1">Overview of activity in {{ $user->district?->name }} district.</p>
        </div>
        <div class="bg-indigo-50 px-4 py-2 rounded-lg border border-indigo-100 flex items-center">
            <div class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse mr-2"></div>
            <span class="text-indigo-700 text-sm font-semibold">Live System Status</span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass-card p-6 rounded-2xl">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-full uppercase tracking-tighter">Needs Review</span>
            </div>
            <h3 class="text-4xl font-bold text-gray-900">{{ $stats['pending_posts'] }}</h3>
            <p class="text-gray-500 text-sm font-medium mt-1">Pending Posts</p>
        </div>

        <div class="glass-card p-6 rounded-2xl">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center text-rose-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
                <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded-full uppercase tracking-tighter">Ready to Help</span>
            </div>
            <h3 class="text-4xl font-bold text-gray-900">{{ $stats['active_donors'] }}</h3>
            <p class="text-gray-500 text-sm font-medium mt-1">Blood Donors</p>
        </div>

        <div class="glass-card p-6 rounded-2xl">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-full uppercase tracking-tighter">Urgent</span>
            </div>
            <h3 class="text-4xl font-bold text-gray-900">{{ $stats['open_requests'] }}</h3>
            <p class="text-gray-500 text-sm font-medium mt-1">Blood Requests</p>
        </div>

        <div class="glass-card p-6 rounded-2xl">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                </div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full uppercase tracking-tighter">Local News</span>
            </div>
            <h3 class="text-4xl font-bold text-gray-900">{{ $stats['notices'] }}</h3>
            <p class="text-gray-500 text-sm font-medium mt-1">District Notices</p>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Table Column -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-bold text-gray-900">Recent Marketplace Posts</h3>
                    <a href="/admin/marketplace-posts" class="text-sm text-indigo-600 font-semibold hover:text-indigo-700 transition-colors">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Item</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Seller</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Price</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($recentPosts as $post)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $post->title }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-medium">{{ $post->category?->name }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="text-sm">
                                            <p class="font-medium text-gray-900">{{ $post->user?->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-gray-900">৳{{ number_format($post->price) }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="/admin/marketplace-posts/{{ $post->id }}/edit" class="text-indigo-600 hover:text-indigo-800 text-sm font-bold">Review</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Activity Column -->
        <div class="space-y-6">
            <div class="glass-card p-6 rounded-2xl bg-indigo-600 text-white shadow-indigo-200">
                <h3 class="font-bold text-lg mb-2">District Summary</h3>
                <p class="text-indigo-100 text-sm mb-6 leading-relaxed">
                    You are currently managing resources for <strong>{{ $user->district?->name }}</strong>. 
                    Ensure all posts are reviewed within 24 hours to maintain quality.
                </p>
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-indigo-200">Active Upazilas</span>
                        <span class="font-bold">{{ $user->district?->upazilas()->count() }}</span>
                    </div>
                    <div class="w-full bg-indigo-500 rounded-full h-1">
                        <div class="bg-white h-1 rounded-full" style="width: 75%"></div>
                    </div>
                </div>
            </div>

            <div class="glass-card p-6 rounded-2xl">
                <h3 class="font-bold text-gray-900 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="/admin/notices/create" class="flex flex-col items-center p-3 bg-gray-50 rounded-xl hover:bg-indigo-50 transition-colors border border-transparent hover:border-indigo-100 group">
                        <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center mb-2 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-gray-600">New Notice</span>
                    </a>
                    <a href="/admin/blood-requests" class="flex flex-col items-center p-3 bg-gray-50 rounded-xl hover:bg-rose-50 transition-colors border border-transparent hover:border-rose-100 group">
                        <div class="w-8 h-8 bg-rose-100 text-rose-600 rounded-lg flex items-center justify-center mb-2 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-gray-600">Requests</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
