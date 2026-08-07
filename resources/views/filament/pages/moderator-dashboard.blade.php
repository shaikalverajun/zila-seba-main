<x-filament-panels::page>

{{-- Google Fonts & FontAwesome --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Hind+Siliguri:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* { box-sizing: border-box; }

.zs-dashboard {
    font-family: 'Outfit', 'Hind Siliguri', -apple-system, sans-serif;
    background: #f8fafc;
    min-height: 100vh;
    padding: 0 0 48px;
    color: #0f172a;
}

/* ─── HERO HEADER ─── */
.zs-hero {
    background: linear-gradient(135deg, #0f2e2e 0%, #115e59 40%, #0f2e2e 100%);
    position: relative;
    overflow: hidden;
    padding: 40px 40px 36px;
    margin-bottom: 0;
    border-radius: 24px;
    box-shadow: 0 10px 30px rgba(15, 46, 46, 0.15);
}
.zs-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at 80% 50%, rgba(13, 148, 136, 0.25) 0%, transparent 60%),
                radial-gradient(ellipse at 10% 90%, rgba(16, 185, 129, 0.12) 0%, transparent 50%);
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
.zs-badge-teal {
    background: rgba(13, 148, 136, 0.12);
    border-color: rgba(13, 148, 136, 0.3);
    color: #99f6e4;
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
    font-size: 28px; font-weight: 800;
    color: #ffffff;
    letter-spacing: -0.5px;
    line-height: 1.15;
    margin-bottom: 8px;
}
.zs-hero-subtitle {
    font-size: 13.5px; color: rgba(255,255,255,0.75);
    font-weight: 400; line-height: 1.5;
    max-width: 580px;
}
.zs-clock-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 16px 22px;
    backdrop-filter: blur(12px);
    min-width: 200px;
    text-align: right;
}
.zs-clock-label {
    font-size: 9px; font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; color: rgba(255,255,255,0.4);
    margin-bottom: 4px;
}
.zs-clock-date {
    font-size: 14px; font-weight: 700; color: #fff;
}

/* ─── MAIN CONTENT AREA ─── */
.zs-content {
    padding: 32px 0 0;
    max-width: 100%;
}

/* ─── KPI CARDS ─── */
.zs-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}
.zs-kpi-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03), 0 1px 2px rgba(15,23,42,0.02);
    border: 1px solid #f1f5f9;
    position: relative; overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.zs-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
}
.zs-kpi-accent {
    position: absolute; top: 0; left: 0; right: 0;
    height: 3px;
}
.zs-kpi-top {
    display: flex; justify-content: space-between; align-items: flex-start;
    margin-bottom: 14px;
}
.zs-kpi-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
}
.zs-kpi-label {
    font-size: 11px; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 0.08em;
    margin-bottom: 4px;
}
.zs-kpi-value {
    font-size: 26px; font-weight: 800;
    letter-spacing: -0.5px;
    color: #0f172a;
    line-height: 1.1;
}
.zs-kpi-sub {
    font-size: 11px; color: #64748b; font-weight: 500;
    margin-top: 6px;
}

/* ─── SECTION TITLE ─── */
.zs-section-title {
    font-size: 12px; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: 0.12em;
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 18px;
}
.zs-section-title::before {
    content: ''; width: 3px; height: 16px;
    background: linear-gradient(180deg, #14b8a6, #0d9488);
    border-radius: 2px;
}

/* ─── TWO COL GRID ─── */
.zs-dashboard-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    margin-bottom: 32px;
}
@media (max-width: 1024px) {
    .zs-dashboard-grid {
        grid-template-columns: 1fr;
    }
}

.zs-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    overflow: hidden;
}
.zs-card-header {
    padding: 24px 28px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between;
}
.zs-card-title {
    font-size: 15px; font-weight: 700; color: #0f172a;
    display: flex; align-items: center; gap: 8px;
}
.zs-card-subtitle {
    font-size: 12px; color: #94a3b8; margin-top: 2px;
}
.zs-card-body { padding: 24px 28px; }

/* ─── CUSTOM CHART ─── */
.chart-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.chart-bars {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    height: 180px;
    padding-top: 10px;
    border-bottom: 1px solid #e2e8f0;
}
.chart-bar-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    height: 100%;
    justify-content: flex-end;
    position: relative;
    cursor: pointer;
}
.chart-bar {
    width: 60%;
    background: linear-gradient(180deg, #14b8a6 0%, #0d9488 100%);
    border-radius: 6px 6px 0 0;
    transition: all 0.3s ease;
    min-height: 4px;
}
.chart-bar-wrapper:hover .chart-bar {
    background: linear-gradient(180deg, #2dd4bf 0%, #0f766e 100%);
    transform: scaleX(1.05);
}
.chart-tooltip {
    position: absolute;
    bottom: calc(100% + 5px);
    background: #0f172a;
    color: #fff;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s, transform 0.2s;
    transform: translateY(5px);
    white-space: nowrap;
    z-index: 10;
}
.chart-bar-wrapper:hover .chart-tooltip {
    opacity: 1;
    transform: translateY(0);
}
.chart-labels {
    display: flex;
    justify-content: space-between;
}
.chart-label {
    flex: 1;
    text-align: center;
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    margin-top: 8px;
}

/* ─── TABLES & LISTS ─── */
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

.zs-status-pill {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 100px;
    font-size: 9px; font-weight: 800;
    letter-spacing: 0.07em; text-transform: uppercase;
    border: 1px solid;
}
.zs-pill-pending { background: rgba(245,158,11,0.08); color: #d97706; border-color: rgba(245,158,11,0.2); }
.zs-pill-approved, .zs-pill-completed, .zs-pill-active { background: rgba(16,185,129,0.08); color: #059669; border-color: rgba(16,185,129,0.2); }
.zs-pill-high { background: rgba(239,68,68,0.08); color: #dc2626; border-color: rgba(239,68,68,0.2); }
.zs-pill-medium { background: rgba(245,158,11,0.08); color: #d97706; border-color: rgba(245,158,11,0.2); }
.zs-pill-normal { background: rgba(59,130,246,0.08); color: #2563eb; border-color: rgba(59,130,246,0.2); }

.zs-manage-link {
    font-size: 11px; font-weight: 700;
    color: #0d9488; text-decoration: none;
    letter-spacing: 0.04em;
    display: inline-flex; align-items: center; gap: 5px;
    transition: color 0.2s, gap 0.2s;
}
.zs-manage-link:hover { color: #0f766e; gap: 8px; }

/* ─── LIST CARDS ─── */
.list-item-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 18px;
    background: #f8fafc;
    border-radius: 14px;
    border: 1px solid #f1f5f9;
    margin-bottom: 12px;
    transition: all 0.2s;
}
.list-item-card:hover {
    background: #f1f5f9;
    border-color: #e2e8f0;
}

</style>

<div class="zs-dashboard">

    {{-- Hero Section --}}
    <div class="zs-hero">
        <div class="zs-hero-inner">
            <div class="zs-hero-left">
                <div class="zs-status-row">
                    <span class="zs-badge zs-badge-green">
                        <span class="zs-pulse"></span>
                        District Desk Online
                    </span>
                    <span class="zs-badge zs-badge-teal">
                        <i class="fas fa-location-dot" style="font-size:9px"></i>
                        {{ $stats['district_name'] }}
                    </span>
                </div>
                <h1 class="zs-hero-title">District Moderator — {{ $stats['district_name'] }}</h1>
                <p class="zs-hero-subtitle">
                    Welcome back, District Moderator. Here is your dashboard custom-scoped to <strong>{{ $stats['district_name'] }}</strong>. Manage merchants, reviews, listings, and tickets instantly.
                </p>
            </div>
            <div class="zs-hero-meta">
                <div class="zs-clock-card">
                    <p class="zs-clock-label">District Hub</p>
                    <p class="zs-clock-date">{{ date('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="zs-content">

        {{-- KPI Cards Row 1: Merchants & Users --}}
        <div class="zs-section-title">Merchant & User Overview</div>
        <div class="zs-kpi-grid">
            {{-- Total Business --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #0ea5e9;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(14,165,233,0.08); color: #0ea5e9;">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Total Business</p>
                <p class="zs-kpi-value">{{ $stats['total_business'] }}</p>
                <p class="zs-kpi-sub">Total local businesses</p>
            </div>

            {{-- Pending Business --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #f59e0b;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(245,158,11,0.08); color: #f59e0b;">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Pending Business</p>
                <p class="zs-kpi-value" style="color: #d97706;">{{ $stats['pending_business'] }}</p>
                <p class="zs-kpi-sub">Awaiting verification</p>
            </div>

            {{-- Approved Business --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #10b981;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(16,185,129,0.08); color: #10b981;">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Approved Business</p>
                <p class="zs-kpi-value" style="color: #059669;">{{ $stats['approved_business'] }}</p>
                <p class="zs-kpi-sub">Verified live merchants</p>
            </div>

            {{-- Rejected Business --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #ef4444;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(239,68,68,0.08); color: #ef4444;">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Rejected Business</p>
                <p class="zs-kpi-value" style="color: #dc2626;">{{ $stats['rejected_business'] }}</p>
                <p class="zs-kpi-sub">Rejected registrations</p>
            </div>

            {{-- Total Users --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #6366f1;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(99,102,241,0.08); color: #6366f1;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Total Users</p>
                <p class="zs-kpi-value">{{ $stats['total_users'] }}</p>
                <p class="zs-kpi-sub">Registered in district</p>
            </div>
        </div>

        {{-- KPI Cards Row 2: Marketplace, Reviews & Analytics --}}
        <div class="zs-section-title">Marketplace, Feedback & Support</div>
        <div class="zs-kpi-grid">
            {{-- Products --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #a855f7;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(168,85,247,0.08); color: #a855f7;">
                        <i class="fa-solid fa-box"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Products</p>
                <p class="zs-kpi-value">{{ $stats['total_products'] }}</p>
                <p class="zs-kpi-sub">Total active products</p>
            </div>

            {{-- Orders --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #14b8a6;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(20,184,166,0.08); color: #14b8a6;">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Orders</p>
                <p class="zs-kpi-value">{{ $stats['total_orders'] }}</p>
                <p class="zs-kpi-sub">Completed & active orders</p>
            </div>

            {{-- Reviews --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #f43f5e;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(244,63,94,0.08); color: #f43f5e;">
                        <i class="fa-solid fa-star"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Reviews</p>
                <p class="zs-kpi-value">{{ $stats['total_reviews'] }}</p>
                <p class="zs-kpi-sub">Product customer feedback</p>
            </div>

            {{-- Reports --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #ea580c;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(234,88,12,0.08); color: #ea580c;">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Reports</p>
                <p class="zs-kpi-value">{{ $stats['total_reports'] }}</p>
                <p class="zs-kpi-sub">Job listing abuse flags</p>
            </div>

            {{-- Help Center Ticket --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: #64748b;"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(100,116,139,0.08); color: #64748b;">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                </div>
                <p class="zs-kpi-label">Help Tickets</p>
                <p class="zs-kpi-value">{{ $stats['total_tickets'] }}</p>
                <p class="zs-kpi-sub">Customer support queries</p>
            </div>
        </div>

        {{-- Two Column Content: Chart & Earnings / Activity --}}
        <div class="zs-dashboard-grid">
            
            {{-- Analytics Chart & Earnings Card --}}
            <div class="zs-card">
                <div class="zs-card-header">
                    <div>
                        <p class="zs-card-title">
                            <i class="fa-solid fa-chart-line text-teal-600"></i>
                            District Financial Analytics
                        </p>
                        <p class="zs-card-subtitle">Monthly order transactions chart inside {{ $stats['district_name'] }}</p>
                    </div>
                    <div style="text-align: right;">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Total Earnings</span>
                        <span class="text-xl font-extrabold text-teal-600">৳{{ number_format($stats['total_earnings'], 2) }}</span>
                    </div>
                </div>
                <div class="zs-card-body">
                    @php
                        $maxEarnings = collect($chartData)->max('earnings') ?: 1000;
                    @endphp
                    <div class="chart-container">
                        <div class="chart-bars">
                            @foreach($chartData as $c)
                                @php
                                    $heightPercent = ($c['earnings'] / $maxEarnings) * 100;
                                @endphp
                                <div class="chart-bar-wrapper">
                                    <div class="chart-tooltip">৳{{ number_format($c['earnings'], 2) }}</div>
                                    <div class="chart-bar" style="height: {{ max($heightPercent, 3) }}%"></div>
                                </div>
                            @endforeach
                        </div>
                        <div class="chart-labels">
                            @foreach($chartData as $c)
                                <div class="chart-label">{{ $c['month'] }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Activity / Emergency Blood Request --}}
            <div class="zs-card">
                <div class="zs-card-header">
                    <div>
                        <p class="zs-card-title">
                            <i class="fa-solid fa-heart-pulse text-rose-600"></i>
                            Recent Blood Requests
                        </p>
                        <p class="zs-card-subtitle">Emergency district queries</p>
                    </div>
                </div>
                <div class="zs-card-body" style="max-height: 250px; overflow-y: auto;">
                    @if(empty($recentBloodRequests))
                        <p class="text-center py-6 text-slate-400 text-xs">No blood requests submitted yet.</p>
                    @else
                        @foreach($recentBloodRequests as $br)
                            <div class="list-item-card">
                                <div>
                                    <span class="font-bold text-slate-800 text-xs block">{{ $br['requester_name'] }}</span>
                                    <span class="text-[10px] text-slate-400 mt-1 block"><i class="fa-solid fa-hospital mr-1"></i>{{ $br['hospital_name'] }}</span>
                                </div>
                                <div style="text-align: right;">
                                    <span class="px-2 py-0.5 text-[10px] bg-rose-50 text-rose-600 rounded-full font-black border border-rose-100">{{ $br['blood_group'] }}</span>
                                    <span class="text-[9px] text-slate-400 block mt-1">{{ $br['created_at'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>

        {{-- Recent Classified Ads Table --}}
        <div class="zs-card">
            <div class="zs-card-header">
                <div>
                    <p class="zs-card-title">
                        <i class="fa-solid fa-shop text-slate-600"></i>
                        Recent Ad Submissions
                    </p>
                    <p class="zs-card-subtitle">Latest listings in {{ $stats['district_name'] }}</p>
                </div>
                <a href="/moderator/marketplace-posts" class="zs-manage-link">
                    Review Ads <i class="fas fa-arrow-right" style="font-size:10px"></i>
                </a>
            </div>
            <div style="overflow-x:auto;">
                <table class="zs-table-wrap">
                    <thead>
                        <tr>
                            <th>Ad Title</th>
                            <th>Advertiser</th>
                            <th>Listing Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(empty($recentPosts))
                        <tr>
                            <td colspan="4" style="text-align:center; padding:24px; color:#94a3b8; font-size:12px;">No listings found.</td>
                        </tr>
                        @else
                            @foreach($recentPosts as $p)
                            <tr>
                                <td>
                                    <span class="zs-table-name" style="display:block;max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $p['title'] }}">
                                        {{ $p['title'] }}
                                    </span>
                                </td>
                                <td style="color:#64748b; font-size:12px;">{{ $p['user']['name'] ?? '—' }}</td>
                                <td><span class="font-semibold text-slate-900">৳{{ number_format($p['price'], 0) }}</span></td>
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

    </div>
</div>
</x-filament-panels::page>
