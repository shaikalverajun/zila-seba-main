@extends('layouts.dashboard')

@section('title', 'My Blood Requests - Zila Seba')

@section('dashboard_content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 space-y-4 md:space-y-0">
        <div>
                <a href="/dashboard" class="text-primary hover:underline text-sm font-bold flex items-center space-x-2 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back to Dashboard</span>
                </a>
                <h1 class="text-4xl font-black text-slate-800 tracking-tight">My Blood Requests</h1>
                <p class="text-slate-500">Track and manage your active blood donation requests.</p>
            </div>
            <a href="/blood/request/create" class="bg-emergency text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-red-200 hover:bg-red-700 transition-all transform hover:-translate-y-1 flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Request Blood</span>
            </a>
        </div>

        @if($requests->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($requests as $request)
                    <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all flex flex-col md:flex-row md:items-center justify-between space-y-6 md:space-y-0">
                        <div class="flex items-center space-x-6">
                            <div class="w-16 h-16 {{ $request->urgency === 'critical' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }} rounded-[1.5rem] flex flex-col items-center justify-center font-black">
                                <span class="text-xs uppercase leading-none">Group</span>
                                <span class="text-2xl leading-none mt-1">{{ $request->blood_group }}</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-lg">{{ $request->hospital_name }}</h3>
                                <div class="flex items-center space-x-3 mt-1 text-sm text-slate-500">
                                    <span class="flex items-center space-x-1">
                                        <span>📍</span> <span>{{ $request->upazila->name }}, {{ $request->upazila->district->name }}</span>
                                    </span>
                                    <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                                    <span class="flex items-center space-x-1">
                                        <span>📅</span> <span>{{ $request->required_date ? $request->required_date->format('M d, Y') : 'N/A' }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-end space-y-3">
                            <div class="px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $request->status === 'open' ? 'bg-green-100 text-green-700' : ($request->status === 'fulfilled' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500') }}">
                                Status: {{ ucfirst($request->status) }}
                            </div>
                            <div class="flex items-center space-x-2">
                                @if($request->status === 'open')
                                    <form action="{{ route('blood.complete', $request->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-50 text-emerald-600 border border-emerald-250 hover:bg-emerald-600 hover:text-white rounded-xl text-xs font-bold transition flex items-center space-x-1" title="Mark as Completed">
                                            <i class="fas fa-check-circle"></i> <span>Complete</span>
                                        </button>
                                    </form>
                                    <a href="{{ route('blood.edit', $request->id) }}" class="px-3 py-1.5 bg-slate-50 text-slate-600 border border-slate-200 hover:bg-slate-200 rounded-xl text-xs font-bold transition flex items-center space-x-1">
                                        <i class="fas fa-edit"></i> <span>Edit</span>
                                    </a>
                                    <form action="{{ route('blood.destroy', $request->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to remove this request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-50 text-red-600 border border-red-200 hover:bg-red-600 hover:text-white rounded-xl transition" title="Remove Request">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="tel:{{ $request->contact_phone }}" class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-600 hover:bg-primary hover:text-white transition" title="Call Contact">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-12">
                {{ $requests->links() }}
            </div>
        @else
            <div class="bg-white rounded-[3rem] p-16 text-center shadow-xl shadow-slate-200/50 border border-slate-100">
                <div class="w-24 h-24 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center text-4xl mx-auto mb-6">🩸</div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">No Requests Found</h3>
                <p class="text-slate-500 mb-8">You haven't posted any blood requests yet.</p>
                <a href="/blood/request/create" class="inline-flex items-center space-x-3 bg-emergency text-white px-10 py-5 rounded-[2rem] font-black shadow-xl shadow-red-200 hover:bg-red-700 transition-all transform hover:-translate-y-1">
                    <span>Post Critical Request</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
