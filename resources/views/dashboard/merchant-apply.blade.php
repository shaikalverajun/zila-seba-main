@extends('layouts.dashboard')

@section('title', 'Become a Merchant - Zila Hat')

@section('dashboard_content')
<style>
    @keyframes slideInUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    
    .animate-slide-up {
        opacity: 0;
        animation: slideInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Accordion transitions */
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.25s ease-out, padding 0.25s ease-out;
    }

    .faq-item.active .faq-answer {
        max-height: 150px;
        padding-top: 10px;
    }

    .faq-item .faq-icon {
        transition: transform 0.25s ease;
    }

    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }
</style>

<div class="max-w-6xl mx-auto space-y-4" x-data="{
    // Form tracking for dynamic percentage
    shopName: '{{ old('shop_name') }}',
    ownerName: '{{ old('owner_name') }}',
    phone: '{{ old('shop_phone') }}',
    nid: '{{ old('nid_number') }}',
    address: '{{ old('shop_address') }}',
    categorySelected: '{{ old('product_category_id') }}',
    agreeChecked: false,
    activeFaq: null,
    
    get progressPercentage() {
        let score = 20; // Base percentage
        if (this.shopName) score += 15;
        if (this.ownerName) score += 15;
        if (this.phone) score += 15;
        if (this.nid) score += 15;
        if (this.address) score += 10;
        if (this.agreeChecked) score += 10;
        return score;
    }
}">
    

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-6 rounded-2xl border border-red-100 animate-slide-up">
            <h4 class="font-extrabold mb-2 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> Please fix the following errors:
            </h4>
            <ul class="list-disc pl-5 space-y-1 text-xs font-semibold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($existingMerchant)
        <!-- Existing Status Display -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-800 p-10 text-center max-w-2xl mx-auto animate-slide-up">
            @if($existingMerchant->verification_status === 'pending')
                <div class="w-20 h-20 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-500 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-slate-800 dark:text-white mb-3">Application Pending Review</h2>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed max-w-md mx-auto">Your application to become a Zila Hat Merchant has been received and is currently under review by our team. We will notify you once it is approved (usually within 24-48 hours).</p>
            @elseif($existingMerchant->verification_status === 'verified')
                <div class="w-20 h-20 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-slate-800 dark:text-white mb-3">You are a Verified Merchant!</h2>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">Congratulations! Your merchant account is active. You can now list and sell products on Zila Hat.</p>
                <a href="/merchant" class="inline-block bg-primary text-white font-extrabold text-sm py-3.5 px-8 rounded-xl shadow-md shadow-primary/20 hover:bg-emerald-700 transition">Go to Merchant Panel</a>
            @else
                <div class="w-20 h-20 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-500 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-slate-800 dark:text-white mb-3">Application Rejected</h2>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">Unfortunately, your application was not approved. Please contact support for more details.</p>
            @endif
        </div>
    @else
        <!-- Header Banner Card with Digital Storefront Vector -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden animate-slide-up">
            <div class="flex-1 space-y-4 text-left z-10">
                <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight leading-none">
                    Apply as Zila Hat Merchant
                </h1>
                <p class="text-slate-500 text-xs sm:text-sm font-semibold leading-relaxed max-w-xl">
                    Start selling your products on our premium marketplace and reach thousands of local customers in your district.
                </p>
            </div>
            <!-- Storefront Image -->
            <div class="w-full md:w-[280px] h-44 md:h-48 flex-shrink-0 flex items-center justify-center relative overflow-hidden">
                <img src="{{ asset('images/merchant-apply-hero.png') }}" alt="Storefront Illustration" class="h-full w-full object-contain drop-shadow-sm">
            </div>
        </div>

        <!-- 5-Step Process Progress timeline bar -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 p-5 shadow-sm flex items-center justify-between overflow-x-auto scrollbar-none pb-4 flex-nowrap animate-slide-up no-print">
            <!-- Step 1 -->
            <div class="flex flex-col items-center text-center flex-shrink-0 w-24">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-black transition-all duration-300 border"
                     :class="shopName ? 'bg-emerald-500 border-emerald-500 text-white shadow-md shadow-emerald-500/15' : 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-600/20 scale-110 ring-4 ring-blue-500/10'">
                    <template x-if="shopName">
                        <i class="fas fa-check text-xs"></i>
                    </template>
                    <template x-if="!shopName">
                        <span>1</span>
                    </template>
                </div>
                <span class="text-[10px] font-black mt-2.5 transition-colors duration-300"
                      :class="shopName ? 'text-emerald-600' : 'text-blue-600'">Business Info</span>
            </div>
            <div class="flex-1 h-0.5 mx-2 self-center mt-[-18px] min-w-[20px] transition-colors duration-300"
                 :class="shopName ? 'bg-emerald-500' : 'bg-slate-100 dark:bg-slate-800'"></div>
            
            <!-- Step 2 -->
            <div class="flex flex-col items-center text-center flex-shrink-0 w-24">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-black transition-all duration-300 border"
                     :class="(ownerName && phone) ? 'bg-emerald-500 border-emerald-500 text-white shadow-md shadow-emerald-500/15' : (shopName ? 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-600/20 scale-110 ring-4 ring-blue-500/10' : 'bg-slate-50 border-slate-200 text-slate-400 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-500')">
                    <template x-if="ownerName && phone">
                        <i class="fas fa-check text-xs"></i>
                    </template>
                    <template x-if="shopName && !(ownerName && phone)">
                        <span>2</span>
                    </template>
                    <template x-if="!shopName">
                        <i class="fas fa-user text-xs"></i>
                    </template>
                </div>
                <span class="text-[10px] font-black mt-2.5 transition-colors duration-300"
                      :class="(ownerName && phone) ? 'text-emerald-600' : (shopName ? 'text-blue-600' : 'text-slate-400 dark:text-slate-500')">Contact Info</span>
            </div>
            <div class="flex-1 h-0.5 mx-2 self-center mt-[-18px] min-w-[20px] transition-colors duration-300"
                 :class="(ownerName && phone) ? 'bg-emerald-500' : 'bg-slate-100 dark:bg-slate-800'"></div>

            <!-- Step 3 -->
            <div class="flex flex-col items-center text-center flex-shrink-0 w-24">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-black transition-all duration-300 border"
                     :class="nid ? 'bg-emerald-500 border-emerald-500 text-white shadow-md shadow-emerald-500/15' : ((ownerName && phone) ? 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-600/20 scale-110 ring-4 ring-blue-500/10' : 'bg-slate-50 border-slate-200 text-slate-400 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-500')">
                    <template x-if="nid">
                        <i class="fas fa-check text-xs"></i>
                    </template>
                    <template x-if="(ownerName && phone) && !nid">
                        <span>3</span>
                    </template>
                    <template x-if="!(ownerName && phone)">
                        <i class="fas fa-shield-alt text-xs"></i>
                    </template>
                </div>
                <span class="text-[10px] font-black mt-2.5 transition-colors duration-300"
                      :class="nid ? 'text-emerald-600' : ((ownerName && phone) ? 'text-blue-600' : 'text-slate-400 dark:text-slate-500')">Verification</span>
            </div>
            <div class="flex-1 h-0.5 mx-2 self-center mt-[-18px] min-w-[20px] transition-colors duration-300"
                 :class="nid ? 'bg-emerald-500' : 'bg-slate-100 dark:bg-slate-800'"></div>

            <!-- Step 4 -->
            <div class="flex flex-col items-center text-center flex-shrink-0 w-24">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-black transition-all duration-300 border"
                     :class="agreeChecked ? 'bg-emerald-500 border-emerald-500 text-white shadow-md shadow-emerald-500/15' : (nid ? 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-600/20 scale-110 ring-4 ring-blue-500/10' : 'bg-slate-50 border-slate-200 text-slate-400 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-500')">
                    <template x-if="agreeChecked">
                        <i class="fas fa-check text-xs"></i>
                    </template>
                    <template x-if="nid && !agreeChecked">
                        <span>4</span>
                    </template>
                    <template x-if="!nid">
                        <i class="fas fa-file-contract text-xs"></i>
                    </template>
                </div>
                <span class="text-[10px] font-black mt-2.5 transition-colors duration-300"
                      :class="agreeChecked ? 'text-emerald-600' : (nid ? 'text-blue-600' : 'text-slate-400 dark:text-slate-500')">Policies</span>
            </div>
            <div class="flex-1 h-0.5 mx-2 self-center mt-[-18px] min-w-[20px] transition-colors duration-300"
                 :class="agreeChecked ? 'bg-emerald-500' : 'bg-slate-100 dark:bg-slate-800'"></div>

            <!-- Step 5 -->
            <div class="flex flex-col items-center text-center flex-shrink-0 w-24">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-black transition-all duration-300 border"
                     :class="agreeChecked ? 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-600/20 scale-110 ring-4 ring-blue-500/10' : 'bg-slate-50 border-slate-200 text-slate-400 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-500'">
                    <i class="fas fa-lock text-[10px]" :class="agreeChecked ? 'text-white' : 'text-slate-400 dark:text-slate-500'"></i>
                </div>
                <span class="text-[10px] font-black mt-2.5 transition-colors duration-300"
                      :class="agreeChecked ? 'text-blue-600' : 'text-slate-400 dark:text-slate-500'">Submit</span>
            </div>
        </div>

        <!-- Splitting Columns Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
            
            <!-- Left Side Forms (70% column span) -->
            <div class="lg:col-span-2 space-y-4">
                <form action="/merchant/apply" method="POST" enctype="multipart/form-data" class="space-y-4"
                      x-data="{ 
                        division: '', 
                        districts: [], 
                        upazilas: [],
                        async fetchDistricts(divId) {
                            if(!divId) { this.districts = []; this.upazilas = []; return; }
                            const res = await fetch('/api/districts/' + divId);
                            this.districts = await res.json();
                            this.upazilas = [];
                        },
                        async fetchUpazilas(distId) {
                            if(!distId) { this.upazilas = []; return; }
                            const res = await fetch('/api/upazilas/' + distId);
                            this.upazilas = await res.json();
                        }
                      }">
                    @csrf

                    <!-- Card 1. Business Information -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 p-6 space-y-5 shadow-sm">
                        <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3.5 border-b border-slate-50 dark:border-slate-800">
                            <i class="fas fa-store text-blue-500"></i> Business Information
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Business / Shop Name <span class="text-red-500">*</span></label>
                                <input type="text" name="shop_name" value="{{ old('shop_name') }}" required placeholder="e.g. Karim Organic Farm" x-model="shopName"
                                       class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Email Address (Optional)</label>
                                <input type="email" name="shop_email" value="{{ old('shop_email') }}" placeholder="shop@example.com"
                                       class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm">
                            </div>
                        </div>

                        <!-- Product Category custom selection -->
                        <div class="space-y-2" x-data="{
                            search: '',
                            isOpen: false,
                            isOther: false,
                            categories: {{ $categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->toJson() }},
                            selectedId: '{{ old('product_category_id') }}',
                            suggestedCategory: '{{ old('suggested_category') }}',
                            
                            init() {
                                if (this.selectedId) {
                                    const cat = this.categories.find(c => c.id == this.selectedId);
                                    if (cat) this.search = cat.name;
                                } else if (this.suggestedCategory) {
                                    this.search = 'Other / Suggest a new category';
                                    this.isOther = true;
                                }
                            },
                            
                            get filteredCategories() {
                                if (!this.search || this.isOther) return this.categories;
                                return this.categories.filter(c => c.name.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            
                            get exactMatch() {
                                if (this.isOther) return true;
                                return this.categories.some(c => c.name.toLowerCase() === this.search.trim().toLowerCase());
                            },
                            
                            selectCategory(id, name) {
                                this.selectedId = id;
                                categorySelected = id;
                                this.suggestedCategory = '';
                                this.search = name;
                                this.isOther = false;
                                this.isOpen = false;
                            },
                            
                            selectOther() {
                                this.selectedId = '';
                                categorySelected = '';
                                this.suggestedCategory = '';
                                this.search = 'Other / Suggest a new category';
                                this.isOther = true;
                                this.isOpen = false;
                            },
                            
                            suggestNewCategory() {
                                if (!this.search.trim()) return;
                                this.suggestedCategory = this.search.trim();
                                this.selectedId = '';
                                categorySelected = '';
                                this.isOther = true;
                                this.search = 'Other / Suggest a new category';
                                this.isOpen = false;
                            },

                            clearSelection() {
                                this.selectedId = '';
                                categorySelected = '';
                                this.suggestedCategory = '';
                                this.search = '';
                                this.isOther = false;
                            },

                            syncInputs() {
                                const trimmed = this.search.trim();
                                if (!trimmed) {
                                    this.selectedId = '';
                                    categorySelected = '';
                                    this.suggestedCategory = '';
                                    return;
                                }
                                
                                const match = this.categories.find(c => c.name.toLowerCase() === trimmed.toLowerCase());
                                if (match) {
                                    this.selectedId = match.id;
                                    categorySelected = match.id;
                                    this.suggestedCategory = '';
                                    this.isOther = false;
                                }
                            }
                        }" @click.away="isOpen = false">
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Product Category <span class="text-red-500">*</span></label>
                            
                            <input type="hidden" name="product_category_id" :value="selectedId">
                            <input type="hidden" name="suggested_category" :value="suggestedCategory">
                            
                            <div class="relative">
                                <div class="relative flex items-center">
                                    <input type="text" 
                                           x-model="search"
                                           @focus="isOpen = true"
                                           @input="syncInputs(); isOpen = true"
                                           placeholder="Search category or suggest a new one..."
                                           class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl pl-5 pr-12 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm"
                                           :required="!selectedId && !suggestedCategory"
                                           :readonly="isOther"
                                    >
                                    <div class="absolute right-4 flex items-center space-x-2">
                                        <button type="button" x-show="selectedId || suggestedCategory || search" @click="clearSelection()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                        <svg class="w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Selection indicator badge -->
                                <div x-show="selectedId || isOther" class="mt-2 flex items-center gap-1.5" style="display: none;">
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Selected:</span>
                                    <template x-if="selectedId">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-blue-600 border border-blue-100">
                                            <span x-text="categories.find(c => c.id == selectedId)?.name"></span>
                                        </span>
                                    </template>
                                    <template x-if="isOther">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-50 text-amber-600 border border-amber-100">
                                            <span>New: <span x-text="suggestedCategory || 'Enter category name below...'"></span></span>
                                        </span>
                                    </template>
                                </div>

                                <!-- Dropdown Panel -->
                                <div x-show="isOpen" class="absolute z-30 w-full mt-1.5 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-xl max-h-52 overflow-y-auto" style="display: none;">
                                    <ul class="py-1 text-xs text-slate-700 dark:text-slate-400">
                                        <template x-for="category in filteredCategories" :key="category.id">
                                            <li>
                                                <button type="button" @click="selectCategory(category.id, category.name)"
                                                        class="w-full text-left px-5 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-between font-bold"
                                                        :class="selectedId == category.id ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/20' : ''">
                                                    <span x-text="category.name"></span>
                                                </button>
                                            </li>
                                        </template>

                                        <template x-if="search.trim() && !exactMatch">
                                            <li class="border-t border-slate-100 dark:border-slate-800 mt-1 pt-1">
                                                <button type="button" @click="suggestNewCategory()"
                                                        class="w-full text-left px-5 py-3 hover:bg-amber-50 text-amber-600 flex items-center justify-between font-black">
                                                    <span>Suggest Category: "<span x-text="search.trim()"></span>"</span>
                                                    <span class="text-[9px] bg-amber-500/10 text-amber-700 px-2 py-0.5 rounded font-black tracking-wider uppercase">Suggest</span>
                                                </button>
                                            </li>
                                        </template>

                                        <li class="border-t border-slate-100 dark:border-slate-800 mt-1 pt-1">
                                            <button type="button" @click="selectOther()" class="w-full text-left px-5 py-3 hover:bg-amber-50 text-amber-600 flex items-center gap-1.5 font-black">
                                                <i class="fas fa-plus text-xs"></i> Other / Suggest a new category
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                                
                                <div x-show="isOther" class="mt-2 space-y-1" style="display: none;">
                                    <input type="text" placeholder="Enter new category name..." x-model="suggestedCategory"
                                           class="w-full bg-amber-500/5 border border-dashed border-amber-200 dark:border-amber-700 dark:text-slate-200 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-amber-500 transition">
                                </div>
                            </div>
                        </div>

                        <!-- Division/District/Upazila Row -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Division <span class="text-red-500">*</span></label>
                                <select name="division_id" required @change="fetchDistricts($event.target.value)"
                                        class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm appearance-none">
                                    <option value="">Select Division</option>
                                    @foreach($divisions as $division)
                                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">District <span class="text-red-500">*</span></label>
                                <select name="district_id" required @change="fetchUpazilas($event.target.value)"
                                        class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm appearance-none">
                                    <option value="">Select District</option>
                                    <template x-for="dist in districts" :key="dist.id">
                                        <option :value="dist.id" x-text="dist.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Upazila <span class="text-red-500">*</span></label>
                                <select name="upazila_id" required
                                        class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm appearance-none">
                                    <option value="">Select Upazila</option>
                                    <template x-for="upz in upazilas" :key="upz.id">
                                        <option :value="upz.id" x-text="upz.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Full Business Address <span class="text-red-500">*</span></label>
                            <textarea name="shop_address" rows="3" required placeholder="Detail shop location..." x-model="address"
                                      class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm">{{ old('shop_address') }}</textarea>
                        </div>
                    </div>

                    <!-- Card 2. Contact Information -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 p-6 space-y-5 shadow-sm">
                        <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3.5 border-b border-slate-50 dark:border-slate-800">
                            <i class="fas fa-user text-purple-500"></i> Contact Information
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Owner Name <span class="text-red-500">*</span></label>
                                <input type="text" name="owner_name" value="{{ old('owner_name') }}" required placeholder="Owner Full Name" x-model="ownerName"
                                       class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Mobile Number <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center">
                                    <div class="absolute left-4 flex items-center gap-2 pointer-events-none border-r border-slate-200 dark:border-slate-700 pr-3.5">
                                        <!-- Bangladesh flag SVG -->
                                        <svg class="w-5 h-3.5 rounded-sm shadow-sm" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="20" height="12" rx="0.5" fill="#006A4E"/>
                                            <circle cx="9" cy="6" r="4" fill="#F42A41"/>
                                        </svg>
                                        <span class="text-xs font-black text-slate-500 dark:text-slate-400">+88</span>
                                    </div>
                                    <input type="text" name="shop_phone" value="{{ old('shop_phone') }}" required placeholder="01XXXXXXXXX" x-model="phone"
                                           maxlength="11"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                           class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl pl-20 pr-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm">
                                </div>
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Email Address (Optional)</label>
                                <input type="email" name="owner_email" value="{{ old('owner_email') }}" placeholder="owner@example.com"
                                       class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Card 3. Verification -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 p-6 space-y-5 shadow-sm">
                        <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3.5 border-b border-slate-50 dark:border-slate-800">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.9L10 1.154l7.834 3.746A2 2 0 0119 6.753v5.334a10 10 0 01-9 9.927 10 10 0 01-9-9.927V6.753a2 2 0 011.166-1.853z" clip-rule="evenodd" />
                            </svg>
                            Verification
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">NID Number <span class="text-red-500">*</span></label>
                                <input type="text" name="nid_number" value="{{ old('nid_number') }}" required placeholder="1234567890" x-model="nid"
                                       class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm">
                            </div>

                            <!-- Custom styled upload inputs -->
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Trade License Photo (Optional)</label>
                                <div x-data="{ fileName: '' }" class="relative border border-dashed border-slate-200 hover:border-blue-500/30 transition rounded-2xl p-3 bg-[#f8fafc]/50 dark:bg-slate-800/10 flex items-center justify-between cursor-pointer">
                                    <input type="file" name="trade_license" class="absolute inset-0 opacity-0 cursor-pointer z-10" @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 w-full">
                                        <span class="inline-flex items-center justify-center bg-white text-blue-600 px-4 py-2.5 rounded-xl text-[11px] font-black border border-slate-200 hover:border-blue-500/50 shadow-sm transition-all duration-200 w-full sm:w-auto">
                                            <i class="fas fa-file-upload text-blue-600 text-sm mr-2"></i> Upload File
                                        </span>
                                        <template x-if="!fileName">
                                            <span class="text-xs text-slate-400 font-bold tracking-wide sm:text-right">JPEG, PNG or PDF</span>
                                        </template>
                                        <template x-if="fileName">
                                            <span class="text-xs text-emerald-600 font-extrabold tracking-wide flex items-center justify-center gap-1.5 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100 max-w-full sm:max-w-[180px] truncate" :title="fileName">
                                                <i class="fas fa-check-circle"></i> <span x-text="fileName" class="truncate"></span>
                                            </span>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">NID Front Photo <span class="text-red-500">*</span></label>
                                <div x-data="{ fileName: '' }" class="relative border border-dashed border-slate-200 hover:border-blue-500/30 transition rounded-2xl p-3 bg-[#f8fafc]/50 dark:bg-slate-800/10 flex items-center justify-between cursor-pointer">
                                    <input type="file" name="nid_front_image" required class="absolute inset-0 opacity-0 cursor-pointer z-10" @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 w-full">
                                        <span class="inline-flex items-center justify-center bg-white text-blue-600 px-4 py-2.5 rounded-xl text-[11px] font-black border border-slate-200 hover:border-blue-500/50 shadow-sm transition-all duration-200 w-full sm:w-auto">
                                            <i class="fas fa-file-upload text-blue-600 text-sm mr-2"></i> Upload File
                                        </span>
                                        <template x-if="!fileName">
                                            <span class="text-xs text-slate-400 font-bold tracking-wide sm:text-right">JPEG, PNG or PDF</span>
                                        </template>
                                        <template x-if="fileName">
                                            <span class="text-xs text-emerald-600 font-extrabold tracking-wide flex items-center justify-center gap-1.5 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100 max-w-full sm:max-w-[180px] truncate" :title="fileName">
                                                <i class="fas fa-check-circle"></i> <span x-text="fileName" class="truncate"></span>
                                            </span>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">NID Back Photo <span class="text-red-500">*</span></label>
                                <div x-data="{ fileName: '' }" class="relative border border-dashed border-slate-200 hover:border-blue-500/30 transition rounded-2xl p-3 bg-[#f8fafc]/50 dark:bg-slate-800/10 flex items-center justify-between cursor-pointer">
                                    <input type="file" name="nid_back_image" required class="absolute inset-0 opacity-0 cursor-pointer z-10" @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 w-full">
                                        <span class="inline-flex items-center justify-center bg-white text-blue-600 px-4 py-2.5 rounded-xl text-[11px] font-black border border-slate-200 hover:border-blue-500/50 shadow-sm transition-all duration-200 w-full sm:w-auto">
                                            <i class="fas fa-file-upload text-blue-600 text-sm mr-2"></i> Upload File
                                        </span>
                                        <template x-if="!fileName">
                                            <span class="text-xs text-slate-400 font-bold tracking-wide sm:text-right">JPEG, PNG or PDF</span>
                                        </template>
                                        <template x-if="fileName">
                                            <span class="text-xs text-emerald-600 font-extrabold tracking-wide flex items-center justify-center gap-1.5 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100 max-w-full sm:max-w-[180px] truncate" :title="fileName">
                                                <i class="fas fa-check-circle"></i> <span x-text="fileName" class="truncate"></span>
                                            </span>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4. Business Details -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 p-6 space-y-5 shadow-sm">
                        <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3.5 border-b border-slate-50 dark:border-slate-800">
                            <i class="fas fa-info-circle text-blue-500"></i> Business Details
                        </h3>
                        
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Business Description (Optional)</label>
                            <textarea name="shop_description" rows="3" placeholder="Tell us more about your business, what you sell, and your mission..."
                                      class="w-full bg-slate-50/50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 focus:border-blue-500 rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-1 focus:ring-blue-500/20 dark:text-slate-200 transition shadow-sm">{{ old('shop_description') }}</textarea>
                        </div>
                    </div>

                    <!-- Card 5. Terms & Conditions Agreement -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 p-6 space-y-5 shadow-sm">
                        <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3.5 border-b border-slate-50 dark:border-slate-800">
                            <i class="fas fa-clipboard-check text-indigo-500"></i> Terms &amp; Conditions Agreement
                        </h3>

                        <div class="space-y-4">
                            <label class="flex items-start space-x-3.5 cursor-pointer">
                                <input type="checkbox" name="agree_terms" required class="mt-1 w-5 h-5 text-blue-600 rounded border-slate-300 focus:ring-blue-500" x-model="agreeChecked">
                                <span class="text-slate-500 dark:text-slate-300 font-bold text-xs leading-relaxed">
                                    I agree that all information provided is correct, and I accept the <a href="/terms" target="_blank" class="text-blue-600 hover:underline">Terms of Service</a>, <a href="/privacy" target="_blank" class="text-blue-600 hover:underline">Privacy Policy</a>, and <a href="/p/refund-policy" target="_blank" class="text-blue-600 hover:underline">Return &amp; Refund Policy</a> of “Zila Hat”.
                                </span>
                            </label>
                        </div>
                    </div>



                    <!-- Submit Button -->
                    <div class="pt-2 no-print">
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 md:py-3.5 rounded-full font-black text-sm shadow-lg hover:bg-blue-700 shadow-blue-600/10 hover:shadow-blue-600/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fas fa-lock text-xs"></i> Submit Merchant Application
                        </button>
                        <p class="text-center text-[10px] font-semibold text-slate-400 mt-2.5">
                            We'll review your application and get back to you within 24–48 hours.
                        </p>
                    </div>
                </form>
            </div>

            <!-- Right Side Sidebar Info (30% column span) -->
            <div class="hidden lg:block space-y-4 lg:col-span-1 no-print">
                
                <!-- 1. Application Progress Card -->
                <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-5">
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest pb-3 border-b border-slate-50">
                        Application Progress
                    </h4>
                    
                    <div class="flex items-center gap-5">
                        <!-- Dynamic SVG Circular Gauge -->
                        <div class="relative w-16 h-16 flex-shrink-0">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                <circle cx="18" cy="18" r="16" fill="none" class="text-slate-100" stroke-width="3" stroke="currentColor"/>
                                <circle cx="18" cy="18" r="16" fill="none" class="text-blue-600 transition-all duration-500 ease-out" 
                                        stroke-width="3" stroke-linecap="round" stroke="currentColor"
                                        stroke-dasharray="100, 100" :stroke-dashoffset="100 - progressPercentage"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="text-xs font-black text-slate-800" x-text="progressPercentage + '%'"></span>
                            </div>
                        </div>
                        <div>
                            <h5 class="text-sm font-black text-slate-800">Complete</h5>
                            <p class="text-[10px] font-bold text-slate-400 mt-0.5" x-text="'Step ' + Math.ceil(progressPercentage / 20) + ' of 5'"></p>
                        </div>
                    </div>

                    <!-- Steps Checklist -->
                    <ul class="space-y-3 pt-2">
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-500">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center border text-[9px]"
                                  :class="shopName ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-slate-50 border-slate-200 text-slate-400'">
                                <i class="fas fa-check" x-show="shopName"></i>
                            </span>
                            <span :class="shopName ? 'text-slate-800' : ''">Business Information</span>
                        </li>
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-500">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center border text-[9px]"
                                  :class="ownerName && phone ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-slate-50 border-slate-200 text-slate-400'">
                                <i class="fas fa-check" x-show="ownerName && phone"></i>
                            </span>
                            <span :class="ownerName && phone ? 'text-slate-800' : ''">Contact Information</span>
                        </li>
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-500">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center border text-[9px]"
                                  :class="nid ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-slate-50 border-slate-200 text-slate-400'">
                                <i class="fas fa-check" x-show="nid"></i>
                            </span>
                            <span :class="nid ? 'text-slate-800' : ''">Verification</span>
                        </li>
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-500">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center border text-[9px]"
                                  :class="agreeChecked ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-slate-50 border-slate-200 text-slate-400'">
                                <i class="fas fa-check" x-show="agreeChecked"></i>
                            </span>
                            <span :class="agreeChecked ? 'text-slate-800' : ''">Policies &amp; Agreement</span>
                        </li>
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-500">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center border text-[9px] bg-slate-50 border-slate-200 text-slate-400">
                                <i class="fas fa-check" style="display: none;"></i>
                            </span>
                            <span>Submit Application</span>
                        </li>
                    </ul>
                </div>

                <!-- 2. Required Documents Card -->
                <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-4">
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest pb-3 border-b border-slate-50">
                        Required Documents
                    </h4>
                    
                    <ul class="space-y-3">
                        <li class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-600 flex items-center gap-2">
                                <i class="far fa-file-alt text-slate-400"></i> NID Front Photo
                            </span>
                            <span class="text-[9px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded font-black tracking-wider uppercase">Required</span>
                        </li>
                        <li class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-600 flex items-center gap-2">
                                <i class="far fa-file-alt text-slate-400"></i> NID Back Photo
                            </span>
                            <span class="text-[9px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded font-black tracking-wider uppercase">Required</span>
                        </li>
                        <li class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-600 flex items-center gap-2">
                                <i class="far fa-file-alt text-slate-400"></i> Trade License
                            </span>
                            <span class="text-[9px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded font-black tracking-wider uppercase">Optional</span>
                        </li>
                        <li class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-600 flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-slate-400"></i> Business Address
                            </span>
                            <span class="text-[9px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded font-black tracking-wider uppercase">Required</span>
                        </li>
                    </ul>
                </div>

                <!-- 3. Estimated Approval Time Card -->
                <div class="bg-emerald-50/70 border border-emerald-100 rounded-3xl p-5 shadow-sm flex items-center justify-between gap-4">
                    <div class="space-y-2 text-left">
                        <div class="flex items-center gap-2 text-emerald-800 text-xs font-black">
                            <i class="far fa-clock text-sm"></i> Estimated Approval Time
                        </div>
                        <h4 class="text-lg font-black text-emerald-950">24 – 48 Hours</h4>
                        <p class="text-[10px] font-semibold text-emerald-700 leading-relaxed">
                            We will review your application and notify you via email or SMS.
                        </p>
                    </div>
                    
                    <!-- Calendar Clock Illustration SVG -->
                    <svg class="w-14 h-14 text-emerald-600/70 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                        <circle cx="12" cy="16" r="4" fill="white" stroke="currentColor"/>
                        <polyline points="12 14 12 16 13.5 16"/>
                    </svg>
                </div>

                <!-- 4. Need Help? Card -->
                <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-4">
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest pb-3 border-b border-slate-50">
                        Need Help?
                    </h4>
                    <p class="text-[10px] font-semibold text-slate-500 leading-relaxed">
                        Our support team is ready to help you
                    </p>
                    
                    <ul class="space-y-3">
                        <li>
                            <a href="/help-center" class="flex items-center gap-3.5 p-3 rounded-2xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100 group">
                                <div class="w-8.5 h-8.5 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 text-sm group-hover:scale-105 transition-transform">
                                    <i class="far fa-comments"></i>
                                </div>
                                <div class="text-left">
                                    <h5 class="text-xs font-black text-slate-800">Live Chat</h5>
                                    <p class="text-[9px] font-bold text-slate-400 mt-0.5">Chat with us</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:support@zilaseba.bd" class="flex items-center gap-3.5 p-3 rounded-2xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100 group">
                                <div class="w-8.5 h-8.5 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 text-sm group-hover:scale-105 transition-transform">
                                    <i class="far fa-envelope"></i>
                                </div>
                                <div class="text-left">
                                    <h5 class="text-xs font-black text-slate-800">Email Support</h5>
                                    <p class="text-[9px] font-bold text-slate-400 mt-0.5">support@zilaseba.bd</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="tel:+8801234567890" class="flex items-center gap-3.5 p-3 rounded-2xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100 group">
                                <div class="w-8.5 h-8.5 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 text-sm group-hover:scale-105 transition-transform">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="text-left">
                                    <h5 class="text-xs font-black text-slate-800">Call Us</h5>
                                    <p class="text-[9px] font-bold text-slate-400 mt-0.5">+880 1234 567890</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="/help-center" class="flex items-center gap-3.5 p-3 rounded-2xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100 group">
                                <div class="w-8.5 h-8.5 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0 text-sm group-hover:scale-105 transition-transform">
                                    <i class="far fa-question-circle"></i>
                                </div>
                                <div class="text-left">
                                    <h5 class="text-xs font-black text-slate-800">Help Center</h5>
                                    <p class="text-[9px] font-bold text-slate-400 mt-0.5">Visit our Help Center</p>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

        </div>
    @endif
</div>
@endsection
