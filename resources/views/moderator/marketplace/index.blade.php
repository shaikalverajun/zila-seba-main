@extends('layouts.moderator')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Marketplace Management</h1>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Item</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Seller</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($posts as $post)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-gray-900">{{ $post->title }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-medium">{{ $post->category?->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $post->user?->name }}
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">
                            ৳{{ number_format($post->price) }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-bold uppercase tracking-tighter
                                {{ $post->status === 'active' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                {{ $post->status === 'pending' ? 'bg-amber-50 text-amber-600' : '' }}
                                {{ $post->status === 'rejected' ? 'bg-rose-50 text-rose-600' : '' }}
                                {{ $post->status === 'sold' ? 'bg-gray-100 text-gray-600' : '' }}
                            ">
                                {{ $post->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('moderator.marketplace.edit', $post->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-bold">Edit</a>
                            <form action="{{ route('moderator.marketplace.destroy', $post->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800 text-sm font-bold" onclick="return confirm('Delete this post?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-50">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection
