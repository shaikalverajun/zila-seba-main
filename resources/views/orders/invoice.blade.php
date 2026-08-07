@php
    try {
        $siteLogo = \App\Models\Setting::get('site_logo');
        $siteName = \App\Models\Setting::get('site_name', 'Zila Seba BD');
        $sitePhone = \App\Models\Setting::get('site_phone', '01700-000000');
    } catch (\Exception $e) {
        $siteLogo = null;
        $siteName = 'Zila Seba BD';
        $sitePhone = '01700-000000';
    }
    
    // Calculate totals dynamically
    $itemsSubtotal = $order->items->sum(fn($item) => $item->price * $item->quantity);
    $deliveryCharge = max(0, $order->total_amount - $itemsSubtotal);

    // Extract address & recipient
    $addressText = $order->shipping_address;
    $recipientName = $order->user->name ?? 'Customer';
    if (str_starts_with($addressText, 'Recipient: ')) {
        $lines = explode("\n", $addressText);
        $recipientName = str_replace('Recipient: ', '', $lines[0]);
        unset($lines[0]);
        $addressText = implode("\n", $lines);
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3-Part Invoice #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} - {{ $siteName }}</title>
    @vite(['resources/css/app.css'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Noto Sans Bengali', sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0.75rem;
            color: #0f172a;
        }

        .invoice-wrapper {
            width: 100%;
            max-width: 760px;
            margin: 0 auto;
        }

        /* ── Compact Card Styling ── */
        .card-box {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 0.75rem;
            padding: 0.85rem 1rem;
            box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.04);
            position: relative;
        }

        .customer-card {
            border-top: 4px solid #059669; /* Emerald Green */
        }

        .courier-card {
            border-top: 4px solid #0f172a; /* Slate Dark */
        }

        .merchant-card {
            border-top: 4px solid #4f46e5; /* Indigo Theme */
        }

        /* ── Barcode Styling ── */
        .barcode-bar {
            height: 28px;
            background: repeating-linear-gradient(
                90deg,
                #0f172a 0px, #0f172a 2px,
                #ffffff 2px, #ffffff 4px,
                #0f172a 4px, #0f172a 5px,
                #ffffff 5px, #ffffff 8px,
                #0f172a 8px, #0f172a 11px,
                #ffffff 11px, #ffffff 13px,
                #0f172a 13px, #0f172a 14px,
                #ffffff 14px, #ffffff 18px
            );
            width: 100%;
            border-radius: 3px;
        }

        /* ── Strict A4 1-Page Print Media Styles ── */
        @media print {
            @page {
                size: A4 portrait;
                margin: 2mm 4mm;
            }

            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .invoice-wrapper {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
            }

            .card-box {
                padding: 0.65rem 0.85rem !important;
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
                border-radius: 8px !important;
            }

            .customer-card { border-top: 4px solid #059669 !important; }
            .courier-card { border-top: 4px solid #0f172a !important; }
            .merchant-card { border-top: 4px solid #4f46e5 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

    <!-- Unified Sticky Top Control Bar (Hidden during printing) -->
    <div class="sticky top-0 w-full bg-slate-900/95 backdrop-blur-md border-b border-slate-800 text-white py-2.5 px-4 sm:px-8 shadow-xl z-50 no-print mb-3">
        <div class="max-w-[760px] mx-auto flex flex-row justify-between items-center gap-3">
            <!-- Left Info -->
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 rounded-xl flex items-center justify-center text-xs font-black shadow-inner">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <h2 class="text-xs sm:text-sm font-black tracking-tight text-white flex items-center gap-2">
                        Invoice & Shipping Document
                        <span class="hidden sm:inline-block bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">
                            3-Part A4 Fit
                        </span>
                    </h2>
                    <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} &bull; Ready to print</p>
                </div>
            </div>

            <!-- Right Action Buttons -->
            <div class="flex items-center gap-2">
                <button onclick="window.close()" class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 px-3.5 py-1.5 rounded-xl text-xs font-bold transition duration-200 flex items-center gap-1.5">
                    <i class="fas fa-times text-slate-400"></i> Close
                </button>
                <button onclick="window.print()" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white px-4 py-1.5 rounded-xl text-xs font-extrabold shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/40 transition duration-200 flex items-center gap-2 transform hover:-translate-y-0.5">
                    <i class="fas fa-print"></i>
                    <span>Print Invoice (A4)</span>
                </button>
            </div>
        </div>
    </div>

    <div class="invoice-wrapper space-y-2">
        
        {{-- ══════════════════════════════════════════════════════════════
             PART 1: CUSTOMER COPY (OFFICIAL INVOICE)
        ══════════════════════════════════════════════════════════════ --}}
        <div class="card-box customer-card">
            
            <!-- Top Header Row -->
            <div class="flex justify-between items-center border-b border-slate-200 pb-2 mb-2">
                <div class="flex items-center gap-2.5">
                    @if($siteLogo)
                        <img src="{{ Storage::url($siteLogo) }}" alt="{{ $siteName }}" class="h-8 w-auto object-contain">
                    @else
                        <div class="w-8 h-8 bg-emerald-600 text-white font-black rounded-lg flex items-center justify-center text-base shadow-xs">ZS</div>
                    @endif
                    <div>
                        <h2 class="text-base font-black text-slate-900 tracking-tight leading-none">{{ $siteName }}</h2>
                        <span class="inline-flex items-center gap-1 mt-0.5 px-2 py-0.5 text-[8px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 rounded">
                            <i class="fas fa-user text-[7px]"></i> Customer Copy (কাস্টমার কপি)
                        </span>
                    </div>
                </div>

                <div class="text-right">
                    <h1 class="text-base font-black text-slate-900 tracking-tight leading-none">INVOICE</h1>
                    <div class="mt-0.5 inline-block bg-slate-100 border border-slate-200 px-1.5 py-0.5 rounded text-[10px] font-mono font-bold text-slate-700">
                        #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            </div>

            <!-- Customer & Order Meta Information Grid -->
            <div class="grid grid-cols-2 gap-2 mb-2 bg-slate-50 p-2 rounded-lg border border-slate-200/80 text-[11px]">
                <div class="space-y-0.5">
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest block">Billed & Delivered To</span>
                    <p class="font-extrabold text-slate-900 text-xs leading-tight">{{ $recipientName }}</p>
                    <p class="text-slate-700 font-bold flex items-center gap-1 text-[11px]">
                        <i class="fas fa-phone text-[9px] text-emerald-600"></i> {{ $order->phone }}
                    </p>
                    <p class="text-slate-600 leading-snug font-medium text-[10px] whitespace-pre-line">{{ $addressText }}</p>
                </div>

                <div class="space-y-0.5 font-semibold text-slate-700 text-right">
                    <div class="flex justify-between border-b border-slate-200/60 pb-0.5">
                        <span class="text-slate-400 font-bold"><i class="far fa-calendar-alt text-[9px] mr-1"></i> Order Date:</span>
                        <span class="text-slate-900 font-bold font-mono">{{ $order->created_at->format('d M, Y • h:i A') }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-200/60 pb-0.5">
                        <span class="text-slate-400 font-bold">Payment Method:</span>
                        <span class="text-emerald-700 font-black uppercase font-mono">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-bold">Payment Status:</span>
                        <span class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase tracking-wider {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $order->payment_status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="border border-slate-200 rounded-lg overflow-hidden mb-2">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-[8px] font-black uppercase tracking-widest text-slate-600 border-b border-slate-200">
                            <th class="py-1 px-2.5">Product Name</th>
                            <th class="py-1 px-2.5 text-center">Qty</th>
                            <th class="py-1 px-2.5 text-right">Price</th>
                            <th class="py-1 px-2.5 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[11px] font-medium text-slate-800">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="py-1 px-2.5">
                                <span class="font-bold text-slate-900 text-xs">{{ $item->product ? $item->product->name : 'Item Removed' }}</span>
                                @if($item->product && $item->product->owner && $item->product->owner->merchant)
                                    <span class="inline-block text-[8px] font-bold text-emerald-700 bg-emerald-50 px-1 py-0.2 rounded uppercase ml-1">
                                        Shop: {{ $item->product->owner->merchant->shop_name }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-1 px-2.5 text-center font-bold text-slate-900 text-xs">{{ $item->quantity }}</td>
                            <td class="py-1 px-2.5 text-right text-slate-600 font-mono text-xs">৳{{ number_format($item->price, 2) }}</td>
                            <td class="py-1 px-2.5 text-right font-black text-slate-900 font-mono text-xs">৳{{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer & Total Summary -->
            <div class="border-t border-slate-200 pt-1.5 flex justify-between items-center text-[10px]">
                <div class="text-slate-500 max-w-[55%]">
                    <p class="font-bold text-slate-800">ধন্যবাদ {{ $siteName }}-এ কেনাকাটা করার জন্য!</p>
                    <p class="text-[9px] text-slate-400"><i class="fas fa-print text-[8px] mr-1"></i> Printed: <span class="font-mono font-bold text-slate-600">{{ now()->format('d M, Y • h:i A') }}</span></p>
                </div>

                <div class="w-[40%] space-y-0.5 text-right font-semibold">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Subtotal:</span>
                        <span class="text-slate-900 font-bold font-mono">৳{{ number_format($itemsSubtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-200 pb-0.5">
                        <span class="text-slate-500">Delivery Charge:</span>
                        <span class="text-emerald-600 font-bold font-mono">+৳{{ number_format($deliveryCharge, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center font-black text-slate-900 pt-0.5">
                        <span>Grand Total:</span>
                        <span class="text-emerald-700 font-black font-mono text-xs">৳{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>

        </div>


        {{-- ✂️ SEPARATOR LINE 1 ✂️ --}}
        <div class="relative my-1 text-center">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t-2 border-dashed border-slate-300"></div>
            </div>
            <div class="relative inline-flex items-center gap-1.5 bg-slate-100 border border-slate-300 text-slate-700 px-3 py-0.5 rounded-full text-[8px] font-extrabold tracking-wide">
                <span class="text-rose-500">✂️</span>
                <span class="font-mono text-slate-900 font-black">TEAR LINE 1</span>
                <span class="text-slate-300">|</span>
                <span class="text-slate-700 font-bold">কুরিয়ার কপি আলাদা করুন</span>
            </div>
        </div>


        {{-- ══════════════════════════════════════════════════════════════
             PART 2: COURIER COPY (SHIPPING LABEL & COD SLIP)
        ══════════════════════════════════════════════════════════════ --}}
        <div class="card-box courier-card">
            
            <!-- Shipping Header -->
            <div class="flex justify-between items-center border-b-2 border-slate-900 pb-1.5 mb-2">
                <div class="flex items-center gap-2">
                    @if($siteLogo)
                        <img src="{{ Storage::url($siteLogo) }}" alt="{{ $siteName }}" class="h-7 w-auto object-contain">
                    @else
                        <div class="w-7 h-7 bg-slate-900 text-white font-black rounded flex items-center justify-center text-xs">ZS</div>
                    @endif
                    <div>
                        <h2 class="text-xs font-black text-slate-900 leading-none">{{ $siteName }}</h2>
                        <span class="inline-block text-[8px] font-black uppercase tracking-widest bg-slate-900 text-white px-1.5 rounded">Courier Shipping Label (কুরিয়ার কপি)</span>
                    </div>
                </div>

                <div class="text-right">
                    <span class="px-1.5 py-0.5 text-[8px] font-black bg-slate-100 border border-slate-300 text-slate-800 rounded font-mono">ROUTING: ZS-02</span>
                    <h1 class="text-xs font-black text-slate-900 tracking-tight mt-0.5 leading-none">SHIPPING LABEL</h1>
                </div>
            </div>

            <!-- Recipient Info & COD Badge Grid -->
            <div class="grid grid-cols-3 gap-2 mb-2 items-stretch text-[11px]">
                <!-- Delivery Address Box -->
                <div class="col-span-2 p-2 bg-slate-50 border border-slate-300 rounded-lg space-y-0.5">
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest block">DELIVER TO (গ্রাহকের ঠিকানা):</span>
                    <p class="text-xs font-black text-slate-950 leading-tight">{{ $recipientName }}</p>
                    <p class="text-xs font-black text-slate-900 flex items-center gap-1">
                        <i class="fas fa-phone text-slate-600 text-[9px]"></i> <span class="font-mono">{{ $order->phone }}</span>
                    </p>
                    <p class="text-[10px] text-slate-800 font-extrabold leading-tight border-t border-slate-200/80 pt-0.5">{{ $addressText }}</p>
                </div>

                <!-- COD Action Box -->
                <div class="p-2 rounded-lg border-2 {{ $order->payment_status === 'paid' ? 'bg-emerald-50 border-emerald-500 text-emerald-950' : 'bg-rose-50 border-rose-600 text-rose-950' }} flex flex-col justify-between text-center">
                    <div>
                        <span class="text-[7px] font-black uppercase tracking-widest block opacity-70">Payment Action</span>
                        <div class="text-[10px] font-black uppercase tracking-wide">
                            {{ $order->payment_status === 'paid' ? 'PREPAID / PAID' : 'CASH ON DELIVERY' }}
                        </div>
                    </div>

                    <div class="my-0.5">
                        <span class="text-[7px] font-black uppercase block opacity-75">COLLECT CASH</span>
                        <div class="text-lg font-black font-mono tracking-tight text-slate-950">
                            @if($order->payment_status === 'paid')
                                ৳0
                            @else
                                ৳{{ number_format($order->total_amount, 0) }}
                            @endif
                        </div>
                    </div>

                    <div class="text-[7px] font-black uppercase tracking-wider border-t pt-0.5 {{ $order->payment_status === 'paid' ? 'border-emerald-200 text-emerald-700' : 'border-rose-200 text-rose-700' }}">
                        {{ $order->payment_status === 'paid' ? 'Do NOT Collect Cash' : 'COLLECT COD CASH' }}
                    </div>
                </div>
            </div>

            <!-- Barcode & Order Notes -->
            <div class="grid grid-cols-2 gap-2 items-center">
                <div class="flex flex-col items-center">
                    <div class="barcode-bar"></div>
                    <span class="text-[8px] font-mono font-black text-slate-700 tracking-widest uppercase">*ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}*</span>
                </div>

                <div class="p-1.5 bg-slate-50 border border-slate-200 rounded-lg text-[10px] font-semibold text-slate-600">
                    <span class="text-[7px] font-black text-slate-400 uppercase tracking-widest block">Package Summary</span>
                    <p class="font-bold text-slate-800 text-[10px] truncate">• {{ $order->items->pluck('product.name')->join(', ') }} (Qty: {{ $order->items->sum('quantity') }})</p>
                </div>
            </div>

        </div>


        {{-- ✂️ SEPARATOR LINE 2 ✂️ --}}
        <div class="relative my-1 text-center">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t-2 border-dashed border-slate-300"></div>
            </div>
            <div class="relative inline-flex items-center gap-1.5 bg-slate-100 border border-slate-300 text-slate-700 px-3 py-0.5 rounded-full text-[8px] font-extrabold tracking-wide">
                <span class="text-indigo-500">✂️</span>
                <span class="font-mono text-indigo-900 font-black">TEAR LINE 2</span>
                <span class="text-slate-300">|</span>
                <span class="text-slate-700 font-bold">মার্চেন্ট / শপ কপি আলাদা করুন</span>
            </div>
        </div>


        {{-- ══════════════════════════════════════════════════════════════
             PART 3: MERCHANT COPY (STORE / SELLER AUDIT SLIP)
        ══════════════════════════════════════════════════════════════ --}}
        <div class="card-box merchant-card">
            
            <!-- Merchant Header -->
            <div class="flex justify-between items-center border-b border-indigo-200 pb-1.5 mb-2">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-indigo-600 text-white font-black rounded flex items-center justify-center text-xs shadow-xs">
                        <i class="fas fa-store"></i>
                    </div>
                    <div>
                        <h2 class="text-xs font-black text-slate-900 leading-none">{{ $siteName }} - Merchant Audit Slip</h2>
                        <span class="inline-block text-[8px] font-black uppercase tracking-widest bg-indigo-100 text-indigo-800 px-1.5 rounded border border-indigo-200">
                            Merchant / Seller Copy (মার্চেন্ট কপি)
                        </span>
                    </div>
                </div>

                <div class="text-right">
                    <span class="text-[9px] font-bold text-slate-500 font-mono">Order #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                    <p class="text-[8px] text-slate-400 font-medium"><i class="fas fa-clock text-[7px] mr-0.5"></i> Printed: {{ now()->format('d M Y, h:i A') }}</p>
                </div>
            </div>

            <!-- Merchant Store Details & Item Breakdown Grid -->
            <div class="grid grid-cols-3 gap-2 items-center text-[10px]">
                <!-- Store & Customer Summary -->
                <div class="col-span-2 p-2 bg-indigo-50/60 border border-indigo-100 rounded-lg space-y-0.5">
                    @php
                        $merchantNames = [];
                        foreach($order->items as $it) {
                            if($it->product && $it->product->owner && $it->product->owner->merchant) {
                                $merchantNames[] = $it->product->owner->merchant->shop_name;
                            }
                        }
                        $merchantNames = array_unique($merchantNames);
                    @endphp
                    <div class="flex justify-between items-center">
                        <span class="text-[8px] font-black text-indigo-500 uppercase tracking-widest">Store / Seller:</span>
                        <span class="font-extrabold text-indigo-900 text-xs">{{ count($merchantNames) > 0 ? implode(', ', $merchantNames) : 'Main Store' }}</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-700 font-medium">
                        <span>Customer Name: <strong class="text-slate-900">{{ $recipientName }}</strong></span>
                        <span>Phone: <strong class="text-slate-900 font-mono">{{ $order->phone }}</strong></span>
                    </div>
                </div>

                <!-- Settlement Summary -->
                <div class="p-2 bg-slate-50 border border-slate-200 rounded-lg text-center space-y-0.5">
                    <span class="text-[7px] font-black text-slate-400 uppercase tracking-widest block">Settlement Amount</span>
                    <div class="text-sm font-black font-mono text-indigo-700">৳{{ number_format($itemsSubtotal, 2) }}</div>
                    <span class="text-[7px] font-bold text-slate-500 uppercase block">(Excl. Delivery)</span>
                </div>
            </div>

            <!-- Items List -->
            <div class="mt-2 pt-1.5 border-t border-slate-200 flex justify-between items-center text-[10px] text-slate-700 font-medium">
                <div>
                    <strong>Items ({{ $order->items->sum('quantity') }}):</strong>
                    @foreach($order->items as $item)
                        <span class="ml-1 font-bold text-slate-900">• {{ $item->product ? $item->product->name : 'Item' }} (x{{ $item->quantity }})</span>
                    @endforeach
                </div>
                <div class="text-slate-400 text-[8px] font-bold uppercase">Keep for Merchant Record Audit</div>
            </div>

        </div>

    </div>

    <script>
        // Automatically trigger print dialog when invoice page loads
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 350);
        });
    </script>
</body>
</html>
