@extends('layouts.dashboard')

@section('title', $existingDonor ? 'Update Donor Profile - Zila Seba' : 'Become a Blood Donor - Zila Seba')

@section('dashboard_content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] p-6 md:p-10 shadow-sm border border-slate-100 dark:border-slate-800 relative overflow-hidden">
        
        {{-- Crimson Ambient Aura --}}
        <div class="absolute -top-40 -left-40 w-80 h-80 bg-red-500/5 rounded-full blur-[100px] pointer-events-none"></div>

        {{-- Premium Header with banner --}}
        <div class="relative bg-slate-950 text-white rounded-[2rem] p-8 overflow-hidden border border-slate-900 mb-10 shadow-xl shadow-red-950/10">
            <div class="absolute top-0 left-1/4 w-[300px] h-[300px] bg-gradient-to-tr from-red-600/10 to-rose-600/5 rounded-full blur-[100px] pointer-events-none animate-pulse duration-[8000ms]"></div>
            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-red-500/10 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="flex flex-col md:flex-row items-center gap-6 relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-500 via-rose-500 to-red-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-red-500/20 shrink-0">
                    <i class="fas fa-hand-holding-heart animate-pulse"></i>
                </div>
                <div class="text-center md:text-left space-y-1">
                    <h1 class="text-2xl md:text-3xl font-black tracking-tight bg-gradient-to-r from-white via-slate-100 to-red-400 bg-clip-text text-transparent">
                        {{ $existingDonor ? 'Update Donor Profile' : 'Become a Blood Donor' }}
                    </h1>
                    <p class="text-slate-400 text-xs md:text-sm font-semibold">
                        {{ $existingDonor ? 'আপনার ডোনার তথ্য আপডেট করুন।' : 'রক্তদানে এগিয়ে আসুন, জীবন বাঁচান। নিচের তথ্য পূরণ করুন।' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Success / Error Messages --}}
        @if(session('success'))
            <div class="bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/30 p-4.5 rounded-2xl mb-8 font-bold text-sm flex items-center gap-2.5 shadow-sm">
                <i class="fas fa-check-circle text-lg text-emerald-500"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-900/30 p-4.5 rounded-2xl mb-8 font-bold text-sm flex items-center gap-2.5 shadow-sm">
                <i class="fas fa-exclamation-triangle text-lg text-red-500"></i> {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-900/30 p-5 rounded-2xl mb-8 text-sm shadow-sm">
                <p class="font-extrabold mb-2 text-red-700 dark:text-red-400"><i class="fas fa-exclamation-triangle mr-1"></i> অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:</p>
                <ul class="list-disc ml-5 space-y-1 font-bold text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Already a donor banner --}}
        @if($existingDonor)
            <div class="bg-gradient-to-r from-emerald-500/5 to-teal-500/5 border border-emerald-500/20 rounded-[2rem] p-6 mb-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm shadow-emerald-500/5 relative overflow-hidden">
                <div class="absolute -bottom-10 -left-10 w-28 h-28 bg-emerald-500/10 rounded-full blur-xl pointer-events-none"></div>
                <div class="flex items-center gap-5 relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center text-xl font-black shadow-md shadow-emerald-500/25">
                        {{ $existingDonor->blood_group }}
                    </div>
                    <div class="space-y-0.5 text-center md:text-left">
                        <p class="text-emerald-800 dark:text-emerald-300 font-black text-sm">আপনি একজন নিবন্ধিত ডোনার</p>
                        <p class="text-slate-400 dark:text-slate-500 text-xs font-semibold">
                            Blood Bank-এ আপনার বর্তমান স্ট্যাটাস: 
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100/50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> {{ $existingDonor->status }}
                            </span>
                        </p>
                    </div>
                </div>
                <div class="relative z-10 shrink-0">
                    <span class="text-[10px] font-black text-emerald-600 bg-emerald-50 dark:bg-emerald-950/30 px-4 py-2 rounded-xl uppercase tracking-widest">Profile Active</span>
                </div>
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('blood.store-donor') }}" method="POST" class="space-y-10"
              x-data="{ 
                districts: @js($districts),
                upazilas: @js($upazilas),
                async fetchDistricts(divId) {
                    if (!divId) { this.districts = []; this.upazilas = []; return; }
                    const res = await fetch('/api/districts/' + divId);
                    this.districts = await res.json();
                    this.upazilas = [];
                },
                async fetchUpazilas(distId) {
                    if (!distId) { this.upazilas = []; return; }
                    const res = await fetch('/api/upazilas/' + distId);
                    this.upazilas = await res.json();
                }
              }">
            @csrf

            {{-- Section 1: Personal Info --}}
            <div class="space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-8 h-8 rounded-xl bg-red-50 dark:bg-red-950/40 text-red-500 flex items-center justify-center font-black text-sm shadow-inner">1</div>
                    <h3 class="font-extrabold text-sm text-slate-800 dark:text-slate-200 uppercase tracking-widest">ব্যক্তিগত তথ্য (Personal Info)</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Blood Group --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Blood Group <span class="text-red-500">*</span></label>
                        <select name="blood_group" required class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl pl-6 pr-10 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner cursor-pointer">
                            <option value="">Select Group</option>
                            @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
                                <option value="{{ $group }}" {{ old('blood_group', $existingDonor?->blood_group) == $group ? 'selected' : '' }}>{{ $group }}</option>
                            @endforeach
                        </select>
                        @error('blood_group') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    {{-- Gender --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Gender <span class="text-red-500">*</span></label>
                        <select name="gender" required class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl pl-6 pr-10 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner cursor-pointer">
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender', $existingDonor?->gender) == 'male' ? 'selected' : '' }}>পুরুষ (Male)</option>
                            <option value="female" {{ old('gender', $existingDonor?->gender) == 'female' ? 'selected' : '' }}>মহিলা (Female)</option>
                            <option value="other" {{ old('gender', $existingDonor?->gender) == 'other' ? 'selected' : '' }}>অন্যান্য (Other)</option>
                        </select>
                        @error('gender') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    {{-- Age --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Age <span class="text-red-500">*</span></label>
                        <input type="number" name="age" value="{{ old('age', $existingDonor?->age) }}" required min="16" max="65"
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner"
                               placeholder="বয়স লিখুন">
                        @error('age') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Section 2: Location --}}
            <div class="space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-8 h-8 rounded-xl bg-red-50 dark:bg-red-950/40 text-red-500 flex items-center justify-center font-black text-sm shadow-inner">2</div>
                    <h3 class="font-extrabold text-sm text-slate-800 dark:text-slate-200 uppercase tracking-widest">অবস্থান (Location Details)</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Division --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Division <span class="text-red-500">*</span></label>
                        <select name="division_id" required @change="fetchDistricts($event.target.value)"
                                class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl pl-6 pr-10 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner cursor-pointer">
                            <option value="">Select Division</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}" {{ old('division_id', $existingDonor?->division_id) == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                            @endforeach
                        </select>
                        @error('division_id') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    {{-- District --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">District <span class="text-red-500">*</span></label>
                        <select name="district_id" required @change="fetchUpazilas($event.target.value)"
                                class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl pl-6 pr-10 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner cursor-pointer">
                            <option value="">Select District</option>
                            @if($existingDonor)
                                @foreach($districts as $dist)
                                    <option value="{{ $dist->id }}" {{ old('district_id', $existingDonor->district_id) == $dist->id ? 'selected' : '' }}>{{ $dist->name }}</option>
                                @endforeach
                            @endif
                            <template x-for="dist in districts" :key="dist.id">
                                <option :value="dist.id" x-text="dist.name"></option>
                            </template>
                        </select>
                        @error('district_id') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    {{-- Upazila --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Upazila <span class="text-red-500">*</span></label>
                        <select name="upazila_id" required
                                class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl pl-6 pr-10 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner cursor-pointer">
                            <option value="">Select Upazila</option>
                            @if($existingDonor)
                                @foreach($upazilas as $upz)
                                    <option value="{{ $upz->id }}" {{ old('upazila_id', $existingDonor->upazila_id) == $upz->id ? 'selected' : '' }}>{{ $upz->name }}</option>
                                @endforeach
                            @endif
                            <template x-for="upz in upazilas" :key="upz.id">
                                <option :value="upz.id" x-text="upz.name"></option>
                            </template>
                        </select>
                        @error('upazila_id') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Full Address --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Full Address <span class="text-slate-350 dark:text-slate-500">(Optional)</span></label>
                    <input type="text" name="address" value="{{ old('address', $existingDonor?->address) }}"
                           class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner"
                           placeholder="পূর্ণাঙ্গ ঠিকানা লিখুন (e.g. গ্রাম, রাস্তা, পাড়া, হাউজ নং)">
                    @error('address') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Section 3: Contact & Donation History --}}
            <div class="space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-8 h-8 rounded-xl bg-red-50 dark:bg-red-950/40 text-red-500 flex items-center justify-center font-black text-sm shadow-inner">3</div>
                    <h3 class="font-extrabold text-sm text-slate-800 dark:text-slate-200 uppercase tracking-widest">যোগাযোগ ও রক্তদান (Contact & History)</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Secondary Phone --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Secondary Phone <span class="text-slate-400 dark:text-slate-500">(Optional)</span></label>
                        <input type="text" name="secondary_phone" value="{{ old('secondary_phone', $existingDonor?->secondary_phone) }}"
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner"
                               placeholder="e.g. 017xxxxxxxx">
                        @error('secondary_phone') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    {{-- Last Donation Date --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Last Donation Date <span class="text-slate-400 dark:text-slate-500">(Optional)</span></label>
                        <input type="date" name="last_donation_date" value="{{ old('last_donation_date', $existingDonor?->last_donation_date?->format('Y-m-d')) }}"
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-500 font-bold shadow-inner">
                        @error('last_donation_date') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Hide phone toggle --}}
                <div class="mt-4">
                    <label class="flex items-center gap-3.5 cursor-pointer group">
                        <input type="hidden" name="is_phone_hidden" value="0">
                        <input type="checkbox" name="is_phone_hidden" value="1" 
                               {{ old('is_phone_hidden', $existingDonor?->is_phone_hidden) ? 'checked' : '' }}
                               class="w-5 h-5 rounded-lg border-2 border-slate-300 dark:border-slate-700 text-red-600 focus:ring-red-500 focus:ring-offset-0 transition cursor-pointer">
                        <span class="text-xs font-bold text-slate-500 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-slate-200 transition">
                            <i class="fas fa-eye-slash text-slate-400 mr-1.5 text-xs"></i>
                            ফোন নম্বর গোপন রাখুন (এটি শুধুমাত্র লগইন করা ব্যবহারকারীদের দেখানো হবে)
                        </span>
                    </label>
                </div>
            </div>

            {{-- Eligibility Guidelines Card --}}
            <div class="relative overflow-hidden bg-amber-500/[0.03] border border-amber-500/20 rounded-[2rem] p-6 backdrop-blur-md">
                <div class="absolute -bottom-8 -right-8 w-24 h-24 bg-amber-500/10 rounded-full blur-xl pointer-events-none"></div>
                <div class="flex gap-4 items-start relative z-10">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-500 flex items-center justify-center flex-shrink-0 shadow-inner">
                        <i class="fas fa-info-circle text-lg animate-pulse"></i>
                    </div>
                    <div class="text-sm text-slate-700 dark:text-slate-300 font-semibold space-y-2">
                        <p class="text-amber-600 dark:text-amber-400 font-extrabold uppercase tracking-wider text-xs">রক্তদানের যোগ্যতা (Eligibility Guidelines)</p>
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-1.5 list-disc pl-4 text-xs font-medium text-slate-500 dark:text-slate-400 leading-relaxed">
                            <li>বয়স ১৬ থেকে ৬৫ বছরের মধ্যে হতে হবে</li>
                            <li>ওজন কমপক্ষে ৫০ কেজি হতে হবে</li>
                            <li>সর্বশেষ রক্তদানের পর কমপক্ষে ৩ মাস অতিবাহিত হতে হবে</li>
                            <li>কোনো সংক্রামক রোগ থাকলে রক্তদান করা যাবে না</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Submit Row --}}
            <div class="pt-4 space-y-5">
                <button type="submit" class="w-full bg-gradient-to-r from-red-600 via-rose-600 to-red-500 hover:from-red-700 hover:to-rose-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-red-600/20 hover:shadow-red-600/35 transition-all duration-300 transform hover:-translate-y-0.5 text-base tracking-widest uppercase flex items-center justify-center gap-2">
                    <i class="fas fa-heart text-sm animate-pulse"></i>
                    <span>{{ $existingDonor ? 'আপডেট করুন (Update Profile)' : 'ডোনার হিসেবে নিবন্ধন করুন (Register as Donor)' }}</span>
                </button>

                {{-- Back Link --}}
                <div class="text-center">
                    <a href="{{ route('blood.index') }}" class="text-xs font-black text-slate-400 hover:text-red-500 uppercase tracking-widest flex items-center justify-center gap-1.5 transition">
                        <i class="fas fa-arrow-left"></i>
                        <span>ব্লাড ব্যাংকে ফিরে যান (Back to Blood Bank)</span>
                    </a>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection
