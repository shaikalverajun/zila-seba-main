@extends('layouts.app')

@section('title', 'Application Submitted Successfully | Zila Seba Jobs')

@section('content')
<div class="bg-slate-50 min-h-screen py-20 font-sans">
    <div class="max-w-3xl mx-auto px-6">
        <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden text-center p-12 md:p-16">
            
            <!-- Success Icon -->
            <div class="w-24 h-24 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-8 relative">
                <div class="absolute inset-0 bg-emerald-400/20 rounded-full animate-ping"></div>
                <i class="fas fa-check-circle relative z-10"></i>
            </div>
            
            <h1 class="text-3xl md:text-4xl font-black text-slate-900 mb-4 tracking-tight">Job Application Submitted Successfully!</h1>
            
            <p class="text-lg text-slate-500 leading-relaxed mb-10 max-w-xl mx-auto">
                Thank you for applying for the <strong>{{ $job->title }}</strong> position at <strong>{{ $job->company_name }}</strong>. Your application has been sent to the employer successfully. You will be notified if the employer shortlists or contacts you regarding this position.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('jobs.index') }}" class="w-full sm:w-auto bg-indigo-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i> Continue Browsing Jobs
                </a>
            </div>
            
        </div>
    </div>
</div>
@endsection
