@extends('layouts.app')

@section('title', 'হেলিকপ্টার বুকিং - আকাশপথে প্রিমিয়াম যাত্রা | Zila Seba')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Outfit:wght@400;600;700;900&display=swap" rel="stylesheet">
<style>
    .heli-wizard {
        font-family: 'Outfit', 'Hind Siliguri', sans-serif;
        background-color: #f8fafc;
    }
    
    /* Input design matching the screenshot */
    .wiz-input {
        background-color: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
        transition: all 0.2s ease-in-out;
    }
    .wiz-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        outline: none !important;
    }
    .wiz-input::placeholder {
        color: #94a3b8 !important;
    }

    /* Steps navigation elements */
    .step-active-badge {
        background-color: #0f172a !important;
        color: #ffffff !important;
    }
    .step-active-label {
        color: #0f172a !important;
        font-weight: 700 !important;
    }

    /* Custom radio buttons styling for trip types */
    .trip-type-btn {
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .trip-type-btn.active {
        border-color: #0f172a;
        background-color: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    /* Smooth Slide & Fade Step Transitions */
    .step-pane {
        opacity: 0;
        transform: translateX(15px);
        transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1), transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .step-pane.active {
        opacity: 1;
        transform: translateX(0);
    }
</style>
@endsection

@section('content')
<div class="heli-wizard min-h-screen pt-16 sm:pt-24 pb-8 sm:pb-12 text-[#0f172a]">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
            <div>
                <h1 class="text-3xl font-black tracking-tight text-[#0f172a]">Book Your Helicopter</h1>
                <p class="text-slate-550 text-sm mt-1">Fast. Safe. Reliable.</p>
            </div>
            
            <!-- Hotline Card -->
            @php
                $heliPhone = trim(\App\Models\Setting::get('helicopter_phone_number', ''));
                if (empty($heliPhone)) {
                    $heliPhone = trim(\App\Models\Setting::get('support_phone_number', '')) 
                        ?: trim(\App\Models\Setting::get('support_phone', '')) 
                        ?: '01700962588';
                }
            @endphp
            <a href="tel:{{ $heliPhone }}" class="bg-gradient-to-r from-amber-50/90 to-orange-50/60 border border-amber-200/80 rounded-2xl p-3.5 flex items-center gap-3.5 shadow-sm md:w-auto w-full hover:-translate-y-0.5 hover:shadow-md hover:shadow-amber-500/10 transition-all duration-300 group">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center text-white shadow-sm shadow-amber-500/20 group-hover:scale-110 transition-transform duration-300">
                    <i class="fa-solid fa-headset text-sm"></i>
                </div>
                <div class="text-left">
                    <span class="text-[9px] text-amber-600 font-black block uppercase tracking-widest leading-none mb-1">Need Help?</span>
                    <span class="text-sm font-black text-[#0f172a] tracking-wide block">
                        {{ $heliPhone }}
                    </span>
                </div>
            </a>
        </div>

        <!-- 4-Step Progress Wizard Bar -->
        <div class="bg-white border border-slate-100 rounded-2xl p-3.5 mb-4 shadow-sm flex items-center justify-between overflow-x-auto whitespace-nowrap gap-4">
            <!-- Step 1: Route -->
            <div class="flex items-center gap-2.5">
                <div id="step-badge-1" class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-sm transition-all duration-300 step-active-badge">1</div>
                <span id="step-label-1" class="text-xs font-bold text-slate-800 step-active-label">Route</span>
            </div>
            <div class="w-8 md:w-16 border-t border-dashed border-slate-200"></div>

            <!-- Step 2: Details -->
            <div class="flex items-center gap-2.5">
                <div id="step-badge-2" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm transition-all duration-300">2</div>
                <span id="step-label-2" class="text-xs font-bold text-slate-400">Details</span>
            </div>
            <div class="w-8 md:w-16 border-t border-dashed border-slate-200"></div>

            <!-- Step 3: Passenger -->
            <div class="flex items-center gap-2.5">
                <div id="step-badge-3" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm transition-all duration-300">3</div>
                <span id="step-label-3" class="text-xs font-bold text-slate-400">Passenger</span>
            </div>
            <div class="w-8 md:w-16 border-t border-dashed border-slate-200"></div>

            <!-- Step 4: Confirm -->
            <div class="flex items-center gap-2.5">
                <div id="step-badge-4" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm transition-all duration-300">4</div>
                <span id="step-label-4" class="text-xs font-bold text-slate-400">Confirm</span>
            </div>
        </div>

        <!-- 2-Column Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ LEFT COLUMN: STEP WIZARD FORM ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
            <div class="lg:col-span-8 bg-white border border-slate-100 rounded-3xl p-5 sm:p-6 shadow-sm">
                
                <form id="bookingForm" onsubmit="submitBookingForm(event)" class="space-y-4">

                    <!-- STEP 1: Route, Date, Passengers & Hidden Helicopter -->
                    <div id="form-step-1" class="step-pane space-y-4 active">
                        
                        <!-- From & To Section -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">From - To</h3>
                            <div class="grid grid-cols-1 md:grid-cols-9 gap-4 items-center">
                                <div class="md:col-span-4 relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </span>
                                    <select name="pickup_select" id="pickup_select" onchange="handleLocationChange()" class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm appearance-none cursor-pointer">
                                        <option value="" disabled selected>Select departure location</option>
                                        <option value="Dhaka">Dhaka</option>
                                        <option value="Chittagong">Chittagong</option>
                                        <option value="Sylhet">Sylhet</option>
                                        <option value="Cox's Bazar">Cox's Bazar</option>
                                        <option value="Barisal">Barisal</option>
                                        <option value="Rajshahi">Rajshahi</option>
                                        <option value="Khulna">Khulna</option>
                                        <option value="Other">Other / Custom Location</option>
                                    </select>
                                    <input type="text" name="pickup_location" id="pickup_custom" placeholder="Enter custom departure location" class="w-full mt-2 pl-4 pr-4 py-3 wiz-input rounded-xl text-sm hidden">
                                </div>
                                
                                <!-- Swap Button -->
                                <div class="md:col-span-1 flex items-center justify-center">
                                    <button type="button" onclick="swapLocations()" class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 hover:bg-slate-100 transition flex items-center justify-center text-slate-500 cursor-pointer">
                                        <i class="fa-solid fa-arrows-left-right rotate-90 md:rotate-0"></i>
                                    </button>
                                </div>
                                
                                <div class="md:col-span-4 relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </span>
                                    <select name="destination_select" id="destination_select" onchange="handleLocationChange()" class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm appearance-none cursor-pointer">
                                        <option value="" disabled selected>Select destination</option>
                                        <option value="Dhaka">Dhaka</option>
                                        <option value="Chittagong">Chittagong</option>
                                        <option value="Sylhet">Sylhet</option>
                                        <option value="Cox's Bazar">Cox's Bazar</option>
                                        <option value="Barisal">Barisal</option>
                                        <option value="Rajshahi">Rajshahi</option>
                                        <option value="Khulna">Khulna</option>
                                        <option value="Other">Other / Custom Location</option>
                                    </select>
                                    <input type="text" name="destination" id="destination_custom" placeholder="Enter custom destination" class="w-full mt-2 pl-4 pr-4 py-3 wiz-input rounded-xl text-sm hidden">
                                </div>
                            </div>
                        </div>

                        <!-- Date & Time Section -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">Date & Time</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                        <i class="fa-regular fa-calendar"></i>
                                    </span>
                                    <input type="date" name="travel_date" required class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm">
                                </div>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                        <i class="fa-regular fa-clock"></i>
                                    </span>
                                    <input type="time" name="travel_time" class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm">
                                </div>
                            </div>
                        </div>

                        <!-- Passengers Section -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">Passenger</h3>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                    <i class="fa-solid fa-users"></i>
                                </span>
                                <select name="passengers" required class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm appearance-none cursor-pointer">
                                    <option value="1">1 Passenger</option>
                                    <option value="2">2 Passengers</option>
                                    <option value="3">3 Passengers</option>
                                    <option value="4">4 Passengers</option>
                                    <option value="5">5 Passengers</option>
                                    <option value="6">6 Passengers</option>
                                    <option value="7">7 Passengers</option>
                                    <option value="8">8 Passengers</option>
                                    <option value="9">9+ Passengers</option>
                                </select>
                            </div>
                        </div>

                        <!-- Hidden Helicopter Input (Preserves the model from URL query) -->
                        <input type="hidden" name="helicopter_type" id="helicopter_type_hidden" value="{{ $selectedModel ?? ($fleets->first()->name ?? '') }}">

                        <!-- Trip Type Buttons -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">Trip Type</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <button type="button" id="tt-btn-one_way" onclick="setTripType('one_way')" class="trip-type-btn active flex items-center justify-center gap-2 py-3 rounded-xl font-bold text-sm cursor-pointer">
                                    <i class="fa-solid fa-plane-departure text-xs"></i> One Way
                                </button>
                                <button type="button" id="tt-btn-round_trip" onclick="setTripType('round_trip')" class="trip-type-btn flex items-center justify-center gap-2 py-3 rounded-xl font-bold text-sm cursor-pointer">
                                    <i class="fa-solid fa-arrows-left-right text-xs"></i> Round Trip
                                </button>
                                <input type="radio" name="trip_type" value="one_way" class="sr-only" checked>
                                <input type="radio" name="trip_type" value="round_trip" class="sr-only">
                            </div>
                        </div>

                        <!-- Step 1 Button: Continue to Details -->
                        <div class="pt-4">
                            <button type="button" onclick="validateStep1()" class="w-full py-4 bg-[#0f172a] hover:bg-slate-800 text-white rounded-xl font-black text-sm flex items-center justify-center gap-2 cursor-pointer transition">
                                Next: Details <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: Off-Air details, Purpose, Special Requests -->
                    <div id="form-step-2" class="step-pane space-y-4 hidden">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <h3 class="text-lg font-black text-[#0f172a]">Flight Purpose & Details</h3>
                            <span class="text-xs text-slate-400">Step 2 of 4</span>
                        </div>

                        <!-- Purpose Selection -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">ভ্রমণের উদ্দেশ্য</h3>
                            
                            {{-- Hidden radio inputs --}}
                            <input type="radio" name="purpose" id="pur_tourism"  value="পর্যটন"    class="sr-only">
                            <input type="radio" name="purpose" id="pur_business" value="ব্যবসায়িক" class="sr-only">
                            <input type="radio" name="purpose" id="pur_medical"  value="মেডিকেল"   class="sr-only">
                            <input type="radio" name="purpose" id="pur_wedding"  value="বিবাহ"     class="sr-only">
                            <input type="radio" name="purpose" id="pur_urgent"   value="জরুরি"     class="sr-only">
                            <input type="radio" name="purpose" id="pur_charter"  value="চার্টার"   class="sr-only" checked>
                            <input type="radio" name="purpose" id="pur_cargo"    value="কার্গো"    class="sr-only">
                            <input type="radio" name="purpose" id="pur_other"    value="অন্যান্য"  class="sr-only">

                            {{-- Custom Dropdown Trigger --}}
                            <div id="purposeDropdownWrapper" class="relative">
                                <button type="button" id="purposeDropdownBtn"
                                    onclick="togglePurposeDropdown()"
                                    class="w-full flex items-center gap-3 px-4 py-3 bg-white border border-slate-200 rounded-xl hover:border-slate-300 focus:outline-none group">
                                    <div id="purposeIconBox" class="w-8 h-8 rounded-full bg-blue-500/10 flex items-center justify-center flex-shrink-0 transition-all duration-200">
                                        <i id="purposeIcon" class="fa-solid fa-paper-plane text-blue-500 text-xs"></i>
                                    </div>
                                    <div class="flex-1 text-left">
                                        <div id="purposeLabel" class="text-sm font-black text-[#0f172a] leading-tight">চার্টার</div>
                                        <div id="purposeDesc"  class="text-[10px] text-slate-400 leading-tight mt-0.5">ব্যক্তিগত বা গ্রুপ এয়ার চার্টার ফ্লাইট</div>
                                    </div>
                                    <i id="purposeChevron" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                                </button>

                                {{-- Dropdown Panel --}}
                                <div id="purposeDropdownPanel"
                                    class="hidden absolute left-0 right-0 top-full mt-2 rounded-xl border border-slate-200 overflow-hidden z-50 shadow-lg bg-white">
                                    <div class="p-1.5 space-y-0.5">
                                        @foreach([
                                            ['pur_tourism',  'পর্যটন',     'fa-mountain-sun',  '#10b981', 'bg-emerald-50',  'পাহাড়, সমুদ্র বা পর্যটন স্থান ভ্রমণ'],
                                            ['pur_business', 'ব্যবসায়িক', 'fa-briefcase',      '#3b82f6', 'bg-blue-50',     'কর্পোরেট মিটিং ও ব্যবসায়িক ভ্রমণ'],
                                            ['pur_medical',  'মেডিকেল',   'fa-kit-medical',    '#ef4444', 'bg-red-50',      'জরুরি চিকিৎসা স্থানান্তর ও মেডিভ্যাক'],
                                            ['pur_wedding',  'বিবাহ',     'fa-heart',           '#ec4899', 'bg-pink-50',     'বিয়েনের অনুষ্ঠান ও হানিমুন ফ্লাইট'],
                                            ['pur_urgent',   'জরুরি',     'fa-triangle-exclamation', '#f97316', 'bg-orange-50',   'জরুরি পরিস্থিতি ও দ্রুত স্থানান্তর'],
                                            ['pur_charter',  'চার্টার',   'fa-paper-plane',    '#3b82f6', 'bg-blue-50',     'ব্যক্তিগত বা গ্রুপ এয়ার চার্টার ফ্লাইট'],
                                            ['pur_cargo',    'কার্গো',    'fa-boxes-stacked',  '#8b5cf6', 'bg-purple-50',   'মালামাল ও পণ্য পরিবহন'],
                                            ['pur_other',    'অন্যান্য',  'fa-ellipsis',       '#64748b', 'bg-slate-50',    'অন্য যেকোনো উদ্দেশ্যে ফ্লাইট'],
                                        ] as [$id, $label, $icon, $color, $bg, $desc])
                                        <button type="button"
                                            onclick="selectPurpose('{{ $id }}', '{{ $label }}', '{{ $icon }}', '{{ $color }}', '{{ $bg }}', '{{ $desc }}')"
                                            class="purpose-option w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-150 hover:bg-slate-50 text-left">
                                            <div class="w-8 h-8 rounded-full {{ $bg }} flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid {{ $icon }} text-xs" style="color: {{ $color }};"></i>
                                            </div>
                                            <div class="flex-1">
                                                <div class="text-sm font-bold text-slate-800 leading-tight">{{ $label }}</div>
                                                <div class="text-[10px] text-slate-400 leading-tight mt-0.5">{{ $desc }}</div>
                                            </div>
                                            <i class="fa-solid fa-check text-blue-600 text-xs {{ $id === 'pur_charter' ? 'opacity-100' : 'opacity-0' }} purpose-check-{{ $id }}"></i>
                                        </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Off-Air Custom Location -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">কাস্টম লোকেশন (ঐচ্ছিক অফএয়ার)</h3>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                    <i class="fa-solid fa-crosshairs"></i>
                                </span>
                                <input type="text" name="current_location" placeholder="অন্য কোনো নির্দিষ্ট লোকেশন হলে এখানে লিখুন" class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm">
                            </div>
                        </div>

                        <!-- Special Request -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">বিশেষ অনুরোধ (ঐচ্ছিক)</h3>
                            <textarea name="special_request" rows="3" maxlength="300" placeholder="আপনার বিশেষ কোনো অনুরোধ থাকলে লিখুন..." class="w-full px-4 py-3 wiz-input rounded-xl text-sm resize-none"></textarea>
                        </div>

                        <!-- Prev / Next Actions -->
                        <div class="flex items-center gap-4 pt-4">
                            <button type="button" onclick="goToStep(1)" class="flex-1 py-3.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 rounded-xl font-bold text-sm cursor-pointer transition">
                                <i class="fa-solid fa-arrow-left"></i> Back
                            </button>
                            <button type="button" onclick="goToStep(3)" class="flex-1 py-3.5 bg-[#0f172a] hover:bg-slate-800 text-white rounded-xl font-bold text-sm cursor-pointer transition">
                                Next: Passenger <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3: Passenger Information -->
                    <div id="form-step-3" class="step-pane space-y-4 hidden">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <h3 class="text-lg font-black text-[#0f172a]">Passenger Information</h3>
                            <span class="text-xs text-slate-400">Step 3 of 4</span>
                        </div>

                        <!-- Name -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">যাত্রীর নাম</h3>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                    <i class="fa-regular fa-user"></i>
                                </span>
                                <input type="text" name="name" placeholder="আপনার পূর্ণ নাম লিখুন" required class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm">
                            </div>
                        </div>

                        <!-- Mobile -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">মোবাইল নম্বর</h3>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                </span>
                                <input type="tel" name="quick_mobile" placeholder="01XXXXXXXXX" required class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm">
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-slate-800">ইমেইল (ঐচ্ছিক)</h3>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none z-10">
                                    <i class="fa-regular fa-envelope"></i>
                                </span>
                                <input type="email" name="email" placeholder="example@email.com" class="w-full pl-10 pr-4 py-3 wiz-input rounded-xl text-sm">
                            </div>
                        </div>

                        <!-- Prev / Next Actions -->
                        <div class="flex items-center gap-4 pt-4">
                            <button type="button" onclick="goToStep(2)" class="flex-1 py-3.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 rounded-xl font-bold text-sm cursor-pointer transition">
                                <i class="fa-solid fa-arrow-left"></i> Back
                            </button>
                            <button type="button" onclick="validateStep3()" class="flex-1 py-3.5 bg-[#0f172a] hover:bg-slate-800 text-white rounded-xl font-bold text-sm cursor-pointer transition">
                                Next: Confirm <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 4: Confirmation Summary -->
                    <div id="form-step-4" class="step-pane space-y-4 hidden">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <h3 class="text-lg font-black text-[#0f172a]">Confirm Flight Booking</h3>
                            <span class="text-xs text-slate-400">Step 4 of 4</span>
                        </div>

                        <!-- Final Summary Grid -->
                        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 space-y-4">
                            <div class="grid grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-slate-400 block uppercase tracking-wider font-bold">Trip Type</span>
                                    <span id="conf_trip_type" class="font-black text-[#0f172a] text-sm">একমুখী যাত্রা</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block uppercase tracking-wider font-bold">Route</span>
                                    <span id="conf_route" class="font-black text-blue-600 text-sm">-</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block uppercase tracking-wider font-bold">Travel Date & Time</span>
                                    <span id="conf_date" class="font-black text-[#0f172a] text-sm">-</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block uppercase tracking-wider font-bold">Aircraft Model</span>
                                    <span id="conf_heli" class="font-black text-[#0f172a] text-sm">-</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block uppercase tracking-wider font-bold">Passengers</span>
                                    <span id="conf_passengers" class="font-black text-[#0f172a] text-sm">-</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block uppercase tracking-wider font-bold">Purpose</span>
                                    <span id="conf_purpose" class="font-black text-[#0f172a] text-sm">চার্টার</span>
                                </div>
                            </div>
                            <div class="border-t border-slate-200 pt-3 text-xs">
                                <span class="text-slate-400 block uppercase tracking-wider font-bold">Contact Info</span>
                                <span id="conf_contact" class="font-black text-[#0f172a] text-sm">-</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="space-y-3 pt-2">
                            <button type="submit" id="submitBtn" class="submit-btn-pulse w-full py-4 bg-[#0f172a] hover:bg-slate-800 text-white rounded-xl font-black text-base flex items-center justify-center gap-2 cursor-pointer shadow-lg transition animate-pulse">
                                <i class="fa-solid fa-paper-plane"></i> Confirm Booking
                            </button>
                            <div class="text-center text-[10px] text-slate-400">বুকিং কনফার্ম করলে তথ্য সার্ভারে সংরক্ষিত হবে।</div>
                        </div>

                        <!-- Back Action -->
                        <div>
                            <button type="button" onclick="goToStep(3)" class="w-full py-3.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 rounded-xl font-bold text-sm cursor-pointer transition">
                                <i class="fa-solid fa-arrow-left"></i> Edit Details
                            </button>
                        </div>
                    </div>

                </form>
            </div>

            {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ RIGHT COLUMN: BOOKING SUMMARY PANEL ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
            <div class="lg:col-span-4 space-y-4">
                
                <!-- Booking Summary Card -->
                <div class="bg-white border border-slate-100 rounded-3xl p-5 shadow-sm space-y-4">
                    <h3 class="text-base font-black text-[#0f172a]">Booking Summary</h3>
                    
                    <!-- Helicopter Illustration with dynamic real image display -->
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 overflow-hidden flex flex-col group">
                        <div class="h-32 overflow-hidden w-full relative">
                            <img id="sum_heli_img" src="{{ asset('images/helicopter_cta_banner.png') }}" alt="Selected Helicopter" class="w-full h-full object-cover select-none group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-2.5 text-center border-t border-slate-100 bg-white">
                            <p class="text-slate-400 text-[10px] leading-none">Your booking details will appear here.</p>
                        </div>
                    </div>

                    <!-- Summary Info Rows -->
                    <div class="space-y-3 border-t border-slate-100 pt-4 text-xs">
                        <div class="flex justify-between items-center text-slate-500">
                            <span class="flex items-center gap-2 font-bold"><i class="fa-solid fa-route text-blue-500"></i> Route</span>
                            <span id="sum_route" class="font-black text-[#0f172a]">-</span>
                        </div>
                        <div class="flex justify-between items-center text-slate-500">
                            <span class="flex items-center gap-2 font-bold"><i class="fa-regular fa-calendar text-blue-500"></i> Date & Time</span>
                            <span id="sum_date" class="font-black text-[#0f172a]">-</span>
                        </div>
                        <div class="flex justify-between items-center text-slate-500">
                            <span class="flex items-center gap-2 font-bold"><i class="fa-solid fa-users text-blue-500"></i> Passenger</span>
                            <span id="sum_passengers" class="font-black text-[#0f172a]">-</span>
                        </div>
                        <div class="flex justify-between items-center text-slate-500">
                            <span class="flex items-center gap-2 font-bold"><i class="fa-solid fa-helicopter text-blue-500"></i> Aircraft</span>
                            <span id="sum_aircraft" class="font-black text-[#0f172a]">-</span>
                        </div>
                    </div>
                </div>

                <!-- Safe & Secure card -->
                <div class="bg-white border border-slate-100 rounded-3xl p-5 shadow-sm flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500 flex-shrink-0">
                        <i class="fa-solid fa-shield-halved text-base"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-black text-[#0f172a]">Safe & Secure</h4>
                        <p class="text-[10px] text-slate-400 leading-relaxed mt-0.5">Your booking is protected with 256-bit SSL encryption.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentStep = 1;
    let selectedTripType = 'one_way';

    // Real helicopter images dictionary passed from LaravelPHP
    const heliImages = @json($fleets->mapWithKeys(fn($h) => [
        $h->name => $h->image ? (str_contains($h->image, '/') ? \Illuminate\Support\Facades\Storage::url($h->image) : asset('images/' . $h->image)) : asset('images/helicopter_cta_banner.png')
    ]));

    document.addEventListener('DOMContentLoaded', function() {
        const bookingForm = document.getElementById('bookingForm');
        if (bookingForm) {
            bookingForm.addEventListener('input', () => {
                buildWhatsAppLink();
                updateLiveSummary();
            });
            bookingForm.addEventListener('change', () => {
                buildWhatsAppLink();
                updateLiveSummary();
            });
        }
        
        // Initial setup
        handleLocationChange();
        updateLiveSummary();
        startSubmitCooldown();
    });

    // ── Wizard Step Navigation ────────────────────────────────────
    function goToStep(step) {
        if (step < 1 || step > 4) return;

        // Hide all step form areas
        for (let i = 1; i <= 4; i++) {
            const stepArea = document.getElementById('form-step-' + i);
            if (stepArea) {
                stepArea.classList.add('hidden');
                stepArea.classList.remove('active');
            }

            const badge = document.getElementById('step-badge-' + i);
            const label = document.getElementById('step-label-' + i);

            if (badge) {
                badge.className = 'w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300';
                if (i < step) {
                    // Completed step
                    badge.classList.add('bg-emerald-500', 'text-white');
                    badge.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
                } else if (i === step) {
                    // Active step
                    badge.classList.add('bg-slate-900', 'text-white', 'step-active-badge');
                    badge.innerHTML = i;
                } else {
                    // Future step
                    badge.classList.add('bg-slate-100', 'text-slate-500');
                    badge.innerHTML = i;
                }
            }

            if (label) {
                label.className = 'text-xs font-bold transition-all duration-300';
                if (i === step) {
                    label.classList.add('text-slate-900', 'step-active-label');
                } else if (i < step) {
                    label.classList.add('text-emerald-500');
                } else {
                    label.classList.add('text-slate-400');
                }
            }
        }

        // Show active step area
        const activeArea = document.getElementById('form-step-' + step);
        if (activeArea) {
            activeArea.classList.remove('hidden');
            requestAnimationFrame(() => {
                activeArea.classList.add('active');
            });
        }

        currentStep = step;
    }

    // ── Form Step Validation ──────────────────────────────────────
    function validateStep1() {
        const form = document.getElementById('bookingForm');
        
        // Retrieve values
        const pickupSelect = document.getElementById('pickup_select').value;
        const pickupCustom = document.getElementById('pickup_custom').value.trim();
        const destSelect = document.getElementById('destination_select').value;
        const destCustom = document.getElementById('destination_custom').value.trim();
        const travelDate = form.querySelector('input[name="travel_date"]').value;

        if (!pickupSelect || (pickupSelect === 'Other' && !pickupCustom)) {
            alert('Please select or specify a departure location.');
            return;
        }
        if (!destSelect || (destSelect === 'Other' && !destCustom)) {
            alert('Please select or specify a destination.');
            return;
        }
        if (!travelDate) {
            alert('Please specify a travel date.');
            return;
        }

        goToStep(2);
    }

    function validateStep3() {
        const form = document.getElementById('bookingForm');
        const name = form.querySelector('input[name="name"]').value.trim();
        const mobile = form.querySelector('input[name="quick_mobile"]').value.trim();

        if (!name) {
            alert('Please enter passenger name.');
            return;
        }
        if (!mobile) {
            alert('Please enter passenger mobile number.');
            return;
        }

        // Populate Confirmation Screen
        document.getElementById('conf_trip_type').textContent = selectedTripType === 'one_way' ? 'একমুখী যাত্রা' : 'আসা-যাওয়া';
        document.getElementById('conf_route').textContent = getPickupLocation() + ' ➔ ' + getDestinationLocation();
        document.getElementById('conf_date').textContent = form.querySelector('input[name="travel_date"]').value + ' ' + (form.querySelector('input[name="travel_time"]').value || '');
        document.getElementById('conf_heli').textContent = form.querySelector('input[name="helicopter_type"]').value || '-';
        document.getElementById('conf_passengers').textContent = toBanglaNums(form.querySelector('select[name="passengers"]').value) + ' জন';
        document.getElementById('conf_purpose').textContent = (form.querySelector('input[name="purpose"]:checked') || {}).value || 'চার্টার';
        document.getElementById('conf_contact').textContent = name + ' (' + mobile + ')';

        goToStep(4);
    }

    // ── Locations Select Helpers ─────────────────────────────────
    function handleLocationChange() {
        const pickupSelect = document.getElementById('pickup_select').value;
        const pickupCustom = document.getElementById('pickup_custom');
        const destSelect = document.getElementById('destination_select').value;
        const destCustom = document.getElementById('destination_custom');

        if (pickupSelect === 'Other') {
            pickupCustom.classList.remove('hidden');
            pickupCustom.required = true;
        } else {
            pickupCustom.classList.add('hidden');
            pickupCustom.required = false;
        }

        if (destSelect === 'Other') {
            destCustom.classList.remove('hidden');
            destCustom.required = true;
        } else {
            destCustom.classList.add('hidden');
            destCustom.required = false;
        }
        
        updateLiveSummary();
    }

    function swapLocations() {
        const pSelect = document.getElementById('pickup_select');
        const dSelect = document.getElementById('destination_select');
        const pCustom = document.getElementById('pickup_custom');
        const dCustom = document.getElementById('destination_custom');

        // Swap select values
        const tempVal = pSelect.value;
        pSelect.value = dSelect.value;
        dSelect.value = tempVal;

        // Swap custom values
        const tempCustom = pCustom.value;
        pCustom.value = dCustom.value;
        dCustom.value = tempCustom;

        handleLocationChange();
    }

    function getPickupLocation() {
        const sel = document.getElementById('pickup_select').value;
        if (sel === 'Other') {
            return document.getElementById('pickup_custom').value.trim() || 'Custom';
        }
        return sel || '-';
    }

    function getDestinationLocation() {
        const sel = document.getElementById('destination_select').value;
        if (sel === 'Other') {
            return document.getElementById('destination_custom').value.trim() || 'Custom';
        }
        return sel || '-';
    }

    // ── Trip Type Action ──────────────────────────────────────────
    function setTripType(type) {
        selectedTripType = type;
        
        document.getElementById('tt-btn-one_way').classList.remove('active');
        document.getElementById('tt-btn-round_trip').classList.remove('active');
        
        document.getElementById('tt-btn-' + type).classList.add('active');

        // Update radios
        const radios = document.getElementsByName('trip_type');
        radios.forEach(r => {
            r.checked = (r.value === type);
        });

        updateLiveSummary();
    }

    // ── Update Summary Sidebar ───────────────────────────────────
    function updateLiveSummary() {
        const form = document.getElementById('bookingForm');
        if (!form) return;

        const route = getPickupLocation() + ' ➔ ' + getDestinationLocation();
        const date = form.querySelector('input[name="travel_date"]').value || '-';
        const time = form.querySelector('input[name="travel_time"]').value || '';
        const passengers = form.querySelector('select[name="passengers"]').value;
        const hiddenHeli = form.querySelector('input[name="helicopter_type"]');
        const aircraft = hiddenHeli ? hiddenHeli.value : '-';

        document.getElementById('sum_route').textContent = route;
        document.getElementById('sum_date').textContent = date + (time ? ' | ' + time : '');
        document.getElementById('sum_passengers').textContent = passengers + ' Pass.';
        document.getElementById('sum_aircraft').textContent = aircraft;

        // Dynamic Real Image Swap
        const imgUrl = heliImages[aircraft] || '{{ asset('images/helicopter_cta_banner.png') }}';
        document.getElementById('sum_heli_img').src = imgUrl;
    }

    // ── Build WhatsApp Message ───────────────────────────────────
    function buildWhatsAppLink() {
        const form = document.getElementById('bookingForm');
        if (!form) return '';

        const pickup      = getPickupLocation();
        const destination = getDestinationLocation();
        const currentLoc  = (form.querySelector('input[name="current_location"]') || {}).value || '';
        const date        = (form.querySelector('input[name="travel_date"]') || {}).value || '';
        const time        = (form.querySelector('input[name="travel_time"]') || {}).value || '';
        const passengers  = (form.querySelector('select[name="passengers"]') || {}).value || '';
        const heliType    = (form.querySelector('input[name="helicopter_type"]') || {}).value || '';
        const purpose     = (form.querySelector('input[name="purpose"]:checked') || {}).value || '';
        const name        = (form.querySelector('input[name="name"]') || {}).value || '';
        const mobile      = (form.querySelector('input[name="quick_mobile"]') || {}).value || '';
        const special     = (form.querySelector('textarea[name="special_request"]') || {}).value || '';

        const tripMap = { one_way: 'একমুখী যাত্রা', round_trip: 'আসা-যাওয়া' };

        let msg = '\uD83D\uDE81 *হেলিকপ্টার বুকিং অনুরোধ*\n\n';
        msg += '• যাত্রার ধরন: ' + (tripMap[selectedTripType] || selectedTripType) + '\n';
        if (pickup) msg += '• প্রস্থান লোকেশন: ' + pickup + '\n';
        if (destination) msg += '• গন্তব্য: ' + destination + '\n';
        if (currentLoc) msg += '• কাস্টম লোকেশন: ' + currentLoc + '\n';
        if (date) msg += '• তারিখ: ' + date + '\n';
        if (time) msg += '• সময়: ' + time + '\n';
        if (passengers) msg += '• যাত্রী সংখ্যা: ' + passengers + '\n';
        msg += '• হেলিকপ্টার: ' + heliType + '\n';
        msg += '• উদ্দেশ্য: ' + purpose + '\n';
        msg += '• নাম: ' + name + '\n';
        msg += '• মোবাইল: ' + mobile + '\n';
        if (special) msg += '• বিশেষ অনুরোধ: ' + special + '\n';

        return msg;
    }

    // ── Form Submit (show success and start 15 min countdown) ─────
    let cooldownInterval = null;

    function startSubmitCooldown() {
        const btn = document.getElementById('submitBtn');
        if (!btn) return;

        const cooldownTime = localStorage.getItem('heli_booking_cooldown');
        if (!cooldownTime) return;

        const endTime = parseInt(cooldownTime, 10);
        
        if (cooldownInterval) clearInterval(cooldownInterval);

        function updateCountdown() {
            const now = Date.now();
            const timeLeft = endTime - now;

            if (timeLeft <= 0) {
                clearInterval(cooldownInterval);
                localStorage.removeItem('heli_booking_cooldown');
                
                btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> <span>Confirm Booking</span>';
                btn.className = 'submit-btn-pulse w-full py-4 bg-[#0f172a] hover:bg-slate-800 text-white rounded-xl font-black text-base flex items-center justify-center gap-2 cursor-pointer shadow-lg transition';
                btn.disabled = false;
                return;
            }

            const totalSeconds = Math.floor(timeLeft / 1000);
            const minutes = Math.floor(totalSeconds / 60);
            const seconds = totalSeconds % 60;

            const formattedTime = (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
            const banglaTime = toBanglaNums(formattedTime);

            btn.disabled = true;
            btn.className = 'w-full py-4 bg-gray-300 text-slate-500 rounded-xl font-bold text-base flex items-center justify-center gap-2 cursor-not-allowed';
            btn.innerHTML = '<i class="fa-solid fa-hourglass-half text-amber-500"></i> Please wait (' + banglaTime + ')';
        }

        updateCountdown();
        cooldownInterval = setInterval(updateCountdown, 1000);
    }

    function toBanglaNums(numStr) {
        const banglaDigits = {'0':'০','1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯', ':':':'};
        return numStr.toString().split('').map(digit => banglaDigits[digit] || digit).join('');
    }

    function submitBookingForm(e) {
        e.preventDefault();

        if (localStorage.getItem('heli_booking_cooldown')) {
            return;
        }

        const btn = document.getElementById('submitBtn');
        if (!btn) return;

        const form = document.getElementById('bookingForm');

        // Collect form data
        const pickup      = getPickupLocation();
        const destination = getDestinationLocation();
        const currentLoc  = (form.querySelector('input[name="current_location"]') || {}).value || '';
        const date        = (form.querySelector('input[name="travel_date"]') || {}).value || '';
        const time        = (form.querySelector('input[name="travel_time"]') || {}).value || '';
        const passengers  = parseInt((form.querySelector('select[name="passengers"]') || {}).value || '1');
        const heliType    = (form.querySelector('input[name="helicopter_type"]') || {}).value || '';
        const purpose     = (form.querySelector('input[name="purpose"]:checked') || {}).value || '';
        const name        = (form.querySelector('input[name="name"]') || {}).value || '';
        const mobile      = (form.querySelector('input[name="quick_mobile"]') || {}).value || '';
        const email       = (form.querySelector('input[name="email"]') || {}).value || '';
        const special     = (form.querySelector('textarea[name="special_request"]') || {}).value || '';

        // Disable submit button and show loading state
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner animate-spin"></i> <span>বুকিং পাঠানো হচ্ছে...</span>';
        btn.classList.remove('submit-btn-pulse', 'animate-pulse');

        // Save to Database via POST
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        fetch('{{ route("helicopter.book") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken ? csrfToken.content : '',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                trip_type:        selectedTripType,
                pickup_location:  pickup,
                destination:      destination,
                current_location: currentLoc,
                travel_date:      date,
                travel_time:      time,
                passengers:       passengers,
                helicopter_type:  heliType,
                purpose:          purpose,
                name:             name,
                mobile:           mobile,
                email:            email,
                special_request:  special,
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Show success state
                btn.innerHTML = '<i class="fa-solid fa-circle-check"></i> <span>বুকিং সফলভাবে সম্পন্ন হয়েছে!</span>';
                btn.className = 'w-full py-4 bg-green-500 text-white rounded-xl font-black text-base flex items-center justify-center gap-2';

                localStorage.setItem('heli_booking_cooldown', Date.now() + 15 * 60 * 1000);

                setTimeout(function() {
                    const now = new Date();
                    const options = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
                    const timeStr = now.toLocaleTimeString('bn-BD', options);
                    window.location.href = '{{ route("helicopter-seba") }}?booking_success=1&booking_time=' + encodeURIComponent(timeStr);
                }, 2000);
            } else {
                throw new Error(data.message || 'বুকিং ব্যর্থ হয়েছে।');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('দুঃখিত, বুকিং করার সময় একটি সমস্যা হয়েছে। দয়া করে আবার চেষ্টা করুন।');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Confirm Booking';
            btn.className = 'submit-btn-pulse w-full py-4 bg-[#0f172a] hover:bg-slate-800 text-white rounded-xl font-black text-base flex items-center justify-center gap-2 cursor-pointer shadow-lg transition animate-pulse';
        });
    }

    // ── Purpose Dropdown ─────────────────────────────────────────
    function togglePurposeDropdown() {
        const panel   = document.getElementById('purposeDropdownPanel');
        const chevron = document.getElementById('purposeChevron');
        const btn     = document.getElementById('purposeDropdownBtn');
        const isOpen  = !panel.classList.contains('hidden');

        if (isOpen) {
            closePurposeDropdown();
        } else {
            panel.classList.remove('hidden');
            chevron.style.transform = 'rotate(180deg)';
            btn.classList.add('border-blue-500');
            panel.style.opacity = '0';
            panel.style.transform = 'translateY(-6px)';
            requestAnimationFrame(function() {
                panel.style.transition = 'opacity 0.18s ease, transform 0.18s ease';
                panel.style.opacity = '1';
                panel.style.transform = 'translateY(0)';
            });
        }
    }

    // Close on click outside
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('purposeDropdownWrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            closePurposeDropdown();
        }
    });

    function closePurposeDropdown() {
        const panel   = document.getElementById('purposeDropdownPanel');
        const chevron = document.getElementById('purposeChevron');
        const btn     = document.getElementById('purposeDropdownBtn');
        if (panel) panel.classList.add('hidden');
        if (chevron) chevron.style.transform = 'rotate(0deg)';
        if (btn) {
            btn.classList.remove('border-blue-500');
        }
    }

    function selectPurpose(id, label, icon, color, bg, desc) {
        const radio = document.getElementById(id);
        if (radio) radio.checked = true;

        const iconBox = document.getElementById('purposeIconBox');
        const iconEl  = document.getElementById('purposeIcon');
        const labelEl = document.getElementById('purposeLabel');
        const descEl  = document.getElementById('purposeDesc');

        if (iconBox)  { iconBox.className = 'w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 transition-all duration-200 ' + bg; }
        if (iconEl)   { iconEl.className = 'fa-solid ' + icon + ' text-xs'; iconEl.style.color = color; }
        if (labelEl)  labelEl.textContent = label;
        if (descEl)   descEl.textContent  = desc;

        document.querySelectorAll('[class*="purpose-check-"]').forEach(function(el) {
            el.classList.add('opacity-0');
            el.classList.remove('opacity-100');
        });
        var checkEl = document.querySelector('.purpose-check-' + id);
        if (checkEl) { checkEl.classList.remove('opacity-0'); checkEl.classList.add('opacity-100'); }

        closePurposeDropdown();
        buildWhatsAppLink();
        updateLiveSummary();
    }
</script>
@endsection
