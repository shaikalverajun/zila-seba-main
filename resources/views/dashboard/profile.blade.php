@extends('layouts.dashboard')

@section('title', 'Edit Profile - Zila Seba')

@section('dashboard_content')
<div class="bg-slate-50 min-h-screen pt-20 pb-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            
            <!-- Header -->
            <div class="mb-8">
                <a href="/dashboard" class="text-primary hover:underline text-sm font-bold flex items-center space-x-2 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back to Dashboard</span>
                </a>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Edit Profile</h1>
                <p class="text-slate-500">Update your personal information and contact details.</p>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl mb-8 flex items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-8 md:p-12">
                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-black text-slate-700 uppercase tracking-widest ml-1">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary transition shadow-inner">
                                @error('name') <p class="text-emergency text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-black text-slate-700 uppercase tracking-widest ml-1">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                                       class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary transition shadow-inner">
                                @error('phone') <p class="text-emergency text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-black text-slate-700 uppercase tracking-widest ml-1">Email Address</label>
                            <input type="email" value="{{ $user->email }}" disabled
                                   class="w-full bg-slate-100 border-none rounded-2xl px-6 py-4 text-slate-400 cursor-not-allowed">
                            <p class="text-[10px] text-slate-400 ml-1 italic">Email cannot be changed for security reasons.</p>
                        </div>

                        <script>
                            window.profileDivisions = @json($divisions);
                        </script>
                        <!-- Location Selection -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" 
                             x-data="{
                                divisions: window.profileDivisions,
                                districts: [],
                                upazilas: [],
                                selectedDivision: '{{ old('division_id', $user->division_id) }}',
                                selectedDistrict: '{{ old('district_id', $user->district_id) }}',
                                selectedUpazila: '{{ old('upazila_id', $user->upazila_id) }}',
                                async fetchDistricts(divId) {
                                    if (!divId) {
                                        this.districts = [];
                                        this.upazilas = [];
                                        return;
                                    }
                                    const res = await fetch('/api/districts/' + divId);
                                    this.districts = await res.json();
                                    this.upazilas = [];
                                },
                                async fetchUpazilas(distId) {
                                    if (!distId) {
                                        this.upazilas = [];
                                        return;
                                    }
                                    const res = await fetch('/api/upazilas/' + distId);
                                    this.upazilas = await res.json();
                                },
                                async init() {
                                    if (this.selectedDivision) {
                                        const res = await fetch('/api/districts/' + this.selectedDivision);
                                        this.districts = await res.json();
                                    }
                                    if (this.selectedDistrict) {
                                        const res = await fetch('/api/upazilas/' + this.selectedDistrict);
                                        this.upazilas = await res.json();
                                    }
                                }
                             }">
                            
                            <!-- Division -->
                            <div class="space-y-2">
                                <label class="text-sm font-black text-slate-700 uppercase tracking-widest ml-1">Division</label>
                                <select name="division_id" x-model="selectedDivision" @change="fetchDistricts($event.target.value)" required
                                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary font-bold shadow-inner">
                                    <option value="">Select Division</option>
                                    <template x-for="div in divisions" :key="div.id">
                                        <option :value="div.id" x-text="div.name" :selected="div.id == selectedDivision"></option>
                                    </template>
                                </select>
                                @error('division_id') <p class="text-emergency text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- District -->
                            <div class="space-y-2">
                                <label class="text-sm font-black text-slate-700 uppercase tracking-widest ml-1">District</label>
                                <select name="district_id" x-model="selectedDistrict" @change="fetchUpazilas($event.target.value)" required
                                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary font-bold shadow-inner">
                                    <option value="">Select District</option>
                                    <template x-for="dist in districts" :key="dist.id">
                                        <option :value="dist.id" x-text="dist.name" :selected="dist.id == selectedDistrict"></option>
                                    </template>
                                </select>
                                @error('district_id') <p class="text-emergency text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Upazila -->
                            <div class="space-y-2">
                                <label class="text-sm font-black text-slate-700 uppercase tracking-widest ml-1">Upazila</label>
                                <select name="upazila_id" x-model="selectedUpazila" required
                                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary font-bold shadow-inner">
                                    <option value="">Select Upazila</option>
                                    <template x-for="upz in upazilas" :key="upz.id">
                                        <option :value="upz.id" x-text="upz.name" :selected="upz.id == selectedUpazila"></option>
                                    </template>
                                </select>
                                @error('upazila_id') <p class="text-emergency text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-black text-slate-700 uppercase tracking-widest ml-1">Full Address</label>
                            <textarea name="address" rows="4" 
                                      class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary transition shadow-inner">{{ old('address', $user->address) }}</textarea>
                            @error('address') <p class="text-emergency text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>


                        <div class="pt-6">
                            <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-lg shadow-xl hover:bg-primary transition-all transform hover:-translate-y-1">
                                Save Profile Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
