@php
    try {
        $siteLogo = \App\Models\Setting::get('site_logo');
        $siteName = \App\Models\Setting::get('site_name', 'Zila Seba BD');
    } catch (\Exception $e) {
        $siteLogo = null;
        $siteName = 'Zila Seba BD';
    }
@endphp
<div style="display: inline-flex; align-items: center; gap: 0.6rem;">
    @if($siteLogo)
        <img src="{{ Storage::url($siteLogo) }}" alt="{{ $siteName }}" style="height: 2.2rem; width: auto; object-fit: contain;">
    @else
        <div style="width: 32px; height: 32px; border-radius: 10px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 900; font-size: 14px; box-shadow: 0 4px 12px rgba(16,185,129,0.35); flex-shrink: 0;">
            ZS
        </div>
    @endif
    <span style="font-size: 1.15rem; font-weight: 800; letter-spacing: -0.025em; white-space: nowrap; font-family: 'Outfit', sans-serif;" class="fi-logo-text">
        {{ $siteName }}
    </span>
</div>
<style>
.fi-logo-text { color: #0f172a; }
.fi-layout-dark .fi-logo-text, .dark .fi-logo-text { color: #ffffff !important; }
</style>
