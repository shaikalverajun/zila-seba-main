@extends('layouts.app')

@section('title', 'Secure Checkout - Zila Seba')

@section('content')
<div class="min-h-screen bg-slate-50 py-10" x-data="{ 
    paymentMethod: 'cod', 
    isSubmitting: false,
    shipping: {{ $shipping }},
    subtotal: {{ $total }},
    get total() { return this.subtotal + this.shipping; },
    divisions: [],
    districts: [],
    upazilas: [],
    selectedDivisionId: '',
    selectedDivisionName: '',
    selectedDistrictId: '',
    selectedDistrictName: '',
    selectedUpazilaId: '',
    selectedUpazilaName: '',
    houseRoadDetails: '',
    loadingDivisions: false,
    loadingDistricts: false,
    loadingUpazilas: false,
    init() {
        this.fetchDivisions();
    },
    fetchDivisions() {
        this.loadingDivisions = true;
        fetch('/api/divisions')
            .then(res => res.json())
            .then(data => {
                this.divisions = data;
                this.loadingDivisions = false;
            })
            .catch(err => {
                console.error(err);
                this.loadingDivisions = false;
            });
    },
    onDivisionChange() {
        const div = this.divisions.find(d => d.id == this.selectedDivisionId);
        this.selectedDivisionName = div ? div.name : '';
        this.selectedDistrictId = '';
        this.selectedDistrictName = '';
        this.selectedUpazilaId = '';
        this.selectedUpazilaName = '';
        this.districts = [];
        this.upazilas = [];
        this.updateFullAddress();
        
        if (this.selectedDivisionId) {
            this.loadingDistricts = true;
            fetch(`/api/districts/${this.selectedDivisionId}`)
                .then(res => res.json())
                .then(data => {
                    this.districts = data;
                    this.loadingDistricts = false;
                })
                .catch(err => {
                    console.error(err);
                    this.loadingDistricts = false;
                });
        }
    },
    onDistrictChange() {
        const dist = this.districts.find(d => d.id == this.selectedDistrictId);
        this.selectedDistrictName = dist ? dist.name : '';
        this.selectedUpazilaId = '';
        this.selectedUpazilaName = '';
        this.upazilas = [];
        this.updateFullAddress();
        
        if (this.selectedDistrictId) {
            this.loadingUpazilas = true;
            fetch(`/api/upazilas/${this.selectedDistrictId}`)
                .then(res => res.json())
                .then(data => {
                    this.upazilas = data;
                    this.loadingUpazilas = false;
                })
                .catch(err => {
                    console.error(err);
                    this.loadingUpazilas = false;
                });
        }
    },
    onUpazilaChange() {
        const upz = this.upazilas.find(u => u.id == this.selectedUpazilaId);
        this.selectedUpazilaName = upz ? upz.name : '';
        this.updateFullAddress();
    },
    updateFullAddress() {
        let addressParts = [];
        if (this.houseRoadDetails.trim()) {
            addressParts.push(this.houseRoadDetails.trim());
        }
        if (this.selectedUpazilaName) {
            addressParts.push(this.selectedUpazilaName);
        }
        if (this.selectedDistrictName) {
            addressParts.push(this.selectedDistrictName);
        }
        if (this.selectedDivisionName) {
            addressParts.push(this.selectedDivisionName);
        }
        const fullAddress = addressParts.join(', ');
        const textarea = document.getElementById('shipping_address_textarea');
        if (textarea) {
            textarea.value = fullAddress;
        }
    }
}">
    <div class="container mx-auto px-4 max-w-6xl">
        
        <!-- Header -->
        <div class="flex items-center space-x-3 mb-8">
            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Secure Checkout</h1>
                <p class="text-sm text-slate-500">Complete your order safely</p>
            </div>
        </div>

        <form action="/checkout" method="POST" @submit="isSubmitting = true" class="flex flex-col lg:flex-row gap-8">
            @csrf
            
            <!-- Left Column: Forms -->
            <div class="lg:w-2/3 space-y-6">
                
                <!-- Shipping Information -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-slate-800 text-white flex items-center justify-center text-xs font-bold">1</span>
                        <h2 class="text-lg font-bold text-slate-800">Shipping Information</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-600 uppercase">Full Name</label>
                                <input type="text" name="customer_name" required value="{{ auth()->user()?->name }}" 
                                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary transition shadow-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-600 uppercase">Phone Number</label>
                                <input type="text" name="customer_phone" required value="{{ auth()->user()?->phone }}" 
                                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary transition shadow-sm">
                            </div>
                        </div>

                        <!-- Division -> District -> Upazila cascading dropdowns -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-600 uppercase">Division</label>
                                <select x-model="selectedDivisionId" @change="onDivisionChange()" required
                                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary transition shadow-sm">
                                    <option value="">Select Division</option>
                                    <template x-for="div in divisions" :key="div.id">
                                        <option :value="div.id" x-text="div.name"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-600 uppercase">District / City</label>
                                <select x-model="selectedDistrictId" @change="onDistrictChange()" :disabled="!selectedDivisionId" required
                                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                    <option value="">Select District</option>
                                    <template x-for="dist in districts" :key="dist.id">
                                        <option :value="dist.id" x-text="dist.name"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-600 uppercase">Upazila / Thana</label>
                                <select x-model="selectedUpazilaId" @change="onUpazilaChange()" :disabled="!selectedDistrictId" required
                                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                    <option value="">Select Upazila</option>
                                    <template x-for="upz in upazilas" :key="upz.id">
                                        <option :value="upz.id" x-text="upz.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase">House / Road / Flat Details</label>
                            <input type="text" x-model="houseRoadDetails" @input="updateFullAddress()" placeholder="e.g. House 12, Road 5, Sector 3" required
                                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary transition shadow-sm">
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase">Order Notes (Optional)</label>
                            <textarea name="notes" placeholder="Any instructions for delivery, e.g. special directions, delivery time..." rows="3"
                                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary transition shadow-sm"></textarea>
                        </div>

                        <!-- Hidden Inputs to submit location fields to backend -->
                        <input type="hidden" name="division_id" :value="selectedDivisionId">
                        <input type="hidden" name="division_name" :value="selectedDivisionName">
                        <input type="hidden" name="district_id" :value="selectedDistrictId">
                        <input type="hidden" name="district_name" :value="selectedDistrictName">
                        <input type="hidden" name="upazila_id" :value="selectedUpazilaId">
                        <input type="hidden" name="upazila_name" :value="selectedUpazilaName">

                        <textarea id="shipping_address_textarea" name="shipping_address" style="display:none;" required></textarea>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-slate-800 text-white flex items-center justify-center text-xs font-bold">2</span>
                        <h2 class="text-lg font-bold text-slate-800">Select Payment Method</h2>
                    </div>
                    
                    <div class="p-6">
                        <input type="hidden" name="payment_method" x-model="paymentMethod">
                        
                        <div class="space-y-4">
                            <div class="relative p-5 rounded-2xl border-2 border-primary bg-primary/5 flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800">Cash on Delivery (COD)</h4>
                                    <p class="text-xs text-slate-500">Pay with cash when your order is delivered to your door.</p>
                                </div>
                                <div class="absolute top-5 right-5 text-primary">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Right Column: Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 sticky top-24 overflow-hidden flex flex-col">
                    <div class="p-6 bg-slate-50 border-b border-slate-200">
                        <h2 class="text-lg font-bold text-slate-800">Order Summary</h2>
                    </div>
                    
                    <div class="p-6 space-y-6 flex-grow">
                        <!-- Items -->
                        <div class="space-y-4 max-h-48 overflow-y-auto no-scrollbar">
                            @foreach($cart as $item)
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-grow">
                                        <h4 class="text-sm font-bold text-slate-700 leading-tight">{{ $item['name'] }}</h4>
                                        <p class="text-xs text-slate-500 mt-1">Qty: <span class="font-bold">{{ $item['quantity'] }}</span></p>
                                    </div>
                                    <span class="font-bold text-slate-800 text-sm whitespace-nowrap">{{ number_format($item['price'] * $item['quantity'], 0) }} ৳</span>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="h-px bg-slate-200"></div>

                        <!-- Pricing Breakdown -->
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal</span>
                                <span class="font-bold" x-text="new Intl.NumberFormat('en-IN').format(subtotal) + ' ৳'">{{ number_format($total, 0) }} ৳</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Delivery Charge</span>
                                <span class="font-bold text-emerald-600" x-text="new Intl.NumberFormat('en-IN').format(shipping) + ' ৳'">{{ $shipping }} ৳</span>
                            </div>
                        </div>

                        <div class="h-px bg-slate-200 border-dashed border-b"></div>

                        <div class="flex justify-between items-center pt-2">
                            <span class="text-lg font-bold text-slate-800">Total</span>
                            <span class="text-2xl font-black text-primary" x-text="new Intl.NumberFormat('en-IN').format(total) + ' ৳'">{{ number_format($total + $shipping, 0) }} ৳</span>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 flex items-center justify-between mt-4">
                            <span class="text-xs font-bold text-slate-500 uppercase">Paying via</span>
                            <span class="text-xs font-black text-slate-800 uppercase bg-white px-2 py-1 rounded shadow-sm" x-text="paymentMethod"></span>
                        </div>

                    </div>

                    <!-- Submit Button -->
                    <div class="p-6 bg-slate-50 border-t border-slate-200">
                        <button type="submit" 
                                :disabled="isSubmitting"
                                class="w-full bg-primary hover:bg-secondary text-white py-4 rounded-xl font-bold text-lg transition-all shadow-lg shadow-primary/30 flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed group relative overflow-hidden">
                            <span x-show="!isSubmitting" class="relative z-10 flex items-center gap-2">
                                Confirm Order
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </span>
                            <span x-show="isSubmitting" class="relative z-10 flex items-center gap-2">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Processing securely...
                            </span>
                        </button>
                        <p class="text-[10px] text-center text-slate-400 mt-4 flex items-center justify-center gap-1">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            Your connection is SSL encrypted and 100% secure
                        </p>
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</div>
@endsection
