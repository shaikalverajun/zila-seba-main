@extends('layouts.moderator')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Create New Notice</h1>
        <a href="{{ route('moderator.notices.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700">Back to List</a>
    </div>

    <div class="glass-card p-8 rounded-2xl">
        <form action="{{ route('moderator.notices.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Notice Title</label>
                <input type="text" name="title" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none" placeholder="Enter notice title">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Content</label>
                <textarea name="content" rows="6" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none" placeholder="Write the notice content here..."></textarea>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-indigo-200 transition-all">
                Publish Notice
            </button>
        </form>
    </div>
</div>
@endsection
