@extends('layouts.dashboard')

@section('title', 'Edit Job Draft - Zila Seba')

@section('dashboard_content')
<div class="space-y-6">
    <div class="mb-8">
        <a href="{{ route('jobs.my-listings') }}" class="text-primary hover:underline text-sm font-bold flex items-center gap-2 mb-2">
            <i class="fas fa-arrow-left"></i> Back to My Listings
        </a>
        <h1 class="text-3xl font-black text-slate-800 dark:text-white tracking-tight">Edit Job Draft</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update your job details. Once saved, it will be pending admin review.</p>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-8 md:p-10 shadow-sm border border-slate-100 dark:border-slate-800 max-w-4xl">
        <form action="{{ route('jobs.update', $job->id) }}" method="POST" class="space-y-8"
              x-data="{ 
                districts: [], 
                upazilas: [],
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
                },
                init() {
                    // Fetch initial dependent dropdowns if necessary, but old values will handle initial render
                }
              }">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Job Title <span class="text-primary">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $job->title) }}" required 
                           class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white" 
                           placeholder="e.g. Senior Software Engineer">
                    @error('title') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2 relative" x-data="categoryDropdown()" x-init="init()">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Category <span class="text-primary">*</span></label>
                    <button type="button" @click="open = !open" @click.away="open = false" 
                            class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white flex items-center justify-between text-left">
                        <span x-text="selectedName || 'Select Category'" :class="selectedName ? 'text-slate-800 dark:text-white' : 'text-slate-400'"></span>
                        <i class="fas fa-chevron-down text-slate-400 transition-transform duration-200" :class="open ? 'transform rotate-180' : ''"></i>
                    </button>
                    <input type="hidden" name="job_category_id" x-model="selectedId" required>
                    @error('job_category_id') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror

                    <!-- Dropdown List -->
                    <div x-show="open" x-transition 
                         class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden max-h-72 flex flex-col"
                         style="display: none;">
                        <div class="p-3 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800 relative">
                            <i class="fas fa-search absolute left-6 top-1/2 transform -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" x-model="search" @keydown.escape="open=false" 
                                   placeholder="Search Category..." 
                                   class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl pl-9 pr-4 py-2 text-xs focus:ring-2 focus:ring-primary font-bold dark:text-white">
                        </div>
                        <div class="overflow-y-auto flex-1">
                            <template x-for="cat in filteredCategories" :key="cat.id">
                                <button type="button" @click="selectCategory(cat)" 
                                        class="w-full text-left px-6 py-3 text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-emerald-50/50 dark:hover:bg-emerald-950/20 hover:text-primary dark:hover:text-primary transition flex items-center justify-between">
                                    <span x-text="cat.name"></span>
                                    <i class="fas fa-check text-primary text-xs" x-show="selectedId == cat.id"></i>
                                </button>
                            </template>
                            <div x-show="filteredCategories.length === 0" class="text-center py-6 text-slate-400 dark:text-slate-500 text-xs">
                                No categories found.
                            </div>
                        </div>
                        <button type="button" @click="selectCategory('new')" 
                                class="w-full text-left px-6 py-4 text-sm font-black text-primary bg-emerald-50/50 dark:bg-emerald-950/10 hover:bg-emerald-100/50 dark:hover:bg-emerald-950/20 border-t border-dashed border-emerald-100 dark:border-emerald-800/50 flex items-center gap-2">
                            <i class="fas fa-plus-circle"></i> + Add New Category
                        </button>
                    </div>

                    <!-- New Category Name Input -->
                    <div x-show="selectedId === 'new'" x-transition class="mt-4 p-4 bg-emerald-50/5 dark:bg-emerald-950/5 border border-dashed border-emerald-500 dark:border-emerald-800 rounded-2xl" style="display: none;">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">New Category Name <span class="text-primary">*</span></label>
                        <input type="text" name="new_category_name" value="{{ old('new_category_name') }}" :required="selectedId === 'new'"
                               class="w-full mt-2 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white" 
                               placeholder="e.g. Graphic Designer">
                        @error('new_category_name') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Company Name <span class="text-primary">*</span></label>
                    <input type="text" name="company_name" value="{{ old('company_name', $job->company_name) }}" required 
                           class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white" 
                           placeholder="e.g. Global Tech">
                    @error('company_name') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Employment Status <span class="text-primary">*</span></label>
                    <select name="employment_status" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner appearance-none dark:text-white">
                        <option value="Full-time" {{ old('employment_status', $job->employment_status) == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                        <option value="Part-time" {{ old('employment_status', $job->employment_status) == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                        <option value="Contract" {{ old('employment_status', $job->employment_status) == 'Contract' ? 'selected' : '' }}>Contract</option>
                        <option value="Internship" {{ old('employment_status', $job->employment_status) == 'Internship' ? 'selected' : '' }}>Internship</option>
                    </select>
                    @error('employment_status') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Education Required <span class="text-primary">*</span></label>
                    <input type="text" name="education_required" value="{{ old('education_required', $job->education_required) }}" required
                           class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white" 
                           placeholder="e.g. BSc in Computer Science">
                    @error('education_required') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Experience Required <span class="text-primary">*</span></label>
                    <input type="text" name="experience_required" value="{{ old('experience_required', $job->experience_required) }}" required
                           class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white" 
                           placeholder="e.g. 2+ Years in Laravel">
                    @error('experience_required') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Salary Range <span class="text-primary">*</span></label>
                    <input type="text" name="salary_range" value="{{ old('salary_range', $job->salary_range) }}" required
                           class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white" 
                           placeholder="e.g. 20,000 - 30,000 BDT or Negotiable">
                    @error('salary_range') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2 flex flex-col justify-center">
                    <label class="flex items-center gap-3 cursor-pointer mt-4">
                        <input type="hidden" name="is_urgent" value="0">
                        <input type="checkbox" name="is_urgent" value="1" {{ old('is_urgent', $job->is_urgent) ? 'checked' : '' }}
                               class="w-6 h-6 text-primary bg-slate-50 border-none rounded-lg focus:ring-primary focus:ring-2 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900 shadow-inner">
                        <span class="text-sm font-black text-rose-500 uppercase tracking-widest">Urgent Hiring</span>
                    </label>
                    @error('is_urgent') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Description & Requirements <span class="text-primary">*</span></label>
                <textarea name="description" required rows="6" 
                          class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white" 
                          placeholder="Describe the job role and requirements...">{{ old('description', $job->description) }}</textarea>
                @error('description') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Application Deadline <span class="text-primary">*</span></label>
                    <input type="date" name="application_deadline" value="{{ old('application_deadline', $job->application_deadline->format('Y-m-d')) }}" required 
                           class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white text-slate-700">
                    @error('application_deadline') <span class="text-xs text-red-500 ml-2 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Apply Link (Optional)</label>
                    <input type="url" name="apply_link" value="{{ old('apply_link', $job->apply_link) }}" 
                           class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner dark:text-white" 
                           placeholder="https://example.com/apply">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Division <span class="text-primary">*</span></label>
                    <select name="division_id" required @change="fetchDistricts($event.target.value)"
                            class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner appearance-none dark:text-white">
                        <option value="">Select Division</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}" {{ old('division_id', $job->division_id) == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">District <span class="text-primary">*</span></label>
                    <select name="district_id" required @change="fetchUpazilas($event.target.value)"
                            class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner appearance-none dark:text-white">
                        @if($job->district_id)
                            <option value="{{ $job->district_id }}" selected>{{ $job->district->name }}</option>
                        @else
                            <option value="">Select District</option>
                        @endif
                        <template x-for="dist in districts" :key="dist.id">
                            <option :value="dist.id" x-text="dist.name"></option>
                        </template>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Upazila <span class="text-primary">*</span></label>
                    <select name="upazila_id" required
                            class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary font-bold shadow-inner appearance-none dark:text-white">
                        @if($job->upazila_id)
                            <option value="{{ $job->upazila_id }}" selected>{{ $job->upazila->name }}</option>
                        @else
                            <option value="">Select Upazila</option>
                        @endif
                        <template x-for="upz in upazilas" :key="upz.id">
                            <option :value="upz.id" x-text="upz.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-primary text-white font-black py-4 rounded-xl shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all text-lg">
                    Update Job Draft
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
        selectedId: '{{ old('job_category_id', $job->job_category_id) }}',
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
