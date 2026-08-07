@extends('layouts.moderator')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Manage Blood Request</h1>
        <a href="{{ route('moderator.blood-requests.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700">Back to List</a>
    </div>

    <div class="glass-card p-8 rounded-2xl">
        <div class="mb-8 border-b border-gray-100 pb-8 flex items-start space-x-4">
            <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center text-rose-600 flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $blood_request->hospital_name }}</h2>
                <p class="text-rose-600 font-bold text-sm">{{ $blood_request->blood_group }} Group Required</p>
                <p class="text-gray-500 text-sm mt-1">Requested by: {{ $blood_request->user?->name }} ({{ $blood_request->user?->phone }})</p>
                <div class="mt-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Requirement Details</p>
                    <p class="text-sm text-gray-700 font-medium">{{ $blood_request->units }} Unit(s) needed on {{ \Carbon\Carbon::parse($blood_request->required_date)->format('F d, Y') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('moderator.blood-requests.update', $blood_request->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Request Status</label>
                <select name="status" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
                    <option value="open" {{ $blood_request->status === 'open' ? 'selected' : '' }}>Open / Active</option>
                    <option value="fulfilled" {{ $blood_request->status === 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                    <option value="cancelled" {{ $blood_request->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-indigo-200 transition-all">
                Update Request Status
            </button>
        </form>
    </div>
</div>
@endsection
