@if($applications->isEmpty())
    <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
        <div class="w-20 h-20 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center mb-4 shadow-inner border border-slate-100">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
            </svg>
        </div>
        <h3 class="text-lg font-black text-slate-800 mb-1">No Applications Found</h3>
        <p class="text-slate-400 text-sm max-w-md">There are no job requests matching your search/filter criteria. Try tweaking your filters or check back later.</p>
    </div>
@else
    <div class="overflow-x-auto hidden md:block">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-[10px] font-black uppercase tracking-wider">
                    <th class="py-4 px-6">Applicant</th>
                    <th class="py-4 px-6">Applied Job</th>
                    <th class="py-4 px-6">Location</th>
                    <th class="py-4 px-6">Apply Date</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($applications as $application)
                    <tr class="hover:bg-slate-50/50 transition duration-150 group" id="row-{{ $application->id }}">
                        <!-- Applicant Details -->
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary/10 to-emerald-600/10 text-primary font-bold text-sm rounded-xl flex items-center justify-center shadow-sm">
                                    {{ substr($application->user->name ?? $application->email, 0, 2) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-sm group-hover:text-primary transition">{{ $application->user->name ?? 'Anonymous User' }}</h4>
                                    <p class="text-xs text-slate-400">{{ $application->email }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Applied Job -->
                        <td class="py-4 px-6">
                            <div>
                                <span class="text-xs font-semibold text-slate-800 line-clamp-1">{{ $application->jobPost->title }}</span>
                                <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">{{ $application->jobPost->company_name }}</span>
                            </div>
                        </td>

                        <!-- Location Flow -->
                        <td class="py-4 px-6">
                            <div class="text-xs font-semibold text-slate-600 flex items-center space-x-1 flex-wrap">
                                <span class="bg-slate-50 border border-slate-100 text-slate-600 px-2 py-0.5 rounded-md text-[11px]">{{ $application->user->district->division->name ?? 'Unknown Division' }}</span>
                                <span class="text-slate-300 font-bold">→</span>
                                <span class="bg-slate-50 border border-slate-100 text-slate-600 px-2 py-0.5 rounded-md text-[11px]">{{ $application->user->district->name ?? 'Unknown District' }}</span>
                                <span class="text-slate-300 font-bold">→</span>
                                <span class="bg-slate-50 border border-slate-100 text-slate-700 px-2 py-0.5 rounded-md text-[11px]">{{ $application->user->upazila->name ?? 'Unknown Upazila' }}</span>
                            </div>
                        </td>

                        <!-- Apply Date -->
                        <td class="py-4 px-6 text-sm text-slate-500 font-medium">
                            {{ $application->created_at->format('M d, Y') }}
                        </td>

                        <!-- Status Badge -->
                        <td class="py-4 px-6">
                            <span id="badge-{{ $application->id }}" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold capitalize tracking-wide transition-all duration-300
                                @if($application->status === 'accepted') bg-emerald-100 text-emerald-700
                                @elseif($application->status === 'rejected') bg-rose-100 text-rose-700
                                @elseif($application->status === 'reviewed') bg-blue-100 text-blue-700
                                @elseif($application->status === 'shortlisted') bg-indigo-100 text-indigo-700
                                @elseif($application->status === 'interview') bg-purple-100 text-purple-700
                                @elseif($application->status === 'hired') bg-teal-100 text-teal-700
                                @else bg-amber-100 text-amber-700 @endif">
                                {{ $application->status }}
                            </span>
                        </td>

                        <!-- Action Buttons -->
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <!-- CV Download -->
                                <a href="{{ asset('storage/' . $application->cv_path) }}" 
                                   download
                                   title="Download CV"
                                   class="p-2 hover:bg-slate-100 text-slate-500 hover:text-slate-800 rounded-xl transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                </a>

                                <!-- View Details -->
                                <button @click="$dispatch('open-details', {{ json_encode([
                                             'id' => $application->id,
                                             'name' => $application->user->name ?? 'Anonymous User',
                                             'email' => $application->email,
                                             'phone' => $application->phone,
                                             'job_title' => $application->jobPost->title,
                                             'company' => $application->jobPost->company_name,
                                             'location' => ($application->user->district->division->name ?? 'Unknown Division') . ' → ' . ($application->user->district->name ?? 'Unknown District') . ' → ' . ($application->user->upazila->name ?? 'Unknown Upazila'),
                                             'date' => $application->created_at->format('M d, Y'),
                                             'status' => $application->status,
                                             'cv_url' => asset('storage/' . $application->cv_path),
                                             'portfolio_link' => $application->portfolio_link,
                                             'cover_letter' => $application->cover_letter
                                         ]) }})"
                                        class="bg-slate-900 text-white hover:bg-primary px-3 py-1.5 rounded-xl text-xs font-bold transition shadow-sm hover:shadow-md flex items-center space-x-1">
                                    <span>View Details</span>
                                </button>

                                <!-- Direct Action Trigger: Approve -->
                                <button @click="$dispatch('update-status', { id: {{ $application->id }}, status: 'accepted' })"
                                        class="p-2 hover:bg-emerald-50 text-emerald-600 rounded-xl transition"
                                        title="Approve Applicant">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                </button>

                                <!-- Direct Action Trigger: Reject -->
                                <button @click="$dispatch('update-status', { id: {{ $application->id }}, status: 'rejected' })"
                                        class="p-2 hover:bg-rose-50 text-rose-600 rounded-xl transition"
                                        title="Reject Applicant">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Mobile View (Card List) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @foreach($applications as $application)
            <div class="bg-white border border-slate-100 p-5 rounded-2xl space-y-4 hover:shadow-md transition" id="card-{{ $application->id }}">
                <div class="flex items-start justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-primary/10 text-primary font-bold rounded-xl flex items-center justify-center">
                            {{ substr($application->user->name ?? $application->email, 0, 2) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm">{{ $application->user->name ?? 'Anonymous' }}</h4>
                            <p class="text-xs text-slate-400">{{ $application->email }}</p>
                        </div>
                    </div>
                    <span id="card-badge-{{ $application->id }}" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold capitalize tracking-wide
                        @if($application->status === 'accepted') bg-emerald-100 text-emerald-700
                        @elseif($application->status === 'rejected') bg-rose-100 text-rose-700
                        @elseif($application->status === 'reviewed') bg-blue-100 text-blue-700
                        @elseif($application->status === 'shortlisted') bg-indigo-100 text-indigo-700
                        @elseif($application->status === 'interview') bg-purple-100 text-purple-700
                        @elseif($application->status === 'hired') bg-teal-100 text-teal-700
                        @else bg-amber-100 text-amber-700 @endif">
                        {{ $application->status }}
                    </span>
                </div>

                <div class="border-t border-slate-50 pt-3 space-y-2">
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Applied Position</p>
                        <p class="text-sm font-semibold text-slate-800">{{ $application->jobPost->title }}</p>
                        <p class="text-xs text-slate-400">{{ $application->jobPost->company_name }}</p>
                    </div>

                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Location</p>
                        <p class="text-xs font-semibold text-slate-700 leading-relaxed">
                            {{ $application->user->district->division->name ?? 'Unknown Division' }} →
                            {{ $application->user->district->name ?? 'Unknown District' }} →
                            {{ $application->user->upazila->name ?? 'Unknown Upazila' }}
                        </p>
                    </div>
                </div>

                <div class="flex justify-between items-center text-xs text-slate-500 border-t border-slate-50 pt-3">
                    <span>Applied: {{ $application->created_at->format('M d, Y') }}</span>
                </div>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <a href="{{ asset('storage/' . $application->cv_path) }}" 
                       download
                       class="flex-1 py-2 bg-slate-100 text-slate-700 font-bold rounded-xl text-xs text-center hover:bg-slate-200 transition">
                        CV Download
                    </a>
                    <button @click="$dispatch('open-details', {{ json_encode([
                                'id' => $application->id,
                                'name' => $application->user->name ?? 'Anonymous User',
                                'email' => $application->email,
                                'phone' => $application->phone,
                                'job_title' => $application->jobPost->title,
                                'company' => $application->jobPost->company_name,
                                'location' => ($application->user->district->division->name ?? 'Unknown Division') . ' → ' . ($application->user->district->name ?? 'Unknown District') . ' → ' . ($application->user->upazila->name ?? 'Unknown Upazila'),
                                'date' => $application->created_at->format('M d, Y'),
                                'status' => $application->status,
                                'cv_url' => asset('storage/' . $application->cv_path),
                                'portfolio_link' => $application->portfolio_link,
                                'cover_letter' => $application->cover_letter
                            ]) }})"
                            class="flex-1 py-2 bg-slate-900 text-white font-bold rounded-xl text-xs hover:bg-primary transition text-center shadow-sm">
                        View Details
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-2 border-t border-slate-50 pt-3">
                    <button @click="$dispatch('update-status', { id: {{ $application->id }}, status: 'accepted' })"
                            class="w-full py-2 bg-emerald-50 text-emerald-700 font-bold rounded-xl text-xs hover:bg-emerald-100 transition">
                        Approve
                    </button>
                    <button @click="$dispatch('update-status', { id: {{ $application->id }}, status: 'rejected' })"
                            class="w-full py-2 bg-rose-50 text-rose-700 font-bold rounded-xl text-xs hover:bg-rose-100 transition">
                        Reject
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8 px-6 pb-6">
        {{ $applications->links() }}
    </div>
@endif
