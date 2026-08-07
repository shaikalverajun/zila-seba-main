<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center justify-between gap-4 mb-6 border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-black text-slate-800 tracking-tight">Recent Activities</h2>
                @if($unreadCount > 0)
                    <span class="bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full text-xs font-bold animate-pulse">
                        {{ $unreadCount }} Priority
                    </span>
                @endif
            </div>
            <a href="#" class="text-sm font-bold text-blue-600 hover:text-blue-700">View All</a>
        </div>

        <div class="relative border-l border-slate-200 ml-3 space-y-6 pb-4">
            @foreach($activities as $activity)
                <div class="relative pl-8 group">
                    <div class="absolute -left-4 top-0 w-8 h-8 rounded-full {{ $activity['bg'] }} {{ $activity['color'] }} border border-white shadow-sm flex items-center justify-center group-hover:scale-110 transition-transform duration-300 ring-4 ring-white">
                        <x-icon name="{{ $activity['icon'] }}" class="w-4 h-4" />
                    </div>
                    <div class="bg-slate-50/50 rounded-xl p-4 border border-slate-100 shadow-sm group-hover:shadow-md transition-all duration-300 relative overflow-hidden">
                        <!-- Decorative left border -->
                        <div class="absolute left-0 top-0 bottom-0 w-1 {{ str_replace('text-', 'bg-', $activity['color']) }}"></div>
                        
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">{{ $activity['title'] }}</h4>
                                <p class="text-xs font-medium text-slate-500 mt-0.5">{{ $activity['description'] }}</p>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 bg-white px-2 py-1 rounded-lg border border-slate-100 whitespace-nowrap shadow-sm">
                                {{ $activity['time']->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
            
            @if($activities->isEmpty())
                <div class="pl-8 text-sm text-slate-500">No recent activities found.</div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
