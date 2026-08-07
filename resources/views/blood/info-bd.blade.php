@extends('layouts.app')

@section('title', 'InfoBD - জেলা তথ্য')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    /* Premium dark theme */
    body { font-family: 'Hind Siliguri', 'Outfit', sans-serif; background: #050d1a; color: #e5e7eb; }
    .info-hero { min-height: calc(100vh - 72px); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
    .info-hero::before {
        content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, #065f46 0%, #059669 40%, #10b981 75%, #047857 100%); opacity: 0.85; z-index: -1;
    }
    .glass-card { backdrop-filter: blur(12px); background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 1rem; padding: 1.5rem; }
    .stat-number { font-size: 2.5rem; font-weight: 800; color: #34d399; }
    .stat-label { font-size: 0.95rem; color: #a1a1aa; }
    .district-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem; }
    .district-card { background: rgba(255,255,255,0.06); border-radius: .75rem; padding: 1rem; transition: transform .3s ease, box-shadow .3s ease; }
    .district-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.4); }
    .district-name { font-size: 1.125rem; font-weight: 600; color: #34d399; }
    .district-meta { font-size: 0.85rem; color: #d1d5db; margin-top: .25rem; }
</style>
@endsection

@section('content')
<div class="info-hero">
    <div class="text-center z-10">
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white mb-6 animate-fade-slide-up-2">InfoBD</h1>
        <p class="text-emerald-200 text-lg sm:text-xl font-semibold animate-fade-slide-up-3">
            বাংলাদেশের জেলা-উপজেলা ও দর্শনীয় স্থান সম্বন্ধীয় তথ্য
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid md:grid-cols-3 gap-6 mb-12">
        <div class="glass-card text-center animate-fade-slide-up-4">
            <div class="stat-number" id="total-districts">{{ \App\Models\District::count() }}</div>
            <div class="stat-label">মোট জেলা</div>
        </div>
        <div class="glass-card text-center animate-fade-slide-up-4">
            <div class="stat-number" id="total-upazilas">{{ \App\Models\Upazila::count() }}</div>
            <div class="stat-label">মোট উপজেলা</div>
        </div>
        <div class="glass-card text-center animate-fade-slide-up-4">
            <div class="stat-number" id="total-attractions">{{ \App\Models\Attraction::count() }}</div>
            <div class="stat-label">দর্শনীয় স্থান</div>
        </div>
    </div>

    <h2 class="text-2xl font-black text-emerald-300 mb-6 animate-fade-slide-up-5">জেলা সমূহ</h2>
    <div class="district-list animate-fade-slide-up-5">
        @foreach($districts as $district)
        <div class="district-card">
            <div class="district-name">{{ $district->name }}</div>
            <div class="district-meta">
                উপজেলা: {{ $district->upazilas_count }} | দর্শনীয় স্থান: {{ $district->attractions_count ?? 0 }}
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
    // No additional scripts needed for now.
</script>
@endsection
