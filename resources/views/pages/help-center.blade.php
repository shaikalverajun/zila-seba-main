@extends('layouts.app')

@section('title', 'Help Center — ' . $siteName)
@section('meta_description', 'Find answers, browse FAQs, or chat live with our AI-powered support assistant.')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">
<style>
/* ═══════════════════════════════════════════════════
   BASE & ANIMATIONS
═══════════════════════════════════════════════════ */
#hc { font-family:'Inter',sans-serif; background:#f7f8fc; min-height:100vh; padding-bottom: 20px; }

@keyframes fadeUp   { from{opacity:0;transform:translateY(28px)} to{opacity:1;transform:translateY(0)} }
@keyframes fadeIn   { from{opacity:0} to{opacity:1} }
@keyframes blink    { 0%,100%{opacity:1} 50%{opacity:.25} }
@keyframes glow     { 0%,100%{box-shadow:0 0 20px rgba(16,185,129,.35)} 50%{box-shadow:0 0 44px rgba(16,185,129,.65)} }
@keyframes slideUp  { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }
@keyframes msgIn    { from{opacity:0;transform:scale(.94) translateY(8px)} to{opacity:1;transform:scale(1) translateY(0)} }
@keyframes typeDot  { 0%,60%,100%{transform:translateY(0)} 30%{transform:translateY(-5px)} }
@keyframes popIn    { 0%{opacity:0;transform:scale(.85)} 80%{transform:scale(1.04)} 100%{opacity:1;transform:scale(1)} }

.anim-fade-up  { animation:fadeUp .65s cubic-bezier(.16,1,.3,1) both; }
.anim-d1 { animation-delay:.07s; }
.anim-d2 { animation-delay:.14s; }
.anim-d3 { animation-delay:.21s; }

/* ═══════════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════════ */
.hero-bg {
    background:
        radial-gradient(ellipse 90% 90% at 50% -10%, rgba(16,185,129,.22) 0%, transparent 68%),
        linear-gradient(160deg,#030d1a 0%,#041a14 55%,#030d1a 100%);
    position:relative; overflow:hidden;
}
.hero-grid {
    position:absolute; inset:0; pointer-events:none;
    background-image:
        linear-gradient(rgba(16,185,129,.055) 1px, transparent 1px),
        linear-gradient(90deg, rgba(16,185,129,.055) 1px, transparent 1px);
    background-size:48px 48px;
}
.hero-orb {
    position:absolute; border-radius:50%; pointer-events:none;
    filter:blur(80px);
}

/* ═══════════════════════════════════════════════════
   CONTACT CARDS
═══════════════════════════════════════════════════ */
.cta-card {
    background:#fff; border-radius:22px;
    border:1.5px solid #f1f5f9;
    padding:28px 20px; text-align:center;
    display:flex; flex-direction:column; align-items:center; gap:14px;
    text-decoration:none;
    transition:all .32s cubic-bezier(.16,1,.3,1);
    box-shadow:0 2px 12px rgba(0,0,0,.03);
}
.cta-card:hover { transform:translateY(-5px); }
.cta-icon {
    width:58px; height:58px; border-radius:18px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.4rem;
    transition:transform .3s cubic-bezier(.16,1,.3,1);
}
.cta-card:hover .cta-icon { transform:scale(1.1) rotate(-4deg); }
.cta-wa       { border-color:#d1fae5; } .cta-wa:hover       { border-color:#6ee7b7; box-shadow:0 20px 48px rgba(16,185,129,.12); }
.cta-tel      { border-color:#fef3c7; } .cta-tel:hover      { border-color:#fcd34d; box-shadow:0 20px 48px rgba(245,158,11,.12); }
.cta-mail     { border-color:#e0e7ff; } .cta-mail:hover     { border-color:#a5b4fc; box-shadow:0 20px 48px rgba(99,102,241,.12); }
.cta-tg       { border-color:#e0f2fe; } .cta-tg:hover       { border-color:#38bdf8; box-shadow:0 20px 48px rgba(14,165,233,.12); }
.cta-livechat { border-color:#f3e8ff; } .cta-livechat:hover { border-color:#d8b4fe; box-shadow:0 20px 48px rgba(168,85,247,.12); }

/* ═══════════════════════════════════════════════════
   LIVE CHAT FAB + WINDOW
═══════════════════════════════════════════════════ */
#chat-fab-wrap { position:fixed; bottom:26px; right:26px; z-index:9999; }

.chat-fab {
    width:62px; height:62px; border-radius:50%;
    background:linear-gradient(135deg,#10b981,#059669);
    border:none; cursor:pointer; color:#fff;
    display:flex; align-items:center; justify-content:center; font-size:1.5rem;
    box-shadow:0 8px 28px rgba(16,185,129,.45);
    animation:glow 3s ease-in-out infinite;
    transition:transform .25s;
    position:relative;
}
.chat-fab:hover { transform:scale(1.1); }
.chat-fab-notif {
    position:absolute; top:-2px; right:-2px;
    width:18px; height:18px; border-radius:50%;
    background:#f43f5e; border:2px solid #fff;
    font-size:9px; font-weight:900; color:#fff;
    display:flex; align-items:center; justify-content:center;
    animation:popIn .4s both;
}

.chat-window {
    position:absolute; bottom:calc(100% + 14px); right:0;
    width:375px; height:580px; border-radius:24px;
    background:#fff; overflow:hidden;
    box-shadow:0 32px 80px rgba(0,0,0,.18), 0 4px 16px rgba(0,0,0,.07);
    display:none; flex-direction:column;
}
.chat-window.open { display:flex; animation:slideUp .3s cubic-bezier(.16,1,.3,1) both; }
@media(max-width:480px){
    .chat-window { width:calc(100vw - 32px); right:-4px; }
}

.chat-header {
    background:linear-gradient(135deg,#064e3b,#0d9488);
    padding:16px 18px; display:flex; align-items:center; gap:11px; flex-shrink:0;
}
.chat-header-avatar {
    width:42px; height:42px; border-radius:50%;
    background:rgba(255,255,255,.15); border:2px solid rgba(255,255,255,.25);
    display:flex; align-items:center; justify-content:center;
    font-size:1.1rem; color:#fff; position:relative;
}
.chat-header-status {
    position:absolute; bottom:0; right:0;
    width:11px; height:11px; border-radius:50%; background:#34d399;
    border:2px solid #064e3b;
    animation:blink 2s ease-in-out infinite;
}
.chat-close-btn {
    margin-left:auto; background:rgba(255,255,255,.15); border:none;
    width:32px; height:32px; border-radius:50%; cursor:pointer;
    color:#fff; display:flex; align-items:center; justify-content:center;
    font-size:.9rem; transition:background .2s;
}
.chat-close-btn:hover { background:rgba(255,255,255,.28); }

.chat-ai-badge {
    display:inline-flex; align-items:center; gap:4px;
    background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2);
    color:rgba(255,255,255,.85); font-size:.62rem; font-weight:800;
    padding:3px 9px; border-radius:999px; letter-spacing:.06em; text-transform:uppercase;
}

.chat-msgs {
    flex:1; overflow-y:auto; padding:14px;
    display:flex; flex-direction:column; gap:10px;
    background:linear-gradient(180deg,#f0fdf4 0%,#f8fafc 100%);
    scrollbar-width:thin; scrollbar-color:#e2e8f0 transparent;
}
.chat-msgs::-webkit-scrollbar { width:3px; }
.chat-msgs::-webkit-scrollbar-thumb { background:#ddd; border-radius:2px; }

.msg-row { display:flex; gap:8px; animation:msgIn .22s both; }
.msg-row.user { flex-direction:row-reverse; }
.msg-av {
    width:30px; height:30px; border-radius:50%; flex-shrink:0;
    background:linear-gradient(135deg,#10b981,#059669);
    display:flex; align-items:center; justify-content:center;
    font-size:.7rem; color:#fff; font-weight:800;
    overflow:hidden;
}
.msg-row.user .msg-av { background:linear-gradient(135deg,#6366f1,#8b5cf6); }
.msg-bubble {
    max-width:82%; padding:10px 14px;
    border-radius:18px 18px 18px 4px;
    background:#fff; border:1px solid #e8f4ed;
    font-size:.8rem; line-height:1.6; color:#1e293b; font-weight:500;
    box-shadow:0 1px 4px rgba(0,0,0,.05);
    word-break:break-word;
}
.msg-bubble.user-bubble {
    background:linear-gradient(135deg,#10b981,#059669);
    color:#fff; border:none;
    border-radius:18px 18px 4px 18px;
    box-shadow:0 3px 12px rgba(16,185,129,.3);
}
.msg-bubble a { color:#047857; font-weight:700; }
.msg-bubble.user-bubble a { color:#bbf7d0; }
.msg-bubble strong { font-weight:800; }

.typing-row { display:flex; gap:8px; }
.typing-bubble {
    background:#fff; border:1px solid #e8f4ed;
    border-radius:18px 18px 18px 4px;
    padding:12px 16px; display:flex; gap:4px; align-items:center;
    box-shadow:0 1px 4px rgba(0,0,0,.05);
}
.typing-dot {
    width:6px; height:6px; border-radius:50%; background:#94a3b8;
    animation:typeDot 1.2s ease-in-out infinite;
}
.typing-dot:nth-child(2) { animation-delay:.15s; }
.typing-dot:nth-child(3) { animation-delay:.30s; }

.chat-quick { padding:10px 14px 8px; background:#fff; border-top:1px solid #f1f5f9; }
.chat-quick-title { font-size:.62rem; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:.1em; margin-bottom:6px; }
.qr-wrap { display:flex; flex-wrap:wrap; gap:5px; }
.qr-btn {
    background:#f0fdf4; border:1px solid #bbf7d0; color:#047857;
    font-size:.68rem; font-weight:700; padding:5px 10px;
    border-radius:999px; cursor:pointer; transition:all .18s;
    white-space:nowrap;
}
.qr-btn:hover { background:#dcfce7; border-color:#34d399; transform:scale(1.03); }

.chat-input-row {
    display:flex; gap:8px; padding:10px 12px 12px;
    background:#fff; border-top:1px solid #f1f5f9; flex-shrink:0;
}
.chat-input {
    flex:1; border:1.5px solid #e8f4ed; border-radius:12px;
    padding:9px 13px; font-size:.8rem; font-weight:500;
    outline:none; color:#1e293b; font-family:'Inter',sans-serif;
    transition:border-color .2s, box-shadow .2s;
    background:#fafff9;
}
.chat-input:focus { border-color:#10b981; box-shadow:0 0 0 3px rgba(16,185,129,.1); }
.chat-send {
    width:40px; height:40px; border-radius:12px; flex-shrink:0;
    background:linear-gradient(135deg,#10b981,#059669);
    color:#fff; border:none; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    font-size:.9rem;
    box-shadow:0 2px 8px rgba(16,185,129,.35);
    transition:all .2s;
}
.chat-send:hover { transform:scale(1.08); box-shadow:0 4px 16px rgba(16,185,129,.45); }

.chat-powered {
    text-align:center; padding:4px 0 6px;
    font-size:.6rem; color:#cbd5e1; font-weight:600; letter-spacing:.05em;
}
.chat-powered span { color:#10b981; font-weight:800; }
</style>
@endsection

@section('content')
@php
$siteLogo = \App\Models\Setting::get('site_logo');
/* ─── Build FAQ data ─────────────────────────────── */
$sections = [
    'getting-started' => [
        'label'  => 'Getting Started',
        'icon'   => 'fa-solid fa-rocket',
        'color'  => '#059669', 'bg'=>'#ecfdf5', 'border'=>'#a7f3d0',
        'items'  => [
            ['q'=>'What is '.$siteName.'?',
             'a'=>$siteName.' is a district-level digital community platform connecting local buyers and sellers, job seekers, blood donors, expert service providers, and official notices — all tailored for your Zila (district). <a href="/">Explore the home page →</a>'],
            ['q'=>'How do I create an account?',
             'a'=>'Click <a href="/register">Register</a> in the top navigation. Fill in your name, phone number, email and password. You\'ll be logged in immediately after registration.'],
            ['q'=>'Is '.$siteName.' free to use?',
             'a'=>'Yes! Browsing, buying, blood requests, job listings and most features are completely free for users. Merchants pay a small commission on completed sales only.'],
        ],
    ],
    'orders' => [
        'label'  => 'Orders & Delivery',
        'icon'   => 'fa-solid fa-bag-shopping',
        'color'  => '#2563eb', 'bg'=>'#eff6ff', 'border'=>'#93c5fd',
        'items'  => [
            ['q'=>'How do I track my order?',
             'a'=>'Go to <a href="/orders">Dashboard → My Orders</a>. Each order shows real-time status: Pending, Processing, Shipped, Delivered, or Cancelled.'],
            ['q'=>'What if my order is delayed?',
             'a'=>'Contact us via WhatsApp or call our hotline. We will escalate the delay directly to the merchant and get back to you within 30 minutes.'],
            ['q'=>'Can I cancel an order after placing it?',
             'a'=>'Orders can only be cancelled before the merchant marks them as "Processing." Once processing has started, please <a href="/help-center#getting-started">contact our support team</a>.'],
            ['q'=>'What are the delivery areas?',
             'a'=>'We currently serve all 64 districts of Bangladesh through our merchant network. Typical delivery time is 1–3 business days within the same district.'],
        ],
    ],
    'payments' => [
        'label'  => 'Payments & Payouts',
        'icon'   => 'fa-solid fa-wallet',
        'color'  => '#d97706', 'bg'=>'#fffbeb', 'border'=>'#fcd34d',
        'items'  => [
            ['q'=>'What payment methods are accepted?',
             'a'=>'We accept <strong>bKash, Nagad, Rocket, Visa, Mastercard</strong> and more via our secure EPS gateway. All transactions are encrypted with SSL.'],
            ['q'=>'When do merchants receive payouts?',
             'a'=>'Payouts are processed every <strong>Sunday and Wednesday</strong>. The minimum withdrawal amount is <strong>৳500 BDT</strong>. Funds are sent to your registered mobile banking account. <a href="/merchant/finance">View Finance Dashboard →</a>'],
            ['q'=>'How do I request a refund?',
             'a'=>'Contact support within <strong>48 hours of delivery</strong> with your order ID and a description of the issue. Refunds are processed within 3–5 business days after verification.'],
            ['q'=>'Is my payment information secure?',
             'a'=>'Yes. We use industry-standard SSL encryption. We never store card details. Payments are processed through certified gateways compliant with Bangladesh Bank guidelines.'],
        ],
    ],
    'merchant' => [
        'label'  => 'Merchant Account',
        'icon'   => 'fa-solid fa-store',
        'color'  => '#4f46e5', 'bg'=>'#eef2ff', 'border'=>'#a5b4fc',
        'items'  => [
            ['q'=>'How do I become a merchant?',
             'a'=>'Log in, then go to <a href="/merchant/guidelines">Dashboard → Become a Merchant</a>. Read and accept the Merchant Guidelines, fill in your shop details and NID. Applications are reviewed within 24–48 hours.'],
            ['q'=>'What documents are required?',
             'a'=>'You need a valid <strong>National ID (NID)</strong>, your shop name and address, an active mobile banking account for payouts, and optionally a trade license for registered businesses.'],
            ['q'=>'How many products can I list?',
             'a'=>'There is no hard limit. All listings must comply with our product listing standards and community guidelines. <a href="/merchant/guidelines">Read the guidelines →</a>'],
            ['q'=>'What is the commission structure?',
             'a'=>'Commission rates vary by product category. View the current schedule in your <a href="/merchant/finance">Merchant Finance Dashboard</a> under Commission Rates.'],
        ],
    ],
    'safety' => [
        'label'  => 'Safety & Trust',
        'icon'   => 'fa-solid fa-shield-halved',
        'color'  => '#e11d48', 'bg'=>'#fff1f2', 'border'=>'#fda4af',
        'items'  => [
            ['q'=>'How are merchants verified?',
             'a'=>'Every merchant application is <strong>manually reviewed</strong> by our team. We verify National ID, contact details, and shop information before granting merchant status.'],
            ['q'=>'What if I receive a fake product?',
             'a'=>'Contact support <strong>immediately</strong> with photo evidence and your order ID. Merchants selling counterfeits face immediate suspension pending investigation. We take authenticity very seriously.'],
            ['q'=>'How do I report a suspicious listing or user?',
             'a'=>'Use the <strong>"Report"</strong> button on any listing or profile page. Our moderation team reviews all reports within 24 hours and takes appropriate action.'],
        ],
    ],
    'account' => [
        'label'  => 'Account Settings',
        'icon'   => 'fa-solid fa-gear',
        'color'  => '#7c3aed', 'bg'=>'#f5f3ff', 'border'=>'#c4b5fd',
        'items'  => [
            ['q'=>'How do I change my password?',
             'a'=>'Go to <a href="/profile/edit">Dashboard → Profile → Edit Profile</a>. Update your password from the Security section using your current password to confirm.'],
            ['q'=>'Can I change my registered phone number?',
             'a'=>'Phone number changes require identity verification. Please contact our support team with your NID and a selfie to initiate the number change request.'],
            ['q'=>'How do I delete my account?',
             'a'=>'To delete your account, please contact our support team directly. Account deletion is irreversible — all data, orders, and merchant records will be permanently removed.'],
        ],
    ],
];

// Merge DB FAQs into sections — full enum coverage
$dbMap = [
    'general'     => 'getting-started',
    'marketplace' => 'orders',
    'merchant'    => 'merchant',
    'blood'       => 'safety',
    'payments'    => 'payments',
    'account'     => 'account',
];
foreach($groupedFaqs as $cat => $items) {
    $target = $dbMap[$cat] ?? null;
    if($target && isset($sections[$target])) {
        // Merge into existing section
        foreach($items as $f) {
            $sections[$target]['items'][] = [
                'q' => $f->question,
                'a' => nl2br(e($f->answer)),
                'from_db' => true,
            ];
        }
    } elseif($items->count() > 0) {
        // Unmapped category — create a new section dynamically
        if(!isset($sections[$cat])) {
            $sections[$cat] = [
                'label'  => ucfirst($cat) . ' Help',
                'icon'   => 'fa-solid fa-circle-question',
                'color'  => '#64748b', 'bg' => '#f8fafc', 'border' => '#e2e8f0',
                'items'  => [],
            ];
        }
        foreach($items as $f) {
            $sections[$cat]['items'][] = [
                'q' => $f->question,
                'a' => nl2br(e($f->answer)),
                'from_db' => true,
            ];
        }
    }
}

// Count all items after merge (includes DB FAQs)
$totalCount = collect($sections)->sum(fn($s) => count($s['items']));
$dbFaqCount = $groupedFaqs->flatten(1)->count();

@endphp

<div id="hc">

{{-- ══════════════════════════════════════════════
     HERO
══════════════════════════════════════════════ --}}
<div class="hero-bg pt-8 pb-8">
    <div class="hero-grid"></div>
    <div class="hero-orb" style="width:500px;height:500px;top:-150px;left:-150px;background:radial-gradient(circle,rgba(16,185,129,.18) 0%,transparent 70%)"></div>
    <div class="hero-orb" style="width:380px;height:380px;bottom:-100px;right:-100px;background:radial-gradient(circle,rgba(20,184,166,.13) 0%,transparent 70%)"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl text-center relative z-10">

        {{-- Status badge --}}
        <div class="anim-fade-up inline-flex items-center gap-2 mb-6
             bg-emerald-500/10 border border-emerald-500/20 text-emerald-400
             text-xs font-black uppercase tracking-[.2em] px-4 py-2 rounded-full">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inset-0 rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            {{ $support['status'] === 'online' ? 'Support Online' : 'Help Center' }}
        </div>

        <h1 class="anim-fade-up anim-d1 text-4xl sm:text-5xl md:text-[3.4rem] font-black text-white tracking-tight leading-[1.1]">
            How can we<br>
            <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">help you today?</span>
        </h1>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     STATS & CONTACT CONTENT
══════════════════════════════════════════════ --}}
<div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl relative z-20 pb-6">
    {{-- Contact Cards Section --}}
    <div class="pt-6">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Still need help?</h2>
            <p class="text-slate-400 text-sm mt-2 font-medium">Reach out to our friendly support team. We're here to help!</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Card 1: WhatsApp --}}
            @if($support['whatsapp'])
            @php
                $cleanSupportWa = preg_replace('/[^0-9]/', '', $support['whatsapp']);
                if (strpos($cleanSupportWa, '01') === 0 && strlen($cleanSupportWa) === 11) {
                    $whatsappSupportNum = '88' . $cleanSupportWa;
                } else {
                    $whatsappSupportNum = $cleanSupportWa;
                }
            @endphp
            <a href="https://wa.me/{{ $whatsappSupportNum }}" target="_blank" class="cta-card cta-wa">
                <div class="cta-icon bg-emerald-50 border border-emerald-100 text-emerald-600">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-800 text-base">WhatsApp Chat</h3>
                    <p class="text-slate-400 text-xs mt-1.5 font-medium leading-relaxed">Get instant help on WhatsApp</p>
                </div>
                <span class="text-xs font-extrabold text-emerald-600 uppercase tracking-wider flex items-center gap-1.5 mt-auto">Chat Now <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
            </a>
            @endif

            {{-- Card 2: Call Hotline --}}
            @if($support['phone'])
            <a href="tel:{{ preg_replace('/[^0-9+]/','',$support['phone']) }}" class="cta-card cta-tel">
                <div class="cta-icon bg-amber-50 border border-amber-100 text-amber-600">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-800 text-base">Call Us</h3>
                    <p class="text-slate-400 text-xs mt-1.5 font-medium leading-relaxed">Speak with our support team</p>
                </div>
                <span class="text-xs font-extrabold text-amber-600 uppercase tracking-wider flex items-center gap-1.5 mt-auto">{{ $support['phone'] }} <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
            </a>
            @endif

            {{-- Card 3: Email Support --}}
            @if($support['email'])
            <a href="mailto:{{ $support['email'] }}" class="cta-card cta-mail">
                <div class="cta-icon bg-indigo-50 border border-indigo-100 text-indigo-600">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-800 text-base">Email Support</h3>
                    <p class="text-slate-400 text-xs mt-1.5 font-medium leading-relaxed">Send us an email anytime</p>
                </div>
                <span class="text-xs font-extrabold text-indigo-600 uppercase tracking-wider flex items-center gap-1.5 mt-auto truncate max-w-full">{{ $support['email'] }} <i class="fa-solid fa-arrow-right text-[10px] flex-shrink-0"></i></span>
            </a>
            @endif

            {{-- Card 4: Telegram Support --}}
            @if(!empty($support['telegram']))
            <a href="{{ $support['telegram'] }}" target="_blank" class="cta-card cta-tg">
                <div class="cta-icon bg-sky-50 border border-sky-100 text-sky-500">
                    <i class="fa-brands fa-telegram"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-800 text-base">Telegram Support</h3>
                    <p class="text-slate-400 text-xs mt-1.5 font-medium leading-relaxed">Join our Telegram channel/chat</p>
                </div>
                <span class="text-xs font-extrabold text-sky-500 uppercase tracking-wider flex items-center gap-1.5 mt-auto">Connect Telegram <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
            </a>
            @endif
        </div>

        {{-- আপনার মতামত জানান Feedback Form Section --}}
        <div class="mt-6 bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-lg relative overflow-hidden">
            {{-- Header --}}
            <div class="flex items-center gap-4 mb-5">
                <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center border border-emerald-100 flex-shrink-0">
                    <i class="fa-solid fa-pen-to-square text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">আপনার মতামত জানান</h3>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1 font-medium">আপনার মতামত আমাদের সেবাকে আরও উন্নত করতে সাহায্য করবে।</p>
                </div>
            </div>

            <form action="{{ route('help-center.feedback') }}" method="POST" class="space-y-4 text-left">
                @csrf

                {{-- Row 1: Name, Email, Phone --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Name --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">পূর্ণ নাম <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-user text-slate-400 text-sm"></i>
                            </div>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="আপনার পূর্ণ নাম লিখুন"
                                   class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800 placeholder-slate-400 transition-all">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">ইমেইল ঠিকানা <span class="text-xs font-normal text-slate-400">(Optional)</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-envelope text-slate-400 text-sm"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="example@gmail.com"
                                   class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800 placeholder-slate-400 transition-all">
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">মোবাইল নম্বর <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-phone text-slate-400 text-sm"></i>
                            </div>
                            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="01XXXXXXXXX"
                                   class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800 placeholder-slate-400 transition-all">
                        </div>
                    </div>
                </div>

                {{-- Row 2: Type, Division --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Feedback Type --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">মতামতের ধরন <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-file-lines text-slate-400 text-sm"></i>
                            </div>
                            <select name="feedback_type" required
                                    class="w-full pl-11 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800 transition-all">
                                <option value="" disabled selected>একটি অপশন নির্বাচন করুন</option>
                                <option value="অভিযোগ" {{ old('feedback_type') == 'অভিযোগ' ? 'selected' : '' }}>অভিযোগ</option>
                                <option value="পরামর্শ" {{ old('feedback_type') == 'পরামর্শ' ? 'selected' : '' }}>পরামর্শ</option>
                                <option value="জিজ্ঞাসা" {{ old('feedback_type') == 'জিজ্ঞাসা' ? 'selected' : '' }}>জিজ্ঞাসা</option>
                                <option value="অন্যান্য" {{ old('feedback_type') == 'অন্যান্য' ? 'selected' : '' }}>অন্যান্য</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Division --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">কোন বিভাগ সম্পর্কে মতামত? <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-layer-group text-slate-400 text-sm"></i>
                            </div>
                            <select name="division" required
                                    class="w-full pl-11 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800 transition-all">
                                <option value="" disabled selected>একটি বিভাগ নির্বাচন করুন</option>
                                @foreach(\App\Models\Division::all() as $div)
                                    <option value="{{ $div->bn_name }}" {{ old('division') == $div->bn_name ? 'selected' : '' }}>{{ $div->bn_name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Subject --}}
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">বিষয় <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-pen-nib text-slate-400 text-sm"></i>
                        </div>
                        <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="যেমন: লগইন সমস্যা, নতুন ফিচার, ডিজাইন উন্নয়ন"
                               class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800 placeholder-slate-400 transition-all">
                    </div>
                </div>

                {{-- Message --}}
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">বিস্তারিত মতামত <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute top-4 left-0 pl-4 pointer-events-none">
                            <i class="fa-solid fa-comment-dots text-slate-400 text-sm"></i>
                        </div>
                        <textarea name="message" required rows="5" placeholder="আপনার সমস্যা, পরামর্শ বা অভিজ্ঞতা বিস্তারিত লিখুন..."
                                  class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800 placeholder-slate-400 transition-all">{{ old('message') }}</textarea>
                    </div>
                </div>

                {{-- Terms Checkbox --}}
                <div class="flex items-start gap-3 mt-4">
                    <input type="checkbox" name="terms" id="feedback-terms" required
                           class="w-5 h-5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 focus:border-emerald-500 mt-0.5 cursor-pointer">
                    <label for="feedback-terms" class="text-slate-500 text-sm font-medium leading-relaxed select-none cursor-pointer">
                        আমি শর্তাবলি ও গোপনীয়তা নীতি মেনে নিচ্ছি এবং সাইটের নিয়মাবলির সাথে একমত পোষণ করছি। <span class="text-red-500">*</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <div class="pt-4 flex justify-end">
                    <button type="submit"
                            class="w-full sm:w-auto bg-gradient-to-r from-emerald-600 to-teal-500 hover:from-emerald-500 hover:to-teal-400 text-white font-extrabold text-base px-8 py-4 rounded-2xl shadow-md hover:shadow-lg transition-all active:scale-95">
                        মতামত সাবমিট করুন <i class="fa-solid fa-paper-plane ml-2 text-xs"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>{{-- #hc --}}

@endsection

@section('scripts')
<script>
/* ═══════════════════════════════════════════════════
   SITE DATA (passed from PHP)
═══════════════════════════════════════════════════ */
const SITE = {
    name:     @json($siteName),
    logo:     @json($siteLogo ? Storage::url($siteLogo) : ''),
    wa:       @json($support['whatsapp'] ?? ''),
    phone:    @json($support['phone'] ?? ''),
    email:    @json($support['email'] ?? ''),
    telegram: @json($support['telegram'] ?? ''),
    schedule: @json($support['schedule']),
    status:   @json($support['status']),
    isLoggedIn: {{ auth()->check() ? 'true' : 'false' }},
    userName:   @json(auth()->user()?->name ?? ''),
    isMerchant: {{ (auth()->check() && auth()->user()->merchant) ? 'true' : 'false' }},
};

const SITE_LINKS = {
    register:     '/register',
    login:        '/login',
    dashboard:    '/dashboard',
    orders:       '/orders',
    profile:      '/profile/edit',
    merchant:     '/merchant/dashboard',
    merchantApp:  '/merchant/apply',
    guidelines:   '/merchant/guidelines',
    finance:      '/merchant/finance',
    support:      '/merchant/support',
    zilaHat:      '/zila-hat',
    marketplace:  '/marketplace',
    blood:        '/blood',
    jobs:         '/jobs',
};

/* ═══════════════════════════════════════════════════
   AI CHAT BRAIN — COMPREHENSIVE KNOWLEDGE BASE
═══════════════════════════════════════════════════ */

// DB FAQs injected at runtime for AI search
const DB_FAQS = @json($groupedFaqs->flatten(1)->map(fn($f) => ['q' => strtolower($f->question ?? ''), 'a' => $f->answer ?? ''])->values());

// Format phone nicely for display
function fmtPhone(p) {
    if (!p) return '';
    // e.g. 8801700000000 → +880 170-000-0000
    const d = p.replace(/[^0-9]/g,'');
    if (d.startsWith('880') && d.length >= 13) {
        return '+880 ' + d.slice(3,6) + '-' + d.slice(6,9) + '-' + d.slice(9);
    }
    return p; // return as-is if can't format
}

const KB = [
    // ─ Telegram Support
    { kw:['telegram','tg','telegram support','টেলিগ্রাম','টেলিগ্রাম সাপোর্ট'],
      fn: () => `✈️ <strong>Telegram Support (টেলিগ্রাম সাপোর্ট)</strong><br><br>Join our official Telegram channel and support group for instant assistance and updates:<br><br>${SITE.telegram ? `• <a href="${SITE.telegram}" target="_blank">Connect on Telegram →</a>` : 'Telegram support link is available in our contact section.'}` },

    // ─ Helicopter Seba
    { kw:['helicopter','helico','helicopter seba','হেলিকপ্টার','হেলিকপ্টার সেবা'],
      fn: () => `🚁 <strong>Helicopter Seba (হেলিকপ্টার সেবা)</strong><br><br>We offer premium helicopter booking services for emergency medical evacuations, corporate events, and wedding programs across Bangladesh.<br><br>• <a href="/helicopter-seba">View Helicopter Services & Rates →</a><br>• <a href="/helicopter-seba/book">Book a Helicopter online →</a><br><br>Our support hotline is available 24/7 for helicopter emergencies.` },

    // ─ Complaint Cell
    { kw:['complaint','complaint cell','complain','complaint management','অভিযোগ','অভিযোগ সেল','কমপ্লেইন্ট'],
      fn: () => `📢 <strong>Complaint Management Cell (অভিযোগ সেল)</strong><br><br>We are committed to resolving your complaints swiftly. If you have any complaints regarding services, merchants, or user experience:<br><br>• Visit our <a href="/p/complaint-cell">Complaint Management Cell page →</a> for list of support executives.<br>• Email us directly at: <strong>complaints@zilaseba.com</strong>.<br><br>We review and act on all complaints within 24–48 hours.` },

    // ─ Events
    { kw:['event','events','local events','ইভেন্ট','অনুষ্ঠান'],
      fn: () => `📅 <strong>Local Events (ইভেন্ট)</strong><br><br>Discover local programs, seminars, workshops, and social gatherings in your district:<br><br>• Browse all <a href="/events">Local Events →</a><br>• Post your own events (as a moderator or admin).` },

    // ─ Krishi Barta
    { kw:['krishi','krishi barta','agriculture','farming','কৃষি','কৃষি বার্তা','চাষাবাদ'],
      fn: () => `🌱 <strong>Krishi Barta (কৃষি বার্তা)</strong><br><br>Get daily farming news, agricultural tips, weather alerts, and expert advice for your area:<br><br>• Read our <a href="/krishi-barta">Krishi Barta section →</a>` },

    // ─ Experts / Services
    { kw:['expert','service','plumber','electrician','doctor','repair','এক্সপার্ট','সেবা','ইলেকট্রিশিয়ান','প্লাম্বার'],
      fn: () => `👷 <strong>Expert Services (এক্সপার্ট সেবা)</strong><br><br>Find verified local experts, including plumbers, electricians, mechanics, doctors, and technicians for home or corporate needs:<br><br>• Find service providers on <a href="/services">Expert Services →</a>` },

    // ─ Zila Notice
    { kw:['notice','notices','zila notice','সরকারি নোটিশ','নোটিশ'],
      fn: () => `📢 <strong>District Notices (জেলা নোটিশ)</strong><br><br>Stay updated with national government notices and local updates for your district/upazila:<br><br>• Read all <a href="/notices">District Notices →</a>` },

    // ─ Order tracking
    { kw:['track','tracking','where is my order','order status','delivery status','my order'],
      fn: () => `📦 <strong>Tracking your order is easy!</strong><br><br>
${SITE.isLoggedIn
  ? `Go to <a href="${SITE_LINKS.orders}">My Orders →</a> to see real-time status updates: Pending → Processing → Shipped → Delivered.`
  : `First <a href="${SITE_LINKS.login}">log in to your account</a>, then visit <a href="${SITE_LINKS.orders}">Dashboard → My Orders</a>.`
}<br><br>If your order seems stuck, contact us via${SITE.wa ? ` <a href="https://wa.me/${SITE.wa.replace(/\D/g,'')}" target="_blank">WhatsApp</a> or` : ''} ${SITE.phone ? `<a href="tel:${SITE.phone.replace(/[^0-9+]/g,'')}">phone</a>.` : 'our support team.'}` },

    // ─ Refund
    { kw:['refund','return','money back','refund request','কারণ','টাকা ফেরত'],
      fn: () => `↩️ <strong>Refund Policy</strong><br><br>
Contact us within <strong>48 hours of delivery</strong> with:<br>
• Your Order ID<br>
• A photo of the issue<br>
• A brief description<br><br>
Refunds are processed in <strong>3–5 business days</strong> after verification.${SITE.wa ? `<br><br>💬 <a href="https://wa.me/${SITE.wa.replace(/\D/g,'')}" target="_blank">WhatsApp us for fastest response →</a>` : ''}` },

    // ─ Cancel order
    { kw:['cancel','cancel order','order cancel'],
      fn: () => `❌ <strong>Cancelling an Order</strong><br><br>
Orders can only be cancelled <strong>before</strong> the merchant marks them as "Processing."<br><br>
${SITE.isLoggedIn ? `Check your <a href="${SITE_LINKS.orders}">order status</a> — if it's still "Pending", you may be able to cancel.` : `<a href="${SITE_LINKS.login}">Log in</a> and go to My Orders to check if cancellation is still available.`}<br><br>
Once in Processing, please contact us directly.` },

    // ─ Payment methods
    { kw:['payment','bkash','nagad','rocket','visa','mastercard','pay','মোবাইল ব্যাংকিং'],
      fn: () => `💳 <strong>Accepted Payment Methods</strong><br><br>
• 📱 <strong>bKash, Nagad, Rocket</strong> (mobile banking)<br>
• 💳 <strong>Visa & Mastercard</strong> (cards)<br>
• And more via our secure EPS gateway<br><br>
All transactions are <strong>SSL encrypted</strong>. We never store your card details.` },

    // ─ Payout / Withdraw
    { kw:['payout','withdraw','withdrawal','earning','income','কমিশন','টাকা'],
      fn: () => `💰 <strong>Merchant Payouts</strong><br><br>
• Processed every <strong>Sunday & Wednesday</strong><br>
• Minimum withdrawal: <strong>৳500 BDT</strong><br>
• Sent to your registered mobile banking account<br><br>
${SITE.isMerchant ? `<a href="${SITE_LINKS.finance}">View your Finance Dashboard →</a>` : 'Become a merchant to start earning!'}` },

    // ─ Become merchant
    { kw:['merchant','seller','shop','sell','become merchant','apply merchant','vendor','দোকান'],
      fn: () => `🏪 <strong>Becoming a Merchant</strong><br><br>
<strong>Requirements:</strong><br>
• Valid National ID (NID)<br>
• Shop name & address<br>
• Active mobile banking account<br>
• Optional: trade license<br><br>
<strong>Steps:</strong><br>
1. <a href="${SITE_LINKS.guidelines}">Read & accept Merchant Guidelines</a><br>
2. <a href="${SITE_LINKS.merchantApp}">Fill out the application form</a><br>
3. Wait 24–48 hours for our team's review<br><br>
${SITE.isLoggedIn
  ? (SITE.isMerchant ? `✅ You already have a merchant account! <a href="${SITE_LINKS.merchant}">Go to Merchant Dashboard →</a>` : `<a href="${SITE_LINKS.guidelines}">Start your application →</a>`)
  : `<a href="${SITE_LINKS.register}">Register first →</a>`}` },

    // ─ Commission
    { kw:['commission','fee','percentage','rate'],
      fn: () => `📊 <strong>Commission Rates</strong><br><br>
Commission rates vary by product category. View the full current schedule in your <a href="${SITE_LINKS.finance}">Merchant Finance Dashboard</a> under "Commission Rates."<br><br>
Generally: <strong>5–15%</strong> depending on category.` },

    // ─ Password / account
    { kw:['password','forgot','reset','change password','পাসওয়ার্ড'],
      fn: () => `🔑 <strong>Password Help</strong><br><br>
<strong>Change password:</strong> <a href="${SITE_LINKS.profile}">Dashboard → Profile → Edit Profile</a><br><br>
<strong>Forgot password?</strong> Use the <a href="/forgot-password">Forgot Password link</a> on the login page — we'll send a reset link to your email.<br><br>
<strong>Can't access your account?</strong> ${SITE.wa ? `<a href="https://wa.me/${SITE.wa.replace(/\D/g,'')}" target="_blank">WhatsApp our team</a>` : 'Contact our support team'} for identity verification.` },

    // ─ Safety / fake product
    { kw:['fake','counterfeit','fraud','scam','report','suspicious','ভুয়া'],
      fn: () => `🛡️ <strong>Safety & Reporting</strong><br><br>
If you received a fake product or noticed suspicious activity:<br><br>
1. Collect <strong>photo evidence</strong> and your <strong>order ID</strong><br>
2. Use the "Report" button on the listing/profile<br>
3. Contact us immediately${SITE.wa ? ` via <a href="https://wa.me/${SITE.wa.replace(/\D/g,'')}" target="_blank">WhatsApp</a>` : ''}<br><br>
Merchants selling counterfeits face <strong>immediate suspension</strong>. We take this very seriously.` },

    // ─ Delivery areas
    { kw:['delivery area','where deliver','district','zila','coverage','এলাকা'],
      fn: () => `📍 <strong>Delivery Coverage</strong><br><br>
We serve all <strong>64 districts of Bangladesh</strong> through our merchant network.<br><br>
Typical delivery time:<br>
• Same district: <strong>1–2 business days</strong><br>
• Cross-district: <strong>2–3 business days</strong><br><br>
Delivery fees vary by merchant and location.` },

    // ─ Register / login
    { kw:['register','sign up','create account','new account','signup'],
      fn: () => `👤 <strong>Creating an Account</strong><br><br>
It's free and takes under 60 seconds!<br><br>
<a href="${SITE_LINKS.register}">👉 Click here to Register →</a><br><br>
You'll need:<br>
• Full name<br>
• Phone number<br>
• Email address<br>
• Password` },

    // ─ Zila Hat / Marketplace
    { kw:['zila hat','marketplace','buy','product','shop','কিনতে'],
      fn: () => `🛍️ <strong>Shopping on ${SITE.name}</strong><br><br>
Browse thousands of local products on <a href="${SITE_LINKS.zilaHat}">Zila Hat →</a><br><br>
You can also find community listings on our <a href="${SITE_LINKS.marketplace}">Marketplace →</a><br><br>
Need something specific? Use the search bar to find products by category or district.` },

    // ─ Blood
    { kw:['blood','donor','donate','রক্ত'],
      fn: () => `🩸 <strong>Blood Donation & Requests</strong><br><br>
Our <a href="${SITE_LINKS.blood}">Blood Bank module →</a> connects donors with people in need across Bangladesh.<br><br>
You can:<br>
• Register as a blood donor<br>
• Submit urgent blood requests<br>
• Find donors by district and blood group` },

    // ─ Jobs
    { kw:['job','work','career','employment','vacancy','চাকরি'],
      fn: () => `💼 <strong>Local Job Listings</strong><br><br>
Browse hundreds of local job listings on our <a href="${SITE_LINKS.jobs}">Jobs Portal →</a><br><br>
You can apply directly, track your applications, and post jobs if you're an employer.` },

    // ─ Contact / support
    { kw:['contact','support','help','phone number','email','whatsapp','hotline'],
      fn: () => {
          let msg = `📞 <strong>Contact Our Support Team</strong><br><br>`;
          if (SITE.wa)    msg += `💬 <a href="https://wa.me/${SITE.wa.replace(/\D/g,'')}" target="_blank">WhatsApp: ${SITE.wa}</a><br>`;
          if (SITE.phone) msg += `📞 <a href="tel:${SITE.phone.replace(/[^0-9+]/g,'')}">Call: ${SITE.phone}</a><br>`;
          if (SITE.email) msg += `📧 <a href="mailto:${SITE.email}">${SITE.email}</a><br>`;
          msg += `<br>⏰ <strong>Hours:</strong> ${SITE.schedule}`;
          return msg;
      }},

    // ─ Support hours
    { kw:['hour','hours','time','schedule','when open','কখন'],
      fn: () => `⏰ <strong>Support Hours</strong><br><br>
${SITE.schedule}<br><br>
Current status: <strong>${SITE.status === 'online' ? '🟢 Online' : '🔴 Offline'}</strong><br><br>
You can always leave a message and we'll get back to you!` },

    // ─ Thank you / appreciation
    { kw:['thank','thanks','thx','tnx','thnx','ধন্যবাদ','শুকরিয়া','মেহেরবানি','অনেক ধন্যবাদ'],
      fn: () => `😊 You're very welcome! Happy to help.<br><br>Is there anything else I can assist you with? Feel free to ask anytime!` },

    // ─ Goodbye / bye
    { kw:['bye','goodbye','see you','later','তাহলে','যাই','আল্লাহ হাফেজ','খোদা হাফেজ'],
      fn: () => `👋 Goodbye! Have a great day. Remember, our support team is always here if you need help. Take care! 😊` },

    // ─ Sorry / apology
    { kw:['sorry','apolog','সরি','মাফ'],
      fn: () => `😊 No need to apologize at all! I'm here to help. What would you like to know?` },

    // ─ What can you do / capabilities
    { kw:['what can you do','help me','কি কাজ','কিভাবে','how do you work','capabilities','তুমি কি','আপনি কি'],
      fn: () => `🤖 <strong>Here's what I can help with:</strong><br><br>
📦 <strong>Orders</strong> — Track, cancel, or report issues<br>
💳 <strong>Payments</strong> — Methods, security, refunds<br>
💰 <strong>Payouts</strong> — Merchant earnings & withdrawals<br>
🏪 <strong>Merchant</strong> — Apply, guidelines, commission<br>
🔑 <strong>Account</strong> — Password, phone change, deletion<br>
🛡️ <strong>Safety</strong> — Report fake products & fraud<br>
🚁 <strong>Helicopter</strong> — Emergency booking & rates<br>
📢 <strong>Complaints</strong> — Lodge a service complaint<br>
📅 <strong>Events</strong> — Discover or post local programs<br>
🌱 <strong>Farming</strong> — Krishi Barta daily updates<br>
👷 <strong>Experts</strong> — Contact plumbers, mechanics, doctors<br>
🩸 <strong>Blood</strong> — Donation & requests<br>
💼 <strong>Jobs</strong> — Browse local listings<br><br>
Just type your question and I'll answer instantly!` },

    // ─ Greetings (broad: hlw, hlo, hy, sup, kemon, সালাম, etc.) - placed at the very end
    { kw:['hi','hello','hey','hola','assalam','salam','good morning','good evening','good afternoon',
           'good night','hlw','hlo','hii','hiii','heya','hy','howdy','sup','what\'s up','whats up',
           'yo','heyy','heyyy','greet','নমস্কার','হ্যালো','হ্যালো','কেমন','কি খবর','কেমন আছেন',
           'কি হাল','আসসালামু','ওয়ালাইকুম','সালাম','হই','হেই'],
      fn: () => `👋 Hello${SITE.isLoggedIn && SITE.userName ? ', <strong>'+SITE.userName+'</strong>' : ''}! I'm the <strong>${SITE.name}</strong> AI assistant.<br><br>I can help you with:<br><i class="fa-solid fa-box text-emerald-500 mr-1.5"></i> Orders & Tracking<br><i class="fa-solid fa-credit-card text-emerald-500 mr-1.5"></i> Payments & Refunds<br><i class="fa-solid fa-store text-emerald-500 mr-1.5"></i> Merchant Account<br><i class="fa-solid fa-droplet text-red-500 mr-1.5"></i> Blood Donation<br><i class="fa-solid fa-briefcase text-emerald-500 mr-1.5"></i> Jobs<br><br>What can I do for you today?` },
];

/* ═══════════════════════════════════════════════════
   SMART MATCHER — word boundary + fuzzy DB search
 ═══════════════════════════════════════════════════ */
function getAIReply(msg) {
    const raw   = msg.trim();
    const lower = raw.toLowerCase();

    // 1. Smart boundary match against KB
    for (const entry of KB) {
        for (const kw of entry.kw) {
            let matched = false;
            if (kw.length <= 3) {
                // If it is English a-z, use word boundary regex
                if (/^[a-z]+$/i.test(kw)) {
                    matched = new RegExp('\\b' + kw.replace(/[.*+?^${}()|[\]\\]/g,'\\$&') + '\\b', 'i').test(lower);
                } else {
                    // For non-English (like Bengali), check if exact word is contained by splitting by space/punctuation
                    const words = lower.split(/[\s,.?!;:()""'']+/);
                    matched = words.includes(kw);
                }
            } else {
                matched = lower.includes(kw);
            }
            if (matched) return typeof entry.fn === 'function' ? entry.fn() : entry.reply;
        }
    }

    // 2. Search DB FAQs for keyword match (improved for multi-language)
    if (DB_FAQS && DB_FAQS.length) {
        const words = lower.split(/[\s,.?!;:()""'']+/).filter(w => {
            return /^[a-z]+$/i.test(w) ? w.length > 3 : w.length > 1;
        });
        for (const faq of DB_FAQS) {
            if (words.some(w => (faq.q||'').includes(w))) {
                return `📋 <strong>From our FAQ database:</strong><br><br>${faq.a}`;
            }
        }
    }

    // 3. Smart bilingual fallback with formatted contact info & FA icons
    const phoneDisplay = fmtPhone(SITE.phone);
    const isBengali = /[\u0980-\u09FF]/.test(raw);
    
    if (isBengali) {
        return `🤔 দুঃখিত, আমি "<strong>${raw.replace(/</g,'&lt;')}</strong>" বিষয়টি বুঝতে পারছি না।<br><br>
<strong>সহযোগিতার জন্য আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন:</strong><br>
${SITE.wa    ? `<i class="fa-brands fa-whatsapp text-emerald-500 mr-1.5"></i> <a href="https://wa.me/${SITE.wa.replace(/\D/g,'')}" target="_blank">WhatsApp: ${SITE.wa}</a><br>` : ''}
${SITE.phone ? `<i class="fa-solid fa-phone text-emerald-500 mr-1.5"></i> <a href="tel:${SITE.phone.replace(/[^0-9+]/g,'')}">কল করুন: ${phoneDisplay || SITE.phone}</a><br>` : ''}
${SITE.email ? `<i class="fa-solid fa-envelope text-emerald-500 mr-1.5"></i> <a href="mailto:${SITE.email}">${SITE.email}</a><br>` : ''}
<br>⏰ <em>সময়সীমা: ${SITE.schedule}</em><br><br>
অথবা উপরে আমাদের <strong>প্রশ্নোত্তর (FAQs)</strong> ক্যাটাগরিগুলো দেখতে পারেন!`;
    } else {
        return `🤔 I'm not sure about "<strong>${raw.replace(/</g,'&lt;')}</strong>" yet, but I'm learning!<br><br>
<strong>Reach our support team directly:</strong><br>
${SITE.wa    ? `<i class="fa-brands fa-whatsapp text-emerald-500 mr-1.5"></i> <a href="https://wa.me/${SITE.wa.replace(/\D/g,'')}" target="_blank">WhatsApp: ${SITE.wa}</a><br>` : ''}
${SITE.phone ? `<i class="fa-solid fa-phone text-emerald-500 mr-1.5"></i> <a href="tel:${SITE.phone.replace(/[^0-9+]/g,'')}">Call: ${phoneDisplay || SITE.phone}</a><br>` : ''}
${SITE.email ? `<i class="fa-solid fa-envelope text-emerald-500 mr-1.5"></i> <a href="mailto:${SITE.email}">${SITE.email}</a><br>` : ''}
<br>⏰ <em>Support hours: ${SITE.schedule}</em><br><br>
Or try browsing our <strong>FAQ categories</strong> above!`;
    }
}



</script>
@endsection
