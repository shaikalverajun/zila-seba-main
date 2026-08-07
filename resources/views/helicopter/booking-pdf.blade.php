@php
    try {
        $siteLogo = \App\Models\Setting::get('site_logo');
        $siteName = \App\Models\Setting::get('site_name', 'Zila Seba Bangladesh');
    } catch (\Exception $e) {
        $siteLogo = null;
        $siteName = 'Zila Seba Bangladesh';
    }

    $tripTypeLabel = match($booking->trip_type) {
        'one_way'    => 'One Way (একমুখী)',
        'round_trip' => 'Round Trip (রাউন্ড ট্রিপ)',
        'charter'    => 'Charter (চার্টার)',
        default      => ucfirst(str_replace('_', ' ', $booking->trip_type)),
    };

    $statusLabel = match($booking->status) {
        'confirmed' => 'নিশ্চিত — CONFIRMED',
        'completed' => 'সম্পন্ন — COMPLETED',
        'cancelled'  => 'বাতিল — CANCELLED',
        default      => 'মুলতবি — PENDING',
    };

    $statusColor  = match($booking->status) { 'confirmed'=>'#16a34a','completed'=>'#0284c7','cancelled'=>'#dc2626',default=>'#d97706' };
    $statusBg     = match($booking->status) { 'confirmed'=>'#f0fdf4','completed'=>'#f0f9ff','cancelled'=>'#fef2f2',default=>'#fffbeb' };
    $statusBorder = match($booking->status) { 'confirmed'=>'#bbf7d0','completed'=>'#bae6fd','cancelled'=>'#fecaca',default=>'#fde68a' };

    $bookingRef = 'HB-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helicopter Booking {{ $bookingRef }} — {{ $siteName }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        /* ── Screen wrapper ── */
        body {
            font-family: 'Inter','Hind Siliguri',sans-serif;
            background: #cbd5e1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2.5rem 1rem 4rem;
            color: #1e293b;
        }

        /* ── Floating action bar ── */
        .no-print {
            position: fixed; top: 1.25rem; right: 1.25rem;
            display: flex; gap: .6rem; z-index: 200;
        }
        .btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .6rem 1.2rem; border-radius: 9px;
            font-weight: 700; font-size: .82rem;
            cursor: pointer; border: none; text-decoration: none;
            transition: all .15s ease;
        }
        .btn-back  {
            background: #fff; color: #475569;
            border: 1.5px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }
        .btn-back:hover { background: #f8fafc; }
        .btn-print {
            background: linear-gradient(135deg,#1d4ed8,#2563eb);
            color: #fff;
            box-shadow: 0 4px 16px rgba(37,99,235,.4);
        }
        .btn-print:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,.45); }

        /* ── A4 Paper ── */
        .a4 {
            width: 210mm;
            height: 297mm;
            background: #ffffff;
            border-radius: 4px;
            box-shadow:
                0 1px 1px rgba(0,0,0,.08),
                0 4px 8px rgba(0,0,0,.10),
                0 16px 40px rgba(0,0,0,.14),
                0 32px 64px rgba(0,0,0,.08);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        /* ── Header ── */
        .hdr {
            background: linear-gradient(130deg,#0f172a 0%,#1e3a8a 50%,#1d4ed8 100%);
            padding: 1.4rem 1.8rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }
        .hdr::before {
            content:'';position:absolute;
            top:-60px;right:-60px;
            width:240px;height:240px;border-radius:50%;
            background:rgba(255,255,255,.05);
        }
        .hdr::after {
            content:'';position:absolute;
            bottom:-80px;left:35%;
            width:280px;height:280px;border-radius:50%;
            background:rgba(255,255,255,.03);
        }
        .hdr-left { display:flex;align-items:center;gap:.9rem;position:relative;z-index:1; }
        .logo-wrap {
            width:52px;height:52px;border-radius:12px;
            background:#fff;overflow:hidden;
            display:flex;align-items:center;justify-content:center;
            box-shadow:0 4px 12px rgba(0,0,0,.25);flex-shrink:0;
        }
        .logo-wrap img { width:100%;height:100%;object-fit:contain; }
        .logo-fallback {
            width:52px;height:52px;border-radius:12px;
            background:#2563eb;color:#fff;
            font-size:1.6rem;font-weight:900;
            display:flex;align-items:center;justify-content:center;
        }
        .org-name { color:#fff;font-size:1.25rem;font-weight:800;letter-spacing:-.02em; }
        .org-sub  { color:rgba(255,255,255,.5);font-size:.65rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;margin-top:2px; }

        .hdr-right { text-align:right;position:relative;z-index:1; }
        .ref-label { color:rgba(255,255,255,.55);font-size:.6rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase; }
        .ref-num   { color:#fff;font-size:1.75rem;font-weight:900;letter-spacing:-.03em;line-height:1.1;font-family:'Inter',monospace; }
        .ref-date  { color:rgba(255,255,255,.5);font-size:.7rem;font-weight:500;margin-top:4px; }

        /* ── Status strip ── */
        .status-strip {
            background: {{ $statusBg }};
            border-bottom: 2px solid {{ $statusBorder }};
            padding: .55rem 1.8rem;
            display: flex;align-items:center;gap:.65rem;flex-shrink:0;
        }
        .s-dot { width:9px;height:9px;border-radius:50%;background:{{ $statusColor }};box-shadow:0 0 0 3px {{ $statusColor }}25;flex-shrink:0; }
        .s-text{ font-size:.78rem;font-weight:800;color:{{ $statusColor }};letter-spacing:.07em; }
        .s-sub { font-size:.74rem;color:#64748b;font-weight:500; }

        /* ── Body ── */
        .body { padding:1.2rem 1.8rem; flex:1; display:flex; flex-direction:column; }

        /* Section heading */
        .sh {
            display:flex;align-items:center;gap:.4rem;
            font-size:.62rem;font-weight:800;text-transform:uppercase;
            letter-spacing:.13em;color:#94a3b8;
            margin-bottom:.6rem;padding-bottom:.38rem;
            border-bottom:1.5px solid #f1f5f9;
        }
        .sh::before { content:'';display:inline-block;width:3px;height:13px;background:#2563eb;border-radius:2px; }

        /* Grid helpers */
        .g2 { display:grid;grid-template-columns:1fr 1fr;gap:.55rem; }
        .g3 { display:grid;grid-template-columns:1fr 1fr 1fr;gap:.55rem; }
        .g4 { display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:.55rem; }
        .mb { margin-bottom:.75rem; }

        /* Field card */
        .fc { background:#f8fafc;border:1.5px solid #e9eef5;border-radius:9px;padding:.65rem .85rem; }
        .fc.hl { background:#eff6ff;border-color:#bfdbfe; }
        .fc.warn { background:#fffbeb;border-color:#fde68a; }
        .fc-l { font-size:.6rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#94a3b8;margin-bottom:.2rem; }
        .fc-v { font-size:.9rem;font-weight:700;color:#1e293b;line-height:1.3; }
        .fc-v.mono { font-family:'Inter',monospace;font-size:.84rem; }
        .fc-v.nil  { color:#cbd5e1;font-style:italic;font-weight:400;font-size:.82rem; }
        .fc-v.warn-v { color:#78350f; }

        /* Route visual */
        .route {
            background:linear-gradient(135deg,#eff6ff,#f0f9ff);
            border:1.5px solid #bfdbfe;border-radius:10px;
            padding:.8rem 1.1rem;
            display:flex;align-items:center;gap:.75rem;
        }
        .rp { flex:1; }
        .rp-l { font-size:.6rem;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:#94a3b8;margin-bottom:.2rem; }
        .rp-v { font-size:1.05rem;font-weight:800;color:#1e293b; }
        .ra { flex-shrink:0;display:flex;flex-direction:column;align-items:center;gap:3px; }
        .ra-line { width:75px;height:2px;background:linear-gradient(90deg,#2563eb,#0284c7);border-radius:2px;position:relative; }
        .ra-line::after { content:'▶';position:absolute;right:-5px;top:-6px;font-size:.55rem;color:#0284c7; }
        .ra-lbl { font-size:.58rem;font-weight:700;color:#93c5fd;text-transform:uppercase;letter-spacing:.07em; }

        /* Two-col sections layout */
        .row-2col { display:grid;grid-template-columns:1fr 1fr;gap:1.1rem; }

        /* Divider */
        .div { border:none;border-top:1.5px dashed #e9eef5;margin:.9rem 0; }

        /* Spacer */
        .spacer { flex:1; }

        /* Signature area */
        .sigs {
            display:flex;justify-content:space-between;
            padding-top:.8rem;margin-top:.8rem;
            border-top:1.5px dashed #e2e8f0;
        }
        .sig { text-align:center;width:38%; }
        .sig-line { border-bottom:1.5px solid #94a3b8;height:2.5rem;margin-bottom:.4rem; }
        .sig-label { font-size:.62rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.08em; }

        /* Watermark */
        .watermark {
            position:absolute;
            top:50%;left:50%;
            transform:translate(-50%,-50%) rotate(-30deg);
            font-size:6rem;font-weight:900;
            color:rgba(37,99,235,.04);
            letter-spacing:-.05em;
            pointer-events:none;
            white-space:nowrap;
            z-index:0;
            user-select:none;
        }

        /* ── Footer ── */
        .ftr {
            background:#f8fafc;border-top:1.5px solid #e9eef5;
            padding:.75rem 1.8rem;
            display:flex;justify-content:space-between;align-items:center;
            flex-shrink:0;
        }
        .ftr-l { font-size:.65rem;color:#94a3b8;font-weight:500;line-height:1.6; }
        .ftr-l strong { color:#475569; }
        .ftr-r { text-align:right; }
        .ftr-ref { font-size:.72rem;font-weight:700;color:#64748b;font-family:monospace; }
        .ftr-gen { font-size:.62rem;color:#cbd5e1;margin-top:1px; }

        /* ── PRINT ── */
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body {
                width: 210mm; height: 297mm;
                background: #fff !important;
                padding: 0 !important; margin: 0 !important;
                display: block !important;
            }
            .no-print { display: none !important; }
            .a4 {
                width: 210mm; height: 297mm;
                box-shadow: none !important;
                border-radius: 0 !important;
                page-break-after: avoid;
            }
            .hdr, .route, .fc, .status-strip, .ftr {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

{{-- Action bar --}}
<div class="no-print">
    <a href="{{ url()->previous() }}" class="btn btn-back">← Back</a>
    <button onclick="window.print()" class="btn btn-print">🖨&nbsp; Print / Save PDF</button>
</div>

{{-- A4 Paper --}}
<div class="a4">

    {{-- Subtle watermark --}}
    <div class="watermark">{{ $siteName }}</div>

    {{-- ▌ HEADER ▌ --}}
    <div class="hdr">
        <div class="hdr-left">
            @if($siteLogo)
                <div class="logo-wrap"><img src="{{ Storage::url($siteLogo) }}" alt="{{ $siteName }}"></div>
            @else
                <div class="logo-fallback">Z</div>
            @endif
            <div>
                <div class="org-name">{{ $siteName }}</div>
                <div class="org-sub">Helicopter Booking Confirmation</div>
            </div>
        </div>
        <div class="hdr-right">
            <div class="ref-label">Booking Reference</div>
            <div class="ref-num">{{ $bookingRef }}</div>
            <div class="ref-date">Booked: {{ $booking->created_at->format('d M Y, h:i A') }}</div>
        </div>
    </div>

    {{-- ▌ STATUS STRIP ▌ --}}
    <div class="status-strip">
        <div class="s-dot"></div>
        <span class="s-text">{{ $statusLabel }}</span>
        <span class="s-sub">— এই বুকিং এর বর্তমান অবস্থা</span>
    </div>

    {{-- ▌ BODY ▌ --}}
    <div class="body">

        {{-- Row 1: Passenger (left) | Route + Booking Info (right) --}}
        <div class="row-2col mb">

            {{-- LEFT: Passenger info --}}
            <div>
                <div class="sh">যাত্রীর তথ্য / Passenger Info</div>
                <div class="g2 mb">
                    <div class="fc hl">
                        <div class="fc-l">নাম / Full Name</div>
                        <div class="fc-v">{{ $booking->name }}</div>
                    </div>
                    <div class="fc">
                        <div class="fc-l">মোবাইল / Mobile</div>
                        <div class="fc-v mono">{{ $booking->mobile }}</div>
                    </div>
                </div>
                <div class="g3">
                    <div class="fc" style="grid-column:span 2">
                        <div class="fc-l">ইমেইল / Email</div>
                        <div class="fc-v mono {{ $booking->email ? '' : 'nil' }}">{{ $booking->email ?: '—' }}</div>
                    </div>
                    <div class="fc">
                        <div class="fc-l">যাত্রী / Pax</div>
                        <div class="fc-v">{{ $booking->passengers }} জন</div>
                    </div>
                </div>
                @if($booking->current_location)
                <div class="fc" style="margin-top:.55rem">
                    <div class="fc-l">বর্তমান অবস্থান / Current Location</div>
                    <div class="fc-v">{{ $booking->current_location }}</div>
                </div>
                @endif
            </div>

            {{-- RIGHT: Flight Route + Booking Meta --}}
            <div>
                <div class="sh">ফ্লাইট রুট / Flight Route</div>
                <div class="route mb">
                    <div class="rp">
                        <div class="rp-l">📍 পিকআপ / From</div>
                        <div class="rp-v">{{ $booking->pickup_location ?: '—' }}</div>
                    </div>
                    <div class="ra">
                        <div class="ra-line"></div>
                        <div class="ra-lbl">{{ $tripTypeLabel }}</div>
                    </div>
                    <div class="rp" style="text-align:right">
                        <div class="rp-l">🏁 গন্তব্য / To</div>
                        <div class="rp-v">{{ $booking->destination ?: '—' }}</div>
                    </div>
                </div>

                <div class="sh">বুকিং তথ্য / Booking Info</div>
                <div class="g2">
                    <div class="fc hl">
                        <div class="fc-l">Booking ID</div>
                        <div class="fc-v mono">{{ $bookingRef }}</div>
                    </div>
                    <div class="fc">
                        <div class="fc-l">Booked At</div>
                        <div class="fc-v mono" style="font-size:.78rem">{{ $booking->created_at->format('d M Y') }}</div>
                    </div>
                </div>
            </div>

        </div>

        <hr class="div">

        {{-- Row 2: Flight Details (full width, 4 cols) --}}
        <div class="sh">ফ্লাইট বিবরণ / Flight Details</div>
        <div class="g4 mb">
            <div class="fc">
                <div class="fc-l">ট্রিপ ধরন / Trip Type</div>
                <div class="fc-v" style="font-size:.8rem">{{ $tripTypeLabel }}</div>
            </div>
            <div class="fc hl">
                <div class="fc-l">হেলিকপ্টার / Helicopter</div>
                <div class="fc-v">{{ $booking->helicopter_type }}</div>
            </div>
            <div class="fc">
                <div class="fc-l">তারিখ / Travel Date</div>
                <div class="fc-v mono">{{ $booking->travel_date ?: '—' }}</div>
            </div>
            <div class="fc">
                <div class="fc-l">সময় / Travel Time</div>
                <div class="fc-v mono">{{ $booking->travel_time ?: '—' }}</div>
            </div>
        </div>

        <div class="g2 mb">
            <div class="fc">
                <div class="fc-l">উদ্দেশ্য / Purpose of Trip</div>
                <div class="fc-v">{{ $booking->purpose ?: '—' }}</div>
            </div>
            <div class="fc">
                <div class="fc-l">সর্বশেষ আপডেট / Last Updated</div>
                <div class="fc-v mono" style="font-size:.78rem">{{ $booking->updated_at->format('d M Y, h:i A') }}</div>
            </div>
        </div>

        @if($booking->special_request)
        <div class="fc warn mb">
            <div class="fc-l" style="color:#92400e">⚠ বিশেষ অনুরোধ / Special Requests & Notes</div>
            <div class="fc-v warn-v">{{ $booking->special_request }}</div>
        </div>
        @endif

        {{-- Spacer pushes signature to bottom --}}
        <div class="spacer"></div>

        {{-- Terms note --}}
        <div style="text-align:center;margin-bottom:.8rem">
            <p style="font-size:.62rem;color:#94a3b8;font-weight:500;line-height:1.7;max-width:80%;margin:0 auto">
                এই ডকুমেন্টটি <strong style="color:#475569">{{ $siteName }}</strong>-এর অফিশিয়াল হেলিকপ্টার বুকিং কনফার্মেশন।
                যেকোনো পরিবর্তন বা বাতিলের জন্য অফিসে যোগাযোগ করুন।
            </p>
        </div>

        {{-- Signature lines --}}
        <div class="sigs">
            <div class="sig">
                <div class="sig-line"></div>
                <div class="sig-label">যাত্রীর স্বাক্ষর / Passenger Signature</div>
            </div>
            <div class="sig" style="text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:flex-end">
                <div style="font-size:.62rem;color:#94a3b8;margin-bottom:.35rem;font-weight:600">তারিখ / Date: ______________________</div>
            </div>
            <div class="sig">
                <div class="sig-line"></div>
                <div class="sig-label">অনুমোদনকারী / Authorized Signature</div>
            </div>
        </div>

    </div>

    {{-- ▌ FOOTER ▌ --}}
    <div class="ftr">
        <div class="ftr-l">
            <strong>{{ $siteName }}</strong><br>
            সবকিছু এক প্ল্যাটফর্মে — আপনার প্রতিদিনের সঙ্গী।
        </div>
        <div class="ftr-r">
            <div class="ftr-ref">Ref: {{ $bookingRef }}</div>
            <div class="ftr-gen">Generated: {{ now()->format('d M Y, h:i A') }}</div>
        </div>
    </div>

</div>

</body>
</html>
