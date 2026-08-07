<x-filament-widgets::widget>
    <x-filament::section class="relative overflow-hidden border-0 !bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-900 !text-white shadow-2xl rounded-3xl">
        <!-- Abstract Glass Background Shapes -->
        <div class="absolute top-0 right-0 -mr-32 -mt-32 w-96 h-96 rounded-full bg-blue-500 opacity-20 blur-[80px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-72 h-72 rounded-full bg-indigo-500 opacity-20 blur-[60px] pointer-events-none"></div>

        <div class="relative z-10 flex flex-col xl:flex-row items-center justify-between gap-8 p-4">
            <div class="space-y-4 text-center xl:text-left flex-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 backdrop-blur-md mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-xs font-bold tracking-widest text-emerald-100 uppercase">{{ $systemStatus }}</span>
                </div>
                
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-white flex items-center justify-center xl:justify-start gap-3">
                    Welcome back, {{ auth()->user()->name }}! 
                    <span class="animate-bounce">👋</span>
                </h2>
                <p class="text-blue-100 text-sm md:text-base font-medium max-w-2xl leading-relaxed">
                    Here's what is happening with Zila Seba BD today. You have <span class="font-bold text-white bg-white/20 px-2 py-0.5 rounded">new priority alerts</span> and platform growth is trending upwards.
                </p>
                
                <div class="flex flex-wrap items-center justify-center xl:justify-start gap-3 pt-2">
                    <a href="/admin/notices/create" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm backdrop-blur-md border border-white/10 transition-all hover:-translate-y-1">
                        Create Notice
                    </a>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center gap-4 bg-black/30 backdrop-blur-xl p-5 rounded-2xl border border-white/10 shadow-inner"
                 x-data="{
                     time: '{{ now()->timezone('Asia/Dhaka')->format('h:i A') }}',
                     date: '{{ now()->timezone('Asia/Dhaka')->format('d M') }}',
                     year: '{{ now()->timezone('Asia/Dhaka')->format('Y') }}',
                     updateTime() {
                         try {
                             const parts = new Intl.DateTimeFormat('en-US', {
                                 timeZone: 'Asia/Dhaka',
                                 day: '2-digit',
                                 month: 'short',
                                 year: 'numeric',
                                 hour: '2-digit',
                                 minute: '2-digit',
                                 hour12: true
                             }).formatToParts(new Date());
                             const getVal = type => parts.find(p => p.type === type).value;
                             
                             const hour = getVal('hour');
                             const minute = getVal('minute');
                             const dayPeriod = getVal('dayPeriod');
                             const day = getVal('day');
                             const month = getVal('month');
                             const yearVal = getVal('year');
                             
                             this.time = `${hour}:${minute} ${dayPeriod.toUpperCase()}`;
                             this.date = `${day} ${month}`;
                             this.year = yearVal;
                         } catch (e) {
                             console.error('Error updating live clock:', e);
                         }
                     },
                     init() {
                         this.updateTime();
                         setInterval(() => this.updateTime(), 1000);
                     }
                 }">
                <div class="text-center sm:text-right px-4">
                    <p class="text-blue-200 text-[10px] font-black uppercase tracking-[0.2em] mb-1 opacity-80">Platform Growth</p>
                    <p class="text-white font-black text-2xl flex items-center justify-center sm:justify-end gap-1">
                        <x-heroicon-m-arrow-trending-up class="w-5 h-5 text-emerald-400" />
                        +{{ $growthPercentage }}%
                    </p>
                </div>
                <div class="hidden sm:block w-px h-16 bg-white/10"></div>
                <div class="text-center px-4">
                    <p class="text-blue-200 text-[10px] font-black uppercase tracking-[0.2em] mb-1 opacity-80">Current Time</p>
                    <p class="text-white font-black text-2xl" id="admin-current-time" x-text="time">{{ now()->timezone('Asia/Dhaka')->format('h:i A') }}</p>
                </div>
                <div class="hidden sm:block w-px h-16 bg-white/10"></div>
                <div class="text-center sm:text-left px-4">
                    <p class="text-blue-200 text-[10px] font-black uppercase tracking-[0.2em] mb-1 opacity-80">Date</p>
                    <p class="text-white font-black text-xl" id="admin-current-date" x-text="date">{{ now()->timezone('Asia/Dhaka')->format('d M') }}</p>
                    <p class="text-blue-100 text-xs font-bold" id="admin-current-year" x-text="year">{{ now()->timezone('Asia/Dhaka')->format('Y') }}</p>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
