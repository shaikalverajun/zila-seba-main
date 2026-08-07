@extends('layouts.moderator')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Urgent Blood Requests</h1>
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
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Hospital</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Blood Group</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Units</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($requests as $request)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold text-gray-900">{{ $request->hospital_name }}</span>
                                <span class="text-xs text-gray-400">{{ $request->upazila?->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-rose-50 text-rose-600 rounded text-xs font-bold">{{ $request->blood_group }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $request->units }} Unit(s)
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($request->required_date)->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-bold uppercase tracking-tighter
                                {{ $request->status === 'open' ? 'bg-amber-50 text-amber-600' : '' }}
                                {{ $request->status === 'fulfilled' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                {{ $request->status === 'cancelled' ? 'bg-gray-100 text-gray-600' : '' }}
                            ">
                                {{ $request->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('moderator.blood-requests.edit', $request->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-bold">Manage</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-50">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection
