@extends('layouts.dashboard')

@section('title', 'Job Applications & Requests - Zila Seba')

@section('styles')
<style>
    /* Smooth transition for slideout modal */
    .slideout-enter-active, .slideout-leave-active {
        transition: transform 0.3s ease-out, opacity 0.3s ease-out;
    }
    .slideout-enter-from, .slideout-leave-to {
        transform: translateX(100%);
        opacity: 0;
    }
    .slideout-enter-to, .slideout-leave-from {
        transform: translateX(0);
        opacity: 1;
    }
</style>
@endsection

@section('dashboard_content')
<div class="space-y-8" 
     x-data="{
        search: {{ json_encode(request('search', '')) }},
        status: {{ json_encode(request('status', 'all')) }},
        job_post_id: {{ json_encode(request('job_post_id', 'all')) }},
        isLoading: false,
        isInternalChange: false,
        activeCandidate: null,
        showModal: false,
        toast: { show: false, message: '', type: 'success' },

        showToast(message, type = 'success') {
            this.toast.message = message;
            this.toast.type = type;
            this.toast.show = true;
            setTimeout(() => { this.toast.show = false; }, 4000);
        },

        async fetchApplications(url = null) {
            this.isLoading = true;
            let targetUrl = url;
            if (!targetUrl) {
                const params = new URLSearchParams({
                    search: this.search,
                    status: this.status,
                    job_post_id: this.job_post_id
                });
                targetUrl = '{{ route('dashboard.job-requests') }}?' + params.toString();
            } else {
                try {
                    const parsedUrl = new URL(targetUrl, window.location.origin);
                    const urlParams = parsedUrl.searchParams;
                    
                    this.isInternalChange = true;
                    this.search = urlParams.get('search') || '';
                    this.status = urlParams.get('status') || 'all';
                    this.job_post_id = urlParams.get('job_post_id') || 'all';
                    this.$nextTick(() => { this.isInternalChange = false; });
                } catch(e) {
                    const urlParams = new URLSearchParams(targetUrl.split('?')[1]);
                    
                    this.isInternalChange = true;
                    this.search = urlParams.get('search') || '';
                    this.status = urlParams.get('status') || 'all';
                    this.job_post_id = urlParams.get('job_post_id') || 'all';
                    this.$nextTick(() => { this.isInternalChange = false; });
                }
            }

            try {
                const response = await fetch(targetUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (response.ok) {
                    const html = await response.text();
                    document.getElementById('applications-container').innerHTML = html;
                    window.history.pushState(null, '', targetUrl);
                }
            } catch (error) {
                console.error('Error fetching applications:', error);
                this.showToast('Failed to fetch applications.', 'error');
            }
            this.isLoading = false;
        },

        async updateStatus(id, newStatus) {
            this.isLoading = true;
            try {
                const badge = document.getElementById('badge-' + id);
                const previousStatus = badge ? badge.textContent.trim().toLowerCase() : 'pending';

                const response = await fetch(`/jobs/applications/${id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ status: newStatus })
                });
                const result = await response.json();
                if (result.success) {
                    this.showToast(`Application successfully ${newStatus}!`, 'success');
                    
                    const cardBadge = document.getElementById('card-badge-' + id);
                    
                    const updateBadgeEl = (el) => {
                        if (!el) return;
                        el.textContent = newStatus;
                        el.className = 'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold capitalize tracking-wide transition-all duration-300';
                        if (newStatus === 'accepted') el.classList.add('bg-emerald-100', 'text-emerald-700');
                        else if (newStatus === 'rejected') el.classList.add('bg-rose-100', 'text-rose-700');
                        else if (newStatus === 'reviewed') el.classList.add('bg-blue-100', 'text-blue-700');
                        else if (newStatus === 'shortlisted') el.classList.add('bg-indigo-100', 'text-indigo-700');
                        else if (newStatus === 'interview') el.classList.add('bg-purple-100', 'text-purple-700');
                        else if (newStatus === 'hired') el.classList.add('bg-teal-100', 'text-teal-700');
                        else el.classList.add('bg-amber-100', 'text-amber-700');
                    };

                    updateBadgeEl(badge);
                    updateBadgeEl(cardBadge);

                    if (this.activeCandidate && this.activeCandidate.id === id) {
                        this.activeCandidate.status = newStatus;
                    }

                    if (previousStatus === 'pending' && newStatus !== 'pending') {
                        this.refreshSidebarBadge();
                    }
                } else {
                    this.showToast(result.message || 'Failed to update status.', 'error');
                }
            } catch (error) {
                console.error('Error updating status:', error);
                this.showToast('Failed to update status.', 'error');
            }
            this.isLoading = false;
        },

        refreshSidebarBadge() {
            const badge = document.getElementById('sidebar-job-requests-badge');
            if (badge) {
                let count = parseInt(badge.textContent.trim()) || 0;
                if (count > 0) {
                    count--;
                    if (count === 0) {
                        badge.remove();
                    } else {
                        badge.textContent = count;
                    }
                }
            }
        }
     }"
     x-init="
        $watch('search', () => { if (!isInternalChange) fetchApplications(); });
        $watch('status', () => { if (!isInternalChange) fetchApplications(); });
        $watch('job_post_id', () => { if (!isInternalChange) fetchApplications(); });
        
        document.getElementById('applications-container').addEventListener('click', (e) => {
            const anchor = e.target.closest('a');
            if (anchor && anchor.href && (anchor.href.includes('page=') || anchor.closest('nav'))) {
                e.preventDefault();
                fetchApplications(anchor.href);
            }
        });
     "
     @open-details.window="activeCandidate = $event.detail; showModal = true"
     @update-status.window="updateStatus($event.detail.id, $event.detail.status)"
>
    <!-- Header Block -->
    <div class="bg-gradient-to-tr from-slate-900 to-slate-800 p-8 rounded-[2rem] text-white shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/20 rounded-full blur-3xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black tracking-tight mb-2">Job Requests Panel</h1>
                <p class="text-slate-400">Review candidates, download resumes, and manage hiring workflows.</p>
            </div>
            <a href="{{ route('jobs.create') }}" class="bg-primary hover:bg-emerald-500 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg shadow-primary/20 whitespace-nowrap">
                Post Another Job
            </a>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4 mb-2">
        @foreach([
            ['label' => 'Total', 'count' => $statistics['total'], 'color' => 'blue', 'icon' => 'fa-users'],
            ['label' => 'Pending', 'count' => $statistics['pending'], 'color' => 'amber', 'icon' => 'fa-clock'],
            ['label' => 'Reviewed', 'count' => $statistics['reviewed'], 'color' => 'cyan', 'icon' => 'fa-eye'],
            ['label' => 'Shortlisted', 'count' => $statistics['shortlisted'], 'color' => 'indigo', 'icon' => 'fa-star'],
            ['label' => 'Interview', 'count' => $statistics['interview'], 'color' => 'purple', 'icon' => 'fa-comments'],
            ['label' => 'Accepted', 'count' => $statistics['accepted'], 'color' => 'emerald', 'icon' => 'fa-check-circle'],
            ['label' => 'Hired', 'count' => $statistics['hired'], 'color' => 'teal', 'icon' => 'fa-handshake'],
            ['label' => 'Rejected', 'count' => $statistics['rejected'], 'color' => 'rose', 'icon' => 'fa-times-circle'],
        ] as $stat)
        <div class="bg-white border border-slate-100 p-4 rounded-[1.5rem] shadow-sm text-center hover:shadow-md transition">
            <div class="w-10 h-10 mx-auto rounded-full bg-{{ $stat['color'] }}-50 text-{{ $stat['color'] }}-500 flex items-center justify-center text-lg mb-2">
                <i class="fas {{ $stat['icon'] }}"></i>
            </div>
            <h3 class="text-xl font-black text-slate-800">{{ $stat['count'] }}</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>

    <!-- Filters Section -->
    <div class="bg-white border border-slate-100 p-6 rounded-[2rem] shadow-sm space-y-6">
        <!-- Status Tabs (Pending/Accepted/Rejected etc) -->
        <div class="flex border-b border-slate-100 space-x-6 overflow-x-auto pb-px scrollbar-none">
            <button @click="status = 'all'" 
                    :class="status === 'all' ? 'border-primary text-primary font-bold' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                    class="pb-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-300">
                All Requests
            </button>
            <button @click="status = 'pending'" 
                    :class="status === 'pending' ? 'border-amber-500 text-amber-600 font-bold' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                    class="pb-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-300 flex items-center space-x-1.5">
                <span>Pending</span>
            </button>
            <button @click="status = 'reviewed'" 
                    :class="status === 'reviewed' ? 'border-blue-500 text-blue-600 font-bold' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                    class="pb-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-300 flex items-center space-x-1.5">
                <span>Reviewed</span>
            </button>
            <button @click="status = 'shortlisted'" 
                    :class="status === 'shortlisted' ? 'border-indigo-500 text-indigo-600 font-bold' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                    class="pb-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-300 flex items-center space-x-1.5">
                <span>Shortlisted</span>
            </button>
            <button @click="status = 'interview'" 
                    :class="status === 'interview' ? 'border-purple-500 text-purple-600 font-bold' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                    class="pb-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-300 flex items-center space-x-1.5">
                <span>Interview</span>
            </button>
            <button @click="status = 'hired'" 
                    :class="status === 'hired' ? 'border-teal-500 text-teal-600 font-bold' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                    class="pb-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-300 flex items-center space-x-1.5">
                <span>Hired</span>
            </button>
            <button @click="status = 'accepted'" 
                    :class="status === 'accepted' ? 'border-emerald-500 text-emerald-600 font-bold' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                    class="pb-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-300 flex items-center space-x-1.5">
                <span>Accepted</span>
            </button>
            <button @click="status = 'rejected'" 
                    :class="status === 'rejected' ? 'border-rose-500 text-rose-600 font-bold' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                    class="pb-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-300 flex items-center space-x-1.5">
                <span>Rejected</span>
            </button>
        </div>

        <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
            <!-- Search field -->
            <div class="relative w-full lg:max-w-md">
                <input type="text" 
                       x-model.debounce.300ms="search" 
                       placeholder="Search candidate name, email, phone or job title..." 
                       class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 text-sm font-semibold focus:outline-none focus:border-primary transition focus:bg-white">
                <svg class="absolute left-4 top-3.5 w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- Options & Select dropdowns -->
            <div class="flex items-center gap-3 w-full lg:w-auto">
                <!-- Select Job -->
                <div class="w-full lg:w-64">
                    <select x-model="job_post_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 text-sm font-bold focus:outline-none focus:border-primary transition focus:bg-white">
                        <option value="all">All Jobs Listed</option>
                        @foreach($myJobs as $myJob)
                            <option value="{{ $myJob->id }}">{{ $myJob->title }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Loading Spinner -->
                <div x-show="isLoading" class="flex items-center justify-center px-3" x-cloak>
                    <svg class="animate-spin h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Applicants List Container -->
    <div class="bg-white border border-slate-100 rounded-[2rem] shadow-sm overflow-hidden" id="applications-container">
        @include('dashboard.job-requests-list')
    </div>

    <!-- Toast Notification Block -->
    <div x-show="toast.show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed bottom-6 right-6 z-[120]" 
         x-cloak>
        <div class="px-6 py-4 rounded-2xl shadow-xl flex items-center space-x-3 text-white font-bold text-sm"
             :class="toast.type === 'success' ? 'bg-slate-900 border-l-4 border-emerald-500' : 'bg-rose-600 border-l-4 border-white'">
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="text-white hover:text-slate-300 ml-2">&times;</button>
        </div>
    </div>

    <!-- Side-Over Modal (Details View) -->
    <div x-show="showModal" class="fixed inset-0 overflow-hidden z-[150]" x-cloak>
        <div class="absolute inset-0 overflow-hidden">
            <!-- Backdrop -->
            <div x-show="showModal" 
                 x-transition:enter="ease-in-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in-out duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="showModal = false"
                 class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm transition-opacity"></div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div x-show="showModal" 
                     x-transition:enter="transform transition ease-in-out duration-300 sm:duration-300"
                     x-transition:enter-start="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transform transition ease-in-out duration-300 sm:duration-300"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="translate-x-full"
                     class="pointer-events-auto w-screen max-w-md">
                    
                    <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-2xl rounded-l-[2rem]">
                        <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-tl-[2rem] flex items-center justify-between">
                            <div>
                                <h2 class="text-xl font-black">Candidate Details</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Applicant Profile and CV summary</p>
                            </div>
                            <button @click="showModal = false" class="rounded-xl p-2 text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                <svg class="h-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <template x-if="activeCandidate">
                            <div class="flex-1 p-6 space-y-6">
                                <!-- Basic Header Info -->
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-primary/10 text-primary text-xl font-black rounded-2xl flex items-center justify-center shadow-inner">
                                        <span x-text="activeCandidate ? activeCandidate.name.substring(0, 2).toUpperCase() : ''"></span>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-black text-slate-800" x-text="activeCandidate ? activeCandidate.name : ''"></h3>
                                        <p class="text-xs text-slate-400 flex items-center mt-0.5">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            <span x-text="activeCandidate ? activeCandidate.location : ''"></span>
                                        </p>
                                    </div>
                                </div>

                                <hr class="border-slate-100">

                                <!-- Details Cards -->
                                <div class="space-y-4 text-sm">
                                    <div>
                                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Applied Position</span>
                                        <p class="font-bold text-slate-855" x-text="activeCandidate ? activeCandidate.job_title : ''"></p>
                                        <p class="text-xs text-slate-500" x-text="activeCandidate ? activeCandidate.company : ''"></p>
                                    </div>

                                    <div>
                                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Email Address</span>
                                        <p class="font-semibold text-slate-800" x-text="activeCandidate ? activeCandidate.email : ''"></p>
                                    </div>

                                    <div>
                                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Phone Number</span>
                                        <p class="font-semibold text-slate-800" x-text="activeCandidate ? activeCandidate.phone : ''"></p>
                                    </div>

                                    <div>
                                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Applied Date</span>
                                        <p class="font-semibold text-slate-800" x-text="activeCandidate ? activeCandidate.date : ''"></p>
                                    </div>

                                    <div>
                                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Current Status</span>
                                        <div class="mt-1">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold capitalize"
                                                  :class="activeCandidate && activeCandidate.status === 'accepted' ? 'bg-emerald-100 text-emerald-700' :
                                                          activeCandidate && activeCandidate.status === 'rejected' ? 'bg-rose-100 text-rose-700' :
                                                          activeCandidate && activeCandidate.status === 'reviewed' ? 'bg-blue-100 text-blue-700' :
                                                          activeCandidate && activeCandidate.status === 'shortlisted' ? 'bg-indigo-100 text-indigo-700' :
                                                          activeCandidate && activeCandidate.status === 'interview' ? 'bg-purple-100 text-purple-700' :
                                                          activeCandidate && activeCandidate.status === 'hired' ? 'bg-teal-100 text-teal-700' : 'bg-amber-100 text-amber-700'"
                                                  x-text="activeCandidate ? activeCandidate.status : ''"></span>
                                        </div>
                                    </div>

                                    <template x-if="activeCandidate && activeCandidate.portfolio_link">
                                        <div>
                                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Portfolio / External URL</span>
                                            <p class="mt-1">
                                                <a :href="activeCandidate.portfolio_link" target="_blank" class="text-primary hover:underline font-bold inline-flex items-center">
                                                    <span>Visit Portfolio</span>
                                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                                </a>
                                            </p>
                                        </div>
                                    </template>

                                    <template x-if="activeCandidate && activeCandidate.cover_letter">
                                        <div>
                                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Cover Letter</span>
                                            <div class="mt-2 text-sm text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-100 whitespace-pre-wrap" x-text="activeCandidate.cover_letter"></div>
                                        </div>
                                    </template>
                                </div>

                                <hr class="border-slate-100">

                                <!-- Resume View/Download Area -->
                                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center font-bold text-xs">PDF</div>
                                        <div>
                                            <p class="text-xs font-bold text-slate-800">Resume / CV Document</p>
                                            <p class="text-[10px] text-slate-400">Attached file (PDF/Word)</p>
                                        </div>
                                    </div>
                                    <a :href="activeCandidate ? activeCandidate.cv_url : '#'" 
                                       download
                                       class="px-4 py-2 bg-slate-900 text-white rounded-xl font-bold text-xs hover:bg-primary transition shadow-md shadow-slate-200 flex items-center space-x-1">
                                        <span>Download</span>
                                    </a>
                                </div>

                                <!-- Footer Decisions inside Modal -->
                                <div class="pt-6 border-t border-slate-100 grid grid-cols-2 lg:grid-cols-4 gap-3">
                                    <button @click="updateStatus(activeCandidate.id, 'reviewed')" class="w-full py-2 bg-cyan-50 hover:bg-cyan-100 text-cyan-700 font-bold rounded-xl text-xs transition border border-cyan-200">Review</button>
                                    <button @click="updateStatus(activeCandidate.id, 'shortlisted')" class="w-full py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold rounded-xl text-xs transition border border-indigo-200">Shortlist</button>
                                    <button @click="updateStatus(activeCandidate.id, 'interview')" class="w-full py-2 bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold rounded-xl text-xs transition border border-purple-200">Interview</button>
                                    <button @click="updateStatus(activeCandidate.id, 'hired')" class="w-full py-2 bg-teal-50 hover:bg-teal-100 text-teal-700 font-bold rounded-xl text-xs transition border border-teal-200">Hire</button>
                                </div>
                                
                                <div class="mt-3 grid grid-cols-2 gap-3">
                                    <button @click="updateStatus(activeCandidate.id, 'accepted')" 
                                            class="w-full py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl text-xs transition shadow-lg shadow-emerald-600/10">
                                        Approve & Accept
                                    </button>
                                    <button @click="updateStatus(activeCandidate.id, 'rejected')" 
                                            class="w-full py-3 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-xl text-xs transition shadow-lg shadow-rose-600/10">
                                        Reject Application
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
