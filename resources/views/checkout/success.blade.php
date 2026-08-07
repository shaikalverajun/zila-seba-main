@extends('layouts.app')

@section('title', 'Order Successful - Invoice #' . $order->id)

@section('content')
<div class="min-h-screen bg-slate-50 py-10 print:bg-white print:py-0 font-sans">
    <div class="container mx-auto px-4 max-w-4xl">
        
        <!-- Success Banner (Hidden in Print) -->
        <div class="bg-emerald-50 border border-emerald-100 rounded-3xl p-8 text-center mb-8 shadow-sm print:hidden">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-800 mb-2">Order Placed Successfully!</h1>
            <p class="text-slate-600 max-w-lg mx-auto">Thank you for your purchase. We've received your order and are getting it ready. You will receive an update shortly.</p>
            
            <div class="mt-8 flex items-center justify-center gap-4">
                <button onclick="downloadInvoice()" id="download-btn" class="px-6 py-3 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl shadow-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download PDF Invoice
                </button>
                <a href="/zila-hat" class="px-6 py-3 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl shadow-sm hover:bg-slate-50 transition-all">
                    Continue Shopping
                </a>
            </div>
        </div>

        <!-- Printable Invoice -->
        <div id="invoice-box" class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 sm:p-12 print:shadow-none print:border-none print:p-0">
            
            <!-- Invoice Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-200 pb-8 mb-8">
                <div class="flex items-center gap-3">
                    @if(\App\Models\Setting::get('site_logo'))
                        <img src="{{ Storage::url(\App\Models\Setting::get('site_logo')) }}" alt="Zila Seba Logo" class="h-10 sm:h-12 w-auto object-contain">
                    @endif
                    <div>
                        <h2 class="text-3xl font-black text-[#00a859] tracking-tight mb-1">{{ \App\Models\Setting::get('site_name', 'ZILA SEBA BD') }}</h2>
                        <p class="text-xs text-slate-500 uppercase tracking-widest font-bold">Premium Marketplace</p>
                    </div>
                </div>
                <div class="mt-6 sm:mt-0 text-left sm:text-right">
                    <h3 class="text-2xl font-bold text-slate-800">INVOICE</h3>
                    <p class="text-sm font-bold text-slate-500 mt-1">#ORD-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $order->created_at->format('F d, Y h:i A') }}</p>
                </div>
            </div>

            <!-- Customer & Payment Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-10 mb-10">
                <div>
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Billed To</h4>
                    <p class="text-lg font-bold text-slate-800">{{ str_replace('Customer: ', '', $order->notes ?? 'Customer') }}</p>
                    <p class="text-sm text-slate-600 mt-1 font-medium">{{ $order->phone }}</p>
                    <p class="text-sm text-slate-600 mt-1 font-medium max-w-xs leading-relaxed">{{ $order->shipping_address }}</p>
                </div>
                <div>
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Payment Info</h4>
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 print:bg-transparent print:border-slate-200">
                        <div class="grid grid-cols-2 gap-y-3 text-sm">
                            <span class="text-slate-500">Method:</span>
                            <span class="font-bold text-slate-800 uppercase">{{ $order->payment_method }}</span>
                            
                            <span class="text-slate-500">Status:</span>
                            <span class="font-bold {{ $order->payment_status === 'pending' ? 'text-amber-600' : 'text-emerald-600' }} uppercase">
                                {{ $order->payment_status }}
                            </span>

                            <span class="text-slate-500">Order Date:</span>
                            <span class="font-bold text-slate-800">{{ $order->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-slate-800">
                            <th class="py-4 px-2 text-xs font-black text-slate-800 uppercase tracking-widest w-1/2">Item Description</th>
                            <th class="py-4 px-2 text-xs font-black text-slate-800 uppercase tracking-widest text-center">Qty</th>
                            <th class="py-4 px-2 text-xs font-black text-slate-800 uppercase tracking-widest text-right">Unit Price</th>
                            <th class="py-4 px-2 text-xs font-black text-slate-800 uppercase tracking-widest text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="py-5 px-2">
                                <p class="text-sm font-bold text-slate-800">{{ $item->product->name }}</p>
                                @if($item->variant)
                                    <p class="text-xs text-slate-500 mt-1">{{ implode(' / ', $item->variant->attributes ?? []) }}</p>
                                @endif
                            </td>
                            <td class="py-5 px-2 text-sm font-bold text-slate-600 text-center">{{ $item->quantity }}</td>
                            <td class="py-5 px-2 text-sm font-bold text-slate-600 text-right">{{ number_format($item->price, 0) }} ৳</td>
                            <td class="py-5 px-2 text-sm font-bold text-slate-800 text-right">{{ number_format($item->price * $item->quantity, 0) }} ৳</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="flex justify-end mt-8">
                <div class="w-full sm:w-1/2 md:w-1/3 space-y-4">
                    @php
                        $subtotal = $order->items->sum(fn($item) => $item->price * $item->quantity);
                        $shipping = max(0, $order->total_amount - $subtotal);
                    @endphp
                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Subtotal</span>
                        <span class="font-bold">{{ number_format($subtotal, 0) }} ৳</span>
                    </div>
                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Delivery Charge</span>
                        <span class="font-bold">{{ number_format($shipping, 0) }} ৳</span>
                    </div>
                    <div class="border-t-2 border-slate-800 pt-4 flex justify-between items-center">
                        <span class="text-sm font-black text-slate-800 uppercase tracking-widest">Grand Total</span>
                        <span class="text-2xl font-black text-[#00a859]">{{ number_format($order->total_amount, 0) }} ৳</span>
                    </div>
                </div>
            </div>

            <!-- Footer Notes -->
            <div class="mt-16 pt-8 border-t border-slate-200 text-center">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Thank you for shopping with Zila Seba!</p>
                <p class="text-[10px] text-slate-400 mt-2">If you have any questions concerning this invoice, contact our support team.</p>
            </div>
            
        </div>
    </div>
</div>

@section('scripts')
<!-- html2pdf Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    function downloadInvoice() {
        const btn = document.getElementById('download-btn');
        const originalText = btn.innerHTML;
        
        btn.innerHTML = `
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Generating PDF...`;
        btn.disabled = true;

        const element = document.getElementById('invoice-box');
        
        // Temporarily style for PDF explicitly
        element.classList.remove('shadow-sm', 'border', 'border-slate-200');
        
        const opt = {
            margin:       0.3,
            filename:     'Invoice_ORD-{{ str_pad($order->id, 6, "0", STR_PAD_LEFT) }}.pdf',
            image:        { type: 'jpeg', quality: 1 },
            html2canvas:  { scale: 2, useCORS: true, letterRendering: true },
            jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(element).save().then(() => {
            element.classList.add('shadow-sm', 'border', 'border-slate-200');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
</script>
@endsection
@endsection
