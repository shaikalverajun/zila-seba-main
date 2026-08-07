@extends('layouts.app')

@section('title', 'Privacy Policy - Zila Seba')

@section('content')
<div class="py-16 bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-12">
            <h1 class="text-4xl font-black text-slate-900 mb-6">Privacy Policy</h1>
            <p class="text-slate-500 mb-8">Last updated: {{ date('F j, Y') }}</p>
            
            <div class="prose prose-emerald max-w-none prose-lg">
                <p>At Zila Seba BD, we take your privacy seriously. This Privacy Policy explains how we collect, use, and protect your personal information.</p>
                
                <h2>1. Information We Collect</h2>
                <p>We collect information you provide directly to us when you create an account, such as your name, email address, phone number, and profile image.</p>
                
                <h2>2. How We Use Your Information</h2>
                <p>We use the information we collect to provide, maintain, and improve our services, as well as to communicate with you about updates, security alerts, and support messages.</p>
                
                <h2>3. Information Sharing</h2>
                <p>We do not share your personal information with third parties except as necessary to provide our services, comply with the law, or protect our rights.</p>
                
                <h2>4. Data Security</h2>
                <p>We implement reasonable security measures to protect the confidentiality of your personal information. However, no security system is impenetrable.</p>
                
                <h2>5. Contact Us</h2>
                <p>If you have any questions about this Privacy Policy, please contact us at privacy@zilaseba.com.</p>
            </div>
        </div>
    </div>
</div>
@endsection
