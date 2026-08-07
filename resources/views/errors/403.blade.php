@extends('layouts.app')

@section('title', 'Access Denied - 403')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center bg-slate-50 py-12 px-4 dark:bg-slate-950">
    <div class="text-center max-w-lg">
        <div class="text-[150px] font-black text-rose-500/10 leading-none mb-4 select-none animate-pulse">403</div>
        <h1 class="text-3xl font-black text-slate-800 dark:text-white mb-4">অ্যাক্সেস অস্বীকার করা হয়েছে (Access Denied)</h1>
        <p class="text-slate-500 dark:text-slate-400 font-bold mb-8 leading-relaxed">
            আপনার এই পৃষ্ঠা বা প্যানেলে প্রবেশের অনুমতি নেই। আপনি যদি অন্য অ্যাকাউন্ট (যেমন: অ্যাডমিন) দিয়ে প্রবেশ করতে চান, তবে অনুগ্রহ করে লগ আউট করে পুনরায় চেষ্টা করুন।
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/" class="w-full sm:w-auto bg-primary text-white px-8 py-3 rounded-full font-black hover:bg-emerald-600 transition shadow-lg shadow-primary/20 inline-flex items-center justify-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                <span>হোমপেজে ফিরে যান</span>
            </a>
            
            <form action="/logout" method="POST" class="w-full sm:w-auto" onsubmit="return confirmLogout(event, this);">
                @csrf
                <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white px-8 py-3 rounded-full font-black transition shadow-lg shadow-rose-500/20 inline-flex items-center justify-center space-x-2 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h12a1 1 0 001-1V4a1 1 0 00-1-1H3zm10.293 9.707a1 1 0 11-1.414-1.414L10.586 10 11.88 8.707a1 1 0 111.414 1.414L12 11.414l1.293 1.293z" clip-rule="evenodd" />
                    </svg>
                    <span>লগ আউট করুন</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
