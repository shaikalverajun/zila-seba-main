@extends('layouts.dashboard')

@section('title', 'Notifications - Zila Seba')

@section('dashboard_content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Notifications</h1>
            <p class="text-slate-500 font-medium">Stay updated with your latest account activity.</p>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
        @if($notifications->count() > 0)
            <div class="divide-y divide-slate-100">
                @foreach($notifications as $notification)
                    <div class="p-6 md:p-8 flex items-start space-x-6 hover:bg-slate-50 transition {{ is_null($notification->read_at) ? 'bg-primary/5' : '' }}">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0 {{ is_null($notification->read_at) ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-slate-100 text-slate-400' }}">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <div class="flex-grow">
                            @php
                                $type = $notification->data['type'] ?? null;
                                $title = $notification->data['title'] ?? null;
                                $message = $notification->data['message'] ?? $notification->data['body'] ?? 'You have a new update.';
                                
                                if (empty($title)) {
                                    if ($type === 'withdraw_approved') {
                                        $title = 'Withdraw Request Approved';
                                    } elseif ($type === 'new_job_application') {
                                        $title = 'New Job Application';
                                    } elseif ($type === 'job_application_status_updated') {
                                        $title = 'Job Application Status Updated';
                                    } elseif ($type === 'job_status_updated') {
                                        $title = 'Job Post Status Updated';
                                    } else {
                                        $title = 'New Notification';
                                    }
                                }
                            @endphp
                            <h4 class="font-bold text-slate-900 text-lg leading-tight mb-1">{{ $title }}</h4>
                            <p class="text-slate-500 text-sm mb-3">{{ $message }}</p>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="p-6 border-t border-slate-100">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="p-16 text-center space-y-6">
                <div class="w-24 h-24 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center mx-auto border border-slate-100 shadow-inner">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">You're all caught up!</h3>
                    <p class="text-slate-400 max-w-sm mx-auto leading-relaxed">You don't have any new notifications at the moment.</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
