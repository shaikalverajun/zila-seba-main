@extends('layouts.dashboard')

@section('title', 'Post Urgent Blood Request - Zila Seba')

@section('dashboard_content')
<div class="space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] p-6 md:p-10 shadow-sm border border-slate-100 dark:border-slate-800 max-w-4xl">
        <h1 class="text-3xl font-black text-slate-800 dark:text-white mb-2 tracking-tight">Post Urgent Request</h1>
        <p class="text-slate-500 mb-10">Fill in the details to request blood from our verified donor community.</p>

        @if(session('error'))
            <div class="bg-red-50 text-red-600 border border-red-200 p-4 rounded-xl mb-6 font-bold text-sm">
                <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
            </div>
        @endif

        @if(!isset($activeRequest) || !$activeRequest)

                    <form action="{{ route('blood.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8"
                          x-data="{ 
                            districts: [], 
                            upazilas: [],
                            async fetchDistricts(divId) {
                                const res = await fetch('/api/districts/' + divId);
                                this.districts = await res.json();
                                this.upazilas = [];
                            },
                            async fetchUpazilas(distId) {
                                const res = await fetch('/api/upazilas/' + distId);
                                this.upazilas = await res.json();
                            }
                          }">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Blood Group Needed <span class="text-red-500">*</span></label>
                                <select name="blood_group" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                                    <option value="">Select Group</option>
                                    @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
                                        <option value="{{ $group }}" {{ old('blood_group') == $group ? 'selected' : '' }}>{{ $group }}</option>
                                    @endforeach
                                </select>
                                @error('blood_group') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Urgency <span class="text-red-500">*</span></label>
                                <select name="urgency" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                                    <option value="normal" {{ old('urgency') == 'normal' ? 'selected' : '' }}>Normal (Within few days)</option>
                                    <option value="critical" {{ old('urgency') == 'critical' ? 'selected' : '' }}>Critical (Emergency)</option>
                                </select>
                                @error('urgency') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Hospital Name & Location <span class="text-red-500">*</span></label>
                            <input type="text" name="hospital_name" value="{{ old('hospital_name') }}" required 
                                   class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner" 
                                   placeholder="e.g. Dhaka Medical College Hospital">
                            @error('hospital_name') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Division <span class="text-red-500">*</span></label>
                                <select name="division_id" required @change="fetchDistricts($event.target.value)"
                                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                                    <option value="">Select Division</option>
                                    @foreach($divisions as $division)
                                        <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">District <span class="text-red-500">*</span></label>
                                <select name="district_id" required @change="fetchUpazilas($event.target.value)"
                                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                                    <option value="">Select District</option>
                                    <template x-for="dist in districts" :key="dist.id">
                                        <option :value="dist.id" x-text="dist.name"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Upazila <span class="text-red-500">*</span></label>
                                <select name="upazila_id" required
                                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                                    <option value="">Select Upazila</option>
                                    <template x-for="upz in upazilas" :key="upz.id">
                                        <option :value="upz.id" x-text="upz.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Required Date <span class="text-red-500">*</span></label>
                                <input type="date" name="required_date" value="{{ old('required_date') }}" required 
                                       class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Contact Phone <span class="text-red-500">*</span></label>
                                <input type="text" name="contact_phone" value="{{ old('contact_phone', auth()->user()->phone ?? '') }}" required 
                                       class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner" 
                                       placeholder="017xxxxxxxx">
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full bg-red-600 text-white font-black py-5 rounded-[2rem] shadow-2xl shadow-red-600/30 hover:bg-red-700 transition transform hover:-translate-y-1">
                                Post Blood Request
                            </button>
                        </div>
                    </form>
        @else
            <!-- Active Request Card -->
            <div class="bg-rose-50/50 dark:bg-rose-900/10 border border-rose-100 dark:border-rose-900/30 rounded-3xl p-6 md:p-8">
                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <div class="w-24 h-24 rounded-3xl bg-red-600 text-white flex flex-col items-center justify-center shrink-0 shadow-lg shadow-red-600/30">
                        <span class="text-xs uppercase font-black leading-none opacity-80 mt-1">Group</span>
                        <span class="text-4xl font-black">{{ $activeRequest->blood_group }}</span>
                    </div>
                    
                    <div class="flex-1 space-y-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <h3 class="text-xl md:text-2xl font-black text-slate-800 dark:text-white">{{ $activeRequest->hospital_name }}</h3>
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $activeRequest->urgency === 'critical' ? 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400' : 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400' }}">
                                {{ $activeRequest->urgency }}
                            </span>
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                                Active Request
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm font-bold text-slate-500 dark:text-slate-400">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-xl bg-white dark:bg-slate-800 flex items-center justify-center shadow-sm text-slate-400">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <span>{{ $activeRequest->upazila?->name ?? '' }}{{ ($activeRequest->upazila?->name && $activeRequest->district?->name) ? ', ' : '' }}{{ $activeRequest->district?->name ?? '' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-xl bg-white dark:bg-slate-800 flex items-center justify-center shadow-sm text-slate-400">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <span>{{ $activeRequest->contact_phone }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-xl bg-white dark:bg-slate-800 flex items-center justify-center shadow-sm text-slate-400">
                                    <i class="far fa-calendar-alt"></i>
                                </div>
                                <span>{{ $activeRequest->required_date ? $activeRequest->required_date->format('F j, Y') : 'Not set' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-rose-100 dark:border-rose-900/30 flex flex-col sm:flex-row gap-4" x-data="{ showModal: false }">
                    <a href="{{ route('blood.edit', $activeRequest->id) }}" class="flex-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-center py-4 rounded-2xl font-black shadow-sm hover:border-primary hover:text-primary transition">
                        <i class="fas fa-edit mr-2"></i> Edit Post
                    </a>
                    <button @click="showModal = true" class="flex-1 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-900/50 py-4 rounded-2xl font-black shadow-sm hover:bg-red-600 hover:text-white transition">
                        <i class="fas fa-trash-alt mr-2"></i> Remove Post
                    </button>

                    <!-- Confirmation Modal -->
                    <div x-show="showModal" class="fixed inset-0 z-[100] flex items-center justify-center" x-cloak>
                        <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
                        <div x-show="showModal" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-90 translate-y-4"
                             class="relative bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-2xl p-8 max-w-md w-full mx-4 border border-slate-100 dark:border-slate-800">
                            
                            <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 mx-auto flex items-center justify-center text-2xl mb-6">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            
                            <h3 class="text-2xl font-black text-center text-slate-800 dark:text-white mb-2">Remove Request?</h3>
                            <p class="text-slate-500 text-center font-medium mb-8">Are you sure you want to remove this blood request? This action cannot be undone.</p>
                            
                            <div class="flex gap-4">
                                <button @click="showModal = false" class="flex-1 py-4 rounded-2xl font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition">Cancel</button>
                                <form action="{{ route('blood.destroy', $activeRequest->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full py-4 rounded-2xl font-bold bg-red-600 text-white shadow-lg shadow-red-600/30 hover:bg-red-700 transition">Yes, Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        </div>
    </div>
</div>
@endsection
