@extends('layouts.moderator')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Review Marketplace Post</h1>
        <a href="{{ route('moderator.marketplace.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700">Back to List</a>
    </div>

    <div class="glass-card p-8 rounded-2xl">
        <div class="mb-8 border-b border-gray-100 pb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-2">{{ $post->title }}</h2>
            <p class="text-gray-500 text-sm leading-relaxed">{{ $post->description }}</p>
            <div class="mt-4 flex gap-4 text-sm font-medium">
                <span class="text-indigo-600 font-bold">Price: ৳{{ number_format($post->price) }}</span>
                <span class="text-gray-400">|</span>
                <span class="text-gray-600">Condition: {{ ucfirst($post->condition) }}</span>
            </div>
        </div>

        <form action="{{ route('moderator.marketplace.update', $post->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Change Status</label>
                <select name="status" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
                    <option value="pending" {{ $post->status === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                    <option value="active" {{ $post->status === 'active' ? 'selected' : '' }}>Active / Approved</option>
                    <option value="rejected" {{ $post->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="sold" {{ $post->status === 'sold' ? 'selected' : '' }}>Mark as Sold</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-indigo-200 transition-all">
                Update Post Status
            </button>
        </form>
    </div>
</div>
@endsection
