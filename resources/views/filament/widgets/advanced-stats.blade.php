<x-filament-widgets::widget>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        @foreach($stats as $stat)
            <div class="adv-stat-card group">
                <div class="adv-stat-bg bg-gradient-to-br {{ $stat['color'] }}"></div>
                
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">{{ $stat['label'] }}</p>
                        <h3 class="text-3xl font-black text-slate-800 tracking-tight">{{ $stat['value'] }}</h3>
                    </div>
                    <div class="adv-stat-icon-wrapper {{ $stat['bg_color'] }} {{ $stat['text_color'] }} shadow-sm group-hover:scale-110 transition-transform duration-300">
                        <x-icon name="{{ $stat['icon'] }}" class="w-6 h-6" />
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between relative z-10">
                    <div class="flex items-center gap-1.5 {{ $stat['trend_up'] ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} px-2.5 py-1 rounded-lg text-xs font-bold">
                        <x-icon name="{{ $stat['trend_up'] ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down' }}" class="w-3.5 h-3.5" />
                        <span>{{ $stat['trend'] }}</span>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">vs last month</span>
                </div>
                
                <!-- Decorative mini sparkline -->
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-100">
                    <div class="h-full bg-gradient-to-r {{ $stat['color'] }} opacity-50 w-2/3 rounded-r-full"></div>
                </div>
            </div>
        @endforeach
    </div>
</x-filament-widgets::widget>
