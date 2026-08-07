<x-filament-panels::page>

{{-- Google Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Hind+Siliguri:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
* { box-sizing: border-box; }

.zs-dashboard {
    font-family: 'Outfit', 'Hind Siliguri', -apple-system, sans-serif;
    background: #f0f2f8;
    min-height: 100vh;
    padding: 0 0 48px;
    color: #0f172a;
}

/* ─── HERO HEADER ─── */
.zs-hero {
    background: linear-gradient(135deg, #0d1b3e 0%, #1a2f6b 40%, #0d1b3e 100%);
    position: relative;
    overflow: hidden;
    padding: 40px 40px 36px;
    margin-bottom: 0;
    border-radius: 0 0 32px 32px;
}
.zs-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at 80% 50%, rgba(99, 102, 241, 0.25) 0%, transparent 60%),
                radial-gradient(ellipse at 10% 90%, rgba(16, 185, 129, 0.12) 0%, transparent 50%);
    pointer-events: none;
}
.zs-hero::after {
    content: '';
    position: absolute;
    top: -80px; right: -80px;
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}
.zs-hero-grid {
    position: absolute;
    inset: 0;
    background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
}
.zs-hero-inner {
    position: relative; z-index: 2;
    display: flex; align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
}
.zs-hero-left { flex: 1; min-width: 280px; }
.zs-status-row {
    display: flex; gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.zs-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 14px;
    border-radius: 100px;
    font-size: 10px; font-weight: 700;
    letter-spacing: 0.08em; text-transform: uppercase;
    border: 1px solid;
    backdrop-filter: blur(8px);
}
.zs-badge-green {
    background: rgba(16, 185, 129, 0.12);
    border-color: rgba(16, 185, 129, 0.3);
    color: #34d399;
}
.zs-badge-indigo {
    background: rgba(99, 102, 241, 0.12);
    border-color: rgba(99, 102, 241, 0.3);
    color: #a5b4fc;
}
.zs-badge-amber {
    background: rgba(245, 158, 11, 0.12);
    border-color: rgba(245, 158, 11, 0.3);
    color: #fcd34d;
}
.zs-pulse {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #34d399;
    box-shadow: 0 0 8px #34d399;
    animation: pulse-glow 2s ease-in-out infinite;
}
@keyframes pulse-glow {
    0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 8px #34d399; }
    50% { opacity: 0.7; transform: scale(1.3); box-shadow: 0 0 16px #34d399; }
}
.zs-hero-title {
    font-size: 30px; font-weight: 800;
    color: #ffffff;
    letter-spacing: -0.5px;
    line-height: 1.15;
    margin-bottom: 8px;
}
.zs-hero-subtitle {
    font-size: 13.5px; color: rgba(255,255,255,0.5);
    font-weight: 400; line-height: 1.5;
    max-width: 520px;
}
.zs-hero-meta {
    display: flex; flex-direction: column; align-items: flex-end; gap: 4px;
    text-align: right;
}
.zs-clock-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 16px 22px;
    backdrop-filter: blur(12px);
    min-width: 180px;
}
.zs-clock-label {
    font-size: 9px; font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; color: rgba(255,255,255,0.4);
    margin-bottom: 4px;
}
.zs-clock-date {
    font-size: 15px; font-weight: 700; color: #fff;
    line-height: 1.2;
}
.zs-clock-time {
    font-family: 'JetBrains Mono', monospace;
    font-size: 22px; font-weight: 600;
    color: #a5b4fc;
    margin-top: 2px;
    letter-spacing: 0.04em;
}

/* ─── MAIN CONTENT AREA ─── */
.zs-content {
    padding: 32px 40px 0;
    max-width: 100%;
}

/* ─── KPI CARDS ─── */
.zs-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-top: -28px;
    position: relative; z-index: 10;
}
.zs-kpi-card {
    background: #ffffff;
    border-radius: 22px;
    padding: 26px 26px 22px;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.07), 0 1px 4px rgba(15,23,42,0.04);
    border: 1px solid rgba(241, 245, 249, 0.8);
    position: relative; overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    cursor: default;
}
.zs-kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(15, 23, 42, 0.1), 0 2px 8px rgba(15,23,42,0.06);
}
.zs-kpi-accent {
    position: absolute; top: 0; left: 0; right: 0;
    height: 3px; border-radius: 22px 22px 0 0;
}
.zs-kpi-top {
    display: flex; justify-content: space-between; align-items: flex-start;
    margin-bottom: 18px;
}
.zs-kpi-icon {
    width: 46px; height: 46px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
}
.zs-kpi-change {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 10px;
    border-radius: 100px;
    font-size: 11px; font-weight: 700;
}
.zs-change-up { background: rgba(16,185,129,0.1); color: #059669; }
.zs-change-neutral { background: rgba(100,116,139,0.1); color: #64748b; }
.zs-kpi-label {
    font-size: 11px; font-weight: 600; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 0.08em;
    margin-bottom: 6px;
}
.zs-kpi-value {
    font-size: 28px; font-weight: 800;
    letter-spacing: -0.5px;
    color: #0f172a;
    line-height: 1;
    margin-bottom: 8px;
}
.zs-kpi-sub {
    font-size: 11.5px; color: #94a3b8; font-weight: 500;
}

/* ─── SECTION TITLE ─── */
.zs-section-title {
    font-size: 12px; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: 0.12em;
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 16px;
}
.zs-section-title::before {
    content: ''; width: 3px; height: 16px;
    background: linear-gradient(180deg, #6366f1, #8b5cf6);
    border-radius: 2px;
}

/* ─── QUICK STATS BAR ─── */
.zs-quick-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 14px;
}
.zs-quick-card {
    background: #fff;
    border-radius: 18px;
    padding: 20px 20px 16px;
    border: 1px solid rgba(241, 245, 249, 0.8);
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
    display: flex; flex-direction: column; gap: 10px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.zs-quick-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
}
.zs-quick-icon-row {
    display: flex; justify-content: space-between; align-items: center;
}
.zs-quick-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
}
.zs-quick-count {
    font-size: 26px; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; line-height: 1;
}
.zs-quick-label {
    font-size: 10.5px; font-weight: 600; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 0.07em;
}

/* ─── CHART AREA ─── */
.zs-chart-row {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 20px;
}
.zs-card {
    background: #fff;
    border-radius: 24px;
    border: 1px solid rgba(241, 245, 249, 0.8);
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}
.zs-card-header {
    padding: 24px 28px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between;
}
.zs-card-title {
    font-size: 15px; font-weight: 700; color: #0f172a;
}
.zs-card-subtitle {
    font-size: 12px; color: #94a3b8; margin-top: 2px;
}
.zs-card-body { padding: 24px 28px; }
.zs-chart-legend {
    display: flex; gap: 20px;
}
.zs-legend-item {
    display: flex; align-items: center; gap: 8px;
    font-size: 12px; font-weight: 600; color: #64748b;
}
.zs-legend-dot {
    width: 10px; height: 10px; border-radius: 50%;
}
.zs-chart-wrap {
    height: 280px; position: relative;
    padding: 4px 0;
}

/* ─── ACTIVITY FEED ─── */
.zs-feed-list { display: flex; flex-direction: column; gap: 10px; }
.zs-feed-item {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 14px;
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 14px;
    transition: background 0.2s;
}
.zs-feed-item:hover { background: #f1f5f9; }
.zs-feed-avatar {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; color: #fff;
    flex-shrink: 0;
}
.zs-feed-info { flex: 1; min-width: 0; }
.zs-feed-name {
    font-size: 12px; font-weight: 700; color: #1e293b;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.zs-feed-meta { font-size: 10.5px; color: #94a3b8; margin-top: 1px; }
.zs-feed-amount { font-size: 13px; font-weight: 800; color: #0f172a; text-align: right; }
.zs-status-pill {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 100px;
    font-size: 9px; font-weight: 800;
    letter-spacing: 0.07em; text-transform: uppercase;
    border: 1px solid;
    margin-top: 3px;
}
.zs-pill-pending { background: rgba(245,158,11,0.08); color: #d97706; border-color: rgba(245,158,11,0.2); }
.zs-pill-approved, .zs-pill-completed { background: rgba(16,185,129,0.08); color: #059669; border-color: rgba(16,185,129,0.2); }
.zs-pill-rejected { background: rgba(239,68,68,0.08); color: #dc2626; border-color: rgba(239,68,68,0.2); }
.zs-pill-active { background: rgba(16,185,129,0.08); color: #059669; border-color: rgba(16,185,129,0.2); }

/* ─── WITHDRAW / POST TABLES ─── */
.zs-two-col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.zs-table-wrap {
    width: 100%;
    border-collapse: collapse;
}
.zs-table-wrap th {
    font-size: 10px; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 0.1em;
    padding: 0 14px 12px;
    text-align: left;
    border-bottom: 1px solid #f1f5f9;
}
.zs-table-wrap td {
    padding: 12px 14px;
    font-size: 12.5px; color: #334155;
    border-bottom: 1px solid #f8fafc;
    vertical-align: middle;
}
.zs-table-wrap tr:last-child td { border-bottom: none; }
.zs-table-wrap tr:hover td { background: #f8fafc; }
.zs-table-name { font-weight: 700; color: #1e293b; }
.zs-table-amount { font-weight: 800; font-family: 'JetBrains Mono', monospace; font-size: 12px; color: #0f172a; }

/* ─── MANAGE LINK ─── */
.zs-manage-link {
    font-size: 11px; font-weight: 700;
    color: #6366f1; text-decoration: none;
    letter-spacing: 0.04em;
    display: inline-flex; align-items: center; gap: 5px;
    transition: color 0.2s, gap 0.2s;
}
.zs-manage-link:hover { color: #4f46e5; gap: 8px; }

/* ─── EMPTY STATE ─── */
.zs-empty {
    text-align: center; padding: 28px 16px;
    color: #94a3b8; font-size: 12px;
}
.zs-empty i { font-size: 28px; margin-bottom: 8px; opacity: 0.5; }

/* ─── BOTTOM METRICS ─── */
.zs-metrics-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.zs-metric-card {
    background: linear-gradient(135deg, #0d1b3e 0%, #1a2f6b 100%);
    border-radius: 22px;
    padding: 26px;
    position: relative; overflow: hidden;
    color: #fff;
}
.zs-metric-card::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 150px; height: 150px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}
.zs-metric-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: rgba(255,255,255,0.1);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; margin-bottom: 18px;
}
.zs-metric-label {
    font-size: 10.5px; font-weight: 700; color: rgba(255,255,255,0.5);
    text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 6px;
}
.zs-metric-value {
    font-size: 28px; font-weight: 800; letter-spacing: -0.5px;
    color: #fff; line-height: 1;
}
.zs-metric-sub { font-size: 11.5px; color: rgba(255,255,255,0.45); margin-top: 8px; }

/* ─── RESPONSIVE ─── */
@media (max-width: 1200px) {
    .zs-kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .zs-quick-grid { grid-template-columns: repeat(3, 1fr); }
    .zs-chart-row { grid-template-columns: 1fr; }
    .zs-two-col { grid-template-columns: 1fr; }
    .zs-metrics-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    .zs-hero { padding: 28px 24px 28px; }
    .zs-content { padding: 24px 20px 0; }
    .zs-kpi-grid { grid-template-columns: 1fr 1fr; }
    .zs-quick-grid { grid-template-columns: repeat(2, 1fr); }
    .zs-metrics-grid { grid-template-columns: 1fr; }
    .zs-clock-card { display: none; }
}

.zs-spacer { height: 28px; }
.zs-spacer-sm { height: 20px; }
</style>

<div class="zs-dashboard" x-data="zsAdminDash()" x-init="init()">

    {{-- ══════════════════════════════════════════════
         HERO SECTION
    ══════════════════════════════════════════════ --}}
    <div class="zs-hero">
        <div class="zs-hero-grid"></div>
        <div class="zs-hero-inner">
            <div class="zs-hero-left">
                <div class="zs-status-row">
                    <span class="zs-badge zs-badge-green">
                        <span class="zs-pulse"></span>
                        System Online
                    </span>
                    <span class="zs-badge zs-badge-indigo">
                        <i class="fas fa-shield-alt" style="font-size:9px"></i>
                        Secured Panel
                    </span>
                    <span class="zs-badge zs-badge-amber">
                        <i class="fas fa-bolt" style="font-size:9px"></i>
                        Realtime Sync
                    </span>
                </div>
                <h1 class="zs-hero-title">Executive Control Suite</h1>
                <p class="zs-hero-subtitle">
                    Welcome back, Super Administrator. Here is the live operational intelligence and financial matrix of the Zila Seba platform.
                </p>
            </div>
            <div class="zs-hero-meta">
                <div class="zs-clock-card">
                    <p class="zs-clock-label">Bangladesh Standard Time</p>
                    <p class="zs-clock-date">{{ date('d F Y') }}</p>
                    <p class="zs-clock-time" id="zs-clock">{{ date('h:i:s A') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="zs-content">

        {{-- ══════════════════════════════════════════════
             KPI CARDS — Financial Matrix
        ══════════════════════════════════════════════ --}}
        <div class="zs-kpi-grid">

            {{-- Total Sales --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: linear-gradient(90deg, #6366f1, #8b5cf6);"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(99,102,241,0.08); color: #6366f1;">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <span class="zs-kpi-change zs-change-up">
                        <i class="fas fa-arrow-trend-up" style="font-size:9px"></i> Live
                    </span>
                </div>
                <p class="zs-kpi-label">Total Transaction Volume</p>
                <p class="zs-kpi-value" style="color:#4f46e5;">৳{{ number_format($stats['total_sales'], 2) }}</p>
                <p class="zs-kpi-sub">Total revenue processed through Zila Hat</p>
            </div>

            {{-- Payouts Sent --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: linear-gradient(90deg, #10b981, #059669);"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(16,185,129,0.08); color: #10b981;">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <span class="zs-kpi-change zs-change-up">
                        <i class="fas fa-check" style="font-size:9px"></i> Settled
                    </span>
                </div>
                <p class="zs-kpi-label">Total Paid Out</p>
                <p class="zs-kpi-value" style="color:#059669;">৳{{ number_format($stats['payouts_sent'], 2) }}</p>
                <p class="zs-kpi-sub">Total approved merchant withdrawals</p>
            </div>

            {{-- Pending --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(245,158,11,0.08); color: #f59e0b;">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    @if($stats['payouts_pending'] > 0)
                    <span class="zs-kpi-change" style="background:rgba(245,158,11,0.1); color:#d97706;">
                        <i class="fas fa-circle-exclamation" style="font-size:9px"></i> Action
                    </span>
                    @else
                    <span class="zs-kpi-change zs-change-neutral">—</span>
                    @endif
                </div>
                <p class="zs-kpi-label">Awaiting Approval</p>
                <p class="zs-kpi-value" style="color:#d97706;">৳{{ number_format($stats['payouts_pending'], 2) }}</p>
                <p class="zs-kpi-sub">Pending withdrawal queue balance</p>
            </div>

            {{-- Escrow --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: linear-gradient(90deg, #0ea5e9, #0284c7);"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(14,165,233,0.08); color: #0ea5e9;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <span class="zs-kpi-change zs-change-neutral">
                        <i class="fas fa-lock" style="font-size:9px"></i> Held
                    </span>
                </div>
                <p class="zs-kpi-label">Platform Escrow Balance</p>
                <p class="zs-kpi-value" style="color:#0284c7;">৳{{ number_format($stats['active_escrow'], 2) }}</p>
                <p class="zs-kpi-sub">Volume currently in platform custody</p>
            </div>
        </div>

        <div class="zs-spacer"></div>

        {{-- ══════════════════════════════════════════════
             QUICK OPERATIONAL COUNTS
        ══════════════════════════════════════════════ --}}
        <div class="zs-section-title">Operational Intelligence</div>
        <div class="zs-quick-grid">
            <div class="zs-quick-card">
                <div class="zs-quick-icon-row">
                    <div class="zs-quick-icon" style="background:rgba(99,102,241,0.1); color:#6366f1;">
                        <i class="fas fa-store"></i>
                    </div>
                    <span style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.07em">Products</span>
                </div>
                <p class="zs-quick-count">{{ $stats['total_products'] }}</p>
                <p class="zs-quick-label">Marketplace Items</p>
            </div>

            <div class="zs-quick-card">
                <div class="zs-quick-icon-row">
                    <div class="zs-quick-icon" style="background:rgba(245,158,11,0.1); color:#f59e0b;">
                        <i class="fas fa-clock"></i>
                    </div>
                    @if($stats['pending_ads'] > 0)
                    <span style="font-size:10px;font-weight:700;color:#d97706;background:rgba(245,158,11,0.1);padding:3px 8px;border-radius:100px;">Review</span>
                    @endif
                </div>
                <p class="zs-quick-count {{ $stats['pending_ads'] > 0 ? '' : '' }}" style="{{ $stats['pending_ads'] > 0 ? 'color:#d97706' : '' }}">{{ $stats['pending_ads'] }}</p>
                <p class="zs-quick-label">Pending Ads</p>
            </div>

            <div class="zs-quick-card">
                <div class="zs-quick-icon-row">
                    <div class="zs-quick-icon" style="background:rgba(16,185,129,0.1); color:#10b981;">
                        <i class="fas fa-shop"></i>
                    </div>
                </div>
                <p class="zs-quick-count">{{ $stats['total_merchants'] }}</p>
                <p class="zs-quick-label">Active Merchants</p>
            </div>

            <div class="zs-quick-card">
                <div class="zs-quick-icon-row">
                    <div class="zs-quick-icon" style="background:rgba(239,68,68,0.1); color:#ef4444;">
                        <i class="fas fa-droplet"></i>
                    </div>
                </div>
                <p class="zs-quick-count" style="color:#ef4444;">{{ $stats['active_donors'] }}</p>
                <p class="zs-quick-label">Blood Donors</p>
            </div>

            <div class="zs-quick-card">
                <div class="zs-quick-icon-row">
                    <div class="zs-quick-icon" style="background:rgba(139,92,246,0.1); color:#8b5cf6;">
                        <i class="fas fa-briefcase"></i>
                    </div>
                </div>
                <p class="zs-quick-count" style="color:#8b5cf6;">{{ $stats['active_jobs'] }}</p>
                <p class="zs-quick-label">Job Listings</p>
            </div>
        </div>

        <div class="zs-spacer"></div>

        {{-- ══════════════════════════════════════════════
             CHART + ACTIVITY PANEL
        ══════════════════════════════════════════════ --}}
        <div class="zs-section-title">Financial Performance</div>
        <div class="zs-chart-row">

            {{-- Chart Card --}}
            <div class="zs-card">
                <div class="zs-card-header">
                    <div>
                        <p class="zs-card-title">Revenue vs Withdrawals Overview</p>
                        <p class="zs-card-subtitle">Monthly analytics for {{ date('Y') }} — BDT (Bangladeshi Taka)</p>
                    </div>
                    <div class="zs-chart-legend">
                        <span class="zs-legend-item">
                            <span class="zs-legend-dot" style="background:#6366f1;"></span>
                            Revenue
                        </span>
                        <span class="zs-legend-item">
                            <span class="zs-legend-dot" style="background:#10b981;"></span>
                            Withdrawals
                        </span>
                    </div>
                </div>
                <div class="zs-card-body">
                    <div class="zs-chart-wrap">
                        <canvas id="zs-revenue-chart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Live Payout Queue --}}
            <div class="zs-card">
                <div class="zs-card-header">
                    <div>
                        <p class="zs-card-title">
                            <i class="fa-solid fa-hourglass-half text-slate-500 mr-1.5" style="font-size:14px"></i>
                            Payout Queue
                        </p>
                        <p class="zs-card-subtitle">Recent withdrawal requests</p>
                    </div>
                    <a href="/admin/withdraw-requests" class="zs-manage-link">
                        Manage <i class="fas fa-arrow-right" style="font-size:10px"></i>
                    </a>
                </div>
                <div class="zs-card-body" style="padding-top:12px;">
                    <div class="zs-feed-list">
                        @if(empty($recentWithdrawals))
                            <div class="zs-empty">
                                <i class="fas fa-inbox" style="display:block;"></i>
                                All queues cleared. No pending requests.
                            </div>
                        @else
                            @foreach(array_slice($recentWithdrawals, 0, 5) as $w)
                            @php
                                $initial = strtoupper(substr($w['merchant_name'], 0, 1));
                                $colors = ['#6366f1','#8b5cf6','#10b981','#0ea5e9','#f59e0b','#ef4444'];
                                $bg = $colors[crc32($w['merchant_name']) % count($colors)];
                            @endphp
                            <div class="zs-feed-item">
                                <div class="zs-feed-avatar" style="background:{{ $bg }}">{{ $initial }}</div>
                                <div class="zs-feed-info">
                                    <p class="zs-feed-name" title="{{ $w['merchant_name'] }}">{{ $w['merchant_name'] }}</p>
                                    <p class="zs-feed-meta">{{ $w['payment_method'] ?? 'bKash' }} · {{ $w['created_at'] }}</p>
                                </div>
                                <div style="text-align:right; flex-shrink:0;">
                                    <p class="zs-feed-amount">৳{{ number_format($w['amount'], 0) }}</p>
                                    <span class="zs-status-pill zs-pill-{{ $w['status'] }}">{{ $w['status'] }}</span>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="zs-spacer"></div>

        {{-- ══════════════════════════════════════════════
             RECENT LISTINGS + TRANSACTIONS TABLE
        ══════════════════════════════════════════════ --}}
        <div class="zs-section-title">Recent Activity</div>
        <div class="zs-two-col">

            {{-- Recent Posts Table --}}
            <div class="zs-card">
                <div class="zs-card-header">
                    <div>
                        <p class="zs-card-title">
                            <i class="fa-solid fa-store text-slate-500 mr-1.5" style="font-size:14px"></i>
                            Recent Ad Listings
                        </p>
                        <p class="zs-card-subtitle">Latest marketplace submissions</p>
                    </div>
                    <a href="/admin/marketplace-posts" class="zs-manage-link">
                        View All <i class="fas fa-arrow-right" style="font-size:10px"></i>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="zs-table-wrap">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Posted By</th>
                                <th>Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(empty($recentPosts))
                            <tr>
                                <td colspan="4" style="text-align:center; padding:24px; color:#94a3b8; font-size:12px;">No recent posts found.</td>
                            </tr>
                            @else
                                @foreach(array_slice($recentPosts, 0, 6) as $p)
                                <tr>
                                    <td>
                                        <span class="zs-table-name" style="display:block;max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $p['title'] }}">
                                            {{ $p['title'] }}
                                        </span>
                                    </td>
                                    <td style="color:#64748b; font-size:12px;">{{ $p['user']['name'] ?? '—' }}</td>
                                    <td><span class="zs-table-amount">৳{{ number_format($p['price'], 0) }}</span></td>
                                    <td>
                                        <span class="zs-status-pill zs-pill-{{ $p['status'] }}">{{ $p['status'] }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Withdrawal Summary Table --}}
            <div class="zs-card">
                <div class="zs-card-header">
                    <div>
                        <p class="zs-card-title">
                            <i class="fa-solid fa-money-bill-transfer text-slate-500 mr-1.5" style="font-size:14px"></i>
                            Withdrawal Requests
                        </p>
                        <p class="zs-card-subtitle">Recent payout activity log</p>
                    </div>
                    <a href="/admin/withdraw-requests" class="zs-manage-link">
                        Manage <i class="fas fa-arrow-right" style="font-size:10px"></i>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="zs-table-wrap">
                        <thead>
                            <tr>
                                <th>Merchant</th>
                                <th>Method</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(empty($recentWithdrawals))
                            <tr>
                                <td colspan="4" style="text-align:center; padding:24px; color:#94a3b8; font-size:12px;">No withdrawal requests found.</td>
                            </tr>
                            @else
                                @foreach(array_slice($recentWithdrawals, 0, 6) as $w)
                                <tr>
                                    <td>
                                        <span class="zs-table-name" style="display:block;max-width:130px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $w['merchant_name'] }}">
                                            {{ $w['merchant_name'] }}
                                        </span>
                                    </td>
                                    <td style="color:#64748b; font-size:12px; text-transform:capitalize;">{{ $w['payment_method'] ?? '—' }}</td>
                                    <td><span class="zs-table-amount">৳{{ number_format($w['amount'], 0) }}</span></td>
                                    <td>
                                        <span class="zs-status-pill zs-pill-{{ $w['status'] }}">{{ $w['status'] }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="zs-spacer"></div>

        {{-- ══════════════════════════════════════════════
             DARK METRIC CARDS (Bottom)
        ══════════════════════════════════════════════ --}}
        <div class="zs-section-title">Payout Intelligence</div>
        @php
            $totalRequests = \App\Models\WithdrawRequest::count();
            $pendingCount  = \App\Models\WithdrawRequest::where('status','pending')->count();
            $approvedCount = \App\Models\WithdrawRequest::whereIn('status',['approved','completed'])->count();
            $rejectedCount = \App\Models\WithdrawRequest::where('status','rejected')->count();
            $todayTotal    = \App\Models\WithdrawRequest::whereDate('created_at', today())->sum('amount');
            $todayApproved = \App\Models\WithdrawRequest::whereIn('status',['approved','completed'])->whereDate('updated_at', today())->sum('amount');
            $totalSent     = \App\Models\WithdrawRequest::whereIn('status',['approved','completed'])->sum('amount');
        @endphp
        <div class="zs-metrics-grid">
            <div class="zs-metric-card" style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 100%);">
                <div class="zs-metric-icon">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <p class="zs-metric-label">Total Requests</p>
                <p class="zs-metric-value">{{ $totalRequests }}</p>
                <p class="zs-metric-sub">{{ $pendingCount }} pending · {{ $rejectedCount }} rejected</p>
            </div>
            <div class="zs-metric-card" style="background:linear-gradient(135deg,#064e3b 0%,#065f46 100%);">
                <div class="zs-metric-icon">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <p class="zs-metric-label">Total Amount Disbursed</p>
                <p class="zs-metric-value">৳{{ number_format($totalSent, 0) }}</p>
                <p class="zs-metric-sub">{{ $approvedCount }} approved transactions</p>
            </div>
            <div class="zs-metric-card" style="background:linear-gradient(135deg,#1c1917 0%,#292524 100%);">
                <div class="zs-metric-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <p class="zs-metric-label">Today's Activity</p>
                <p class="zs-metric-value">৳{{ number_format($todayTotal, 0) }}</p>
                <p class="zs-metric-sub">Requested today · ৳{{ number_format($todayApproved, 0) }} approved</p>
            </div>
        </div>

        <div style="height:48px;"></div>

    </div>{{-- end .zs-content --}}

</div>{{-- end .zs-dashboard --}}

{{-- ══════════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════════ --}}
<script>
function zsAdminDash() {
    return {
        salesTrend: @json($salesTrend),
        withdrawTrend: @json($withdrawTrend),
        chart: null,

        init() {
            this.$nextTick(() => {
                this.buildChart();
                this.startClock();
            });
        },

        buildChart() {
            const canvas = document.getElementById('zs-revenue-chart');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');

            // Gradient fills
            const salesGrad = ctx.createLinearGradient(0, 0, 0, 280);
            salesGrad.addColorStop(0, 'rgba(99,102,241,0.22)');
            salesGrad.addColorStop(1, 'rgba(99,102,241,0)');

            const wdGrad = ctx.createLinearGradient(0, 0, 0, 280);
            wdGrad.addColorStop(0, 'rgba(16,185,129,0.18)');
            wdGrad.addColorStop(1, 'rgba(16,185,129,0)');

            this.chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                    datasets: [
                        {
                            label: 'Revenue',
                            data: this.salesTrend,
                            borderColor: '#6366f1',
                            borderWidth: 2.5,
                            backgroundColor: salesGrad,
                            fill: true,
                            tension: 0.45,
                            pointRadius: 3,
                            pointBackgroundColor: '#6366f1',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 6,
                        },
                        {
                            label: 'Withdrawals',
                            data: this.withdrawTrend,
                            borderColor: '#10b981',
                            borderWidth: 2.5,
                            backgroundColor: wdGrad,
                            fill: true,
                            tension: 0.45,
                            pointRadius: 3,
                            pointBackgroundColor: '#10b981',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            padding: 14,
                            cornerRadius: 14,
                            backgroundColor: '#0f172a',
                            titleColor: '#94a3b8',
                            bodyColor: '#fff',
                            titleFont: { size: 11, family: 'Inter', weight: '600' },
                            bodyFont: { size: 13, family: 'Inter', weight: '700' },
                            callbacks: {
                                label: (ctx) => `  ${ctx.dataset.label}: ৳${ctx.raw.toLocaleString()}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            grid: {
                                color: 'rgba(241,245,249,0.9)',
                                drawBorder: false,
                            },
                            border: { dash: [4, 4], display: false },
                            ticks: {
                                font: { family: 'Inter', size: 10, weight: '600' },
                                color: '#94a3b8',
                                padding: 8,
                                callback: (val) => '৳' + (val >= 1000 ? (val/1000).toFixed(0)+'k' : val)
                            }
                        },
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: {
                                font: { family: 'Inter', size: 11, weight: '600' },
                                color: '#64748b',
                                padding: 8
                            }
                        }
                    }
                }
            });
        },

        startClock() {
            setInterval(() => {
                const el = document.getElementById('zs-clock');
                if (el) {
                    const now = new Date();
                    const h = now.getHours();
                    const m = String(now.getMinutes()).padStart(2,'0');
                    const s = String(now.getSeconds()).padStart(2,'0');
                    const ampm = h >= 12 ? 'PM' : 'AM';
                    const h12 = String(h % 12 || 12).padStart(2,'0');
                    el.textContent = `${h12}:${m}:${s} ${ampm}`;
                }
            }, 1000);
        }
    };
}
</script>

</x-filament-panels::page>
