<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - {{ \App\Models\Setting::get('site_name', 'Zila Seba') }}</title>
    @php
        $siteFaviconSetting = \App\Models\Setting::get('site_favicon');
        $favIconUrl = $siteFaviconSetting ? Storage::url($siteFaviconSetting) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ $favIconUrl }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $favIconUrl }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $favIconUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        [x-cloak] { display: none !important; }

        html, body {
            font-family: 'Outfit', sans-serif;
            background: #f1f5f9;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 22px 22px;
            min-height: 100%;
        }

        /* ─── Firefox-safe: unified centering, no overflow:hidden on html ─── */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 24px 16px;
        }
        .page-wrapper { width: 100%; max-width: 960px; }
        .card {
            display: flex;
            flex-direction: row;
            height: 490px;
        }
        .brand-panel { display: flex !important; width: 38%; }
        .form-panel { padding: 30px 42px; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-title { font-size: 1.4rem; }
        .form-input { padding: 10px 13px 10px 38px; font-size: 0.82rem; border-radius: 11px; }
        .submit-btn { padding: 12px; font-size: 0.88rem; border-radius: 13px; }

        /* ─── Mobile: single column ─── */
        @media (max-width: 768px) {
            .page-wrapper { max-width: 440px; }
            .card { flex-direction: column; height: auto; }
            .brand-panel { display: none !important; }
            .form-panel { padding: 28px 22px 32px; }
            .form-grid-2 { display: flex; flex-direction: column; gap: 12px; }
            .form-title { font-size: 1.4rem; }
            .form-input { padding: 13px 14px 13px 40px; font-size: 0.9rem; border-radius: 12px; }
            .submit-btn { padding: 14px; font-size: 0.9rem; border-radius: 13px; }
            .mobile-brand-bar { display: flex !important; }
        }

        /* ─── Shared ─── */
        .card {
            background: white;
            border-radius: 26px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.07), 0 4px 16px rgba(0,0,0,0.04);
            border: 1px solid #f1f5f9;
            overflow: hidden;
        }

        /* Brand Panel */
        .brand-panel {
            background: linear-gradient(145deg, #0f172a 0%, #134e4a 60%, #0d2a40 100%);
            padding: 32px 28px;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }
        .brand-panel::before {
            content: '';
            position: absolute; top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: rgba(16,185,129,0.18); border-radius: 50%; filter: blur(50px);
        }
        .brand-panel::after {
            content: '';
            position: absolute; bottom: -40px; left: -40px;
            width: 160px; height: 160px;
            background: rgba(6,182,212,0.15); border-radius: 50%; filter: blur(40px);
        }

        /* Mobile Brand Bar */
        .mobile-brand-bar {
            display: none;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #0f172a, #134e4a);
            padding: 16px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .form-input {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            color: #0f172a; font-weight: 600;
            font-family: 'Outfit', sans-serif;
            transition: all 0.2s;
        }
        .form-input:focus {
            outline: none; border-color: #10b981;
            background: #fff; box-shadow: 0 0 0 3px rgba(16,185,129,0.1);
        }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            color: #94a3b8; font-size: 12px; pointer-events: none;
        }
        .eye-btn {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #94a3b8; font-size: 12px;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white; font-weight: 800;
            border: none; cursor: pointer;
            box-shadow: 0 8px 24px rgba(15,23,42,0.15);
            transition: all 0.2s; font-family: 'Outfit', sans-serif;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 4px;
        }
        .submit-btn:hover {
            background: linear-gradient(135deg, #10b981, #0d9488);
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(16,185,129,0.25);
        }

        /* Password Security Strength Color Classes */
        .bg-red-500 { background-color: #ef4444 !important; }
        .bg-amber-500 { background-color: #f59e0b !important; }
        .bg-emerald-400 { background-color: #34d399 !important; }
        .bg-emerald-500 { background-color: #10b981 !important; }

        .text-red-500 { color: #ef4444 !important; }
        .text-amber-500 { color: #f59e0b !important; }
        .text-emerald-500 { color: #10b981 !important; }
        .text-emerald-600 { color: #059669 !important; }

        /* Modern Profile Upload Styling */
        .avatar-upload-box:hover {
            border-color: #10b981 !important;
            transform: scale(1.03);
            box-shadow: 0 8px 25px rgba(16,185,129,0.18) !important;
        }
        .avatar-upload-box:hover .upload-svg {
            color: #10b981 !important;
        }
        .avatar-upload-box:hover .avatar-hover-overlay {
            opacity: 1 !important;
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <div class="card">

        <!-- LEFT: Brand Panel (Desktop Only) -->
        <div class="brand-panel">
            <div style="position:relative;z-index:1;">
                <a href="/" style="text-decoration:none;display:block;margin-bottom:20px;">
                    @php $siteLogo = \App\Models\Setting::get('site_logo'); @endphp
                    @if($siteLogo)
                        <div style="display:inline-flex;background:white;border-radius:12px;padding:7px 12px;">
                            <img src="{{ Storage::url($siteLogo) }}" style="height:30px;object-fit:contain;">
                        </div>
                    @else
                        <span style="font-size:1.3rem;font-weight:900;color:white;letter-spacing:-0.5px;">Zila Seba <span style="color:#34d399;">BD</span></span>
                    @endif
                </a>
                <h2 style="font-size:1.7rem;font-weight:900;color:white;line-height:1.2;margin-bottom:8px;">Create your<br><span style="color:#34d399;">account</span> ✨</h2>
                <p style="font-size:0.77rem;color:#94a3b8;line-height:1.6;max-width:190px;margin-bottom:16px;">Join thousands using Zila Seba for local services, jobs, and marketplace.</p>
                <div style="display:flex;flex-direction:column;gap:7px;">
                    @foreach(['Free to register', 'Access 64 districts', 'OTP-secured account'] as $feat)
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:18px;height:18px;background:rgba(52,211,153,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-check" style="font-size:8px;color:#34d399;"></i>
                            </div>
                            <span style="font-size:0.73rem;color:#94a3b8;">{{ $feat }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div style="position:relative;z-index:1;">
                <a href="https://play.google.com/store/apps/details?id=com.global.zilaseba" target="_blank"
                   style="display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);border-radius:12px;padding:10px 14px;text-decoration:none;">
                    <i class="fab fa-google-play" style="font-size:1.3rem;color:#34d399;"></i>
                    <div>
                        <p style="font-size:0.6rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:1px;">Get it on</p>
                        <p style="font-size:0.82rem;font-weight:900;color:white;">Google Play</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Mobile Brand Bar -->
        <div class="mobile-brand-bar">
            @php $mLogo = \App\Models\Setting::get('site_logo'); @endphp
            @if($mLogo)
                <div style="width:34px;height:34px;background:white;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
                    <img src="{{ Storage::url($mLogo) }}" style="height:26px;object-fit:contain;">
                </div>
            @endif
            <div>
                <p style="font-size:0.85rem;font-weight:800;color:white;">{{ \App\Models\Setting::get('site_name', 'Zila Seba BD') }}</p>
                <p style="font-size:0.68rem;color:#64748b;">Join thousands today ✨</p>
            </div>
        </div>

        <!-- RIGHT: Form Panel -->
        <div class="form-panel" x-data="registerForm()">

            <div style="margin-bottom:14px;">
                <h1 class="form-title" style="font-weight:800;color:#0f172a;margin-bottom:4px;letter-spacing:-0.4px;">Create an Account</h1>
                <p style="font-size:0.78rem;color:#64748b;">Already a member?
                    <a href="/login" style="font-weight:700;color:#10b981;text-decoration:none;">Sign in here</a>
                </p>
            </div>

            @if ($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:9px 12px;display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                    <i class="fas fa-exclamation-circle" style="color:#ef4444;font-size:12px;"></i>
                    <span style="font-size:0.76rem;color:#dc2626;font-weight:600;">{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="/register" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:10px;">
                @csrf

                <!-- Centered Avatar Upload Section -->
                <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;margin-bottom:15px;gap:8px;">
                    <div style="width:84px;height:84px;position:relative;cursor:pointer;" @click="$refs.fileInput.click()"
                         @dragover.prevent="isDragging=true" @dragleave.prevent="isDragging=false" @drop.prevent="handleDrop($event)">
                        <!-- The Circle upload box -->
                        <div class="avatar-upload-box" 
                             style="width:84px;height:84px;border-radius:50%;border:2px dashed #10b981;display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden;transition:all 0.3s cubic-bezier(0.4, 0, 0.2, 1);position:relative;"
                             :style="{ borderColor: isDragging ? '#0d9488' : (imagePreview ? '#10b981' : '#cbd5e1'), backgroundColor: isDragging ? '#ecfdf5' : '#f8fafc', boxShadow: imagePreview ? '0 10px 25px -5px rgba(16,185,129,0.2)' : '0 4px 12px rgba(148,163,184,0.08)' }">
                            
                            <!-- Image Preview if exists -->
                            <img x-show="imagePreview" :src="imagePreview" style="width:100%;height:100%;object-fit:cover;z-index:2;" x-cloak>
                            
                            <!-- Hover state for Change / Upload on image -->
                            <div x-show="imagePreview" class="avatar-hover-overlay" style="position:absolute;inset:0;background:rgba(0,0,0,0.5);display:flex;flex-direction:column;align-items:center;justify-content:center;opacity:0;transition:opacity 0.25s;z-index:3;color:white;">
                                <i class="fas fa-sync-alt" style="font-size:12px;margin-bottom:2px;"></i>
                                <span style="font-size:8px;font-weight:800;text-transform:uppercase;letter-spacing:0.05em;">Change</span>
                            </div>

                            <!-- Initial state if NO image -->
                            <div x-show="!imagePreview" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;z-index:1;text-align:center;padding:8px;">
                                <!-- Elegant SVG Upload Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:24px;height:24px;color:#94a3b8;transition:color 0.2s;" class="upload-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="bn" style="font-size:8px;color:#94a3b8;font-weight:800;text-transform:uppercase;letter-spacing:0.05em;">Photo</span>
                            </div>
                        </div>

                        <!-- Plus / Edit badge -->
                        <div style="position:absolute;bottom:2px;right:2px;width:24px;height:24px;background:#10b981;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid white;box-shadow:0 3px 6px rgba(0,0,0,0.12);z-index:4;transition:all 0.2s;">
                            <i class="fas fa-plus" x-show="!imagePreview" style="color:white;font-size:10px;"></i>
                            <i class="fas fa-pencil-alt" x-show="imagePreview" style="color:white;font-size:9px;" x-cloak></i>
                        </div>

                        <!-- File Input -->
                        <input x-ref="fileInput" type="file" name="profile_image" accept="image/*" style="display:none;" @change="handleFileChange($event)" @click.stop>
                    </div>

                    <!-- Label with Remove Button -->
                    <div style="display:flex;align-items:center;gap:6px;">
                        <span class="bn" style="font-size:0.75rem;color:#64748b;font-weight:700;letter-spacing:-0.2px;">প্রোফাইল ছবি (ঐচ্ছিক)</span>
                        <button type="button" x-show="imagePreview" @click.stop="removeImage()" style="background:#fee2e2;border:none;border-radius:6px;color:#ef4444;font-size:9px;padding:3px 6px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:3px;transition:all 0.2s;" x-cloak>
                            <i class="fas fa-trash-alt"></i> Remove
                        </button>
                    </div>
                </div>

                <!-- Name -->
                <div class="input-wrapper">
                    <i class="fas fa-user input-icon"></i>
                    <input name="name" type="text" required value="{{ old('name') }}" placeholder="Full Name" class="form-input" autofocus>
                </div>

                <!-- Email + Phone -->
                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input name="email" type="email" required value="{{ old('email') }}" placeholder="Email Address" class="form-input">
                    </div>
                    <div class="input-wrapper" x-data="{
                        selectedCode: '+880',
                        selectedFlag: '🇧🇩',
                        searchQuery: '',
                        countries: [
                            { name: 'Afghanistan', code: '+93', flag: '🇦🇫' },
                            { name: 'Albania', code: '+355', flag: '🇦🇱' },
                            { name: 'Algeria', code: '+213', flag: '🇩🇿' },
                            { name: 'Andorra', code: '+376', flag: '🇦🇩' },
                            { name: 'Angola', code: '+244', flag: '🇦🇴' },
                            { name: 'Antigua & Barbuda', code: '+1-268', flag: '🇦🇬' },
                            { name: 'Argentina', code: '+54', flag: '🇦🇷' },
                            { name: 'Armenia', code: '+374', flag: '🇦🇲' },
                            { name: 'Australia', code: '+61', flag: '🇦🇺' },
                            { name: 'Austria', code: '+43', flag: '🇦🇹' },
                            { name: 'Azerbaijan', code: '+994', flag: '🇦🇿' },
                            { name: 'Bahamas', code: '+1-242', flag: '🇧🇸' },
                            { name: 'Bahrain', code: '+973', flag: '🇧🇭' },
                            { name: 'Bangladesh', code: '+880', flag: '🇧🇩' },
                            { name: 'Barbados', code: '+1-246', flag: '🇧🇧' },
                            { name: 'Belarus', code: '+375', flag: '🇧🇾' },
                            { name: 'Belgium', code: '+32', flag: '🇧🇪' },
                            { name: 'Belize', code: '+501', flag: '🇧🇿' },
                            { name: 'Benin', code: '+229', flag: '🇧🇯' },
                            { name: 'Bhutan', code: '+975', flag: '🇧🇹' },
                            { name: 'Bolivia', code: '+591', flag: '🇧🇴' },
                            { name: 'Bosnia & Herzegovina', code: '+387', flag: '🇧🇦' },
                            { name: 'Botswana', code: '+267', flag: '🇧🇼' },
                            { name: 'Brazil', code: '+55', flag: '🇧🇷' },
                            { name: 'Brunei', code: '+673', flag: '🇧🇳' },
                            { name: 'Bulgaria', code: '+359', flag: '🇧🇬' },
                            { name: 'Burkina Faso', code: '+226', flag: '🇧🇫' },
                            { name: 'Burundi', code: '+257', flag: '🇧🇮' },
                            { name: 'Cambodia', code: '+855', flag: '🇰🇭' },
                            { name: 'Cameroon', code: '+237', flag: '🇨🇲' },
                            { name: 'Canada', code: '+1', flag: '🇨🇦' },
                            { name: 'Cape Verde', code: '+238', flag: '🇨🇻' },
                            { name: 'Central African Rep.', code: '+236', flag: '🇨🇫' },
                            { name: 'Chad', code: '+235', flag: '🇹🇩' },
                            { name: 'Chile', code: '+56', flag: '🇨🇱' },
                            { name: 'China', code: '+86', flag: '🇨🇳' },
                            { name: 'Colombia', code: '+57', flag: '🇨🇴' },
                            { name: 'Comoros', code: '+269', flag: '🇰🇲' },
                            { name: 'Congo', code: '+242', flag: '🇨🇬' },
                            { name: 'Costa Rica', code: '+506', flag: '🇨🇷' },
                            { name: 'Croatia', code: '+385', flag: '🇭🇷' },
                            { name: 'Cuba', code: '+53', flag: '🇨🇺' },
                            { name: 'Cyprus', code: '+357', flag: '🇨🇾' },
                            { name: 'Czechia', code: '+420', flag: '🇨🇿' },
                            { name: 'Denmark', code: '+45', flag: '🇩🇰' },
                            { name: 'Djibouti', code: '+253', flag: '🇩🇯' },
                            { name: 'Dominica', code: '+1-767', flag: '🇩🇲' },
                            { name: 'Dominican Rep.', code: '+1-809', flag: '🇩🇴' },
                            { name: 'Ecuador', code: '+593', flag: '🇪🇨' },
                            { name: 'Egypt', code: '+20', flag: '🇪🇬' },
                            { name: 'El Salvador', code: '+503', flag: '🇸🇻' },
                            { name: 'Eritrea', code: '+291', flag: '🇪🇷' },
                            { name: 'Estonia', code: '+372', flag: '🇪🇪' },
                            { name: 'Eswatini', code: '+268', flag: '🇸🇿' },
                            { name: 'Ethiopia', code: '+251', flag: '🇪🇹' },
                            { name: 'Fiji', code: '+679', flag: '🇫🇯' },
                            { name: 'Finland', code: '+358', flag: '🇫🇮' },
                            { name: 'France', code: '+33', flag: '🇫🇷' },
                            { name: 'Gabon', code: '+241', flag: '🇬🇦' },
                            { name: 'Gambia', code: '+220', flag: '🇬🇲' },
                            { name: 'Georgia', code: '+995', flag: '🇬🇪' },
                            { name: 'Germany', code: '+49', flag: '🇩🇪' },
                            { name: 'Ghana', code: '+233', flag: '🇬🇭' },
                            { name: 'Greece', code: '+30', flag: '🇬🇷' },
                            { name: 'Grenada', code: '+1-473', flag: '🇬🇩' },
                            { name: 'Guatemala', code: '+502', flag: '🇬🇹' },
                            { name: 'Guinea', code: '+224', flag: '🇬🇳' },
                            { name: 'Guinea-Bissau', code: '+245', flag: '🇬🇼' },
                            { name: 'Guyana', code: '+592', flag: '🇬🇾' },
                            { name: 'Haiti', code: '+509', flag: '🇭🇹' },
                            { name: 'Honduras', code: '+504', flag: '🇭🇳' },
                            { name: 'Hungary', code: '+36', flag: '🇭🇺' },
                            { name: 'Iceland', code: '+354', flag: '🇮🇸' },
                            { name: 'India', code: '+91', flag: '🇮🇳' },
                            { name: 'Indonesia', code: '+62', flag: '🇮🇩' },
                            { name: 'Iran', code: '+98', flag: '🇮🇷' },
                            { name: 'Iraq', code: '+964', flag: '🇮🇶' },
                            { name: 'Ireland', code: '+353', flag: '🇮🇪' },
                            { name: 'Israel', code: '+972', flag: '🇮🇱' },
                            { name: 'Italy', code: '+39', flag: '🇮🇹' },
                            { name: 'Jamaica', code: '+1-876', flag: '🇯🇲' },
                            { name: 'Japan', code: '+81', flag: '🇯🇵' },
                            { name: 'Jordan', code: '+962', flag: '🇯🇴' },
                            { name: 'Kazakhstan', code: '+7', flag: '🇰🇿' },
                            { name: 'Kenya', code: '+254', flag: '🇰🇪' },
                            { name: 'Kuwait', code: '+965', flag: '🇰🇼' },
                            { name: 'Kyrgyzstan', code: '+996', flag: '🇰🇬' },
                            { name: 'Laos', code: '+856', flag: '🇱🇦' },
                            { name: 'Latvia', code: '+371', flag: '🇱🇻' },
                            { name: 'Lebanon', code: '+961', flag: '🇱🇧' },
                            { name: 'Lesotho', code: '+266', flag: '🇱🇸' },
                            { name: 'Liberia', code: '+231', flag: '🇱🇷' },
                            { name: 'Libya', code: '+218', flag: '🇱🇾' },
                            { name: 'Liechtenstein', code: '+423', flag: '🇱🇮' },
                            { name: 'Lithuania', code: '+370', flag: '🇱🇹' },
                            { name: 'Luxembourg', code: '+352', flag: '🇱🇺' },
                            { name: 'Madagascar', code: '+261', flag: '🇲🇬' },
                            { name: 'Malawi', code: '+265', flag: '🇲🇼' },
                            { name: 'Malaysia', code: '+60', flag: '🇲🇾' },
                            { name: 'Maldives', code: '+960', flag: '🇲🇻' },
                            { name: 'Mali', code: '+223', flag: '🇲🇱' },
                            { name: 'Malta', code: '+356', flag: '🇲🇹' },
                            { name: 'Mauritania', code: '+222', flag: '🇲🇷' },
                            { name: 'Mauritius', code: '+230', flag: '🇲🇺' },
                            { name: 'Mexico', code: '+52', flag: '🇲🇽' },
                            { name: 'Moldova', code: '+373', flag: '🇲🇩' },
                            { name: 'Monaco', code: '+377', flag: '🇲🇨' },
                            { name: 'Mongolia', code: '+976', flag: '🇲🇳' },
                            { name: 'Montenegro', code: '+382', flag: '🇲🇪' },
                            { name: 'Morocco', code: '+212', flag: '🇲🇦' },
                            { name: 'Mozambique', code: '+258', flag: '🇲🇿' },
                            { name: 'Myanmar', code: '+95', flag: '🇲🇲' },
                            { name: 'Namibia', code: '+264', flag: '🇳🇦' },
                            { name: 'Nepal', code: '+977', flag: '🇳🇵' },
                            { name: 'Netherlands', code: '+31', flag: '🇳🇱' },
                            { name: 'New Zealand', code: '+64', flag: '🇳🇿' },
                            { name: 'Nicaragua', code: '+505', flag: '🇳🇮' },
                            { name: 'Niger', code: '+227', flag: '🇳🇪' },
                            { name: 'Nigeria', code: '+234', flag: '🇳🇬' },
                            { name: 'Norway', code: '+47', flag: '🇳🇴' },
                            { name: 'Oman', code: '+968', flag: '🇴🇲' },
                            { name: 'Pakistan', code: '+92', flag: '🇵🇰' },
                            { name: 'Panama', code: '+507', flag: '🇵🇦' },
                            { name: 'Paraguay', code: '+595', flag: '🇵🇾' },
                            { name: 'Peru', code: '+51', flag: '🇵🇪' },
                            { name: 'Philippines', code: '+63', flag: '🇵🇭' },
                            { name: 'Poland', code: '+48', flag: '🇵🇱' },
                            { name: 'Portugal', code: '+351', flag: '🇵🇹' },
                            { name: 'Qatar', code: '+974', flag: '🇶🇦' },
                            { name: 'Romania', code: '+40', flag: '🇷🇴' },
                            { name: 'Russia', code: '+7', flag: '🇷🇺' },
                            { name: 'Rwanda', code: '+250', flag: '🇷🇼' },
                            { name: 'Saudi Arabia', code: '+966', flag: '🇸🇦' },
                            { name: 'Senegal', code: '+221', flag: '🇸🇳' },
                            { name: 'Serbia', code: '+381', flag: '🇷🇸' },
                            { name: 'Seychelles', code: '+248', flag: '🇸🇨' },
                            { name: 'Sierra Leone', code: '+232', flag: '🇸🇱' },
                            { name: 'Singapore', code: '+65', flag: '🇸🇬' },
                            { name: 'Slovakia', code: '+421', flag: '🇸🇰' },
                            { name: 'Slovenia', code: '+386', flag: '🇸🇮' },
                            { name: 'Somalia', code: '+252', flag: '🇸🇴' },
                            { name: 'South Africa', code: '+27', flag: '🇿🇦' },
                            { name: 'Spain', code: '+34', flag: '🇪🇸' },
                            { name: 'Sri Lanka', code: '+94', flag: '🇱🇰' },
                            { name: 'Sudan', code: '+249', flag: '🇸🇩' },
                            { name: 'Suriname', code: '+597', flag: '🇸🇷' },
                            { name: 'Sweden', code: '+46', flag: '🇸🇪' },
                            { name: 'Switzerland', code: '+41', flag: '🇨🇭' },
                            { name: 'Syria', code: '+963', flag: '🇸🇾' },
                            { name: 'Taiwan', code: '+886', flag: '🇹🇼' },
                            { name: 'Tajikistan', code: '+992', flag: '🇹🇯' },
                            { name: 'Tanzania', code: '+255', flag: '🇹🇿' },
                            { name: 'Thailand', code: '+66', flag: '🇹🇭' },
                            { name: 'Tunisia', code: '+216', flag: '🇹🇳' },
                            { name: 'Turkey', code: '+90', flag: '🇹🇷' },
                            { name: 'Uganda', code: '+256', flag: '🇺🇬' },
                            { name: 'Ukraine', code: '+380', flag: '🇺🇦' },
                            { name: 'UAE', code: '+971', flag: '🇦🇪' },
                            { name: 'UK', code: '+44', flag: '🇬🇧' },
                            { name: 'USA', code: '+1', flag: '🇺🇸' },
                            { name: 'Uruguay', code: '+598', flag: '🇺🇾' },
                            { name: 'Uzbekistan', code: '+998', flag: '🇺🇿' },
                            { name: 'Venezuela', code: '+58', flag: '🇻🇪' },
                            { name: 'Vietnam', code: '+84', flag: '🇻🇳' },
                            { name: 'Yemen', code: '+967', flag: '🇾🇪' },
                            { name: 'Zambia', code: '+260', flag: '🇿🇲' },
                            { name: 'Zimbabwe', code: '+263', flag: '🇿🇼' }
                        ],
                        get filteredCountries() {
                            if (!this.searchQuery) return this.countries;
                            return this.countries.filter(c => 
                                c.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                c.code.includes(this.searchQuery)
                            );
                        },
                        isOpen: false
                    }">
                        <!-- Country Selector Trigger -->
                        <div style="position: absolute; left: 6px; top: 50%; transform: translateY(-50%); z-index: 10;">
                            <button type="button" @click="isOpen = !isOpen" style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 8px; padding: 4px 6px; font-size: 0.72rem; font-weight: 800; color: #475569; display: flex; align-items: center; gap: 4px; cursor: pointer; transition: all 0.2s; min-width: 68px; justify-content: space-between;">
                                <span style="display: flex; align-items: center; gap: 3px;">
                                    <span x-text="selectedFlag"></span>
                                    <span x-text="selectedCode" style="color: #64748b; font-size: 0.68rem; font-weight: 900;"></span>
                                </span>
                                <i class="fas fa-caret-down" style="font-size: 8px; color: #94a3b8;"></i>
                            </button>
                            
                            <!-- Country Selector Dropdown Panel -->
                            <div x-show="isOpen" @click.away="isOpen = false" style="position: absolute; left: 0; top: 100%; margin-top: 4px; background: white; border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 170px; max-height: 220px; z-index: 50; display: flex; flex-direction: column; overflow: hidden;" x-cloak>
                                <!-- Search Box -->
                                <div style="padding: 6px; border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                                    <input type="text" x-model="searchQuery" placeholder="Search country..." style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px; font-size: 0.7rem; font-weight: 600; outline: none;" @click.stop>
                                </div>
                                <!-- Country List -->
                                <div style="overflow-y: auto; flex: 1;">
                                    <template x-for="c in filteredCountries" :key="c.name">
                                        <button type="button" @click="selectedCode = c.code; selectedFlag = c.flag; isOpen = false; searchQuery = ''" style="width: 100%; text-align: left; background: none; border: none; padding: 6px 10px; font-size: 0.75rem; font-weight: 700; color: #334155; display: flex; align-items: center; gap: 6px; cursor: pointer; transition: all 0.15s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='none'">
                                            <span x-text="c.flag"></span>
                                            <span x-text="c.code" style="font-weight: 900; color: #0f172a;"></span>
                                            <span x-text="c.name" style="font-size: 0.65rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1;"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="country_code" :value="selectedCode">
                        
                        <input name="phone" type="text" required value="{{ old('phone') }}" placeholder="01XXXXXXXXX"
                               maxlength="11"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               class="form-input" style="padding-left: 80px !important;">
                    </div>
                </div>

                <!-- Password + Confirm -->
                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input name="password" :type="showPassword ? 'text' : 'password'" required placeholder="Password" class="form-input" style="padding-right:34px;" @input="checkStrength($event.target.value)">
                        <button type="button" @click="showPassword = !showPassword" class="eye-btn">
                            <i class="fas" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    <div class="input-wrapper">
                        <i class="fas fa-shield-alt input-icon"></i>
                        <input name="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'" required placeholder="Confirm Password" class="form-input" style="padding-right:34px;">
                        <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="eye-btn">
                            <i class="fas" :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <!-- Password Strength -->
                <div x-show="passwordLength > 0" x-cloak x-transition style="margin-top: 6px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:5px;">
                        <span style="font-size:0.65rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.08em;">Security</span>
                        <span style="font-size:0.65rem;font-weight:700;text-transform:uppercase;" :class="strengthColorText" x-text="strengthLabel"></span>
                    </div>
                    <div style="width:100%;background:#cbd5e1;border-radius:100px;height:6px;overflow:hidden;">
                        <div style="height:6px;border-radius:100px;transition:all 0.4s;" :class="strengthColor" :style="{ width: strengthPercent + '%' }"></div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <span>Create Account</span>
                    <i class="fas fa-arrow-right" style="font-size:12px;"></i>
                </button>
            </form>

            <p style="margin-top:12px;text-align:center;font-size:0.68rem;">
                <a href="/" style="color:#94a3b8;font-weight:600;text-decoration:none;">← Back to Home</a>
            </p>
        </div>

    </div>
</div>

<script>
    function registerForm() {
        return {
            imagePreview: null, isDragging: false,
            showPassword: false, showConfirmPassword: false,
            passwordLength: 0, strengthScore: 0,

            handleFileChange(event) {
                const file = event.target.files[0];
                if (file) this.previewFile(file);
            },
            handleDrop(event) {
                this.isDragging = false;
                const file = event.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    this.$refs.fileInput.files = event.dataTransfer.files;
                    this.previewFile(file);
                }
            },
            previewFile(file) {
                const reader = new FileReader();
                reader.onload = (e) => { this.imagePreview = e.target.result; };
                reader.readAsDataURL(file);
            },
            removeImage() {
                this.imagePreview = null;
                this.$refs.fileInput.value = '';
            },
            checkStrength(password) {
                this.passwordLength = password.length;
                let score = 0;
                if (password.length > 5) score++;
                if (password.length > 8) score++;
                if (/[A-Z]/.test(password)) score++;
                if (/[0-9]/.test(password)) score++;
                if (/[^A-Za-z0-9]/.test(password)) score++;
                this.strengthScore = score;
            },
            get strengthPercent() { return Math.min(100, (this.strengthScore / 5) * 100); },
            get strengthLabel() {
                if (!this.passwordLength) return '';
                if (this.strengthScore <= 2) return 'Weak';
                if (this.strengthScore <= 3) return 'Fair';
                if (this.strengthScore <= 4) return 'Good';
                return 'Strong';
            },
            get strengthColor() {
                if (this.strengthScore <= 2) return 'bg-red-500';
                if (this.strengthScore <= 3) return 'bg-amber-500';
                if (this.strengthScore <= 4) return 'bg-emerald-400';
                return 'bg-emerald-500';
            },
            get strengthColorText() {
                if (this.strengthScore <= 2) return 'text-red-500';
                if (this.strengthScore <= 3) return 'text-amber-500';
                if (this.strengthScore <= 4) return 'text-emerald-500';
                return 'text-emerald-600';
            }
        }
    }
</script>
</body>
</html>
