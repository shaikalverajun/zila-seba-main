<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                <x-heroicon-o-sparkles class="w-6 h-6 text-purple-500" />
                Smart Insights
            </h2>
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Health Score</span>
                <div class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg font-black text-sm border border-emerald-100 shadow-sm">
                    {{ $healthScore }}/100
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($insights as $insight)
                <div class="p-4 rounded-2xl border border-slate-100 bg-gradient-to-br from-white to-slate-50/50 shadow-[0_2px_10px_-3px_rgba(0,0,0,0.05)] hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div class="w-10 h-10 rounded-xl {{ $insight['bg'] }} {{ $insight['color'] }} flex items-center justify-center mb-3 border border-white shadow-sm">
                        <x-icon name="{{ $insight['icon'] }}" class="w-5 h-5" />
                    </div>
                    <p class="text-sm font-semibold text-slate-700 leading-snug">
                        {{ $insight['message'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
