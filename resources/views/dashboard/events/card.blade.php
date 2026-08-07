<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event ID Card - {{ $event->title }}</title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Outfit', sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .ticket-card {
            background: white;
            border: 1px solid #f1f5f9;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.08);
        }
        @media print {
            body { 
                background-color: white; 
                margin: 0; 
                padding: 0; 
            }
            .ticket-card { 
                box-shadow: none; 
                margin: 0 auto; 
                border: 1px solid #cbd5e1; 
                page-break-inside: avoid;
            }
            .no-print { 
                display: none !important; 
            }
        }
    </style>
</head>
<body class="min-h-screen py-12 px-4 flex flex-col justify-center items-center">

    <!-- Back Button -->
    <div class="w-full max-w-sm mb-6 no-print">
        <a href="{{ route('dashboard.events.index') }}" class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-widest text-slate-500 hover:text-emerald-600 transition group">
            <i class="fa-solid fa-arrow-left transform group-hover:-translate-x-0.5 transition duration-200 text-[10px]"></i>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <!-- Ticket Pass Container -->
    <div class="ticket-card w-full max-w-[380px] rounded-[2.5rem] overflow-hidden flex flex-col justify-between relative">
        
        <!-- Header Banner (Prismatic Mesh style) -->
        <div class="relative bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950 text-white px-7 py-8 text-center overflow-hidden border-b border-white/[0.04]">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_60%_50%_at_50%_0%,rgba(16,185,129,0.12),transparent)] pointer-events-none"></div>
            
            <span class="absolute top-4 right-4 bg-emerald-500 text-white text-[8px] font-black uppercase tracking-[0.2em] px-2.5 py-1 rounded-md shadow-lg shadow-emerald-500/20 border border-emerald-400/20">
                APPROVED
            </span>
            
            <h2 class="text-xl font-black tracking-wider uppercase text-emerald-400">Zila Seba</h2>
            <p class="text-[9px] uppercase font-black text-slate-400 tracking-[0.25em] mt-1">Official Event Entry Pass</p>
        </div>

        <!-- Ticket Tear-off Notch Divider (CSS constructed cutouts) -->
        <div class="relative flex items-center justify-between my-2">
            <!-- Left Notch -->
            <div class="w-3.5 h-7 bg-slate-50 border-r border-t border-b border-slate-150 rounded-r-full absolute -left-[1px] top-1/2 -translate-y-1/2 z-20"></div>
            <!-- Dashed Line -->
            <div class="border-t-2 border-dashed border-slate-150 w-full mx-6"></div>
            <!-- Right Notch -->
            <div class="w-3.5 h-7 bg-slate-50 border-l border-t border-b border-slate-150 rounded-l-full absolute -right-[1px] top-1/2 -translate-y-1/2 z-20"></div>
        </div>

        <!-- Card Main Body -->
        <div class="px-8 pb-8 pt-4 space-y-6">
            <div class="text-center space-y-1.5">
                <span class="text-[9px] font-black text-emerald-600 bg-emerald-50 border border-emerald-100/30 px-3 py-1 rounded-full uppercase tracking-widest">{{ $event->category->name ?? 'Community' }}</span>
                <h3 class="text-xl font-black text-slate-800 leading-snug capitalize pt-1.5">{{ $event->title }}</h3>
            </div>
            
            <!-- Detail Rows -->
            <div class="space-y-3.5 text-xs font-semibold text-slate-600">
                <div class="flex justify-between items-start pb-2.5 border-b border-dashed border-slate-150">
                    <span class="text-slate-400 uppercase tracking-widest text-[9px] font-black mt-0.5">Event ID</span>
                    <span class="text-emerald-600 font-extrabold font-mono tracking-wider uppercase text-right">{{ $event->event_id_code }}</span>
                </div>
                <div class="flex justify-between items-start pb-2.5 border-b border-dashed border-slate-150">
                    <span class="text-slate-400 uppercase tracking-widest text-[9px] font-black mt-0.5">Schedule</span>
                    <span class="text-slate-800 font-extrabold text-right max-w-[65%]">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }} at {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}</span>
                </div>
                <div class="flex justify-between items-start pb-2.5 border-b border-dashed border-slate-150">
                    <span class="text-slate-400 uppercase tracking-widest text-[9px] font-black mt-0.5">Venue</span>
                    <span class="text-slate-800 font-extrabold text-right max-w-[65%] truncate" title="{{ $event->location_address }}">{{ $event->location_address }}</span>
                </div>
                <div class="flex justify-between items-start pb-2.5 border-b border-dashed border-slate-150">
                    <span class="text-slate-400 uppercase tracking-widest text-[9px] font-black mt-0.5">District</span>
                    <span class="text-slate-800 font-extrabold text-right max-w-[65%]">{{ $event->district->name ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between items-start pb-2.5 border-b border-dashed border-slate-150">
                    <span class="text-slate-400 uppercase tracking-widest text-[9px] font-black mt-0.5">Organizer</span>
                    <span class="text-slate-800 font-extrabold text-right max-w-[65%] truncate" title="{{ $event->organizer_name }}">{{ $event->organizer_name }}</span>
                </div>
            </div>

            <!-- QR Wrapper & Barcode decoration -->
            <div class="flex flex-col items-center pt-2">
                <div class="p-3 bg-slate-50 border border-slate-150 rounded-3xl shadow-inner relative group">
                    @if($event->qr_code_path)
                        <img src="data:image/svg+xml;base64,{{ $event->qr_code_path }}" alt="QR Code" class="w-36 h-36 rounded-2xl p-1 bg-white border border-slate-200">
                    @else
                        <div class="w-36 h-36 flex flex-col items-center justify-center bg-rose-50 text-rose-500 rounded-2xl text-center p-4 border border-rose-100">
                            <i class="fa-solid fa-triangle-exclamation text-lg mb-1.5 animate-bounce"></i>
                            <span class="text-[9px] uppercase font-black tracking-wider leading-tight">QR Code Not Ready</span>
                        </div>
                    @endif
                </div>
                
                <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mt-4">Scan card to verify entry</p>
                
                <!-- Decorative Barcode element -->
                <div class="flex flex-col items-center gap-[3px] mt-4 opacity-15">
                    <div class="flex items-center space-x-[2px] h-3.5">
                        <div class="w-[1px] h-full bg-slate-900"></div>
                        <div class="w-[2px] h-full bg-slate-900"></div>
                        <div class="w-[1px] h-full bg-slate-900"></div>
                        <div class="w-[3px] h-full bg-slate-900"></div>
                        <div class="w-[1px] h-full bg-slate-900"></div>
                        <div class="w-[1px] h-full bg-slate-900"></div>
                        <div class="w-[2px] h-full bg-slate-900"></div>
                        <div class="w-[3px] h-full bg-slate-900"></div>
                        <div class="w-[1px] h-full bg-slate-900"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action / Print Button (Hidden on Print) -->
        <button onclick="window.print()" class="no-print w-full py-4 bg-slate-900 hover:bg-emerald-650 text-white font-extrabold text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer active:scale-95 transform">
            <i class="fa-solid fa-print text-sm"></i>
            <span>Print / Download PDF</span>
        </button>
    </div>

</body>
</html>

