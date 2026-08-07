@forelse($entries as $i => $entry)
    <div class="bg-white rounded-[2.2rem] border border-slate-100/80 shadow-md shadow-slate-100/50 hover:shadow-2xl hover:shadow-emerald-500/5 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden group animate-fade-up" style="animation-delay: {{ $i % 9 * 50 }}ms;">
        
        <div class="p-6 space-y-5">
            <!-- Header: Profile Avatar and Category -->
            <div class="flex items-center justify-between">
                <!-- Squircle Avatar Frame with Ring -->
                <div class="p-0.5 bg-white ring-2 ring-emerald-500/10 rounded-2xl flex-shrink-0 relative group-hover:scale-105 transition-all duration-300 shadow-sm">
                    <div class="w-14 h-14 rounded-[0.95rem] overflow-hidden relative bg-slate-100">
                        @if($entry->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($entry->image))
                            <img src="{{ asset('storage/' . $entry->image) }}" alt="{{ $entry->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-emerald-500 via-teal-500 to-emerald-600 text-white flex items-center justify-center font-bold text-lg tracking-tight">
                                {{ mb_strtoupper(mb_substr(strip_tags($entry->name), 0, 2)) }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Category Badge -->
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-emerald-500/10 text-emerald-700 uppercase tracking-widest">
                    {{ $entry->category->name }}
                </span>
            </div>

            <!-- Name and Verification Shield -->
            <div class="space-y-1">
                <div class="flex items-center gap-1.5">
                    <h3 class="font-bold text-slate-800 text-base leading-tight group-hover:text-primary transition duration-300 truncate">
                        {{ $entry->name }}
                    </h3>
                    @if($entry->is_verified)
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" title="Verified Profile">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4.13-5.69Z" clip-rule="evenodd" />
                        </svg>
                    @endif
                </div>
                <div class="flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Active</span>
                </div>
            </div>

            <!-- Details Container: Soft & Clean Grid -->
            <div class="bg-slate-50/50 p-4 rounded-[1.5rem] space-y-3 border border-slate-100/30">
                <!-- Phone -->
                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <div class="min-w-0">
                        <a href="tel:{{ $entry->phone }}" class="text-xs font-bold text-slate-700 hover:text-primary transition block truncate">
                            {{ $entry->phone }}
                        </a>
                        @if($entry->alt_phone)
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Alt: {{ $entry->alt_phone }}</p>
                        @endif
                    </div>
                </div>

                <!-- Contact Person -->
                @if($entry->contact_person)
                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-700 truncate leading-tight">{{ $entry->contact_person }}</p>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">Contact Person</p>
                        </div>
                    </div>
                @endif

                <!-- Location -->
                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-1 text-[11px] font-bold text-slate-600">
                            @if($entry->division)
                                <span>{{ $entry->division->name }}</span>
                            @endif
                            @if($entry->district)
                                <span class="text-slate-300">•</span>
                                <span>{{ $entry->district->name }}</span>
                            @endif
                            @if($entry->upazila)
                                <span class="text-slate-300">•</span>
                                <span class="text-slate-400">{{ $entry->upazila->name }}</span>
                            @endif
                        </div>
                        @if($entry->address)
                            <p class="text-[11px] text-slate-400 mt-0.5 truncate" title="{{ $entry->address }}">{{ $entry->address }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quote/Description -->
            @if($entry->description)
                @php
                    $rawDesc = strip_tags($entry->description);
                    $isLong  = mb_strlen($rawDesc) > 110;
                    $short   = $isLong ? mb_substr($rawDesc, 0, 110) : $rawDesc;
                @endphp
                <div class="border-l-2 border-slate-200 pl-4 py-0.5">
                    @if($isLong)
                        <div x-data="{ open: false }">
                            <div class="ec-desc-wrap" :class="open ? 'expanded' : 'collapsed'">
                                <p class="text-xs text-slate-500 leading-relaxed font-medium">
                                    <span x-show="!open">{{ $short }}&hellip;</span>
                                    <span x-show="open" x-cloak style="display:none;">{{ $rawDesc }}</span>
                                </p>
                                <div class="ec-desc-fade" x-show="!open"></div>
                            </div>
                            <button type="button" class="ec-read-btn" :class="{ 'expanded': open }" @click="open = !open">
                                <span x-text="open ? 'Show Less' : 'Read More'">Read More</span>
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="transform transition duration-300" :class="open ? 'rotate-180' : ''"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                        </div>
                    @else
                        <p class="text-xs text-slate-500 leading-relaxed font-medium">{{ $rawDesc }}</p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Footer Call & WhatsApp Buttons -->
        <div class="px-6 pb-6 pt-2 flex gap-3 items-center">
            <a href="tel:{{ $entry->phone }}" class="flex-1 inline-flex items-center justify-center gap-2 bg-[#059669] hover:bg-emerald-600 text-white py-3 px-4 rounded-2xl font-bold text-xs shadow-md shadow-primary/10 hover:shadow-lg transition-all transform active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                Call Expert
            </a>
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $entry->phone);
                if (strpos($cleanPhone, '01') === 0 && strlen($cleanPhone) === 11) {
                    $whatsappNumber = '88' . $cleanPhone;
                } else {
                    $whatsappNumber = $cleanPhone;
                }
            @endphp
            <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="w-11 h-11 bg-white hover:bg-emerald-500 hover:text-white border border-emerald-100 text-emerald-500 rounded-2xl flex items-center justify-center shadow-sm hover:shadow-md transition-all transform active:scale-95" title="WhatsApp Chat">
                <svg width="18" height="18" viewBox="0 0 24 24" class="fill-current">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                </svg>
            </a>
        </div>
    </div>
@empty
    <!-- Empty State -->
    <div class="col-span-full py-16 px-4 text-center space-y-6 max-w-md mx-auto animate-fade-up">
        <div class="w-20 h-20 bg-slate-100 rounded-3xl flex items-center justify-center text-4xl mx-auto shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="space-y-2">
            <h3 class="font-black text-slate-800 text-lg">No Experts Found</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                We couldn't find any experts matching your active filters. Try broadening your location or category filters.
            </p>
        </div>
        <button type="button" @click="resetFilters()" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-primary text-white text-xs font-bold px-6 py-3.5 rounded-xl transition">
            Clear All Filters
        </button>
    </div>
@endforelse
