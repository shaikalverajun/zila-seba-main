<x-filament-panels::page>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800&display=swap');
        
        body, h1, h2, h3, h4, h5, h6, p, span, a, div, button {
            font-family: 'Noto Sans Bengali', 'Outfit', sans-serif;
        }

        .mhl-hero {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #1e1b4b 100%);
            padding: 2.25rem 2rem;
            color: #ffffff;
            border: 1px solid rgba(99, 102, 241, 0.15);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        /* Premium Dot Grid Pattern for Hero */
        .mhl-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.15) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: 0.7;
            pointer-events: none;
        }

        .mhl-hero-title {
            font-size: 2.25rem;
            font-weight: 900;
            letter-spacing: -0.025em;
            color: #ffffff;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        .mhl-hero-desc {
            margin-top: 0.75rem;
            max-width: 44rem;
            font-size: 1.125rem;
            line-height: 1.75;
            color: #c7d2fe; /* indigo-200 */
            font-weight: 500;
        }
        .mhl-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        @media (min-width: 768px) {
            .mhl-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        /* Premium Helpline Cards */
        .mhl-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            border-radius: 1.25rem;
            border: 1px solid #f1f5f9;
            background-color: #ffffff;
            padding: 1.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .fi-layout-dark .mhl-card,
        .dark .mhl-card {
            background-color: #1e293b;
            border-color: #334155;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .mhl-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: #e2e8f0;
        }
        .fi-layout-dark .mhl-card:hover,
        .dark .mhl-card:hover {
            border-color: #475569;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        }
        .mhl-icon-wrapper {
            margin-bottom: 1.25rem;
            border-radius: 1rem;
            padding: 1rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 -1px 0 rgba(0,0,0,0.05);
        }
        .mhl-card:hover .mhl-icon-wrapper {
            transform: scale(1.1) rotate(5deg);
        }
        
        /* Phone Specific Styles */
        .mhl-icon-phone {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            color: #059669;
            border: 1px solid #a7f3d0;
        }
        .fi-layout-dark .mhl-icon-phone,
        .dark .mhl-icon-phone {
            background: linear-gradient(135deg, rgba(4, 120, 87, 0.2) 0%, rgba(6, 78, 59, 0.3) 100%);
            color: #34d399;
            border-color: rgba(52, 211, 153, 0.2);
        }
        .mhl-btn-phone {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.15);
        }
        .mhl-btn-phone:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 10px 15px rgba(16, 185, 129, 0.25);
            transform: scale(1.02);
        }

        /* WhatsApp Specific Styles */
        .mhl-icon-whatsapp {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        .fi-layout-dark .mhl-icon-whatsapp,
        .dark .mhl-icon-whatsapp {
            background: linear-gradient(135deg, rgba(21, 128, 61, 0.2) 0%, rgba(20, 83, 45, 0.3) 100%);
            color: #4ade80;
            border-color: rgba(74, 222, 128, 0.2);
        }
        .mhl-btn-whatsapp {
            background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(34, 197, 94, 0.15);
        }
        .mhl-btn-whatsapp:hover {
            background: linear-gradient(135deg, #16a34a 0%, #166534 100%);
            box-shadow: 0 10px 15px rgba(34, 197, 94, 0.25);
            transform: scale(1.02);
        }

        /* Email Specific Styles */
        .mhl-icon-email {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }
        .fi-layout-dark .mhl-icon-email,
        .dark .mhl-icon-email {
            background: linear-gradient(135deg, rgba(29, 78, 216, 0.2) 0%, rgba(30, 58, 138, 0.3) 100%);
            color: #60a5fa;
            border-color: rgba(96, 165, 250, 0.2);
        }
        .mhl-btn-email {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.15);
        }
        .mhl-btn-email:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            box-shadow: 0 10px 15px rgba(59, 130, 246, 0.25);
            transform: scale(1.02);
        }

        .mhl-card-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        .fi-layout-dark .mhl-card-title,
        .dark .mhl-card-title {
            color: #f8fafc;
        }
        .mhl-card-desc {
            font-size: 0.875rem;
            color: #64748b; /* slate-500 */
            line-height: 1.625;
            text-align: center;
            max-width: 210px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .fi-layout-dark .mhl-card-desc,
        .dark .mhl-card-desc {
            color: #94a3b8;
        }
        .mhl-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 0.85rem 1.25rem;
            border-radius: 0.85rem;
            font-weight: 800;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
        }

        /* Meta Grid (Glassmorphism layout) */
        .mhl-meta-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            border-radius: 1.25rem;
            background-color: #ffffff;
            padding: 1.5rem;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01);
        }
        .fi-layout-dark .mhl-meta-grid,
        .dark .mhl-meta-grid {
            background-color: #1e293b;
            border-color: #334155;
        }
        @media (min-width: 640px) {
            .mhl-meta-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        .mhl-meta-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .mhl-meta-icon {
            display: flex;
            height: 2.75rem;
            width: 2.75rem;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            color: #16a34a;
            border: 1px solid #bbf7d0;
            box-shadow: inset 0 -1px 0 rgba(0,0,0,0.05);
        }
        .fi-layout-dark .mhl-meta-icon,
        .dark .mhl-meta-icon {
            background: linear-gradient(135deg, rgba(22, 163, 74, 0.2) 0%, rgba(20, 83, 45, 0.3) 100%);
            color: #4ade80;
            border-color: rgba(74, 222, 128, 0.2);
        }
        .mhl-meta-label {
            display: block;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            color: #94a3b8; /* slate-400 */
            letter-spacing: 0.05em;
        }
        .mhl-meta-value {
            font-size: 0.95rem;
            font-weight: 800;
            color: #1e293b;
        }
        .fi-layout-dark .mhl-meta-value,
        .dark .mhl-meta-value {
            color: #cbd5e1;
        }

        /* Workflow Box */
        .mhl-flow-box {
            border-radius: 1.25rem;
            border: 1px solid #f1f5f9;
            background-color: #ffffff;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01);
        }
        .fi-layout-dark .mhl-flow-box,
        .dark .mhl-flow-box {
            background-color: #1e293b;
            border-color: #334155;
        }
        .mhl-flow-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 1.75rem;
            margin-top: 0;
            letter-spacing: -0.01em;
        }
        .fi-layout-dark .mhl-flow-title,
        .dark .mhl-flow-title {
            color: #f8fafc;
        }
        .mhl-flow-step {
            display: flex;
            gap: 1.25rem;
            margin-bottom: 1.75rem;
        }
        .mhl-flow-step:last-child {
            margin-bottom: 0;
        }
        .mhl-flow-number {
            display: flex;
            height: 2.75rem;
            width: 2.75rem;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            color: #4f46e5;
            font-weight: 900;
            font-size: 1.125rem;
            box-shadow: inset 0 -1.5px 0 rgba(0,0,0,0.1), 0 4px 6px rgba(79, 70, 229, 0.05);
            border: 1px solid #b4c6fc;
        }
        .fi-layout-dark .mhl-flow-number,
        .dark .mhl-flow-number {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.2) 0%, rgba(49, 46, 129, 0.3) 100%);
            color: #818cf8;
            border-color: rgba(129, 140, 248, 0.2);
            box-shadow: none;
        }
        .mhl-step-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }
        .fi-layout-dark .mhl-step-title,
        .dark .mhl-step-title {
            color: #f8fafc;
        }
        .mhl-step-desc {
            margin-top: 0.35rem;
            font-size: 0.95rem;
            color: #475569;
            line-height: 1.7;
        }
        .fi-layout-dark .mhl-step-desc,
        .dark .mhl-step-desc {
            color: #94a3b8;
        }
    </style>

    <div class="space-y-5">
        <!-- Hero Section -->
        <div class="mhl-hero">
            <div style="position: relative; z-index: 10;">
                <h2 class="mhl-hero-title">Merchant Support Center</h2>
                <p class="mhl-hero-desc">
                    We are here to support your business. For any questions regarding order processing, payout schedules, store configuration, or general inquiries, reach out to our dedicated support channels.
                </p>
            </div>
            <!-- Decorative blur element -->
            <div style="position: absolute; right: -40px; top: -40px; height: 16rem; width: 16rem; border-radius: 9999px; background-color: rgba(255,255,255,0.1); filter: blur(40px);"></div>
        </div>

        <!-- Contact Cards -->
        <div class="mhl-grid">
            @php
                $supportPhone = \App\Models\Setting::get('support_phone_number') ?: \App\Models\Setting::get('support_phone', '01700962537');
                $supportWhatsapp = \App\Models\Setting::get('support_whatsapp_number', '8801700000000');
                $supportEmail = \App\Models\Setting::get('support_email_address') ?: \App\Models\Setting::get('support_email', 'support@zilaseba.com');
                $supportStatus = \App\Models\Setting::get('support_status', 'online');
                $supportResponse = \App\Models\Setting::get('support_response_time', 'Replies in 5 mins');
                $supportSchedule = \App\Models\Setting::get('support_schedule', 'Sat - Thu: 9 AM - 6 PM');
            @endphp

            <!-- Phone Support -->
            <div class="mhl-card">
                <div style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                    <div class="mhl-icon-wrapper mhl-icon-phone">
                        <x-heroicon-o-phone class="h-8 w-8" style="width: 32px; height: 32px;" />
                    </div>
                    <h3 class="mhl-card-title">Voice Support</h3>
                    <p class="mhl-card-desc">Immediate assistance for urgent store or payout queries.</p>
                </div>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $supportPhone) }}" class="mhl-btn mhl-btn-phone">
                    {{ $supportPhone }}
                </a>
            </div>

            <!-- WhatsApp Support -->
            <div class="mhl-card">
                <div style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                    <div class="mhl-icon-wrapper mhl-icon-whatsapp">
                        <x-heroicon-o-chat-bubble-left-right class="h-8 w-8" style="width: 32px; height: 32px;" />
                    </div>
                    <h3 class="mhl-card-title">WhatsApp Chat</h3>
                    <p class="mhl-card-desc">Send us screenshots or transaction proofs instantly.</p>
                </div>
                @php
                    $cleanWhatsapp = preg_replace('/[^0-9]/', '', $supportWhatsapp);
                    if (strpos($cleanWhatsapp, '01') === 0 && strlen($cleanWhatsapp) === 11) {
                        $whatsappNumber = '88' . $cleanWhatsapp;
                    } else {
                        $whatsappNumber = $cleanWhatsapp;
                    }
                @endphp
                <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="mhl-btn mhl-btn-whatsapp">
                    Message Us
                </a>
            </div>

            <!-- Email Support -->
            <div class="mhl-card">
                <div style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                    <div class="mhl-icon-wrapper mhl-icon-email">
                        <x-heroicon-o-envelope class="h-8 w-8" style="width: 32px; height: 32px;" />
                    </div>
                    <h3 class="mhl-card-title">Email Desk</h3>
                    <p class="mhl-card-desc">For account modifications, disputes, or official records.</p>
                </div>
                <a href="mailto:{{ $supportEmail }}" class="mhl-btn mhl-btn-email" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%;">
                    {{ $supportEmail }}
                </a>
            </div>
        </div>

        <!-- Meta Details (Status, Response Time, Hours) -->
        <div class="mhl-meta-grid">
            <div class="mhl-meta-item">
                <div class="mhl-meta-icon">
                    <x-heroicon-o-clock class="h-5 w-5" style="width: 20px; height: 20px;" />
                </div>
                <div>
                    <span class="mhl-meta-label">Support Hours</span>
                    <span class="mhl-meta-value">{{ $supportSchedule }}</span>
                </div>
            </div>
            <div class="mhl-meta-item">
                <div class="mhl-meta-icon">
                    <x-heroicon-o-bolt class="h-5 w-5" style="width: 20px; height: 20px;" />
                </div>
                <div>
                    <span class="mhl-meta-label">Average Response</span>
                    <span class="mhl-meta-value">{{ $supportResponse }}</span>
                </div>
            </div>
            <div class="mhl-meta-item">
                <div class="mhl-meta-icon">
                    <x-heroicon-o-check-circle class="h-5 w-5" style="width: 20px; height: 20px;" />
                </div>
                <div>
                    <span class="mhl-meta-label">System Status</span>
                    <span class="mhl-meta-value" style="color: #10b981; display: inline-flex; align-items: center; gap: 0.375rem;">
                        <span style="display: inline-block; width: 0.5rem; height: 0.5rem; border-radius: 9999px; background-color: #10b981; animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;"></span>
                        {{ strtoupper($supportStatus) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Call Center Workflow -->
        <div class="mhl-flow-box">
            <h3 class="mhl-flow-title">How Support Tickets Are Resolved</h3>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div class="mhl-flow-step">
                    <div class="mhl-flow-number">1</div>
                    <div>
                        <h4 class="mhl-step-title">File Your Query</h4>
                        <p class="mhl-step-desc">Reach out through any of our channels above. Please specify your registered shop name or phone number so our support team can instantly pull up your account profile.</p>
                    </div>
                </div>
                <div class="mhl-flow-step">
                    <div class="mhl-flow-number">2</div>
                    <div>
                        <h4 class="mhl-step-title">Diagnostic Check</h4>
                        <p class="mhl-step-desc">Our agents will review transaction details, order status, or setup configurations in the merchant backend to pinpoint the exact issue.</p>
                    </div>
                </div>
                <div class="mhl-flow-step">
                    <div class="mhl-flow-number">3</div>
                    <div>
                        <h4 class="mhl-step-title">Resolution & Follow-up</h4>
                        <p class="mhl-step-desc">We aim to resolve payment bottlenecks and setup errors instantly. Technical issues are escalated directly to the engineering team and resolved within 24 hours.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Start of Tawk.to Script -->
    <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    Tawk_API.customStyle = {
        visibility : {
            desktop : {
                position : 'br',
                xOffset : 15,
                yOffset : 20
            },
            mobile : {
                position : 'br',
                xOffset : 12,
                yOffset : 78
            }
        }
    };
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/67d01e3a80f6ba190ddb9261/1im2fc5of';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
    </script>
    <!-- End of Tawk.to Script -->
</x-filament-panels::page>
