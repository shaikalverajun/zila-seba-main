@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen pt-24 pb-16">
    <div class="max-w-4xl mx-auto px-6">
        
        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="bg-[#0f172a] p-8 md:p-12 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="flex items-center justify-between relative z-10">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-black text-white">Edit Application</h1>
                        <p class="text-slate-400 mt-2">Update your service provider details</p>
                    </div>
                    <a href="{{ route('services.my-applications') }}" class="text-emerald-400 hover:text-emerald-300 font-bold transition flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            <div class="p-8 md:p-12" x-data="locationData()">
                <form action="{{ route('services.apply.update', $serviceEntry) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <h2 class="text-xl font-bold text-slate-800 border-b pb-2">Service Details (সেবার বিবরণ)</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Service Title (সেবার নাম) <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $serviceEntry->name) }}" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3">
                                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div x-data="categoryDropdown()" class="relative">
                                <label class="block text-sm font-bold text-slate-700 mb-2">Service Category (সেবার ধরন) <span class="text-red-500">*</span></label>
                                
                                <button type="button" @click="open = !open" @click.away="open = false" class="w-full text-left bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 flex items-center justify-between focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-200">
                                    <span x-text="selectedName || 'Select Category (ক্যাটাগরি নির্বাচন করুন)'" :class="selectedName ? 'text-slate-800 font-medium' : 'text-slate-400'"></span>
                                    <i class="fas fa-chevron-down text-slate-400 transition-transform duration-200" :class="open ? 'transform rotate-180' : ''"></i>
                                </button>
                                
                                <input type="hidden" name="category_id" :value="selectedId" required>
                                @error('category_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror

                                <!-- Dropdown List -->
                                <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute z-50 mt-2 w-full bg-white rounded-2xl shadow-xl border border-slate-100 max-h-80 overflow-hidden flex flex-col">
                                    <!-- Search Box -->
                                    <div class="p-3 border-b border-slate-100 bg-slate-50/50 sticky top-0">
                                        <div class="relative flex items-center">
                                            <i class="fas fa-search absolute left-4 text-slate-400"></i>
                                            <input type="text" x-model="search" @keydown.escape="open = false" placeholder="ক্যাটাগরি খুঁজুন (Search category...)" class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none">
                                        </div>
                                    </div>
                                    
                                    <!-- Items List -->
                                    <div class="overflow-y-auto divide-y divide-slate-50 max-h-60">
                                        <!-- Existing Categories -->
                                        <template x-for="cat in filteredCategories" :key="cat.id">
                                            <button type="button" @click="selectCategory(cat)" class="w-full text-left px-5 py-3.5 text-sm text-slate-700 hover:bg-emerald-50/40 hover:text-emerald-700 transition font-medium flex items-center justify-between">
                                                <span x-text="cat.name"></span>
                                                <i class="fas fa-check text-xs text-emerald-600" x-show="selectedId == cat.id"></i>
                                            </button>
                                        </template>
                                        
                                        <!-- No categories found -->
                                        <div x-show="filteredCategories.length === 0" class="px-5 py-4 text-sm text-slate-500 text-center bg-slate-50/50">
                                            <p class="font-medium text-slate-600">কোনো ক্যাটাগরি পাওয়া যায়নি</p>
                                            <p class="text-xs text-slate-400 mt-1">নিচের "অন্যান্য" অপশনে ক্লিক করে নতুন নাম লিখুন</p>
                                            <button type="button" @click="selectCategory('other')" class="mt-2 text-emerald-600 hover:underline">নতুন ক্যাটাগরি যোগ করুন</button>
                                        </div>

                                        <!-- Add New Category option (Other) -->
                                        <button type="button" @click="selectCategory('other')" class="w-full text-left px-5 py-4 text-sm bg-emerald-50/20 text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800 transition font-bold flex items-center gap-2 border-t border-dashed border-emerald-100">
                                            <i class="fas fa-plus-circle text-emerald-600"></i>
                                            <span>অন্যান্য / নতুন ক্যাটাগরি যোগ করুন (Add New Category)</span>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- New Category Input -->
                                <div x-show="selectedId === 'other'" x-transition class="mt-3">
                                    <label class="block text-xs font-bold text-emerald-700 mb-1">New Category Name (নতুন সেবার ধরনের নাম) <span class="text-red-500">*</span></label>
                                    <input type="text" name="new_category_name" value="{{ old('new_category_name') }}" placeholder="Type new category name..." class="w-full rounded-xl border-emerald-200 focus:ring-emerald-500 focus:border-emerald-500 bg-emerald-50 py-3 border-dashed" :required="selectedId === 'other'">
                                    @error('new_category_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Brief Description (সেবার সংক্ষিপ্ত বিবরণ) <span class="text-red-500">*</span></label>
                            <textarea name="description" rows="4" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50">{{ old('description', $serviceEntry->description) }}</textarea>
                            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Profile Photo / Logo (ছবি/লোগো)</label>
                                @if($serviceEntry->image)
                                    <div class="mb-2">
                                        <img src="{{ Storage::url($serviceEntry->image) }}" alt="Current Image" class="w-16 h-16 rounded-lg object-cover">
                                    </div>
                                @endif
                                <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                                @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Years of Experience (অভিজ্ঞতা - বছর) <span class="text-red-500">*</span></label>
                                <input type="number" name="experience_years" value="{{ old('experience_years', $serviceEntry->experience_years) }}" min="0" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3">
                                @error('experience_years') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 pt-6 border-t">
                        <h2 class="text-xl font-bold text-slate-800 border-b pb-2">Provider Details (প্রদানকারীর তথ্য)</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Provider Name (আপনার নাম) <span class="text-red-500">*</span></label>
                                <input type="text" name="contact_person" value="{{ old('contact_person', $serviceEntry->contact_person) }}" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3">
                                @error('contact_person') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">NID Number (এনআইডি নম্বর) <span class="text-red-500">*</span></label>
                                <input type="text" name="nid_number" value="{{ old('nid_number', $serviceEntry->nid_number) }}" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3">
                                @error('nid_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Mobile Number (মোবাইল নম্বর) <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone" value="{{ old('phone', $serviceEntry->phone) }}" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3">
                                @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Email Address (ইমেইল - ঐচ্ছিক)</label>
                                <input type="email" name="email" value="{{ old('email', $serviceEntry->email) }}" class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3">
                                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 pt-6 border-t">
                        <h2 class="text-xl font-bold text-slate-800 border-b pb-2">Location & Coverage (অবস্থান)</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Division (বিভাগ) <span class="text-red-500">*</span></label>
                                <select name="division_id" x-model="selectedDivision" @change="fetchDistricts" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3">
                                    <option value="">Select Division</option>
                                    @foreach($divisions as $division)
                                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                                    @endforeach
                                </select>
                                @error('division_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">District (জেলা) <span class="text-red-500">*</span></label>
                                <select name="district_id" x-model="selectedDistrict" @change="fetchUpazilas" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3" :disabled="districts.length === 0">
                                    <option value="">Select District</option>
                                    <template x-for="dist in districts" :key="dist.id">
                                        <option :value="dist.id" x-text="dist.name" :selected="dist.id == '{{ old('district_id', $serviceEntry->district_id) }}'"></option>
                                    </template>
                                </select>
                                @error('district_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Upazila (উপজেলা) <span class="text-red-500">*</span></label>
                                <select name="upazila_id" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3" :disabled="upazilas.length === 0">
                                    <option value="">Select Upazila</option>
                                    <template x-for="upa in upazilas" :key="upa.id">
                                        <option :value="upa.id" x-text="upa.name" :selected="upa.id == '{{ old('upazila_id', $serviceEntry->upazila_id) }}'"></option>
                                    </template>
                                </select>
                                @error('upazila_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Full Address (পূর্ণাঙ্গ ঠিকানা) <span class="text-red-500">*</span></label>
                            <input type="text" name="address" value="{{ old('address', $serviceEntry->address) }}" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50 py-3">
                            @error('address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="space-y-6 pt-6 border-t">
                        <h2 class="text-xl font-bold text-slate-800 border-b pb-2">Features & Policies (অন্যান্য)</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex items-center gap-3 p-4 border rounded-xl hover:bg-slate-50 cursor-pointer transition">
                                <input type="checkbox" name="has_emergency_service" value="1" {{ old('has_emergency_service', $serviceEntry->has_emergency_service) ? 'checked' : '' }} class="w-5 h-5 text-emerald-600 rounded">
                                <div>
                                    <p class="font-bold text-slate-800">Emergency Services Available</p>
                                    <p class="text-xs text-slate-500">জরুরি সেবা প্রদান করা হয় কিনা</p>
                                </div>
                            </label>
                            
                            <label class="flex items-center gap-3 p-4 border rounded-xl hover:bg-slate-50 cursor-pointer transition">
                                <input type="checkbox" name="is_24_7" value="1" {{ old('is_24_7', $serviceEntry->is_24_7) ? 'checked' : '' }} class="w-5 h-5 text-emerald-600 rounded">
                                <div>
                                    <p class="font-bold text-slate-800">24/7 Services Available</p>
                                    <p class="text-xs text-slate-500">দিন-রাত ২৪ ঘণ্টা সেবা দেওয়া হয় কিনা</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="pt-8 flex gap-4">
                        <button type="submit" class="flex-1 bg-[#059669] hover:bg-emerald-700 text-white font-black text-lg py-4 rounded-xl shadow-lg shadow-emerald-600/30 transition duration-300 transform hover:-translate-y-1">
                            আপডেট করুন (Update Application)
                        </button>
                        <a href="{{ route('services.my-applications') }}" class="px-8 py-4 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl transition flex items-center justify-center">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function locationData() {
        return {
            selectedDivision: '{{ old('division_id', $serviceEntry->division_id) }}',
            selectedDistrict: '{{ old('district_id', $serviceEntry->district_id) }}',
            districts: [],
            upazilas: [],
            
            async init() {
                if (this.selectedDivision) {
                    await this.fetchDistricts();
                    if (this.selectedDistrict) {
                        await this.fetchUpazilas();
                    }
                }
            },
            
            async fetchDistricts() {
                this.selectedDistrict = this.selectedDistrict || '';
                this.upazilas = [];
                if (!this.selectedDivision) {
                    this.districts = [];
                    return;
                }
                const res = await fetch('/api/districts/' + this.selectedDivision);
                this.districts = await res.json();
            },
            
            async fetchUpazilas() {
                if (!this.selectedDistrict) {
                    this.upazilas = [];
                    return;
                }
                const res = await fetch('/api/upazilas/' + this.selectedDistrict);
                this.upazilas = await res.json();
            }
        }
    }

    function categoryDropdown() {
        return {
            open: false,
            search: '',
            selectedId: '{{ old('category_id', $serviceEntry->category_id) }}',
            selectedName: '',
            categories: [
                @foreach($categories as $cat)
                    { id: '{{ $cat->id }}', name: '{!! addslashes($cat->name) !!}' },
                @endforeach
            ],
            init() {
                if (this.selectedId) {
                    if (this.selectedId === 'other') {
                        this.selectedName = 'অন্যান্য (Add New Category)';
                    } else {
                        let matched = this.categories.find(c => c.id == this.selectedId);
                        if (matched) {
                            this.selectedName = matched.name;
                        }
                    }
                }
            },
            get filteredCategories() {
                if (!this.search) return this.categories;
                return this.categories.filter(c => c.name.toLowerCase().includes(this.search.toLowerCase()));
            },
            selectCategory(cat) {
                if (cat === 'other') {
                    this.selectedId = 'other';
                    this.selectedName = 'অন্যান্য (Add New Category)';
                } else {
                    this.selectedId = cat.id;
                    this.selectedName = cat.name;
                }
                this.open = false;
                this.search = '';
            }
        }
    }
</script>
@endsection
