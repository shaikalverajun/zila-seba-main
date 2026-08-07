<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ \App\Models\Setting::get('site_name', 'Zila Seba') }}</title>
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
        .page-wrapper { width: 100%; max-width: 860px; }
        .card {
            display: flex;
            flex-direction: row;
            height: 470px;
            border-radius: 26px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.07), 0 4px 16px rgba(0,0,0,0.04);
            border: 1px solid #f1f5f9;
            overflow: hidden;
        }
        .brand-panel { display: flex; }
        .form-panel { padding: 40px 48px; }
        .form-title { font-size: 1.6rem; }
        .form-input { padding: 13px 14px 13px 42px; font-size: 0.88rem; border-radius: 13px; }
        .submit-btn { padding: 14px; font-size: 0.9rem; border-radius: 14px; margin-top: 2px; }

        /* ─── Mobile: single column ─── */
        @media (max-width: 768px) {
            .page-wrapper { max-width: 420px; }
            .card {
                flex-direction: column;
                height: auto;
                border-radius: 22px;
                box-shadow: 0 12px 40px rgba(0,0,0,0.09);
            }
            .brand-panel { display: none !important; }
            .form-panel { padding: 32px 24px; }
            .form-title { font-size: 1.4rem; }
            .form-input { padding: 13px 14px 13px 40px; font-size: 0.9rem; border-radius: 12px; }
            .submit-btn { padding: 14px; font-size: 0.9rem; border-radius: 13px; margin-top: 4px; }
            /* Mobile top accent bar */
            .mobile-brand-bar { display: flex !important; }
        }

        /* ─── Shared Styles ─── */
        .card { background: white; }

        /* Brand panel */
        .brand-panel {
            width: 40%;
            background: linear-gradient(145deg, #0f172a 0%, #1a2744 50%, #0f2930 100%);
            padding: 36px 30px;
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
            background: rgba(16,185,129,0.15); border-radius: 50%; filter: blur(50px);
        }
        .brand-panel::after {
            content: '';
            position: absolute; bottom: -40px; left: -40px;
            width: 160px; height: 160px;
            background: rgba(99,102,241,0.15); border-radius: 50%; filter: blur(40px);
        }

        /* Mobile brand bar (shows logo + site name on mobile) */
        .mobile-brand-bar {
            display: none;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #0f172a, #134e4a);
            padding: 16px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        /* Form panel */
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
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #94a3b8; font-size: 13px; pointer-events: none;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white; font-weight: 800;
            border: none; cursor: pointer;
            box-shadow: 0 8px 24px rgba(15,23,42,0.15);
            transition: all 0.2s; font-family: 'Outfit', sans-serif;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .submit-btn:hover {
            background: linear-gradient(135deg, #10b981, #0d9488);
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(16,185,129,0.25);
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <div class="card">

        <!-- LEFT: Brand Panel (Desktop only) -->
        <div class="brand-panel">
            <div style="position:relative;z-index:1;">
                <a href="/" style="text-decoration:none;display:block;margin-bottom:28px;">
                    @php $siteLogo = \App\Models\Setting::get('site_logo'); @endphp
                    @if($siteLogo)
                        <div style="display:inline-flex;background:white;border-radius:14px;padding:8px 14px;">
                            <img src="{{ Storage::url($siteLogo) }}" style="height:34px;object-fit:contain;">
                        </div>
                    @else
                        <span style="font-size:1.4rem;font-weight:900;color:white;letter-spacing:-0.5px;">Zila Seba <span style="color:#34d399;">BD</span></span>
                    @endif
                </a>
                <h2 style="font-size:2rem;font-weight:900;color:white;line-height:1.2;margin-bottom:10px;">Welcome<br>Back 👋</h2>
                <p style="font-size:0.8rem;color:#94a3b8;line-height:1.7;max-width:200px;">Sign in to access your services, jobs, marketplace, and more.</p>
            </div>
            <div style="position:relative;z-index:1;">
                @php $siteLogo2 = \App\Models\Setting::get('site_logo'); @endphp
                <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:16px;padding:14px 16px;display:flex;align-items:center;gap:12px;">
                    @if($siteLogo2)
                        <div style="width:36px;height:36px;background:white;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
                            <img src="{{ Storage::url($siteLogo2) }}" style="height:28px;object-fit:contain;">
                        </div>
                    @else
                        <div style="width:36px;height:36px;background:#34d399;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:900;color:#065f46;font-size:12px;">ZS</div>
                    @endif
                    <div>
                        <p style="font-size:0.8rem;font-weight:700;color:white;margin-bottom:2px;">{{ \App\Models\Setting::get('site_name', 'Zila Seba BD') }}</p>
                        <p style="font-size:0.7rem;color:#64748b;">Your daily companion</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Brand Bar (Mobile only) -->
        <div class="mobile-brand-bar">
            @php $mLogo = \App\Models\Setting::get('site_logo'); @endphp
            @if($mLogo)
                <div style="width:34px;height:34px;background:white;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
                    <img src="{{ Storage::url($mLogo) }}" style="height:26px;object-fit:contain;">
                </div>
            @endif
            <div>
                <p style="font-size:0.85rem;font-weight:800;color:white;">{{ \App\Models\Setting::get('site_name', 'Zila Seba BD') }}</p>
                <p style="font-size:0.68rem;color:#64748b;">Welcome back 👋</p>
            </div>
        </div>

        <!-- RIGHT: Form Panel -->
        <div class="form-panel" x-data="{ showPassword: false }">

            <div style="margin-bottom:22px;">
                <h1 class="form-title" style="font-weight:800;color:#0f172a;margin-bottom:5px;letter-spacing:-0.4px;">Sign In</h1>
                <p style="font-size:0.8rem;color:#64748b;">Don't have an account?
                    <a href="/register" style="font-weight:700;color:#10b981;text-decoration:none;">Create one</a>
                </p>
            </div>

            @if ($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:10px 14px;display:flex;align-items:center;gap:8px;margin-bottom:16px;">
                    <i class="fas fa-exclamation-circle" style="color:#ef4444;font-size:13px;"></i>
                    <span style="font-size:0.78rem;color:#dc2626;font-weight:600;">{{ $errors->first() }}</span>
                </div>
            @endif

            @if(session('error'))
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:10px 14px;display:flex;align-items:center;gap:8px;margin-bottom:16px;">
                    <i class="fas fa-exclamation-circle" style="color:#ef4444;font-size:13px;"></i>
                    <span style="font-size:0.78rem;color:#dc2626;font-weight:600;">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('status'))
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:10px 14px;margin-bottom:16px;">
                    <span style="font-size:0.78rem;color:#166534;font-weight:600;">{{ session('status') }}</span>
                </div>
            @endif

            <form action="/login" method="POST" style="display:flex;flex-direction:column;gap:14px;">
                @csrf

                <!-- Email -->
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input name="email" type="email" required value="{{ old('email') }}" placeholder="Email address" class="form-input" autofocus>
                </div>

                <!-- Password -->
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input name="password" :type="showPassword ? 'text' : 'password'" required placeholder="Password" class="form-input" style="padding-right:42px;">
                    <button type="button" @click="showPassword = !showPassword" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;font-size:13px;">
                        <i class="fas" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>

                <!-- Remember + Forgot -->
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:0.8rem;color:#475569;font-weight:600;">
                        <input type="checkbox" name="remember" style="width:15px;height:15px;accent-color:#10b981;border-radius:4px;cursor:pointer;">
                        Remember me
                    </label>
                    <a href="{{ route('password.request') }}" style="font-size:0.78rem;font-weight:700;color:#10b981;text-decoration:none;">Forgot password?</a>
                </div>

                <button type="submit" class="submit-btn">
                    <span>Sign In</span>
                    <i class="fas fa-arrow-right" style="font-size:12px;"></i>
                </button>
            </form>

            <p style="margin-top:18px;text-align:center;font-size:0.72rem;">
                <a href="/" style="color:#94a3b8;font-weight:600;text-decoration:none;">← Back to Home</a>
            </p>
        </div>

    </div>
</div>
</body>
</html>
