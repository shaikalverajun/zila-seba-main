@extends('layouts.moderator')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">District Notices</h1>
        <a href="{{ route('moderator.notices.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-xl transition-all shadow-lg shadow-indigo-100">
            Create New Notice
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($notices as $notice)
        <div class="glass-card p-6 rounded-2xl flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full uppercase tracking-tighter">Public Notice</span>
                    <span class="text-xs text-gray-400">{{ $notice->created_at->format('M d, Y') }}</span>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $notice->title }}</h3>
                <p class="text-gray-500 text-sm line-clamp-3 mb-6">{{ $notice->content }}</p>
            </div>
            <div class="flex items-center justify-end space-x-4 border-t border-gray-50 pt-4">
                <a href="{{ route('moderator.notices.edit', $notice->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-bold">Edit</a>
                <form action="{{ route('moderator.notices.destroy', $notice->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-rose-600 hover:text-rose-800 text-sm font-bold" onclick="return confirm('Delete this notice?')">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $notices->links() }}
    </div>
</div>
@endsection
