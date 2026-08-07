@extends('layouts.dashboard')

@section('title', 'Post an Ad - Marketplace | Zila Seba')

@section('dashboard_content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8 py-2">
    
    <!-- Hero / Header Banner -->
    <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 rounded-3xl sm:rounded-[2.5rem] p-5 sm:p-8 md:p-10 text-white shadow-xl shadow-emerald-950/20 border border-slate-800">
        <!-- Ambient Glowing Orbs -->
        <div class="absolute -top-16 -right-16 w-56 h-56 bg-emerald-500/20 rounded-full blur-[80px] pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-56 h-56 bg-primary/20 rounded-full blur-[80px] pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="space-y-2.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[11px] font-extrabold uppercase tracking-widest backdrop-blur-md">
                    <span>✨</span> Local Marketplace
                </div>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">Create Your Advertisement</h1>
                <p class="text-slate-300 text-xs sm:text-sm max-w-xl leading-relaxed">
                    Connect directly with verified buyers and sellers in your district. Fast, easy, and free.
                </p>
            </div>
            
            <div class="hidden lg:flex items-center gap-3.5 bg-white/5 border border-white/10 backdrop-blur-md p-4 rounded-2xl shrink-0">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-primary to-emerald-400 flex items-center justify-center text-white text-lg shadow-lg shadow-primary/30">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Target Audience</p>
                    <p class="text-xs font-black text-white">Verified Local District</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form Container -->
    <form action="{{ route('marketplace.store') }}" method="POST" enctype="multipart/form-data" 
          class="space-y-6 sm:space-y-8" x-data="marketplaceForm">
        @csrf

        <!-- Card 1: Ad Type Selection -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl sm:rounded-[2.5rem] p-5 sm:p-8 shadow-sm border border-slate-100 dark:border-slate-800 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-primary flex items-center justify-center font-black text-sm shrink-0">
                    1
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 dark:text-white">Choose Ad Purpose</h2>
                    <p class="text-[11px] sm:text-xs text-slate-400">Select what you want to achieve with this listing</p>
                </div>
            </div>

            <input type="hidden" name="type" :value="selectedType" required>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4">
                <!-- Selling Card -->
                <div @click="selectedType = 'sell'"
                     class="relative p-4 sm:p-5 rounded-2xl sm:rounded-3xl border-2 transition-all duration-300 cursor-pointer select-none flex flex-col justify-between space-y-3 group"
                     :class="selectedType === 'sell' ? 'border-emerald-500 bg-emerald-500/5 dark:bg-emerald-500/10 shadow-md shadow-emerald-500/10' : 'border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 hover:border-slate-300 dark:hover:border-slate-700'">
                    <div class="flex items-start justify-between">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm transition-transform group-hover:scale-110"
                             :class="selectedType === 'sell' ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'">
                            <i class="fas fa-tag"></i>
                        </div>
                        <span x-show="selectedType === 'sell'" class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] shadow">
                            <i class="fas fa-check"></i>
                        </span>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800 dark:text-white">Selling</h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">I want to sell my item or product</p>
                    </div>
                </div>

                <!-- Buying Card -->
                <div @click="selectedType = 'buy'"
                     class="relative p-4 sm:p-5 rounded-2xl sm:rounded-3xl border-2 transition-all duration-300 cursor-pointer select-none flex flex-col justify-between space-y-3 group"
                     :class="selectedType === 'buy' ? 'border-emerald-500 bg-emerald-500/5 dark:bg-emerald-500/10 shadow-md shadow-emerald-500/10' : 'border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 hover:border-slate-300 dark:hover:border-slate-700'">
                    <div class="flex items-start justify-between">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm transition-transform group-hover:scale-110"
                             :class="selectedType === 'buy' ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <span x-show="selectedType === 'buy'" class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] shadow">
                            <i class="fas fa-check"></i>
                        </span>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800 dark:text-white">Buying</h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Looking to purchase an item</p>
                    </div>
                </div>

                <!-- Renting Card -->
                <div @click="selectedType = 'rent'"
                     class="relative p-4 sm:p-5 rounded-2xl sm:rounded-3xl border-2 transition-all duration-300 cursor-pointer select-none flex flex-col justify-between space-y-3 group"
                     :class="selectedType === 'rent' ? 'border-emerald-500 bg-emerald-500/5 dark:bg-emerald-500/10 shadow-md shadow-emerald-500/10' : 'border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 hover:border-slate-300 dark:hover:border-slate-700'">
                    <div class="flex items-start justify-between">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm transition-transform group-hover:scale-110"
                             :class="selectedType === 'rent' ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'">
                            <i class="fas fa-key"></i>
                        </div>
                        <span x-show="selectedType === 'rent'" class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] shadow">
                            <i class="fas fa-check"></i>
                        </span>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800 dark:text-white">Renting Out</h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Offer item or property for rent</p>
                    </div>
                </div>
            </div>
            @error('type') <span class="text-xs text-red-500 font-bold block">{{ $message }}</span> @enderror
        </div>

        <!-- Card 2: Category Selection -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl sm:rounded-[2.5rem] p-5 sm:p-8 shadow-sm border border-slate-100 dark:border-slate-800 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-primary flex items-center justify-center font-black text-sm shrink-0">
                    2
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 dark:text-white">Item Category</h2>
                    <p class="text-[11px] sm:text-xs text-slate-400">Select the category that best matches your listing</p>
                </div>
            </div>

            <input type="hidden" name="category_id" :value="selectedCategory" required>

            <!-- Popular Category Quick Pills (Clean Filter) -->
            <div class="space-y-2.5">
                <label class="text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest block">
                    Quick Select Category
                </label>
                <div class="flex flex-wrap gap-2">
                    <template x-for="cat in getFilteredCategories().slice(0, 8)" :key="cat.id">
                        <button type="button" @click="selectedCategory = cat.id"
                                class="px-3.5 py-2 rounded-xl text-xs font-bold border transition-all cursor-pointer select-none"
                                :class="selectedCategory == cat.id ? 'bg-emerald-500 text-white border-emerald-500 shadow-sm' : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-100 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700'">
                            <span x-text="cat.name"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Full Category Custom Dropdown -->
            <div class="space-y-2 relative pt-1">
                <label class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider block">
                    All Categories <span class="text-emerald-500">*</span>
                </label>
                
                <button type="button" @click="categoryOpen = !categoryOpen" @click.away="categoryOpen = false"
                        class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 sm:px-5 py-3.5 sm:py-4 text-xs sm:text-sm font-bold flex items-center justify-between text-slate-800 dark:text-slate-200 hover:border-emerald-500 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xs shrink-0">
                            <i class="fas fa-th-list"></i>
                        </span>
                        <span x-text="getCategoryLabel()">Select Category</span>
                    </div>
                    <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': categoryOpen}">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </span>
                </button>

                <div x-show="categoryOpen" 
                     x-transition:enter="transition ease-out duration-150" 
                     x-transition:enter-start="opacity-0 transform scale-95" 
                     x-transition:enter-end="opacity-100 transform scale-100" 
                     x-transition:leave="transition ease-in duration-100" 
                     x-transition:leave-start="opacity-100 transform scale-100" 
                     x-transition:leave-end="opacity-0 transform scale-95"
                     class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                    <template x-for="cat in getFilteredCategories()" :key="cat.id">
                        <button type="button" @click="selectedCategory = cat.id; categoryOpen = false"
                                class="w-full px-5 py-3 text-left text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-700/60 hover:text-emerald-600 transition-colors flex items-center justify-between"
                                :class="{'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400': selectedCategory == cat.id}">
                            <span x-text="cat.name"></span>
                            <span x-show="selectedCategory == cat.id" class="text-xs text-emerald-500"><i class="fas fa-check"></i></span>
                        </button>
                    </template>
                    <button type="button" @click="selectedCategory = 'other'; categoryOpen = false"
                            class="w-full px-5 py-3 text-left text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-700/60 hover:text-emerald-600 transition-colors flex items-center justify-between border-t border-slate-100 dark:border-slate-700 mt-1"
                            :class="{'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400': selectedCategory == 'other'}">
                        <span>Other / Suggest new category</span>
                        <span x-show="selectedCategory == 'other'" class="text-xs text-emerald-500"><i class="fas fa-check"></i></span>
                    </button>
                </div>
                @error('category_id') <span class="text-xs text-red-500 font-bold block">{{ $message }}</span> @enderror

                <div class="space-y-2 pt-2" x-show="selectedCategory === 'other'" x-transition x-cloak>
                    <label class="text-xs font-black text-slate-500 uppercase tracking-wider block">New Category Name <span class="text-emerald-500">*</span></label>
                    <input type="text" name="new_category" value="{{ old('new_category') }}" :required="selectedCategory === 'other'"
                           class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3.5 text-xs sm:text-sm font-bold text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20" 
                           placeholder="Type the category name...">
                    @error('new_category') <span class="text-xs text-red-500 font-bold block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Card 3: Photos & Media (Side-by-side 3 columns on mobile) -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl sm:rounded-[2.5rem] p-5 sm:p-8 shadow-sm border border-slate-100 dark:border-slate-800 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-primary flex items-center justify-center font-black text-sm shrink-0">
                    3
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 dark:text-white">Photos & Media</h2>
                    <p class="text-[11px] sm:text-xs text-slate-400">Add up to 3 clear photos (Max 2MB per file)</p>
                </div>
            </div>

            <!-- Compact 3 Column Grid on Mobile -->
            <div class="grid grid-cols-3 gap-2.5 sm:gap-4">
                <!-- Slot 1 (Featured) -->
                <div class="relative group aspect-square rounded-2xl sm:rounded-3xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/50 flex flex-col items-center justify-center cursor-pointer hover:border-emerald-500 hover:bg-emerald-50/30 dark:hover:bg-slate-800 transition-all overflow-hidden shadow-sm"
                     @click="triggerUpload(0)">
                    <template x-if="slots[0]">
                        <div class="absolute inset-0 w-full h-full">
                            <img :src="slots[0].url" class="w-full h-full object-cover">
                            <button type="button" @click.stop="clearSlot(0)" class="absolute top-2 right-2 bg-red-600 hover:bg-red-700 text-white w-6 h-6 sm:w-8 sm:h-8 rounded-full flex items-center justify-center shadow-lg transition transform hover:scale-110 z-20">
                                <i class="fas fa-times text-[10px] sm:text-xs"></i>
                            </button>
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent text-white text-[8px] sm:text-[10px] font-black uppercase tracking-wider py-1.5 text-center">
                                ⭐ Cover Photo
                            </div>
                        </div>
                    </template>
                    <template x-if="!slots[0]">
                        <div class="flex flex-col items-center justify-center p-2 text-center space-y-1 sm:space-y-2 pointer-events-none">
                            <div class="w-8 h-8 sm:w-11 sm:h-11 rounded-xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center text-sm sm:text-lg group-hover:scale-110 transition-transform">
                                📸
                            </div>
                            <div>
                                <span class="block text-[10px] sm:text-xs font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider leading-tight">Main Cover</span>
                                <span class="block text-[8px] sm:text-[10px] text-slate-400 mt-0.5">Click to upload</span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Slot 2 -->
                <div class="relative group aspect-square rounded-2xl sm:rounded-3xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/50 flex flex-col items-center justify-center cursor-pointer hover:border-emerald-500 hover:bg-emerald-50/30 dark:hover:bg-slate-800 transition-all overflow-hidden shadow-sm"
                     @click="triggerUpload(1)">
                    <template x-if="slots[1]">
                        <div class="absolute inset-0 w-full h-full">
                            <img :src="slots[1].url" class="w-full h-full object-cover">
                            <button type="button" @click.stop="clearSlot(1)" class="absolute top-2 right-2 bg-red-600 hover:bg-red-700 text-white w-6 h-6 sm:w-8 sm:h-8 rounded-full flex items-center justify-center shadow-lg transition transform hover:scale-110 z-20">
                                <i class="fas fa-times text-[10px] sm:text-xs"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="!slots[1]">
                        <div class="flex flex-col items-center justify-center p-2 text-center space-y-1 sm:space-y-2 pointer-events-none">
                            <div class="w-8 h-8 sm:w-11 sm:h-11 rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-400 flex items-center justify-center text-sm sm:text-lg group-hover:scale-110 transition-transform">
                                ➕
                            </div>
                            <div>
                                <span class="block text-[10px] sm:text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider leading-tight">Photo 2</span>
                                <span class="block text-[8px] sm:text-[10px] text-slate-400 mt-0.5">Optional</span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Slot 3 -->
                <div class="relative group aspect-square rounded-2xl sm:rounded-3xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/50 flex flex-col items-center justify-center cursor-pointer hover:border-emerald-500 hover:bg-emerald-50/30 dark:hover:bg-slate-800 transition-all overflow-hidden shadow-sm"
                     @click="triggerUpload(2)">
                    <template x-if="slots[2]">
                        <div class="absolute inset-0 w-full h-full">
                            <img :src="slots[2].url" class="w-full h-full object-cover">
                            <button type="button" @click.stop="clearSlot(2)" class="absolute top-2 right-2 bg-red-600 hover:bg-red-700 text-white w-6 h-6 sm:w-8 sm:h-8 rounded-full flex items-center justify-center shadow-lg transition transform hover:scale-110 z-20">
                                <i class="fas fa-times text-[10px] sm:text-xs"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="!slots[2]">
                        <div class="flex flex-col items-center justify-center p-2 text-center space-y-1 sm:space-y-2 pointer-events-none">
                            <div class="w-8 h-8 sm:w-11 sm:h-11 rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-400 flex items-center justify-center text-sm sm:text-lg group-hover:scale-110 transition-transform">
                                ➕
                            </div>
                            <div>
                                <span class="block text-[10px] sm:text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider leading-tight">Photo 3</span>
                                <span class="block text-[8px] sm:text-[10px] text-slate-400 mt-0.5">Optional</span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Hidden File Inputs -->
            <input type="file" name="images[0]" x-ref="fileInput0" class="hidden" accept="image/*" @change="handleFileSelect($event, 0)">
            <input type="file" name="images[1]" x-ref="fileInput1" class="hidden" accept="image/*" @change="handleFileSelect($event, 1)">
            <input type="file" name="images[2]" x-ref="fileInput2" class="hidden" accept="image/*" @change="handleFileSelect($event, 2)">

            @error('images') <span class="text-xs text-red-500 font-bold block">{{ $message }}</span> @enderror
        </div>

        <!-- Card 4: Listing Details & Pricing -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl sm:rounded-[2.5rem] p-5 sm:p-8 shadow-sm border border-slate-100 dark:border-slate-800 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-primary flex items-center justify-center font-black text-sm shrink-0">
                    4
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 dark:text-white">Listing Details</h2>
                    <p class="text-[11px] sm:text-xs text-slate-400">Title, price, and detailed description</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                <!-- Ad Title -->
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider block">
                        Ad Title <span class="text-emerald-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" name="title" value="{{ old('title') }}" required 
                               class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl pl-11 pr-4 py-3.5 text-xs sm:text-sm font-bold text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20" 
                               placeholder="e.g. Fresh Rajshahi Haribhanga Mangoes (20kg Box)">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fas fa-pen text-xs sm:text-sm"></i>
                        </span>
                    </div>
                    @error('title') <span class="text-xs text-red-500 font-bold block">{{ $message }}</span> @enderror
                </div>

                <!-- Price -->
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider block">
                        Price (৳) <span class="text-emerald-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="price" value="{{ old('price') }}" required min="0" 
                               class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl pl-11 pr-4 py-3.5 text-xs sm:text-sm font-bold text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20" 
                               placeholder="e.g. 1500">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-emerald-600 font-black text-sm sm:text-base">
                            ৳
                        </span>
                    </div>
                    @error('price') <span class="text-xs text-red-500 font-bold block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider block">
                    Detailed Description <span class="text-emerald-500">*</span>
                </label>
                <textarea name="description" required rows="4" 
                          class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 text-xs sm:text-sm font-bold text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20" 
                          placeholder="Provide details such as condition, size, reason for selling, features, delivery method, and contact preferences...">{{ old('description') }}</textarea>
                @error('description') <span class="text-xs text-red-500 font-bold block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Card 5: Location Details -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl sm:rounded-[2.5rem] p-5 sm:p-8 shadow-sm border border-slate-100 dark:border-slate-800 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-primary flex items-center justify-center font-black text-sm shrink-0">
                    5
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 dark:text-white">Location Details</h2>
                    <p class="text-[11px] sm:text-xs text-slate-400">Select Division, District, and Upazila</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                <!-- Division Dropdown -->
                <div class="space-y-2 relative">
                    <label class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Division <span class="text-emerald-500">*</span></label>
                    <input type="hidden" name="division_id" :value="selectedDivision" required>
                    
                    <button type="button" @click="divisionOpen = !divisionOpen" @click.away="divisionOpen = false"
                            class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 sm:px-5 py-3.5 text-xs sm:text-sm font-bold flex items-center justify-between text-slate-800 dark:text-slate-200 hover:border-emerald-500 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <div class="flex items-center gap-2.5">
                            <span class="text-slate-400"><i class="fas fa-landmark text-xs"></i></span>
                            <span x-text="getDivisionLabel()">Select Division</span>
                        </div>
                        <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': divisionOpen}">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </button>

                    <div x-show="divisionOpen" 
                         x-transition:enter="transition ease-out duration-150" 
                         x-transition:enter-start="opacity-0 transform scale-95" 
                         x-transition:enter-end="opacity-100 transform scale-100" 
                         x-transition:leave="transition ease-in duration-100" 
                         x-transition:leave-start="opacity-100 transform scale-100" 
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                        <template x-for="div in divisions" :key="div.id">
                            <button type="button" @click="selectedDivision = div.id; fetchDistricts(div.id); divisionOpen = false"
                                    class="w-full px-4 py-2.5 text-left text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-700/60 hover:text-emerald-600 transition-colors flex items-center justify-between"
                                    :class="{'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400': selectedDivision == div.id}">
                                <span x-text="div.name"></span>
                                <span x-show="selectedDivision == div.id" class="text-xs text-emerald-500"><i class="fas fa-check"></i></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- District Dropdown -->
                <div class="space-y-2 relative">
                    <label class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider block">District <span class="text-emerald-500">*</span></label>
                    <input type="hidden" name="district_id" :value="selectedDistrict" required>
                    
                    <button type="button" @click="districtOpen = !districtOpen" @click.away="districtOpen = false" :disabled="!selectedDivision"
                            class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 sm:px-5 py-3.5 text-xs sm:text-sm font-bold flex items-center justify-between text-slate-800 dark:text-slate-200 hover:border-emerald-500 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500/20 disabled:opacity-50 disabled:cursor-not-allowed">
                        <div class="flex items-center gap-2.5">
                            <span class="text-slate-400"><i class="fas fa-map text-xs"></i></span>
                            <span x-text="getDistrictLabel()">Select District</span>
                        </div>
                        <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': districtOpen}">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </button>

                    <div x-show="districtOpen" 
                         x-transition:enter="transition ease-out duration-150" 
                         x-transition:enter-start="opacity-0 transform scale-95" 
                         x-transition:enter-end="opacity-100 transform scale-100" 
                         x-transition:leave="transition ease-in duration-100" 
                         x-transition:leave-start="opacity-100 transform scale-100" 
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                        <template x-for="dist in districts" :key="dist.id">
                            <button type="button" @click="selectedDistrict = dist.id; fetchUpazilas(dist.id); districtOpen = false"
                                    class="w-full px-4 py-2.5 text-left text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-700/60 hover:text-emerald-600 transition-colors flex items-center justify-between"
                                    :class="{'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400': selectedDistrict == dist.id}">
                                <span x-text="dist.name"></span>
                                <span x-show="selectedDistrict == dist.id" class="text-xs text-emerald-500"><i class="fas fa-check"></i></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Upazila Dropdown -->
                <div class="space-y-2 relative">
                    <label class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Upazila <span class="text-emerald-500">*</span></label>
                    <input type="hidden" name="upazila_id" :value="selectedUpazila" required>
                    
                    <button type="button" @click="upazilaOpen = !upazilaOpen" @click.away="upazilaOpen = false" :disabled="!selectedDistrict"
                            class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 sm:px-5 py-3.5 text-xs sm:text-sm font-bold flex items-center justify-between text-slate-800 dark:text-slate-200 hover:border-emerald-500 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500/20 disabled:opacity-50 disabled:cursor-not-allowed">
                        <div class="flex items-center gap-2.5">
                            <span class="text-slate-400"><i class="fas fa-map-marker-alt text-xs"></i></span>
                            <span x-text="getUpazilaLabel()">Select Upazila</span>
                        </div>
                        <span class="text-slate-400 transition-transform duration-300" :class="{'rotate-180': upazilaOpen}">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </button>

                    <div x-show="upazilaOpen" 
                         x-transition:enter="transition ease-out duration-150" 
                         x-transition:enter-start="opacity-0 transform scale-95" 
                         x-transition:enter-end="opacity-100 transform scale-100" 
                         x-transition:leave="transition ease-in duration-100" 
                         x-transition:leave-start="opacity-100 transform scale-100" 
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="absolute z-50 mt-1.5 w-full bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 py-2 max-h-60 overflow-y-auto" x-cloak>
                        <template x-for="upz in upazilas" :key="upz.id">
                            <button type="button" @click="selectedUpazila = upz.id; upazilaOpen = false"
                                    class="w-full px-4 py-2.5 text-left text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-700/60 hover:text-emerald-600 transition-colors flex items-center justify-between"
                                    :class="{'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400': selectedUpazila == upz.id}">
                                <span x-text="upz.name"></span>
                                <span x-show="selectedUpazila == upz.id" class="text-xs text-emerald-500"><i class="fas fa-check"></i></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pro Tips Guidance Card -->
        <div class="bg-gradient-to-r from-emerald-500/10 via-primary/5 to-emerald-500/10 border border-emerald-500/20 rounded-2xl sm:rounded-[2rem] p-4 sm:p-5 text-slate-700 dark:text-slate-300 flex items-start gap-3.5">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-base sm:text-lg shrink-0 shadow-md shadow-emerald-500/30">
                💡
            </div>
            <div class="space-y-1">
                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 dark:text-white">Smart Seller Tips for 5x Faster Response:</h4>
                <ul class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-400 space-y-1 list-disc list-inside font-medium">
                    <li>Upload bright, clear photos showing real product condition.</li>
                    <li>Set a fair and realistic price to attract authentic local buyers.</li>
                    <li>Mention exact upazila & area for smooth local pickup or delivery.</li>
                </ul>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-1">
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-emerald-600 via-primary to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white font-black py-4 sm:py-5 rounded-2xl sm:rounded-[2.2rem] shadow-xl shadow-emerald-600/30 transition-all duration-300 transform hover:-translate-y-0.5 text-base sm:text-xl flex items-center justify-center gap-2.5 cursor-pointer active:scale-[0.99]">
                <span>🚀 Publish Advertisement Now</span>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('marketplaceForm', () => ({
            districts: [],
            upazilas: [],
            
            // Values
            selectedType: '{{ old('type', 'sell') }}',
            selectedCategory: '{{ old('category_id', '') }}',
            selectedDivision: '{{ old('division_id', '') }}',
            selectedDistrict: '{{ old('district_id', '') }}',
            selectedUpazila: '{{ old('upazila_id', '') }}',
            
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
            
            async init() {
                // Load existing division/district/upazila values (from validation old values if any)
                if (this.selectedDivision) {
                    const res = await fetch('/api/districts/' + this.selectedDivision);
                    this.districts = await res.json();
                }
                if (this.selectedDistrict) {
                    const res = await fetch('/api/upazilas/' + this.selectedDistrict);
                    this.upazilas = await res.json();
                }
            },
            
            getFilteredCategories() {
                if (!this.categories) return [];
                return this.categories.filter(c => c && c.name && c.name.trim().length > 1 && !c.name.includes('cxx'));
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
                    this.slots[index] = {
                        url: event.target.result,
                        file: file
                    };
                };
                reader.readAsDataURL(file);
            },
            
            clearSlot(index) {
                this.slots[index] = null;
                if (index === 0) this.$refs.fileInput0.value = '';
                if (index === 1) this.$refs.fileInput1.value = '';
                if (index === 2) this.$refs.fileInput2.value = '';
            }
        }));
    });
</script>
@endsection
