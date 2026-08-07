@extends('layouts.dashboard')

@section('title', 'Create Event - Dashboard')

@section('dashboard_content')
<div class="max-w-5xl mx-auto space-y-8">
    <div class="mb-8">
        <a href="{{ route('dashboard.events.index') }}" class="text-emerald-600 hover:text-emerald-700 text-xs font-black uppercase tracking-widest flex items-center space-x-2 mb-4 group transition">
            <i class="fa-solid fa-arrow-left text-[10px] transform group-hover:-translate-x-0.5 transition duration-200"></i>
            <span>Back to Events</span>
        </a>
        <h1 class="text-3xl font-black text-slate-800 dark:text-white tracking-tight">Publish New Event</h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm font-semibold mt-2">Publish details of local festivals, reunions, or community meetings to citizens.</p>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 dark:bg-rose-500/10 border border-rose-100 dark:border-rose-500/20 text-rose-700 dark:text-rose-400 px-6 py-4 rounded-2xl mb-8 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                <span class="font-extrabold text-sm uppercase tracking-wider">Please fix the errors below:</span>
            </div>
            <ul class="list-disc pl-5 font-bold text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden">
        <form action="{{ route('dashboard.events.store') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-12 space-y-12"
              x-data="{ 
                division: '{{ old('division_id') }}', 
                districts: [], 
                upazilas: [],
                async fetchDistricts(divId, defaultDist = null) {
                    if(!divId) return;
                    const res = await fetch('/api/districts/' + divId);
                    this.districts = await res.json();
                    if(defaultDist) {
                        setTimeout(() => { document.getElementById('event_district').value = defaultDist; this.fetchUpazilas(defaultDist, '{{ old('upazila_id') }}'); }, 100);
                    }
                },
                async fetchUpazilas(distId, defaultUpz = null) {
                    if(!distId) return;
                    const res = await fetch('/api/upazilas/' + distId);
                    this.upazilas = await res.json();
                    if(defaultUpz) {
                        setTimeout(() => { document.getElementById('event_upazila').value = defaultUpz; }, 100);
                    }
                }
              }"
              x-init="if(division) fetchDistricts(division, '{{ old('district_id') }}');">
            @csrf

            <!-- Basic Info -->
            <div class="space-y-6">
                <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <i class="fa-solid fa-circle-info text-emerald-500 text-base"></i>
                    <span>Basic Information</span>
                </h3>
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Event Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Boishakhi Mela 2026"
                           class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2 relative" x-data="categoryDropdown()" x-init="init()">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Category <span class="text-rose-500">*</span></label>
                        <button type="button" @click="open = !open" @click.away="open = false" 
                                class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner flex items-center justify-between text-left font-semibold">
                            <span x-text="selectedName || 'Select Category'" :class="selectedName ? 'text-slate-800 dark:text-slate-200' : 'text-slate-400'"></span>
                            <i class="fas fa-chevron-down text-slate-400 transition-transform duration-200" :class="open ? 'transform rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="category_id" x-model="selectedId" required>
                        @error('category_id') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror

                        <!-- Dropdown List -->
                        <div x-show="open" x-transition 
                             class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden max-h-72 flex flex-col"
                             style="display: none;">
                            <div class="p-3 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800 relative">
                                <i class="fas fa-search absolute left-6 top-1/2 transform -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input type="text" x-model="search" @keydown.escape="open=false" 
                                       placeholder="Search Category..." 
                                       class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl pl-9 pr-4 py-2 text-xs focus:ring-2 focus:ring-emerald-500/50 font-bold dark:text-white">
                            </div>
                            <div class="overflow-y-auto flex-1">
                                <template x-for="cat in filteredCategories" :key="cat.id">
                                    <button type="button" @click="selectCategory(cat)" 
                                            class="w-full text-left px-6 py-3 text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-emerald-50/50 dark:hover:bg-emerald-950/20 hover:text-emerald-600 dark:hover:text-emerald-400 transition flex items-center justify-between">
                                        <span x-text="cat.name"></span>
                                        <i class="fas fa-check text-emerald-500 text-xs" x-show="selectedId == cat.id"></i>
                                    </button>
                                </template>
                                <div x-show="filteredCategories.length === 0" class="text-center py-6 text-slate-400 dark:text-slate-500 text-xs">
                                    No categories found.
                                </div>
                            </div>
                            <button type="button" @click="selectCategory('new')" 
                                    class="w-full text-left px-6 py-4 text-sm font-black text-emerald-600 dark:text-emerald-400 bg-emerald-50/50 dark:bg-emerald-950/10 hover:bg-emerald-100/50 dark:hover:bg-emerald-950/20 border-t border-dashed border-emerald-100 dark:border-emerald-800/50 flex items-center gap-2">
                                <i class="fas fa-plus-circle"></i> + Add New Category
                            </button>
                        </div>

                        <!-- New Category Name Input -->
                        <div x-show="selectedId === 'new'" x-transition class="mt-4 p-4 bg-emerald-50/5 dark:bg-emerald-950/5 border border-dashed border-emerald-500 dark:border-emerald-800 rounded-2xl text-left" style="display: none;">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">New Category Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="new_category_name" value="{{ old('new_category_name') }}" :required="selectedId === 'new'"
                                   class="w-full mt-2 bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner font-semibold" 
                                   placeholder="e.g. Workshop">
                            @error('new_category_name') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Banner Image <span class="text-rose-500">*</span></label>
                        <input type="file" name="banner_image" accept="image/*" required
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-3 shadow-inner file:mr-4 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-emerald-500 file:text-white hover:file:bg-emerald-600 file:cursor-pointer cursor-pointer">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Event Description <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="5" required placeholder="Provide a detailed description..."
                              class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner resize-none leading-relaxed">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Date & Time -->
            <div class="space-y-6">
                <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <i class="fa-regular fa-clock text-emerald-500 text-base"></i>
                    <span>Date &amp; Time</span>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Event Date <span class="text-rose-500">*</span></label>
                        <input type="date" name="event_date" value="{{ old('event_date') }}" required
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Event Time <span class="text-rose-500">*</span></label>
                        <input type="time" name="event_time" value="{{ old('event_time') }}" required
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                    </div>
                </div>
            </div>

            <!-- Location -->
            <div class="space-y-6">
                <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <i class="fa-solid fa-map-location-dot text-emerald-500 text-base"></i>
                    <span>Location &amp; Venue</span>
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Division <span class="text-rose-500">*</span></label>
                        <select name="division_id" x-model="division" @change="fetchDistricts($event.target.value)" required
                                class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                            <option value="">Select Division</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}">{{ $division->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">District <span class="text-rose-500">*</span></label>
                        <select name="district_id" id="event_district" @change="fetchUpazilas($event.target.value)" required
                                class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                            <option value="">Select District</option>
                            <template x-for="dist in districts" :key="dist.id">
                                <option :value="dist.id" x-text="dist.name"></option>
                            </template>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Upazila <span class="text-rose-500">*</span></label>
                        <select name="upazila_id" id="event_upazila" required
                                class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                            <option value="">Select Upazila</option>
                            <template x-for="upz in upazilas" :key="upz.id">
                                <option :value="upz.id" x-text="upz.name"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Full Address <span class="text-rose-500">*</span></label>
                    <input type="text" name="location_address" value="{{ old('location_address') }}" required placeholder="e.g. Zila Shilpakala Academy"
                           class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Google Map Embed Code (Optional)</label>
                    <textarea name="map_embed_code" rows="3" placeholder="Paste the Google Maps HTML iframe embed code..."
                              class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner resize-none leading-relaxed">{{ old('map_embed_code') }}</textarea>
                </div>
            </div>

            <!-- Organizer & Extras -->
            <div class="space-y-6">
                <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <i class="fa-solid fa-user-tie text-emerald-500 text-base"></i>
                    <span>Organizer &amp; Contacts</span>
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Organizer Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="organizer_name" value="{{ old('organizer_name') }}" required placeholder="e.g. District Cultural Council"
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Contact Phone</label>
                        <input type="text" name="organizer_phone" value="{{ old('organizer_phone') }}" placeholder="e.g. 017XXXXXXXX"
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Contact Email</label>
                        <input type="email" name="organizer_email" value="{{ old('organizer_email') }}" placeholder="e.g. contact@organizer.org"
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Ticket/Registration Link</label>
                        <input type="url" name="ticket_registration_link" value="{{ old('ticket_registration_link') }}" placeholder="e.g. https://forms.gle/..."
                               class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-2xl px-6 py-4 shadow-inner">
                    </div>
                    <div class="space-y-3" x-data="{ 
                        images: [{ id: Date.now() }],
                        addInput() {
                            if(this.images.length < 3) {
                                this.images.push({ id: Date.now() });
                            }
                        },
                        removeInput(index) {
                            if(this.images.length > 1) {
                                this.images.splice(index, 1);
                            }
                        }
                    }">
                        <div class="flex items-center justify-between">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Event Gallery Images <span class="text-emerald-600 normal-case tracking-normal">(Max 3 images)</span></label>
                            <button type="button" @click="addInput" x-show="images.length < 3" class="text-[10px] font-black uppercase tracking-widest text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1 rounded-lg transition">
                                <i class="fa-solid fa-plus mr-1"></i> Add Image
                            </button>
                        </div>
                        
                        <div class="space-y-2">
                            <template x-for="(img, index) in images" :key="img.id">
                                <div class="flex items-center gap-3 bg-slate-50 dark:bg-slate-800/50 p-2 rounded-2xl border border-slate-100 dark:border-slate-800">
                                    <input type="file" name="gallery[]" accept="image/*"
                                           class="flex-1 bg-transparent dark:text-slate-200 border-none focus:ring-0 px-2 py-1 file:mr-4 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-emerald-500 file:text-white hover:file:bg-emerald-600 file:cursor-pointer cursor-pointer text-sm">
                                    <button type="button" @click="removeInput(index)" x-show="images.length > 1" class="text-rose-400 hover:text-rose-600 p-2 hover:bg-rose-50 rounded-lg transition" title="Remove image">
                                        <i class="fa-solid fa-xmark text-lg"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event Schedule -->
            <div class="space-y-6" x-data="{ schedules: [{ time: '', title: '' }] }">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2.5">
                        <i class="fa-solid fa-clipboard-list text-emerald-500 text-base"></i>
                        <span>Event Schedule</span>
                    </h3>
                    <button type="button" @click="schedules.push({ time: '', title: '' })" class="text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 px-4 py-2 rounded-xl transition">
                        <i class="fa-solid fa-plus mr-1"></i> Add Item
                    </button>
                </div>
                
                <div class="space-y-4">
                    <template x-for="(schedule, index) in schedules" :key="index">
                        <div class="flex gap-4 items-start bg-slate-50 dark:bg-slate-800/50 p-4 rounded-2xl relative group">
                            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Time Range</label>
                                    <input type="text" :name="`schedule[${index}][time]`" x-model="schedule.time" placeholder="e.g. 10:00 AM - 11:30 AM" required
                                           class="w-full bg-white dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-xl px-4 py-3 shadow-inner text-sm">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Session Title</label>
                                    <input type="text" :name="`schedule[${index}][title]`" x-model="schedule.title" placeholder="e.g. Opening Ceremony" required
                                           class="w-full bg-white dark:bg-slate-800 dark:text-slate-200 border-none focus:ring-2 focus:ring-emerald-500/50 rounded-xl px-4 py-3 shadow-inner text-sm">
                                </div>
                            </div>
                            <button type="button" @click="schedules.length > 1 ? schedules.splice(index, 1) : schedules[0] = {time:'', title:''}" 
                                    class="mt-7 text-rose-400 hover:text-rose-600 p-2 hover:bg-rose-50 rounded-lg transition" title="Remove">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-primary text-white font-extrabold text-sm uppercase tracking-widest py-5 px-10 rounded-3xl hover:bg-emerald-700 transition-all shadow-xl shadow-emerald-500/25 flex items-center justify-center gap-2.5">
                    <i class="fa-solid fa-paper-plane text-xs animate-pulse"></i>
                    <span>Publish Event</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function categoryDropdown() {
    return {
        open: false,
        search: '',
        selectedId: '{{ old('category_id') }}',
        selectedName: '',
        categories: [
            @foreach($categories as $cat)
                { id: '{{ $cat->id }}', name: '{!! addslashes($cat->name) !!}' },
            @endforeach
        ],
        init() {
            if (this.selectedId) {
                if (this.selectedId === 'new') {
                    this.selectedName = '+ Add New Category';
                } else {
                    const m = this.categories.find(c => c.id == this.selectedId);
                    if (m) this.selectedName = m.name;
                }
            }
        },
        get filteredCategories() {
            if (!this.search) return this.categories;
            return this.categories.filter(c => c.name.toLowerCase().includes(this.search.toLowerCase()));
        },
        selectCategory(cat) {
            if (cat === 'new') {
                this.selectedId = 'new';
                this.selectedName = '+ Add New Category';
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
