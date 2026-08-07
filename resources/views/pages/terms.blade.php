@extends('layouts.app')

@section('title', 'Terms of Service - Zila Seba')

@section('content')
<div class="py-16 bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-12">
            <h1 class="text-4xl font-black text-slate-900 mb-6">Terms of Service</h1>
            <p class="text-slate-500 mb-8">Last updated: {{ date('F j, Y') }}</p>
            
            <div class="prose prose-emerald max-w-none prose-lg">
                <p>Welcome to Zila Seba BD. By accessing or using our platform, you agree to be bound by these Terms of Service.</p>
                
                <h2>1. Acceptance of Terms</h2>
                <p>By registering an account and using Zila Seba BD, you agree to comply with and be legally bound by the terms and conditions described herein.</p>
                
                <h2>2. User Accounts</h2>
                <p>You must provide accurate and complete information when creating an account. You are responsible for safeguarding your password and any activities or actions under your account.</p>
                
                <h2>3. Prohibited Activities</h2>
                <p>You may not use the platform for any illegal or unauthorized purpose. You agree to comply with all local laws regarding online conduct and acceptable content.</p>
                
                <h2>4. Modifications to Service</h2>
                <p>We reserve the right to modify or terminate the service for any reason, without notice, at any time.</p>
                
                <h2>5. Contact Us</h2>
                <p>If you have any questions about these Terms, please contact us at support@zilaseba.com.</p>
            </div>
        </div>
    </div>
</div>
@endsection
