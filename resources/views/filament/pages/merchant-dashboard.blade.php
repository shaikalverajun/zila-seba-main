<x-filament-panels::page>

{{-- Google Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Hind+Siliguri:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* { box-sizing: border-box; }

.zs-dashboard {
    font-family: 'Outfit', 'Hind Siliguri', -apple-system, sans-serif;
    background: transparent;
    padding: 0px 0px 16px;
    color: #0f172a;
    transition: background-color 0.3s ease;
}
.fi-layout-dark .zs-dashboard,
.dark .zs-dashboard {
    background: transparent;
    color: #f1f5f9;
}

/* ─── HERO HEADER ─── */
.zs-hero {
    background: linear-gradient(135deg, #070a12 0%, #0f172a 40%, #1e1b4b 100%);
    position: relative;
    overflow: hidden;
    padding: 32px 30px 24px;
    margin-bottom: 22px;
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(255, 255, 255, 0.15);
}
.zs-hero-top-line {
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #34d399 0%, #38bdf8 33%, #818cf8 66%, #f43f5e 100%);
}
.zs-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: 
        radial-gradient(circle at 10% 20%, rgba(52, 211, 153, 0.18) 0%, transparent 45%),
        radial-gradient(circle at 90% 80%, rgba(99, 102, 241, 0.24) 0%, transparent 50%),
        radial-gradient(circle at 50% 100%, rgba(244, 63, 94, 0.12) 0%, transparent 40%);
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
.zs-hero-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 12px;
}
.zs-hero-avatar-wrap {
    position: relative;
    flex-shrink: 0;
}
.zs-hero-avatar {
    width: 64px; height: 64px;
    border-radius: 50%;
    object-fit: cover;
    border: 2.5px solid #34d399;
    box-shadow: 0 0 24px rgba(52, 211, 153, 0.45);
    background: #0f172a;
    animation: avatar-pulse 3s infinite;
}
@keyframes avatar-pulse {
    0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.5); }
    70% { box-shadow: 0 0 0 10px rgba(52, 211, 153, 0); }
    100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
}
.zs-hero-avatar-status {
    position: absolute;
    bottom: 2px; right: 2px;
    width: 15px; height: 15px;
    border-radius: 50%;
    background: #34d399;
    border: 2.5px solid #0f172a;
    box-shadow: 0 0 10px #34d399;
}
.zs-hero-heading-box {
    flex: 1;
}
.zs-status-row {
    display: flex; gap: 10px;
    flex-wrap: wrap;
    align-items: center;
    margin-top: 10px;
    margin-bottom: 12px;
}
.zs-badge {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 5px 13px;
    border-radius: 100px;
    font-size: 10.5px; font-weight: 800;
    letter-spacing: 0.05em; text-transform: uppercase;
    border: 1px solid;
    backdrop-filter: blur(12px);
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.zs-badge:hover {
    transform: translateY(-2px);
}
.zs-badge-green {
    background: rgba(16, 185, 129, 0.18);
    border-color: rgba(52, 211, 153, 0.4);
    color: #34d399;
}
.zs-badge-indigo {
    background: rgba(99, 102, 241, 0.18);
    border-color: rgba(165, 180, 252, 0.4);
    color: #a5b4fc;
}
.zs-badge-rose {
    background: rgba(244, 63, 94, 0.18);
    border-color: rgba(253, 164, 175, 0.4);
    color: #fda4af;
}
.zs-badge-sky {
    background: rgba(14, 165, 233, 0.18);
    border-color: rgba(125, 211, 252, 0.4);
    color: #7dd3fc;
}
.zs-badge-amber {
    background: rgba(245, 158, 11, 0.18);
    border-color: rgba(252, 211, 77, 0.4);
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
    font-size: 28px; font-weight: 900;
    color: #ffffff;
    letter-spacing: -0.5px;
    line-height: 1.2;
    margin: 0;
}
@media (min-width: 768px) {
    .zs-hero-title {
        font-size: 34px;
    }
}
.zs-name-gradient {
    background: linear-gradient(135deg, #34d399 0%, #38bdf8 50%, #a78bfa 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
    font-weight: 900;
    filter: drop-shadow(0 0 12px rgba(52, 211, 153, 0.3));
}
.zs-hero-subtitle {
    font-size: 14px; color: rgba(255,255,255,0.78);
    font-weight: 500; line-height: 1.6;
    max-width: 600px;
    margin: 0;
}
.zs-clock-card {
    background: rgba(15, 23, 42, 0.55);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 20px;
    padding: 18px 24px;
    backdrop-filter: blur(20px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.15);
    min-width: 215px;
    text-align: left;
    transition: all 0.3s ease;
}
.zs-clock-card:hover {
    border-color: rgba(52, 211, 153, 0.5);
    box-shadow: 0 15px 40px rgba(16, 185, 129, 0.2);
}
@media (min-width: 640px) {
    .zs-clock-card {
        text-align: right;
    }
}
.zs-clock-label {
    font-size: 9px; font-weight: 800; letter-spacing: 0.12em;
    text-transform: uppercase; color: rgba(255,255,255,0.5);
    margin-bottom: 4px;
}
.zs-clock-date {
    font-size: 17px; font-weight: 800; color: #fff;
    margin: 0;
}

/* ─── HERO MINI STATS STRIP ─── */
.zs-hero-mini-stats {
    position: relative; z-index: 2;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
    margin-top: 22px;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}
.zs-mini-stat-card {
    background: rgba(15, 23, 42, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 16px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    backdrop-filter: blur(12px);
    transition: all 0.25s ease;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
}
.zs-mini-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

.zs-mini-emerald {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.14) 0%, rgba(15, 23, 42, 0.65) 100%);
    border-color: rgba(52, 211, 153, 0.35);
}
.zs-mini-emerald:hover {
    border-color: rgba(52, 211, 153, 0.6);
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.2);
}
.zs-mini-emerald .zs-mini-stat-icon {
    background: rgba(16, 185, 129, 0.22);
    color: #34d399;
    box-shadow: 0 0 12px rgba(52, 211, 153, 0.3);
}

.zs-mini-indigo {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.14) 0%, rgba(15, 23, 42, 0.65) 100%);
    border-color: rgba(165, 180, 252, 0.35);
}
.zs-mini-indigo:hover {
    border-color: rgba(165, 180, 252, 0.6);
    box-shadow: 0 10px 25px rgba(99, 102, 241, 0.2);
}
.zs-mini-indigo .zs-mini-stat-icon {
    background: rgba(99, 102, 241, 0.22);
    color: #a5b4fc;
    box-shadow: 0 0 12px rgba(99, 102, 241, 0.3);
}

.zs-mini-rose {
    background: linear-gradient(135deg, rgba(244, 63, 94, 0.14) 0%, rgba(15, 23, 42, 0.65) 100%);
    border-color: rgba(253, 164, 175, 0.35);
}
.zs-mini-rose:hover {
    border-color: rgba(253, 164, 175, 0.6);
    box-shadow: 0 10px 25px rgba(244, 63, 94, 0.2);
}
.zs-mini-rose .zs-mini-stat-icon {
    background: rgba(244, 63, 94, 0.22);
    color: #fda4af;
    box-shadow: 0 0 12px rgba(244, 63, 94, 0.3);
}

.zs-mini-sky {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.14) 0%, rgba(15, 23, 42, 0.65) 100%);
    border-color: rgba(125, 211, 252, 0.35);
}
.zs-mini-sky:hover {
    border-color: rgba(125, 211, 252, 0.6);
    box-shadow: 0 10px 25px rgba(14, 165, 233, 0.2);
}
.zs-mini-sky .zs-mini-stat-icon {
    background: rgba(14, 165, 233, 0.22);
    color: #7dd3fc;
    box-shadow: 0 0 12px rgba(14, 165, 233, 0.3);
}

.zs-mini-stat-icon {
    width: 38px; height: 38px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
}
.zs-mini-stat-info {
    display: flex;
    flex-direction: column;
}
.zs-mini-stat-val {
    font-size: 16px; font-weight: 900; color: #ffffff;
    line-height: 1.2;
    letter-spacing: -0.3px;
}
.zs-mini-stat-lbl {
    font-size: 9.5px; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 0.05em;
    margin-top: 2px;
}

/* ─── MOBILE RESPONSIVE OPTIMIZATIONS ─── */
@media (max-width: 640px) {
    .zs-hero {
        padding: 18px 14px 16px;
        border-radius: 20px;
    }
    .zs-hero-header {
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }
    .zs-hero-avatar {
        width: 48px; height: 48px;
        border-width: 2px;
    }
    .zs-hero-avatar-status {
        width: 12px; height: 12px;
        bottom: 0; right: 0;
        border-width: 2px;
    }
    .zs-hero-title {
        font-size: 19px;
        line-height: 1.25;
        margin: 0;
    }
    .zs-hero-subtitle {
        font-size: 12px;
        line-height: 1.45;
        margin-top: 6px;
    }
    .zs-status-row {
        gap: 5px;
        margin-top: 6px;
        margin-bottom: 8px;
    }
    .zs-badge {
        padding: 3.5px 9px;
        font-size: 9px;
        letter-spacing: 0.03em;
    }
    .zs-clock-card {
        width: 100%;
        min-width: unset;
        padding: 12px 14px;
        border-radius: 16px;
        margin-top: 8px;
    }
    .zs-clock-date {
        font-size: 15px;
    }
    .zs-hero-mini-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        margin-top: 14px;
        padding-top: 12px;
    }
    .zs-mini-stat-card {
        padding: 8px 10px;
        gap: 8px;
        border-radius: 12px;
        min-width: 0;
    }
    .zs-mini-stat-icon {
        width: 30px; height: 30px;
        font-size: 11px;
        border-radius: 8px;
    }
    .zs-mini-stat-val {
        font-size: 13px;
    }
    .zs-mini-stat-lbl {
        font-size: 8px;
        letter-spacing: 0.02em;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .zs-kpi-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
    }
    .zs-kpi-card {
        padding: 14px 12px 12px !important;
        border-radius: 16px !important;
    }
    .zs-kpi-value {
        font-size: 17px !important;
    }
    .zs-kpi-title {
        font-size: 9.5px !important;
    }
}

/* ─── MAIN CONTENT AREA ─── */
.zs-content {
    padding: 0;
    max-width: 100%;
}

/* ─── KPI CARDS ─── */
.zs-kpi-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 28px;
}
@media (min-width: 640px) {
    .zs-kpi-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (min-width: 1024px) {
    .zs-kpi-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}
.zs-kpi-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 24px 24px 20px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03), 0 1px 2px rgba(15,23,42,0.02);
    border: 1px solid #f1f5f9;
    position: relative; overflow: hidden;
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}
.fi-layout-dark .zs-kpi-card,
.dark .zs-kpi-card {
    background: #111827;
    border-color: #1f2937;
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3);
}
.zs-kpi-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08), 0 2px 4px rgba(15,23,42,0.04);
}
.zs-kpi-accent {
    position: absolute; top: 0; left: 0; right: 0;
    height: 4px; border-radius: 20px 20px 0 0;
}
.zs-kpi-top {
    display: flex; justify-content: space-between; align-items: flex-start;
    margin-bottom: 16px;
}
.zs-kpi-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
}
.zs-kpi-change {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 10px;
    border-radius: 100px;
    font-size: 11px; font-weight: 700;
}
.zs-change-up { background: rgba(99,102,241,0.08); color: #6366f1; }
.fi-layout-dark .zs-change-up,
.dark .zs-change-up { background: rgba(99,102,241,0.2); color: #818cf8; }

.zs-kpi-label {
    font-size: 11px; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: 0.08em;
    margin-bottom: 6px;
}
.fi-layout-dark .zs-kpi-label,
.dark .zs-kpi-label {
    color: #94a3b8;
}
.zs-kpi-value {
    font-size: 26px; font-weight: 900;
    letter-spacing: -0.5px;
    color: #0f172a;
    line-height: 1.1;
    margin-bottom: 6px;
    margin-top: 0;
}
.fi-layout-dark .zs-kpi-value,
.dark .zs-kpi-value {
    color: #ffffff;
}
.zs-kpi-sub {
    font-size: 11.5px; color: #94a3b8; font-weight: 500;
    margin: 0;
}

/* ─── SECTION TITLE ─── */
.zs-section-title {
    font-size: 13px; font-weight: 700; color: #475569;
    text-transform: uppercase; letter-spacing: 0.1em;
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 18px;
}
.fi-layout-dark .zs-section-title,
.dark .zs-section-title {
    color: #94a3b8;
}
.zs-section-title::before {
    content: ''; width: 4px; height: 16px;
    background: linear-gradient(180deg, #6366f1, #4f46e5);
    border-radius: 4px;
}

/* ─── TWO COL TABLES ─── */
.zs-two-col {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
}
@media (min-width: 1024px) {
    .zs-two-col {
        grid-template-columns: 1fr 1fr;
    }
}
.zs-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    overflow: hidden;
}
.fi-layout-dark .zs-card,
.dark .zs-card {
    background: #111827;
    border-color: #1f2937;
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3);
}
.zs-card-header {
    padding: 20px 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}
.fi-layout-dark .zs-card-header,
.dark .zs-card-header {
    border-bottom-color: #1f2937;
}
.zs-card-title {
    font-size: 15px; font-weight: 700; color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.fi-layout-dark .zs-card-title,
.dark .zs-card-title {
    color: #ffffff;
}
.zs-card-subtitle {
    font-size: 12px; color: #64748b; margin-top: 2px;
    margin-bottom: 0;
}
.fi-layout-dark .zs-card-subtitle,
.dark .zs-card-subtitle {
    color: #94a3b8;
}

.zs-table-wrap {
    width: 100%;
    border-collapse: collapse;
}
.zs-table-wrap th {
    font-size: 10px; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: 0.1em;
    padding: 14px 20px;
    text-align: left;
    border-bottom: 1px solid #f1f5f9;
    background-color: #f8fafc;
}
.fi-layout-dark .zs-table-wrap th,
.dark .zs-table-wrap th {
    color: #94a3b8;
    border-bottom-color: #1f2937;
    background-color: #151d30;
}
.zs-table-wrap td {
    padding: 14px 20px;
    font-size: 12.5px; color: #334155;
    border-bottom: 1px solid #f8fafc;
    vertical-align: middle;
}
.fi-layout-dark .zs-table-wrap td,
.dark .zs-table-wrap td {
    color: #cbd5e1;
    border-bottom-color: #1c2638;
}
.zs-table-wrap tr:last-child td { border-bottom: none; }
.zs-table-wrap tr:hover td { background: #f8fafc; }
.fi-layout-dark .zs-table-wrap tr:hover td,
.dark .zs-table-wrap tr:hover td {
    background: #151d30;
}
.zs-table-name { font-weight: 700; color: #0f172a; }
.fi-layout-dark .zs-table-name,
.dark .zs-table-name { color: #ffffff; }
.zs-table-amount { font-weight: 800; font-family: 'JetBrains Mono', monospace; font-size: 12.5px; color: #0f172a; }
.fi-layout-dark .zs-table-amount,
.dark .zs-table-amount { color: #ffffff; }

.zs-status-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 100px;
    font-size: 9px; font-weight: 800;
    letter-spacing: 0.07em; text-transform: uppercase;
    border: 1px solid;
}
.zs-pill-pending { background: rgba(245,158,11,0.06); color: #d97706; border-color: rgba(245,158,11,0.18); }
.zs-pill-approved, .zs-pill-completed, .zs-pill-delivered, .zs-pill-paid { background: rgba(16,185,129,0.06); color: #059669; border-color: rgba(16,185,129,0.18); }
.zs-pill-cancelled, .zs-pill-rejected, .zs-pill-failed { background: rgba(239,68,68,0.06); color: #dc2626; border-color: rgba(239,68,68,0.18); }
.zs-pill-shipped, .zs-pill-confirmed { background: rgba(59,130,246,0.06); color: #2563eb; border-color: rgba(59,130,246,0.18); }

.zs-manage-link {
    font-size: 11px; font-weight: 700;
    color: #6366f1; text-decoration: none;
    letter-spacing: 0.04em;
    display: inline-flex; align-items: center; gap: 5px;
    transition: color 0.2s, gap 0.2s;
}
.zs-manage-link:hover { color: #4f46e5; gap: 8px; }

/* ─── NOTIFICATIONS FEED ─── */
.zs-notifications-container {
    margin-bottom: 28px;
}
.zs-notif-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.zs-notif-card:hover {
    transform: translateX(4px);
    box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04) !important;
}
.fi-layout-dark .zs-notif-card:hover,
.dark .zs-notif-card:hover {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4) !important;
}
.fi-layout-dark .zs-notif-title,
.dark .zs-notif-title {
    color: #ffffff !important;
}
.fi-layout-dark .zs-notif-content,
.dark .zs-notif-content {
    color: #9ca3af !important;
}

.zs-spacer { height: 28px; }

/* ─── LIVE CLOCK WIDGET ─── */
.zs-clock-widget {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: rgba(8, 12, 28, 0.55);
    border: 1px solid rgba(255, 255, 255, 0.13);
    border-radius: 22px;
    padding: 22px 28px 18px;
    backdrop-filter: blur(24px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.1);
    min-width: 220px;
    flex-shrink: 0;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.zs-clock-widget::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 120px; height: 120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(52, 211, 153, 0.12) 0%, transparent 70%);
    pointer-events: none;
}
.zs-clock-widget:hover {
    border-color: rgba(52, 211, 153, 0.35);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), 0 0 30px rgba(52, 211, 153, 0.08);
}
.zs-clock-date-box {
    display: flex;
    flex-direction: column;
    align-items: center;
}
.zs-clock-vdivider {
    display: none;
}
.zs-clock-time-box {
    display: flex;
    flex-direction: column;
    align-items: center;
}
.zs-clock-day {
    font-size: 9.5px;
    font-weight: 900;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #34d399;
    margin-bottom: 3px;
}
.zs-clock-date-full {
    font-size: 13px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.75);
    letter-spacing: 0.02em;
    margin-bottom: 16px;
}
.zs-clock-digits {
    display: flex;
    align-items: flex-end;
    gap: 0;
}
.zs-clock-unit {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}
.zs-clock-num {
    font-size: 38px;
    font-weight: 900;
    color: #ffffff;
    letter-spacing: -2px;
    line-height: 1;
    font-variant-numeric: tabular-nums;
    font-family: 'Outfit', 'Inter', monospace;
    text-shadow: 0 0 20px rgba(52, 211, 153, 0.25);
}
.zs-sec-num {
    font-size: 38px;
    color: #34d399;
    text-shadow: 0 0 20px rgba(52, 211, 153, 0.5);
}
.zs-clock-unit-lbl {
    font-size: 8px;
    font-weight: 900;
    letter-spacing: 0.12em;
    color: rgba(255, 255, 255, 0.35);
    text-transform: uppercase;
}
.zs-clock-sep {
    font-size: 32px;
    font-weight: 900;
    color: rgba(255, 255, 255, 0.3);
    padding: 0 4px;
    padding-bottom: 14px;
    animation: sep-blink 1s step-end infinite;
}
@keyframes sep-blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.2; }
}
.zs-clock-footer {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 14px;
    padding-top: 10px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    width: 100%;
    justify-content: center;
    font-size: 10px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.45);
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.zs-clock-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #34d399;
    box-shadow: 0 0 8px #34d399;
    animation: pulse-glow 2s ease-in-out infinite;
}

/* ─── CLOCK MOBILE RESPONSIVE ─── */
@media (max-width: 640px) {
    .zs-clock-widget {
        width: 100%;
        min-width: unset;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-radius: 18px;
        margin-top: 14px;
        background: rgba(15, 23, 42, 0.75);
        border: 1px solid rgba(52, 211, 153, 0.3);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.4);
        gap: 0;
    }
    .zs-clock-widget::before { display: none; }
    
    .zs-clock-date-box {
        align-items: flex-start;
        text-align: left;
    }
    .zs-clock-vdivider {
        display: block;
        width: 1px;
        height: 36px;
        background: linear-gradient(180deg, transparent, rgba(52, 211, 153, 0.4), transparent);
        margin: 0 12px;
        flex-shrink: 0;
    }
    .zs-clock-time-box {
        align-items: flex-end;
    }
    .zs-clock-day {
        font-size: 8.5px;
        margin-bottom: 2px;
        letter-spacing: 0.12em;
    }
    .zs-clock-date-full {
        font-size: 13px;
        margin-bottom: 0;
        color: #ffffff;
        font-weight: 800;
        white-space: nowrap;
    }
    .zs-clock-digits {
        align-items: center;
        gap: 0;
    }
    .zs-clock-num {
        font-size: 22px;
        text-shadow: none;
        letter-spacing: -1px;
    }
    .zs-sec-num {
        font-size: 22px;
        text-shadow: none;
    }
    .zs-clock-sep {
        font-size: 18px;
        padding: 0 1px;
        padding-bottom: 0;
    }
    .zs-clock-unit-lbl {
        display: none;
    }
    .zs-clock-footer {
        margin-top: 2px;
        padding-top: 0;
        border-top: none;
        width: auto;
        justify-content: flex-end;
        font-size: 9px;
        letter-spacing: 0.05em;
    }
    .zs-clock-live-text {
        display: none;
    }
}
</style>

<div class="zs-dashboard">

    {{-- ══════════════════════════════════════════════
         HERO SECTION
    ══════════════════════════════════════════════ --}}
    <div class="zs-hero">
        <div class="zs-hero-top-line"></div>
        <div class="zs-hero-inner">
            <div class="zs-hero-left">
                <div class="zs-hero-header">
                    <div class="zs-hero-heading-box">
                        <h1 class="zs-hero-title">
                            Welcome back, <span class="zs-name-gradient">{{ ucwords(Auth::user()->merchant?->owner_name ?? Auth::user()->name) }}</span>! 👋
                        </h1>
                    </div>
                </div>

                <div class="zs-status-row">
                    <span class="zs-badge zs-badge-green">
                        <span class="zs-pulse"></span>
                        Shop Live
                    </span>
                    @if($districtName = (Auth::user()->merchant?->district?->name ?? Auth::user()->district?->name))
                        <span class="zs-badge zs-badge-sky">
                            <i class="fas fa-location-dot" style="font-size:10px"></i>
                            {{ ucwords($districtName) }}
                        </span>
                    @endif
                    <span class="zs-badge zs-badge-amber">
                        <i class="fas fa-award" style="font-size:10px"></i>
                        Verified Seller
                    </span>
                </div>

                <p class="zs-hero-subtitle">
                    Merchant Control Panel for <strong style="color: #34d399; font-weight: 800;">{{ ucwords($stats['shop_name']) }}</strong>. Manage product listings, track payouts, process customer orders, and view your store earnings statement.
                </p>
            </div>

            {{-- Live Clock Widget --}}
            <div class="zs-clock-widget" id="zsClockWidget">
                <div class="zs-clock-date-box">
                    <div class="zs-clock-day" id="zsClockDay">SATURDAY</div>
                    <div class="zs-clock-date-full" id="zsClockDateFull">26 July 2026</div>
                </div>

                <div class="zs-clock-vdivider"></div>

                <div class="zs-clock-time-box">
                    <div class="zs-clock-digits">
                        <div class="zs-clock-unit">
                            <div class="zs-clock-num" id="zsHour">00</div>
                            <div class="zs-clock-unit-lbl">HRS</div>
                        </div>
                        <div class="zs-clock-sep">:</div>
                        <div class="zs-clock-unit">
                            <div class="zs-clock-num" id="zsMin">00</div>
                            <div class="zs-clock-unit-lbl">MIN</div>
                        </div>
                        <div class="zs-clock-sep zs-sec-sep">:</div>
                        <div class="zs-clock-unit">
                            <div class="zs-clock-num zs-sec-num" id="zsSec">00</div>
                            <div class="zs-clock-unit-lbl">SEC</div>
                        </div>
                    </div>
                    <div class="zs-clock-footer">
                        <span class="zs-clock-dot"></span>
                        <span id="zsAmPm">AM</span>
                        <span class="zs-clock-live-text">· Live</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
    (function() {
        const days = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        function pad(n) { return n < 10 ? '0' + n : '' + n; }
        function tick() {
            const now = new Date();
            let h = now.getHours(), m = now.getMinutes(), s = now.getSeconds();
            const ampm = h >= 12 ? 'PM' : 'AM';
            document.getElementById('zsClockDay').textContent = days[now.getDay()];
            document.getElementById('zsClockDateFull').textContent = now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
            document.getElementById('zsHour').textContent = pad(h);
            document.getElementById('zsMin').textContent = pad(m);
            document.getElementById('zsSec').textContent = pad(s);
            document.getElementById('zsAmPm').textContent = ampm;
        }
        tick();
        setInterval(tick, 1000);
    })();
    </script>

    <div class="zs-content">

        {{-- ══════════════════════════════════════════════
             NOTIFICATIONS & ANNOUNCEMENTS
        ══════════════════════════════════════════════ --}}
        @if(!empty($notifications))
        <div style="margin-bottom: 24px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 20px 24px; box-shadow: 0 4px 20px -5px rgba(0,0,0,0.03);">
            <!-- Section Header -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 14px; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap; gap: 10px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 42px; height: 42px; border-radius: 14px; background: rgba(99, 102, 241, 0.1); color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.3;">গুরুত্বপূর্ণ ঘোষণা ও নোটিশ</h3>
                        <p style="font-size: 11px; color: #94a3b8; font-weight: 700; margin: 2px 0 0; letter-spacing: 0.03em;">Announcements & Official Notices</p>
                    </div>
                </div>
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 100px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.25); color: #059669; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">
                    <span style="width: 7px; height: 7px; border-radius: 50%; background: #10b981; display: inline-block;"></span> Active Notices
                </span>
            </div>

            <!-- Notifications Stack -->
            <div style="display: flex; flex-direction: column; gap: 14px;">
                @foreach($notifications as $notif)
                    @php
                        $typeConfig = [
                            'info'    => ['border' => '#3b82f6', 'bg' => '#f0f9ff', 'iconBg' => '#3b82f6', 'icon' => 'fa-circle-info'],
                            'success' => ['border' => '#10b981', 'bg' => '#ecfdf5', 'iconBg' => '#10b981', 'icon' => 'fa-circle-check'],
                            'warning' => ['border' => '#f59e0b', 'bg' => '#fffbeb', 'iconBg' => '#f59e0b', 'icon' => 'fa-circle-exclamation'],
                            'danger'  => ['border' => '#ef4444', 'bg' => '#fef2f2', 'iconBg' => '#ef4444', 'icon' => 'fa-triangle-exclamation'],
                        ];
                        $cfg = $typeConfig[$notif['type']] ?? $typeConfig['info'];
                    @endphp
                    <div style="padding: 16px 20px; border-radius: 16px; border-left: 5px solid {{ $cfg['border'] }}; background: {{ $cfg['bg'] }}; border-top: 1px solid rgba(0,0,0,0.03); border-right: 1px solid rgba(0,0,0,0.03); border-bottom: 1px solid rgba(0,0,0,0.03); display: flex; align-items: flex-start; gap: 14px;">
                        <div style="width: 38px; height: 38px; border-radius: 12px; background: {{ $cfg['iconBg'] }}; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                            <i class="fa-solid {{ $cfg['icon'] }}"></i>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                                <h4 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.4;">{{ $notif['title'] }}</h4>
                                <span style="padding: 3px 10px; border-radius: 8px; background: #ffffff; color: #64748b; font-size: 11px; font-weight: 700; border: 1px solid #e2e8f0; text-transform: uppercase; letter-spacing: 0.03em;">
                                    <i class="fa-regular fa-clock" style="margin-right: 4px; font-size: 10px;"></i>{{ $notif['created_at'] }}
                                </span>
                            </div>
                            <div style="font-size: 13px; font-weight: 500; color: #334155; margin-top: 8px; line-height: 1.6;">
                                {!! nl2br(e($notif['content'])) !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ══════════════════════════════════════════════
             KPI CARDS
        ══════════════════════════════════════════════ --}}
        <div class="zs-kpi-grid">

            {{-- Available Balance (Available for Payout) --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: linear-gradient(90deg, #10b981, #059669);"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(16,185,129,0.08); color: #10b981;">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <a href="/merchant/withdraw-requests" class="zs-status-pill zs-pill-approved" style="text-decoration:none;">
                        Withdraw
                    </a>
                </div>
                <p class="zs-kpi-label">Available Balance</p>
                <p class="zs-kpi-value" style="color:#059669;">৳{{ number_format($stats['active_escrow'], 2) }}</p>
                <p class="zs-kpi-sub">Cleared earnings ready for payout</p>
            </div>

            {{-- Lifetime Earnings --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: linear-gradient(90deg, #6366f1, #4f46e5);"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(99,102,241,0.08); color: #6366f1;">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                    <span class="zs-kpi-change zs-change-up">Accumulated</span>
                </div>
                <p class="zs-kpi-label">Lifetime Revenue</p>
                <p class="zs-kpi-value" style="color:#4f46e5;">৳{{ number_format($stats['total_sales'], 2) }}</p>
                <p class="zs-kpi-sub">Total revenue from Zila Hat sales</p>
            </div>

            {{-- Pending Withdrawals --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(245,158,11,0.08); color: #f59e0b;">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    @if($stats['payouts_pending'] > 0)
                        <span class="zs-status-pill zs-pill-pending">Processing</span>
                    @else
                        <span class="zs-kpi-change zs-change-up">Empty</span>
                    @endif
                </div>
                <p class="zs-kpi-label">Pending Payouts</p>
                <p class="zs-kpi-value" style="color:#d97706;">৳{{ number_format($stats['payouts_pending'], 2) }}</p>
                <p class="zs-kpi-sub">Withdrawals awaiting admin payment</p>
            </div>

            {{-- Total Products / Orders --}}
            <div class="zs-kpi-card">
                <div class="zs-kpi-accent" style="background: linear-gradient(90deg, #0ea5e9, #0284c7);"></div>
                <div class="zs-kpi-top">
                    <div class="zs-kpi-icon" style="background: rgba(14,165,233,0.08); color: #0ea5e9;">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <span class="zs-kpi-change zs-change-up">Storefront</span>
                </div>
                <p class="zs-kpi-label">Total Store Listings</p>
                <p class="zs-kpi-value" style="color:#0284c7;">{{ $stats['total_products'] }} Products</p>
                <p class="zs-kpi-sub">Active in marketplace directory</p>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════
             RECENT ACTIVITY TABLES (SIDE BY SIDE GRID)
        ══════════════════════════════════════════════ --}}
        <div class="zs-section-title">Shop Transaction Activity</div>

        <div class="zs-two-col">
            {{-- Recent Orders --}}
            <div class="zs-card">
                <div class="zs-card-header">
                    <div>
                        <p class="zs-card-title">
                            <i class="fa-solid fa-shopping-cart text-slate-500 mr-1.5" style="font-size:14px"></i>
                            Recent Shop Orders
                        </p>
                        <p class="zs-card-subtitle">Latest sales transactions for your products</p>
                    </div>
                    <a href="/merchant/orders" class="zs-manage-link">
                        View Orders <i class="fas fa-arrow-right" style="font-size:10px"></i>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="zs-table-wrap">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Store Revenue</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(empty($recentOrders))
                            <tr>
                                <td colspan="4" style="text-align:center; padding:24px; color:#94a3b8; font-size:12px;">No sales orders yet.</td>
                            </tr>
                            @else
                                @foreach($recentOrders as $order)
                                <tr>
                                    <td>
                                        <span class="zs-table-name" style="color:#6366f1;">
                                            #ORD-{{ str_pad($order['id'], 5, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td style="color:#64748b; font-size:12px;">{{ $order['customer_name'] }}</td>
                                    <td><span class="zs-table-amount">৳{{ number_format($order['amount'], 2) }}</span></td>
                                    <td>
                                        <span class="zs-status-pill zs-pill-{{ strtolower($order['status']) }}">{{ $order['status'] }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Withdrawals --}}
            <div class="zs-card">
                <div class="zs-card-header">
                    <div>
                        <p class="zs-card-title">
                            <i class="fa-solid fa-wallet text-slate-500 mr-1.5" style="font-size:14px"></i>
                            Recent Payout Requests
                        </p>
                        <p class="zs-card-subtitle">Your latest withdrawals and bank transfers</p>
                    </div>
                    <a href="/merchant/withdraw-requests" class="zs-manage-link">
                        View Payouts <i class="fas fa-arrow-right" style="font-size:10px"></i>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="zs-table-wrap">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(empty($recentWithdrawals))
                            <tr>
                                <td colspan="4" style="text-align:center; padding:24px; color:#94a3b8; font-size:12px;">No withdrawal requests yet.</td>
                            </tr>
                            @else
                                @foreach($recentWithdrawals as $req)
                                <tr>
                                    <td>
                                        <span class="zs-table-name" style="color:#0ea5e9;">
                                            #PAY-{{ str_pad($req['id'], 4, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td><span class="zs-table-amount">৳{{ number_format($req['amount'], 2) }}</span></td>
                                    <td style="color:#64748b; font-size:12px;" class="uppercase font-mono">{{ $req['payment_method'] }}</td>
                                    <td>
                                        <span class="zs-status-pill zs-pill-{{ strtolower($req['status']) }}">{{ $req['status'] }}</span>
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
</div>
</x-filament-panels::page>
