@extends('layouts.app')
@section('custom_alerts', true)

@section('content')
<div class="bg-slate-50 min-h-screen pt-24 pb-16">
    <div class="max-w-6xl mx-auto px-6">
        
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-6 mb-8 flex items-start gap-4">
                <div class="bg-emerald-100 p-2 rounded-full text-emerald-600">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg">সফল হয়েছে!</h3>
                    <p class="mt-1">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-6 mb-8 flex items-start gap-4">
                <div class="bg-red-100 p-2 rounded-full text-red-600">
                    <i class="fas fa-exclamation-circle text-2xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg">Error!</h3>
                    <p class="mt-1">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl md:text-4xl font-black text-slate-800">My Applications (আমার আবেদনসমূহ)</h1>
                <p class="text-slate-500 mt-2">Manage your service provider applications</p>
            </div>
            <a href="{{ route('services.apply') }}" class="bg-[#059669] hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-emerald-600/30 transition duration-300 flex items-center gap-2">
                <i class="fas fa-plus"></i> Expert Join
            </a>
        </div>

        @if($applications->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($applications as $entry)
                    <div class="bg-white rounded-[1.5rem] shadow-sm border border-slate-100 p-6 flex flex-col h-full relative group hover:border-emerald-200 transition-colors">
                        
                        <div class="absolute top-6 right-6">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider 
                                {{ $entry->status == 'approved' ? 'bg-emerald-100 text-emerald-700' : 
                                  ($entry->status == 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $entry->status }}
                            </span>
                        </div>

                        <div class="flex-grow">
                            <h3 class="font-black text-xl text-slate-800 mb-2 pr-20">{{ $entry->name }}</h3>
                            <div class="space-y-2 mb-4">
                                <p class="text-sm text-slate-600 flex items-center gap-2">
                                    <i class="fas fa-tag w-4 text-slate-400"></i> {{ $entry->category->name ?? 'N/A' }}
                                </p>
                                <p class="text-sm text-slate-600 flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt w-4 text-slate-400"></i> {{ $entry->district->name ?? 'N/A' }}
                                </p>
                                <p class="text-sm text-slate-600 flex items-center gap-2">
                                    <i class="fas fa-calendar-alt w-4 text-slate-400"></i> {{ $entry->created_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-100 grid grid-cols-3 gap-2">
                            @if($entry->status !== 'approved')
                                <a href="{{ route('services.apply.edit', $entry) }}" class="text-center py-2 px-3 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 font-bold text-sm transition">
                                    <i class="fas fa-edit mb-1 block"></i> Edit
                                </a>
                            @else
                                <div class="text-center py-2 px-3 rounded-lg bg-slate-50 text-slate-400 font-bold text-sm cursor-not-allowed" title="Approved applications cannot be edited">
                                    <i class="fas fa-edit mb-1 block"></i> Edit
                                </div>
                            @endif

                            <form action="{{ route('services.apply.duplicate', $entry) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-center py-2 px-3 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 font-bold text-sm transition">
                                    <i class="fas fa-copy mb-1 block"></i> Copy
                                </button>
                            </form>

                            <form action="{{ route('services.apply.destroy', $entry) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this application?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-center py-2 px-3 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 font-bold text-sm transition">
                                    <i class="fas fa-trash mb-1 block"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $applications->links() }}
            </div>
        @else
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-12 text-center">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clipboard-list text-4xl text-slate-300"></i>
                </div>
                <h2 class="text-2xl font-black text-slate-800 mb-2">No Applications Found</h2>
                <p class="text-slate-500 mb-8 max-w-md mx-auto">You haven't submitted any service provider applications yet. Click the button below to get started.</p>
                <a href="{{ route('services.apply') }}" class="inline-block bg-[#059669] hover:bg-emerald-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-emerald-600/30 transition duration-300">
                    Expert Join
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
