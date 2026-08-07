@extends('layouts.moderator')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Manage Blood Donor</h1>
        <a href="{{ route('moderator.donors.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700">Back to List</a>
    </div>

    <div class="glass-card p-8 rounded-2xl">
        <div class="mb-8 border-b border-gray-100 pb-8 flex items-center space-x-4">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($donor->user?->name) }}&background=f43f5e&color=fff" class="w-16 h-16 rounded-2xl" alt="Avatar">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $donor->user?->name }}</h2>
                <p class="text-rose-600 font-bold text-sm">{{ $donor->blood_group }} Group</p>
                <p class="text-gray-400 text-xs mt-1">{{ $donor->user?->phone }} | {{ $donor->upazila?->name }}</p>
            </div>
        </div>

        <form action="{{ route('moderator.donors.update', $donor->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Availability Status</label>
                <select name="is_available" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
                    <option value="1" {{ $donor->is_available ? 'selected' : '' }}>Available for Donation</option>
                    <option value="0" {{ !$donor->is_available ? 'selected' : '' }}>Not Available (Busy/90-day break)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Account Status</label>
                <select name="status" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
                    <option value="active" {{ $donor->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $donor->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="blacklisted" {{ $donor->status === 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-rose-200 transition-all">
                Update Donor Info
            </button>
        </form>
    </div>
</div>
@endsection
