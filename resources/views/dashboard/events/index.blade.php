@extends('layouts.dashboard')

@section('title', 'My Events - Dashboard')

@section('dashboard_content')
<div class="bg-slate-50 min-h-screen pt-20 pb-12">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">My Events</h1>
                <p class="text-xs text-slate-450 font-bold mt-1.5">Manage and track your published district events and programs.</p>
            </div>
            <a href="{{ route('dashboard.events.create') }}" class="bg-gradient-to-r from-emerald-600 to-teal-500 hover:from-emerald-700 hover:to-teal-650 text-white px-6 py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all duration-300 shadow-lg shadow-emerald-600/15 active:scale-95 transform cursor-pointer flex items-center gap-2">
                <i class="fa-solid fa-plus text-[10px]"></i>
                <span>Create Event</span>
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl mb-6 font-bold text-sm flex items-center gap-3 shadow-sm animate-fade-in">
                <i class="fa-solid fa-circle-check text-emerald-500 text-base"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100/80 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-450 text-[10px] uppercase tracking-widest font-black">
                            <th class="py-4 px-6 rounded-tl-3xl">Event Details</th>
                            <th class="py-4 px-4">Date & Time</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-6 text-right rounded-tr-3xl">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($events as $event)
                            <tr class="hover:bg-slate-50/40 transition group">
                                <td class="py-5 px-6">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-100 overflow-hidden flex-none border border-slate-150 shadow-inner relative group-hover:scale-[1.02] transition duration-300">
                                            @if($event->banner_image)
                                                <img src="{{ Storage::url($event->banner_image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400">
                                                    <i class="fa-regular fa-image text-lg"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ route('events.show', $event->slug) }}" class="font-extrabold text-slate-800 hover:text-emerald-600 transition text-sm sm:text-base block mb-0.5 capitalize">{{ $event->title }}</a>
                                            <span class="text-[9px] uppercase font-black text-slate-400 bg-slate-50 px-2 py-0.5 rounded border border-slate-150">{{ $event->category->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-4 text-xs font-bold text-slate-600">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fa-regular fa-calendar text-slate-400"></i>
                                        <span>{{ $event->event_date->format('M d, Y') }}</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-semibold mt-1 flex items-center gap-1.5 pl-4">
                                        <span>at {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}</span>
                                    </div>
                                </td>
                                <td class="py-5 px-4">
                                    @if($event->status == 'approved')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                                            <span>Approved</span>
                                        </span>
                                    @elseif($event->status == 'pending')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-100 animate-pulse">
                                            <span class="w-1 h-1 rounded-full bg-amber-500"></span>
                                            <span>Pending</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-100">
                                            <span class="w-1 h-1 rounded-full bg-rose-500"></span>
                                            <span>Rejected</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-5 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2.5">
                                        <a href="{{ route('events.show', $event->slug) }}" class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-150 text-slate-450 hover:text-white hover:bg-slate-900 hover:border-transparent transition-all duration-300 flex items-center justify-center cursor-pointer active:scale-95 transform" title="View Event Page">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>
                                        
                                        @if($event->status == 'approved')
                                            <a href="{{ route('dashboard.events.card', $event->id) }}" class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 hover:text-white hover:bg-emerald-650 hover:border-transparent transition-all duration-300 flex items-center justify-center cursor-pointer active:scale-95 transform" title="Download Event ID Card">
                                                <i class="fa-solid fa-id-card text-xs"></i>
                                            </a>
                                        @endif
                                        
                                        <form action="{{ route('dashboard.events.destroy', $event->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-100 text-rose-500 hover:text-white hover:bg-rose-500 hover:border-transparent transition-all duration-300 flex items-center justify-center cursor-pointer active:scale-95 transform">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                             </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-20 text-center space-y-4">
                                    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-450 border border-slate-200/40">
                                        <i class="fa-regular fa-calendar-xmark text-2xl text-slate-450"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-800">No events found</h3>
                                    <p class="text-slate-450 text-sm max-w-sm mx-auto font-medium leading-relaxed">You haven't hosted any events yet. Share your community reunions, programs, or local fairs with the citizens!</p>
                                    <a href="{{ route('dashboard.events.create') }}" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-emerald-600 text-white font-extrabold text-xs uppercase tracking-widest px-6 py-3.5 rounded-2xl transition shadow-lg hover:shadow-emerald-600/10 cursor-pointer active:scale-95 transform mt-2">
                                        <span>Create Event</span>
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($events->hasPages())
                <div class="p-5 border-t border-slate-100">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
