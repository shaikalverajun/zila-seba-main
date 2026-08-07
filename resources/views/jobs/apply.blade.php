@extends('layouts.app')

@section('title', 'Apply for ' . $job->title)

@section('content')
<div class="bg-indigo-700 py-12">
    <div class="container mx-auto px-4 text-center">
        @if($job->company_logo)
            <img src="{{ Storage::url($job->company_logo) }}" class="w-20 h-20 mx-auto rounded-xl object-contain bg-white p-2 mb-4 shadow-lg">
        @else
            <div class="w-20 h-20 mx-auto rounded-xl bg-white flex items-center justify-center text-indigo-700 font-bold text-3xl mb-4 shadow-lg">
                {{ substr($job->company_name, 0, 1) }}
            </div>
        @endif
        <h1 class="text-3xl md:text-5xl font-bold text-white mb-4">Apply for Position</h1>
        <p class="text-indigo-200 text-lg">{{ $job->title }} at <span class="font-bold text-white">{{ $job->company_name }}</span></p>
    </div>
</div>

<div class="container mx-auto px-4 py-12 max-w-3xl">
    <div class="bg-white p-8 md:p-12 rounded-[2.5rem] border border-slate-100 shadow-sm">
        
        @if($hasApplied)
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex gap-3 shadow-sm">
                <i class="fas fa-check-circle text-emerald-500 mt-1 text-lg"></i>
                <div>
                    <p class="font-bold text-sm">Application Submitted</p>
                    <p class="text-sm mt-0.5">You have already submitted your application for this position. You can track your application status in your dashboard.</p>
                </div>
            </div>
        @endif

        <div class="bg-amber-50 border border-amber-200 text-amber-800 px-6 py-4 rounded-2xl mb-8 flex gap-3 shadow-sm">
            <i class="fas fa-exclamation-circle text-amber-500 mt-1"></i>
            <div>
                <p class="font-bold text-sm">Application Deadline Notice</p>
                <p class="text-sm mt-0.5">The deadline for this application is <strong class="text-red-600">{{ $job->application_deadline->format('d M, Y') }}</strong>. Please ensure all your provided information is accurate before final submission.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-100 text-rose-600 px-6 py-4 rounded-2xl mb-8 shadow-sm">
                <ul class="list-disc pl-5 text-sm font-medium">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('jobs.apply.store', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="applyForm">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required @if($hasApplied) disabled @endif class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Phone Number *</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required @if($hasApplied) disabled @endif class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Portfolio / GitHub / LinkedIn Link</label>
                <input type="url" name="portfolio_link" value="{{ old('portfolio_link') }}" placeholder="https://..." @if($hasApplied) disabled @endif class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <p class="text-xs text-slate-400 mt-2 font-medium">Optional, but highly recommended.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Cover Letter</label>
                <textarea name="cover_letter" rows="5" placeholder="Write a short cover letter explaining why you're a good fit..." @if($hasApplied) disabled @endif class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('cover_letter') }}</textarea>
                <p class="text-xs text-slate-400 mt-2 font-medium">Optional, but highly recommended.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Upload CV/Resume *</label>
                <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center bg-slate-50 hover:bg-indigo-50 hover:border-indigo-300 transition-colors relative group">
                    <input type="file" name="cv" accept=".pdf,.doc,.docx" @if(!$hasApplied) required @endif @if($hasApplied) disabled @endif class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="cvInput">
                    <i class="fas fa-cloud-upload-alt text-4xl text-slate-400 group-hover:text-indigo-500 mb-4 transition-colors"></i>
                    <p class="text-sm text-slate-600 font-bold" id="cvFileName">Click to upload or drag and drop</p>
                    <p class="text-xs text-slate-500 mt-1 font-medium">PDF, DOC, DOCX up to 5MB</p>
                </div>
            </div>

            <div class="flex items-start space-x-3 pt-4">
                <input type="checkbox" name="terms" id="terms" @if(!$hasApplied) required @endif @if($hasApplied) disabled @endif class="mt-1 w-5 h-5 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer">
                <label for="terms" class="text-sm font-medium text-slate-600 leading-relaxed cursor-pointer">
                    I confirm that the information provided is accurate and I agree to Zila Seba's Terms of Service and Privacy Policy. I understand that my CV and details will be shared with the employer.
                </label>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('jobs.show', $job->slug) }}" class="text-slate-500 font-bold hover:text-slate-700 transition-colors">Cancel</a>
                <button type="submit" id="submitBtn" @if($hasApplied) disabled @endif class="bg-indigo-600 text-white font-bold py-3 px-8 rounded-xl hover:bg-indigo-700 transition-colors shadow-[0_8px_20px_rgba(79,70,229,0.25)] flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                    <i class="fas fa-paper-plane" id="submitIcon"></i>
                    <span id="submitText">@if($hasApplied) Already Applied @else Submit Application @endif</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('cvInput').addEventListener('change', function(e) {
        if(e.target.files.length > 0) {
            document.getElementById('cvFileName').textContent = e.target.files[0].name;
            document.getElementById('cvFileName').classList.add('text-indigo-600');
        }
    });

    document.getElementById('applyForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const icon = document.getElementById('submitIcon');
        const text = document.getElementById('submitText');
        
        btn.disabled = true;
        btn.classList.add('opacity-70');
        icon.className = 'fas fa-spinner fa-spin';
        text.textContent = 'Submitting...';
    });
</script>
@endsection
