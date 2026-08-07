@extends('layouts.merchant')

@section('styles')
<style>
    @keyframes zs-fade-in-up {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-up {
        animation: zs-fade-in-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    
    /* Ultra-Premium Glassmorphism with Frosted Glossy Reflection */
    .premium-glass-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.75) 0%, rgba(255, 255, 255, 0.45) 100%);
        backdrop-filter: blur(24px) saturate(180%);
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow: 
            0 20px 50px -12px rgba(15, 23, 42, 0.05), 
            inset 0 1px 2px rgba(255, 255, 255, 0.8);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    /* Brand Glowing Hover Animations */
    .whatsapp-glow:hover {
        border-color: rgba(16, 185, 129, 0.4);
        box-shadow: 
            0 35px 70px -15px rgba(16, 185, 129, 0.15),
            inset 0 1px 2px rgba(255, 255, 255, 0.9);
        transform: translateY(-6px);
    }
    
    .phone-glow:hover {
        border-color: rgba(245, 158, 11, 0.4);
        box-shadow: 
            0 35px 70px -15px rgba(245, 158, 11, 0.15),
            inset 0 1px 2px rgba(255, 255, 255, 0.9);
        transform: translateY(-6px);
    }
    
    .email-glow:hover {
        border-color: rgba(99, 102, 241, 0.4);
        box-shadow: 
            0 35px 70px -15px rgba(99, 102, 241, 0.15),
            inset 0 1px 2px rgba(255, 255, 255, 0.9);
        transform: translateY(-6px);
    }
    
    /* Immersive Mesh Gradient Card */
    .premium-dark-card {
        background: linear-gradient(135deg, #022c22 0%, #064e3b 60%, #0f172a 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 
            0 25px 50px -12px rgba(2, 44, 34, 0.25),
            inset 0 1px 2px rgba(255, 255, 255, 0.15);
    }

    /* Dark Glass Guidelines Container */
    .premium-dark-glass {
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 
            0 30px 60px -15px rgba(15, 23, 42, 0.3),
            inset 0 1px 1px rgba(255, 255, 255, 0.1);
    }
    
    .font-mono-jb {
        font-family: 'JetBrains Mono', monospace;
    }
</style>
@endsection

@section('content')
<div class="space-y-10 animate-fade-in-up relative" x-data="supportPage()" x-init="init()" x-cloak>
    
    <!-- Ambient Floating Blurs for Frosted Glass Effects -->
    <div class="absolute -top-20 -left-10 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none z-0"></div>
    <div class="absolute top-1/3 -right-20 w-80 h-80 bg-teal-500/10 rounded-full blur-3xl pointer-events-none z-0"></div>
    <div class="absolute bottom-20 left-10 w-[500px] h-[500px] bg-indigo-500/10 rounded-full blur-3xl pointer-events-none z-0"></div>

    {{-- ═══════════════════════════════════════════
         HEADER & REALTIME AVAILABILITY
    ═══════════════════════════════════════════ --}}
    <div class="premium-dark-card p-8 md:p-12 rounded-[2.5rem] text-white relative overflow-hidden z-10">
        {{-- Glow Blobs --}}
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-bl from-emerald-400/20 to-teal-500/0 rounded-full blur-3xl opacity-80 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Dynamic Status Badge -->
                    <template x-if="settings.support_status === 'online'">
                        <span class="inline-flex items-center gap-2 bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[10px] font-black uppercase tracking-widest px-4 py-2 rounded-full backdrop-blur-md shadow-lg shadow-emerald-500/5">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500 shadow-[0_0_10px_#10b981]"></span>
                            </span>
                            Support Online
                        </span>
                    </template>
                    <template x-if="settings.support_status !== 'online'">
                        <span class="inline-flex items-center gap-2 bg-white/5 border border-white/10 text-slate-400 text-[10px] font-black uppercase tracking-widest px-4 py-2 rounded-full backdrop-blur-md">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>
                            Offline Mode
                        </span>
                    </template>

                    <!-- Response Time Badge -->
                    <span class="inline-flex items-center gap-1.5 bg-white/5 border border-white/10 text-slate-300 text-[10px] font-black uppercase tracking-widest px-4 py-2 rounded-full backdrop-blur-md" x-text="settings.support_response_time">
                        Replies in 5 mins
                    </span>
                </div>
                <h1 class="text-3xl md:text-5xl font-black tracking-tight leading-none text-white font-sans">
                    Merchant Support Helpline
                </h1>
                <p class="text-slate-300 text-sm md:text-base max-w-2xl leading-relaxed font-medium">
                    Welcome to the Zila Seba merchant support center. Connect directly with our administration and operational team to resolve system questions and payout approvals instantly.
                </p>
            </div>
            
            <!-- Schedule Card -->
            <div class="bg-white/5 border border-white/10 rounded-[2rem] p-6 backdrop-blur-md text-slate-300 flex items-center gap-4 shadow-xl shadow-black/10">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 border border-emerald-500/20">
                    <i class="fa-regular fa-clock text-xl animate-pulse"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Response Hours</p>
                    <p class="text-sm font-bold mt-0.5 text-white" x-text="settings.support_schedule">Sat - Thu: 9 AM - 6 PM</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         HELP CENTER GRID
    ═══════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 relative z-10">
        
        <!-- Primary Contact Channels (Left) -->
        <div class="lg:col-span-3 space-y-6">
            <h2 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                <span class="w-1.5 h-6 rounded bg-emerald-500"></span> Direct Support Channels
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- WhatsApp Card -->
                <div x-show="settings.support_whatsapp_number" class="premium-glass-card whatsapp-glow rounded-[2.5rem] p-8 flex flex-col justify-between space-y-6 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/5 rounded-full translate-x-8 -translate-y-8 group-hover:scale-150 transition-all duration-300"></div>
                    <span class="absolute top-6 right-8 text-slate-400/20 font-mono-jb font-black text-4xl group-hover:text-emerald-500/10 group-hover:scale-110 transition-all duration-300 select-none">01</span>
                    
                    <div class="space-y-4 relative z-10">
                        <div class="w-14 h-14 bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:scale-110 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300 shadow-sm shadow-emerald-500/5">
                            <i class="fa-brands fa-whatsapp text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-black text-slate-800 tracking-tight">WhatsApp Helpline</h3>
                        <p class="text-xs text-slate-500 leading-relaxed font-semibold">Chat with our team. Ideal for fast answers regarding product listings, catalog settings, and verification status.</p>
                    </div>

                    <a :href="getWhatsAppLink()" target="_blank" 
                       class="w-full text-center py-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-black rounded-2xl shadow-lg shadow-emerald-500/10 hover:shadow-[0_10px_25px_rgba(16,185,129,0.35)] hover:-translate-y-0.5 active:scale-95 transition-all duration-300 text-sm flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span x-text="settings.support_whatsapp_btn_text">Start WhatsApp Chat</span>
                    </a>
                </div>

                <!-- Call Now Card -->
                <div x-show="settings.support_phone_number" class="premium-glass-card phone-glow rounded-[2.5rem] p-8 flex flex-col justify-between space-y-6 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/5 rounded-full translate-x-8 -translate-y-8 group-hover:scale-150 transition-all duration-300"></div>
                    <span class="absolute top-6 right-8 text-slate-400/20 font-mono-jb font-black text-4xl group-hover:text-amber-500/10 group-hover:scale-110 transition-all duration-300 select-none">02</span>
                    
                    <div class="space-y-4 relative z-10">
                        <div class="w-14 h-14 bg-amber-500/10 border border-amber-500/20 text-amber-600 rounded-2xl flex items-center justify-center group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300 shadow-sm shadow-amber-500/5">
                            <i class="fa-solid fa-phone-volume text-lg"></i>
                        </div>
                        <h3 class="text-lg font-black text-slate-800 tracking-tight">Hotline Call Center</h3>
                        <p class="text-xs text-slate-500 leading-relaxed font-semibold">Speak directly to an agent. Best for handling urgent customer payouts, delivery fees, or shipping conflicts.</p>
                    </div>

                    <a :href="getPhoneLink()" 
                       class="w-full text-center py-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-black rounded-2xl shadow-lg shadow-amber-500/10 hover:shadow-[0_10px_25px_rgba(245,158,11,0.35)] hover:-translate-y-0.5 active:scale-95 transition-all duration-300 text-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-phone text-xs"></i>
                        <span x-text="settings.support_phone_btn_text">Call Hotline Now</span>
                    </a>
                </div>

                <!-- Email Support Card -->
                <div x-show="settings.support_email_address" class="premium-glass-card email-glow rounded-[2.5rem] p-8 flex flex-col justify-between space-y-6 relative overflow-hidden group md:col-span-2">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/5 rounded-full translate-x-8 -translate-y-8 group-hover:scale-150 transition-all duration-300"></div>
                    <span class="absolute top-6 right-8 text-slate-400/20 font-mono-jb font-black text-4xl group-hover:text-indigo-500/10 group-hover:scale-110 transition-all duration-300 select-none">03</span>
                    
                    <div class="space-y-4 relative z-10">
                        <div class="w-14 h-14 bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 rounded-2xl flex items-center justify-center group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm shadow-indigo-500/5">
                            <i class="fa-regular fa-envelope text-lg"></i>
                        </div>
                        <h3 class="text-lg font-black text-slate-800 tracking-tight">Email Support Desk</h3>
                        <p class="text-xs text-slate-500 leading-relaxed font-semibold">Send us an email for documentation, payout inquiries, detailed feedback, or compliance issues. Typical response time is under 4 hours.</p>
                    </div>

                    <a :href="getEmailMailtoLink()" 
                       class="w-full text-center py-4 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-black rounded-2xl shadow-lg shadow-indigo-600/10 hover:shadow-[0_10px_25px_rgba(99,102,241,0.35)] hover:-translate-y-0.5 active:scale-95 transition-all duration-300 text-sm flex items-center justify-center gap-2">
                        <i class="fa-regular fa-envelope text-base"></i>
                        <span x-text="settings.support_email_btn_text">Send Support Email</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Social Media & Guidelines (Right) -->
        <div class="lg:col-span-2 space-y-6">
            <h2 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                <span class="w-1.5 h-6 rounded bg-emerald-500"></span> Updates & Rules
            </h2>
            
            <!-- Social Grid -->
            <div x-show="settings.support_facebook_url || settings.support_messenger_url || settings.support_instagram_url || settings.support_youtube_url || settings.support_telegram_url" class="premium-glass-card rounded-[2.5rem] p-6 md:p-8 space-y-6">
                <p class="text-xs text-slate-400 leading-relaxed font-semibold">Join the official merchant groups to stay updated with regional commerce tips and event announcements.</p>
                
                <div class="grid grid-cols-2 gap-4">
                    <!-- Facebook -->
                    <a x-show="settings.support_facebook_url" :href="settings.support_facebook_url" target="_blank" 
                       class="flex flex-col items-center justify-center p-5 bg-white/40 hover:bg-blue-500/5 border border-slate-200/50 hover:border-blue-500/20 rounded-2xl group transition-all duration-300 hover:scale-[1.03] shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#1877F2] flex items-center justify-center group-hover:bg-[#1877F2] group-hover:text-white transition duration-300 shadow-inner">
                            <i class="fa-brands fa-facebook-f text-lg"></i>
                        </div>
                        <span class="text-xs font-black text-slate-700 group-hover:text-blue-600 transition mt-3">Facebook</span>
                    </a>

                    <!-- Messenger -->
                    <a x-show="settings.support_messenger_url" :href="settings.support_messenger_url" target="_blank" 
                       class="flex flex-col items-center justify-center p-5 bg-white/40 hover:bg-blue-500/5 border border-slate-200/50 hover:border-blue-500/20 rounded-2xl group transition-all duration-300 hover:scale-[1.03] shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#00B2FF] flex items-center justify-center group-hover:bg-[#00B2FF] group-hover:text-white transition duration-300 shadow-inner">
                            <i class="fa-brands fa-facebook-messenger text-lg"></i>
                        </div>
                        <span class="text-xs font-black text-slate-700 group-hover:text-blue-500 transition mt-3">Messenger</span>
                    </a>

                    <!-- Instagram -->
                    <a x-show="settings.support_instagram_url" :href="settings.support_instagram_url" target="_blank" 
                       class="flex flex-col items-center justify-center p-5 bg-white/40 hover:bg-pink-500/5 border border-slate-200/50 hover:border-pink-500/20 rounded-2xl group transition-all duration-300 hover:scale-[1.03] shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-pink-50 text-[#E1306C] flex items-center justify-center group-hover:bg-gradient-to-tr group-hover:from-amber-500 group-hover:via-red-500 group-hover:to-pink-600 group-hover:text-white transition duration-300 shadow-inner">
                            <i class="fa-brands fa-instagram text-lg"></i>
                        </div>
                        <span class="text-xs font-black text-slate-700 group-hover:text-pink-600 transition mt-3">Instagram</span>
                    </a>

                    <!-- YouTube -->
                    <a x-show="settings.support_youtube_url" :href="settings.support_youtube_url" target="_blank" 
                       class="flex flex-col items-center justify-center p-5 bg-white/40 hover:bg-red-500/5 border border-slate-200/50 hover:border-red-500/20 rounded-2xl group transition-all duration-300 hover:scale-[1.03] shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-red-50 text-[#FF0000] flex items-center justify-center group-hover:bg-[#FF0000] group-hover:text-white transition duration-300 shadow-inner">
                            <i class="fa-brands fa-youtube text-lg"></i>
                        </div>
                        <span class="text-xs font-black text-slate-700 group-hover:text-red-600 transition mt-3">YouTube</span>
                    </a>

                    <!-- Telegram -->
                    <a x-show="settings.support_telegram_url" :href="settings.support_telegram_url" target="_blank" 
                       class="col-span-2 flex items-center justify-center gap-3 py-4 bg-white/40 hover:bg-sky-500/5 border border-slate-200/50 hover:border-sky-500/20 rounded-2xl group transition-all duration-300 hover:scale-[1.01] shadow-sm">
                        <div class="w-9 h-9 rounded-lg bg-sky-50 text-[#24A1DE] flex items-center justify-center group-hover:bg-[#24A1DE] group-hover:text-white transition duration-300 shadow-inner">
                            <i class="fa-brands fa-telegram text-base"></i>
                        </div>
                        <span class="text-xs font-black text-slate-700 group-hover:text-sky-600 transition">Official Telegram Channel</span>
                    </a>
                </div>
            </div>

            <!-- Merchant Guidelines Card -->
            <div class="premium-dark-glass rounded-[2.5rem] p-8 text-white shadow-xl space-y-6 relative overflow-hidden border border-white/5">
                <div class="absolute bottom-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl"></div>
                
                <h3 class="font-black text-xl tracking-tight flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 text-emerald-400 flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-circle-info text-sm"></i>
                    </span>
                    <span>Merchant Rules & Guidelines</span>
                </h3>
                
                <div class="space-y-4">
                    <template x-for="g in guidelines" :key="g.id">
                        <div class="p-5 bg-white/[0.02] border border-white/5 hover:border-white/10 rounded-2xl flex gap-4 hover:bg-white/[0.04] hover:-translate-x-1.5 transition-all duration-300">
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 text-emerald-400 flex items-center justify-center flex-shrink-0 shadow-inner" x-html="getGuidelineIcon(g.icon)"></div>
                            <div class="space-y-1">
                                <h4 class="font-black text-sm text-slate-100" x-text="g.title"></h4>
                                <div class="text-slate-400 text-xs leading-relaxed font-semibold prose prose-invert prose-xs" x-html="g.content"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function supportPage() {
    return {
        settings: {
            support_status: 'online',
            support_response_time: 'Replies in 5 mins',
            support_schedule: 'Sat - Thu: 9 AM - 6 PM',
            support_whatsapp_number: '8801700000000',
            support_whatsapp_btn_text: 'Start WhatsApp Chat',
            support_phone_number: '8801700000000',
            support_phone_btn_text: 'Call Hotline Now',
            support_email_address: 'support@zilaseba.com',
            support_email_btn_text: 'Send Support Email',
            support_facebook_url: '',
            support_messenger_url: '',
            support_instagram_url: '',
            support_youtube_url: '',
            support_telegram_url: '',
        },
        guidelines: [],
        getWhatsAppLink() {
            const num = (this.settings.support_whatsapp_number || '').replace(/\D/g, '');
            return 'https://wa.me/' + num;
        },
        getPhoneLink() {
            const num = (this.settings.support_phone_number || '').replace(/[^0-9+]/g, '');
            return 'tel:' + num;
        },
        getGuidelineIcon(iconName) {
            if (!iconName) {
                return `<i class="fa-solid fa-circle-question text-sm text-emerald-400"></i>`;
            }
            iconName = iconName.trim();
            const emojiMap = {
                '📦': 'fa-solid fa-box',
                'package': 'fa-solid fa-box',
                '🚀': 'fa-solid fa-rocket',
                'rocket': 'fa-solid fa-rocket',
                '💳': 'fa-regular fa-credit-card',
                'card': 'fa-regular fa-credit-card',
                'credit-card': 'fa-regular fa-credit-card',
                '❤️': 'fa-regular fa-heart',
                'heart': 'fa-regular fa-heart'
            };
            
            let iconClass = emojiMap[iconName];
            if (!iconClass) {
                if (iconName.includes(' ')) {
                    iconClass = iconName;
                } else {
                    if (iconName.startsWith('fa-')) {
                        iconClass = 'fa-solid ' + iconName;
                    } else {
                        iconClass = 'fa-solid fa-' + iconName;
                    }
                }
            }
            return `<i class="${iconClass} text-sm text-emerald-400"></i>`;
        },
        storeName: '{{ addslashes(Auth::user()->shop_name ?? Auth::user()->name) }}',
        userPhone: '{{ addslashes(Auth::user()->phone ?? "") }}',
        async init() {
            await this.fetchData();
            // Poll support data every 5 seconds for realtime synchronization
            setInterval(() => this.fetchData(), 5000);
        },
        async fetchData() {
            try {
                const resp = await fetch('{{ route('merchant.support.data') }}');
                const data = await resp.json();
                this.settings = data.settings;
                // If backend returns empty guidelines array, initialize default mockup data so page is not empty
                this.guidelines = data.guidelines.length > 0 ? data.guidelines : [
                    {
                        id: 1,
                        title: 'Order Fulfillment SLA',
                        content: 'All orders must be packaged and processed within 24 hours of receiving the notification to ensure customer satisfaction.',
                        icon: '📦'
                    },
                    {
                        id: 2,
                        title: 'Authenticity Guarantee',
                        content: 'Only sell authentic products. Selling counterfeits will result in immediate shop suspension and payout hold.',
                        icon: '🚀'
                    },
                    {
                        id: 3,
                        title: 'Payment Verification',
                        content: 'Payouts are processed every Sunday and Wednesday. Minimum withdrawal balance is 500 BDT.',
                        icon: '💳'
                    }
                ];
            } catch (e) {
                // Fallback guidelines on fetch error
                this.guidelines = [
                    {
                        id: 1,
                        title: 'Order Fulfillment SLA',
                        content: 'All orders must be packaged and processed within 24 hours of receiving the notification to ensure customer satisfaction.',
                        icon: '📦'
                    },
                    {
                        id: 2,
                        title: 'Authenticity Guarantee',
                        content: 'Only sell authentic products. Selling counterfeits will result in immediate shop suspension and payout hold.',
                        icon: '🚀'
                    },
                    {
                        id: 3,
                        title: 'Payment Verification',
                        content: 'Payouts are processed every Sunday and Wednesday. Minimum withdrawal balance is 500 BDT.',
                        icon: '💳'
                    }
                ];
            }
        },
        getEmailMailtoLink() {
            const subject = encodeURIComponent('Merchant Support Request - Zila Hat');
            const body = encodeURIComponent('Store Name: ' + this.storeName + '\nPhone: ' + this.userPhone + '\n\nDescribe your issue here:\n');
            return 'mailto:' + this.settings.support_email_address + '?subject=' + subject + '&body=' + body;
        }
    }
}
</script>
@endsection
