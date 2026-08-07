@extends('layouts.app')

@section('title', 'Select Your Location - Zila Seba')

@section('content')
    <div class="container mx-auto px-4 py-20 min-h-screen flex flex-col items-center justify-center space-y-12" 
         x-data="{ 
            step: 1, 
            divisions: {{ $divisions }},
            selectedDivision: null,
            selectedDistrict: null,
            selectedUpazila: null,
            get filteredDistricts() {
                if (!this.selectedDivision) return [];
                return this.selectedDivision.districts || [];
            },
            get filteredUpazilas() {
                if (!this.selectedDistrict) return [];
                return this.selectedDistrict.upazilas || [];
            }
         }">
        
        <div class="text-center space-y-4 max-w-xl">
            <h1 class="text-4xl md:text-6xl font-bold text-slate-900 leading-tight">Where are <br><span class="text-primary">You Located?</span></h1>
            <p class="text-lg text-slate-500">Connecting you with services, jobs, and donors in your exact area.</p>
        </div>

        <!-- Progress Indicator -->
        <div class="flex items-center space-x-4">
            <template x-for="i in [1, 2, 3]">
                <div class="flex items-center">
                    <div :class="step >= i ? 'bg-primary text-white' : 'bg-slate-100 text-slate-400'" 
                         class="w-10 h-10 rounded-full flex items-center justify-center font-bold transition-all duration-500">
                        <span x-text="i"></span>
                    </div>
                    <div x-show="i < 3" class="w-12 h-1 bg-slate-100 mx-2 rounded-full overflow-hidden">
                        <div :class="step > i ? 'w-full' : 'w-0'" class="h-full bg-primary transition-all duration-500"></div>
                    </div>
                </div>
            </template>
        </div>

        <div class="w-full max-w-4xl">
            <!-- Step 1: Division -->
            <div x-show="step === 1" x-transition.fade.duration.500ms class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <template x-for="div in divisions" :key="div.id">
                    <button @click="selectedDivision = div; step = 2" class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:border-primary transition-all group text-center">
                        <span class="text-3xl mb-3 block group-hover:scale-125 transition-transform">🏛️</span>
                        <h4 class="font-bold text-slate-800 group-hover:text-primary transition" x-text="div.name"></h4>
                    </button>
                </template>
            </div>

            <!-- Step 2: District -->
            <div x-show="step === 2" x-transition.fade.duration.500ms class="space-y-8">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-slate-700">Select District in <span class="text-primary" x-text="selectedDivision?.name"></span></h3>
                    <button @click="step = 1" class="text-slate-400 hover:text-primary font-bold text-sm">← Change Division</button>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <template x-for="dist in filteredDistricts" :key="dist.id">
                        <button @click="selectedDistrict = dist; step = 3" class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:border-primary transition-all group text-center">
                            <span class="text-3xl mb-3 block group-hover:scale-125 transition-transform">📍</span>
                            <h4 class="font-bold text-slate-800 group-hover:text-primary transition" x-text="dist.name"></h4>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Step 3: Upazila -->
            <div x-show="step === 3" x-transition.fade.duration.500ms class="space-y-8">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-slate-700">Select Upazila in <span class="text-primary" x-text="selectedDistrict?.name"></span></h3>
                    <button @click="step = 2" class="text-slate-400 hover:text-primary font-bold text-sm">← Change District</button>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <template x-for="upazila in filteredUpazilas" :key="upazila.id">
                        <form action="/location/set" method="POST">
                            @csrf
                            <input type="hidden" name="district_id" :value="selectedDistrict?.id">
                            <input type="hidden" name="upazila_id" :value="upazila.id">
                            <button type="submit" class="w-full bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:border-primary transition-all group text-center">
                                <span class="text-3xl mb-3 block group-hover:scale-125 transition-transform">🏡</span>
                                <h4 class="font-bold text-slate-800 group-hover:text-primary transition" x-text="upazila.name"></h4>
                            </button>
                        </form>
                    </template>
                </div>
            </div>
        </div>
    </div>
@endsection
