@extends('layouts.dashboard')

@section('title', 'Edit Ad - Zila Seba')

@section('dashboard_content')
<div class="space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] p-6 md:p-10 shadow-sm border border-slate-100 dark:border-slate-800">
        <div class="mb-10 border-b border-slate-100 dark:border-slate-800 pb-8 text-center md:text-left">
                        <h1 class="text-4xl font-black text-slate-800 tracking-tight">Edit Your Ad</h1>
                        <p class="text-slate-500 mt-2">Fill in the details to list your item or property in your local district.</p>
                    </div>

                    <form action="{{ route('marketplace.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8"
                          x-data="marketplaceForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Ad Type Dropdown -->
                            <div class="space-y-2 relative">
                                <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-2">Ad Type <span class="text-primary">*</span></label>
                                
                                <input type="hidden" name="type" :value="selectedType" required>
                                
                                <button type="button" @click="typeOpen = !typeOpen" @click.away="typeOpen = false"
                                        class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700/80 rounded-2xl px-6 py-4 text-sm font-bold shadow-inner flex items-center justify-between text-slate-700 dark:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-700 transition-all focus:ring-2 focus:ring-primary/20">
                                    <div class="flex items-center gap-3">
                                        <span class="text-slate-400"><i class="fas fa-bullhorn text-xs"></i></span>
                                        <span x-text="getTypeLabel()">Select Type</span>
                                    </div>
                                    <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': typeOpen}">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </span>
                                </button>

                                <div x-show="typeOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95"
                                     class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                                    <button type="button" @click="selectedType = 'sell'; typeOpen = false"
                                            class="w-full px-6 py-3 text-left text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-primary/5 hover:text-primary dark:hover:bg-primary/10 transition-colors flex items-center justify-between"
                                            :class="{'bg-primary/5 text-primary dark:bg-primary/10': selectedType === 'sell'}">
                                        <span>Selling</span>
                                        <span x-show="selectedType === 'sell'" class="text-xs text-primary"><i class="fas fa-check"></i></span>
                                    </button>
                                    <button type="button" @click="selectedType = 'buy'; typeOpen = false"
                                            class="w-full px-6 py-3 text-left text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-primary/5 hover:text-primary dark:hover:bg-primary/10 transition-colors flex items-center justify-between"
                                            :class="{'bg-primary/5 text-primary dark:bg-primary/10': selectedType === 'buy'}">
                                        <span>Buying</span>
                                        <span x-show="selectedType === 'buy'" class="text-xs text-primary"><i class="fas fa-check"></i></span>
                                    </button>
                                    <button type="button" @click="selectedType = 'rent'; typeOpen = false"
                                            class="w-full px-6 py-3 text-left text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-primary/5 hover:text-primary dark:hover:bg-primary/10 transition-colors flex items-center justify-between"
                                            :class="{'bg-primary/5 text-primary dark:bg-primary/10': selectedType === 'rent'}">
                                        <span>Renting Out</span>
                                        <span x-show="selectedType === 'rent'" class="text-xs text-primary"><i class="fas fa-check"></i></span>
                                    </button>
                                </div>
                                @error('type') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                            </div>

                            <!-- Category Dropdown -->
                            <div class="space-y-2 relative">
                                <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-2">Category <span class="text-primary">*</span></label>
                                
                                <input type="hidden" name="category_id" :value="selectedCategory" required>
                                
                                <button type="button" @click="categoryOpen = !categoryOpen" @click.away="categoryOpen = false"
                                        class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700/80 rounded-2xl px-6 py-4 text-sm font-bold shadow-inner flex items-center justify-between text-slate-700 dark:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-700 transition-all focus:ring-2 focus:ring-primary/20">
                                    <div class="flex items-center gap-3">
                                        <span class="text-slate-400"><i class="fas fa-tag text-xs"></i></span>
                                        <span x-text="getCategoryLabel()">Select Category</span>
                                    </div>
                                    <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': categoryOpen}">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </span>
                                </button>

                                <div x-show="categoryOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95"
                                     class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                                    <template x-for="cat in categories" :key="cat.id">
                                        <button type="button" @click="selectedCategory = cat.id; categoryOpen = false"
                                                class="w-full px-6 py-3 text-left text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-primary/5 hover:text-primary dark:hover:bg-primary/10 transition-colors flex items-center justify-between"
                                                :class="{'bg-primary/5 text-primary dark:bg-primary/10': selectedCategory == cat.id}">
                                            <span x-text="cat.name"></span>
                                            <span x-show="selectedCategory == cat.id" class="text-xs text-primary"><i class="fas fa-check"></i></span>
                                        </button>
                                    </template>
                                    <button type="button" @click="selectedCategory = 'other'; categoryOpen = false"
                                            class="w-full px-6 py-3 text-left text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-primary/5 hover:text-primary dark:hover:bg-primary/10 transition-colors flex items-center justify-between"
                                            :class="{'bg-primary/5 text-primary dark:bg-primary/10': selectedCategory == 'other'}">
                                        <span>Other / Suggest a new category</span>
                                        <span x-show="selectedCategory == 'other'" class="text-xs text-primary"><i class="fas fa-check"></i></span>
                                    </button>
                                </div>
                                @error('category_id') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror

                                <div class="space-y-2 pt-2" x-show="selectedCategory === 'other'" x-transition x-cloak>
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">New Category Name <span class="text-primary">*</span></label>
                                    <input type="text" name="new_category" value="{{ old('new_category') }}" :required="selectedCategory === 'other'"
                                           class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner" 
                                           placeholder="Enter category name...">
                                    @error('new_category') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Upload Images <span class="text-primary">*</span></label>
                            
                            <div class="grid grid-cols-3 gap-4 md:gap-6 mt-2">
                                <!-- Slot 1 -->
                                <div class="relative group aspect-square rounded-3xl overflow-hidden border-2 border-dashed border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 flex flex-col items-center justify-center cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800/80 transition-all shadow-sm"
                                     @click="triggerUpload(0)">
                                     <!-- If occupied -->
                                     <template x-if="slots[0]">
                                         <div class="absolute inset-0 w-full h-full">
                                             <img :src="slots[0].url" class="w-full h-full object-cover">
                                             <button type="button" @click.stop="clearSlot(0)" class="absolute top-2.5 right-2.5 bg-red-600 hover:bg-red-700 text-white w-7 h-7 rounded-full flex items-center justify-center shadow transition transform hover:scale-110 duration-205 z-20">
                                                 <i class="fas fa-times text-xs"></i>
                                             </button>
                                             <div class="absolute bottom-0 left-0 right-0 bg-primary/95 text-white text-[9px] font-black uppercase tracking-wider py-1.5 text-center backdrop-blur-sm">
                                                 Featured Image
                                             </div>
                                         </div>
                                     </template>
                                     <!-- If empty -->
                                     <template x-if="!slots[0]">
                                         <div class="flex flex-col items-center justify-center p-3 text-center space-y-2 pointer-events-none">
                                             <span class="text-3xl">📸</span>
                                             <div>
                                                 <span class="block text-xs font-black text-slate-700 dark:text-slate-200 uppercase tracking-wider">Main Photo</span>
                                                 <span class="block text-[9px] text-slate-400 mt-0.5">Click to upload</span>
                                             </div>
                                         </div>
                                     </template>
                                </div>

                                <!-- Slot 2 -->
                                <div class="relative group aspect-square rounded-3xl overflow-hidden border-2 border-dashed border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 flex flex-col items-center justify-center cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800/80 transition-all shadow-sm"
                                     @click="triggerUpload(1)">
                                     <!-- If occupied -->
                                     <template x-if="slots[1]">
                                         <div class="absolute inset-0 w-full h-full">
                                             <img :src="slots[1].url" class="w-full h-full object-cover">
                                             <button type="button" @click.stop="clearSlot(1)" class="absolute top-2.5 right-2.5 bg-red-600 hover:bg-red-700 text-white w-7 h-7 rounded-full flex items-center justify-center shadow transition transform hover:scale-110 duration-205 z-20">
                                                 <i class="fas fa-times text-xs"></i>
                                             </button>
                                         </div>
                                     </template>
                                     <!-- If empty -->
                                     <template x-if="!slots[1]">
                                         <div class="flex flex-col items-center justify-center p-3 text-center space-y-2 pointer-events-none">
                                             <span class="text-3xl">➕</span>
                                             <div>
                                                 <span class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Photo 2</span>
                                                 <span class="block text-[9px] text-slate-400 mt-0.5">Optional</span>
                                             </div>
                                         </div>
                                     </template>
                                </div>

                                <!-- Slot 3 -->
                                <div class="relative group aspect-square rounded-3xl overflow-hidden border-2 border-dashed border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 flex flex-col items-center justify-center cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800/80 transition-all shadow-sm"
                                     @click="triggerUpload(2)">
                                     <!-- If occupied -->
                                     <template x-if="slots[2]">
                                         <div class="absolute inset-0 w-full h-full">
                                             <img :src="slots[2].url" class="w-full h-full object-cover">
                                             <button type="button" @click.stop="clearSlot(2)" class="absolute top-2.5 right-2.5 bg-red-600 hover:bg-red-700 text-white w-7 h-7 rounded-full flex items-center justify-center shadow transition transform hover:scale-110 duration-205 z-20">
                                                 <i class="fas fa-times text-xs"></i>
                                             </button>
                                         </div>
                                     </template>
                                     <!-- If empty -->
                                     <template x-if="!slots[2]">
                                         <div class="flex flex-col items-center justify-center p-3 text-center space-y-2 pointer-events-none">
                                             <span class="text-3xl">➕</span>
                                             <div>
                                                 <span class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Photo 3</span>
                                                 <span class="block text-[9px] text-slate-400 mt-0.5">Optional</span>
                                             </div>
                                         </div>
                                     </template>
                                </div>
                            </div>

                            <!-- Hidden File Inputs -->
                            <input type="file" name="images[0]" x-ref="fileInput0" class="hidden" accept="image/*" @change="handleFileSelect($event, 0)">
                            <input type="file" name="images[1]" x-ref="fileInput1" class="hidden" accept="image/*" @change="handleFileSelect($event, 1)">
                            <input type="file" name="images[2]" x-ref="fileInput2" class="hidden" accept="image/*" @change="handleFileSelect($event, 2)">

                            <!-- Hidden Inputs for Deleted Images -->
                            <template x-for="id in deletedImageIds" :key="id">
                                <input type="hidden" name="deleted_images[]" :value="id">
                            </template>

                            @error('images') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Ad Title <span class="text-primary">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $post->title) }}" required 
                                   class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner" 
                                   placeholder="e.g. Fresh Mangoes from Rajshahi">
                            @error('title') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Price (৳) <span class="text-primary">*</span></label>
                            <input type="number" name="price" value="{{ old('price', $post->price) }}" required min="0" 
                                   class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner" 
                                   placeholder="e.g. 500">
                            @error('price') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Description <span class="text-primary">*</span></label>
                            <textarea name="description" required rows="5" 
                                      class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner" 
                                      placeholder="Describe your item in detail...">{{ old('description', $post->description) }}</textarea>
                            @error('description') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Division Dropdown -->
                            <div class="space-y-2 relative">
                                <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-2">Division <span class="text-primary">*</span></label>
                                
                                <input type="hidden" name="division_id" :value="selectedDivision" required>
                                
                                <button type="button" @click="divisionOpen = !divisionOpen" @click.away="divisionOpen = false"
                                        class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700/80 rounded-2xl px-6 py-4 text-sm font-bold shadow-inner flex items-center justify-between text-slate-700 dark:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-700 transition-all focus:ring-2 focus:ring-primary/20">
                                    <div class="flex items-center gap-3">
                                        <span class="text-slate-400"><i class="fas fa-landmark text-xs"></i></span>
                                        <span x-text="getDivisionLabel()">Select Division</span>
                                    </div>
                                    <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': divisionOpen}">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </span>
                                </button>

                                <div x-show="divisionOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95"
                                     class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                                    <template x-for="div in divisions" :key="div.id">
                                        <button type="button" @click="selectedDivision = div.id; fetchDistricts(div.id); divisionOpen = false"
                                                class="w-full px-6 py-3 text-left text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-primary/5 hover:text-primary dark:hover:bg-primary/10 transition-colors flex items-center justify-between"
                                                :class="{'bg-primary/5 text-primary dark:bg-primary/10': selectedDivision == div.id}">
                                            <span x-text="div.name"></span>
                                            <span x-show="selectedDivision == div.id" class="text-xs text-primary"><i class="fas fa-check"></i></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- District Dropdown -->
                            <div class="space-y-2 relative">
                                <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-2">District <span class="text-primary">*</span></label>
                                
                                <input type="hidden" name="district_id" :value="selectedDistrict" required>
                                
                                <button type="button" @click="districtOpen = !districtOpen" @click.away="districtOpen = false" :disabled="!selectedDivision"
                                        class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700/80 rounded-2xl px-6 py-4 text-sm font-bold shadow-inner flex items-center justify-between text-slate-700 dark:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-700 transition-all focus:ring-2 focus:ring-primary/20 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <div class="flex items-center gap-3">
                                        <span class="text-slate-400"><i class="fas fa-map text-xs"></i></span>
                                        <span x-text="getDistrictLabel()">Select District</span>
                                    </div>
                                    <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': districtOpen}">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </span>
                                </button>

                                <div x-show="districtOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95"
                                     class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                                    <template x-for="dist in districts" :key="dist.id">
                                        <button type="button" @click="selectedDistrict = dist.id; fetchUpazilas(dist.id); districtOpen = false"
                                                class="w-full px-6 py-3 text-left text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-primary/5 hover:text-primary dark:hover:bg-primary/10 transition-colors flex items-center justify-between"
                                                :class="{'bg-primary/5 text-primary dark:bg-primary/10': selectedDistrict == dist.id}">
                                            <span x-text="dist.name"></span>
                                            <span x-show="selectedDistrict == dist.id" class="text-xs text-primary"><i class="fas fa-check"></i></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- Upazila Dropdown -->
                            <div class="space-y-2 relative">
                                <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-2">Upazila <span class="text-primary">*</span></label>
                                
                                <input type="hidden" name="upazila_id" :value="selectedUpazila" required>
                                
                                <button type="button" @click="upazilaOpen = !upazilaOpen" @click.away="upazilaOpen = false" :disabled="!selectedDistrict"
                                        class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700/80 rounded-2xl px-6 py-4 text-sm font-bold shadow-inner flex items-center justify-between text-slate-700 dark:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-700 transition-all focus:ring-2 focus:ring-primary/20 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <div class="flex items-center gap-3">
                                        <span class="text-slate-400"><i class="fas fa-map-marker-alt text-xs"></i></span>
                                        <span x-text="getUpazilaLabel()">Select Upazila</span>
                                    </div>
                                    <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': upazilaOpen}">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </span>
                                </button>

                                <div x-show="upazilaOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95"
                                     class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                                    <template x-for="upz in upazilas" :key="upz.id">
                                        <button type="button" @click="selectedUpazila = upz.id; upazilaOpen = false"
                                                class="w-full px-6 py-3 text-left text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-primary/5 hover:text-primary dark:hover:bg-primary/10 transition-colors flex items-center justify-between"
                                                :class="{'bg-primary/5 text-primary dark:bg-primary/10': selectedUpazila == upz.id}">
                                            <span x-text="upz.name"></span>
                                            <span x-show="selectedUpazila == upz.id" class="text-xs text-primary"><i class="fas fa-check"></i></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="pt-10">
                            <button type="submit" class="w-full bg-slate-900 text-white font-black py-6 rounded-[2rem] shadow-2xl shadow-slate-300 hover:bg-primary transition-all transform hover:-translate-y-1 text-xl">
                                Update Ad
                            </button>
                        </div>
                    </form>
                </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('marketplaceForm', () => ({
            districts: [],
            upazilas: [],
            
            // Values
            selectedType: '{{ old('type', $post->type ?? 'sell') }}',
            selectedCategory: '{{ old('category_id', $post->category_id ?? '') }}',
            selectedDivision: '{{ old('division_id', $post->division_id ?? '') }}',
            selectedDistrict: '{{ old('district_id', $post->district_id ?? '') }}',
            selectedUpazila: '{{ old('upazila_id', $post->upazila_id ?? '') }}',
            
            // Open states
            typeOpen: false,
            categoryOpen: false,
            divisionOpen: false,
            districtOpen: false,
            upazilaOpen: false,
            
            categories: @json($categories),
            divisions: @json($divisions),
            
            // Image uploader properties
            slots: [null, null, null],
            deletedImageIds: [],
            
            async init() {
                // Load existing division/district/upazila values
                if (this.selectedDivision) {
                    const res = await fetch('/api/districts/' + this.selectedDivision);
                    this.districts = await res.json();
                }
                if (this.selectedDistrict) {
                    const res = await fetch('/api/upazilas/' + this.selectedDistrict);
                    this.upazilas = await res.json();
                }
                
                // Populate existing images
                const existing = @json($post->images->map(fn($img) => [
                    'id' => $img->id,
                    'url' => Storage::url($img->image_path),
                    'is_primary' => $img->is_primary
                ]));
                
                existing.forEach((img, index) => {
                    if (index < 3) {
                        this.slots[index] = {
                            id: img.id,
                            url: img.url,
                            isExisting: true,
                            isPrimary: img.is_primary
                        };
                    }
                });
            },
            
            async fetchDistricts(divId) {
                if (!divId) {
                    this.districts = [];
                    this.upazilas = [];
                    this.selectedDistrict = '';
                    this.selectedUpazila = '';
                    return;
                }
                const res = await fetch('/api/districts/' + divId);
                this.districts = await res.json();
                this.upazilas = [];
                this.selectedDistrict = '';
                this.selectedUpazila = '';
            },
            
            async fetchUpazilas(distId) {
                if (!distId) {
                    this.upazilas = [];
                    this.selectedUpazila = '';
                    return;
                }
                const res = await fetch('/api/upazilas/' + distId);
                this.upazilas = await res.json();
                this.selectedUpazila = '';
            },
            
            getTypeLabel() {
                if (this.selectedType === 'sell') return 'Selling';
                if (this.selectedType === 'buy') return 'Buying';
                if (this.selectedType === 'rent') return 'Renting Out';
                return 'Select Type';
            },
            
            getCategoryLabel() {
                if (this.selectedCategory === 'other') return 'Other / Suggest new';
                const found = this.categories.find(c => c.id == this.selectedCategory);
                return found ? found.name : 'Select Category';
            },
            
            getDivisionLabel() {
                const found = this.divisions.find(d => d.id == this.selectedDivision);
                return found ? found.name : 'Select Division';
            },
            
            getDistrictLabel() {
                const found = this.districts.find(d => d.id == this.selectedDistrict);
                return found ? found.name : 'Select District';
            },
            
            getUpazilaLabel() {
                const found = this.upazilas.find(u => u.id == this.selectedUpazila);
                return found ? found.name : 'Select Upazila';
            },
            
            // Image uploader methods
            triggerUpload(index) {
                if (index === 0) this.$refs.fileInput0.click();
                if (index === 1) this.$refs.fileInput1.click();
                if (index === 2) this.$refs.fileInput2.click();
            },
            
            handleFileSelect(e, index) {
                const file = e.target.files[0];
                if (!file) return;
                
                if (file.size > 2 * 1024 * 1024) {
                    alert('Image size cannot exceed 2MB.');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = (event) => {
                    if (this.slots[index] && this.slots[index].isExisting) {
                        this.deletedImageIds.push(this.slots[index].id);
                    }
                    this.slots[index] = {
                        id: null,
                        url: event.target.result,
                        isExisting: false,
                        file: file
                    };
                };
                reader.readAsDataURL(file);
            },
            
            clearSlot(index) {
                if (this.slots[index] && this.slots[index].isExisting) {
                    this.deletedImageIds.push(this.slots[index].id);
                }
                this.slots[index] = null;
                if (index === 0) this.$refs.fileInput0.value = '';
                if (index === 1) this.$refs.fileInput1.value = '';
                if (index === 2) this.$refs.fileInput2.value = '';
            }
        }));
    });
</script>
@endsection
