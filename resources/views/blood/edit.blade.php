@extends('layouts.dashboard')

@section('title', 'Edit Blood Request - Zila Seba')

@section('dashboard_content')
<div class="space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] p-6 md:p-10 shadow-sm border border-slate-100 dark:border-slate-800 max-w-4xl">
        <h1 class="text-3xl font-black text-slate-800 dark:text-white mb-2 tracking-tight">Edit Urgent Request</h1>
        <p class="text-slate-500 mb-10">Update the details of your active blood request.</p>

        @if(session('error'))
            <div class="bg-red-50 text-red-600 border border-red-200 p-4 rounded-xl mb-6 font-bold text-sm">
                <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('blood.update', $activeRequest->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8"
              x-data="{ 
                districts: {{ json_encode($districts) }}, 
                upazilas: {{ json_encode($upazilas) }},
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
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Blood Group Needed <span class="text-red-500">*</span></label>
                    <select name="blood_group" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                        <option value="">Select Group</option>
                        @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
                            <option value="{{ $group }}" {{ old('blood_group', $activeRequest->blood_group) == $group ? 'selected' : '' }}>{{ $group }}</option>
                        @endforeach
                    </select>
                    @error('blood_group') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Urgency <span class="text-red-500">*</span></label>
                    <select name="urgency" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                        <option value="normal" {{ old('urgency', $activeRequest->urgency) == 'normal' ? 'selected' : '' }}>Normal (Within few days)</option>
                        <option value="critical" {{ old('urgency', $activeRequest->urgency) == 'critical' ? 'selected' : '' }}>Critical (Emergency)</option>
                    </select>
                    @error('urgency') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Hospital Name & Location <span class="text-red-500">*</span></label>
                <input type="text" name="hospital_name" value="{{ old('hospital_name', $activeRequest->hospital_name) }}" required 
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
                            <option value="{{ $division->id }}" {{ old('division_id', $activeRequest->division_id) == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">District <span class="text-red-500">*</span></label>
                    <select name="district_id" required @change="fetchUpazilas($event.target.value)"
                            class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                        <option value="">Select District</option>
                        <template x-for="dist in districts" :key="dist.id">
                            <option :value="dist.id" x-text="dist.name" :selected="dist.id == {{ old('district_id', $activeRequest->district_id) }}"></option>
                        </template>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Upazila <span class="text-red-500">*</span></label>
                    <select name="upazila_id" required
                            class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner appearance-none">
                        <option value="">Select Upazila</option>
                        <template x-for="upz in upazilas" :key="upz.id">
                            <option :value="upz.id" x-text="upz.name" :selected="upz.id == {{ old('upazila_id', $activeRequest->upazila_id) }}"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Required Date <span class="text-red-500">*</span></label>
                    <input type="date" name="required_date" value="{{ old('required_date', $activeRequest->required_date ? $activeRequest->required_date->format('Y-m-d') : '') }}" required 
                           class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Contact Phone <span class="text-red-500">*</span></label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $activeRequest->contact_phone) }}" required 
                           class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-red-600 font-bold shadow-inner" 
                           placeholder="017xxxxxxxx">
                </div>
            </div>

            <div class="pt-6 flex gap-4">
                <a href="/blood/request/create" class="w-1/3 bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 font-black py-5 rounded-[2rem] text-center hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                    Cancel
                </a>
                <button type="submit" class="flex-1 bg-red-600 text-white font-black py-5 rounded-[2rem] shadow-2xl shadow-red-600/30 hover:bg-red-700 transition transform hover:-translate-y-1">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
