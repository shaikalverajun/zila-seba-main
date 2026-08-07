<x-filament-widgets::widget>
    <x-filament::section class="border-0 shadow-none bg-transparent !p-0">
        <div class="flex items-center justify-between gap-4 mb-4">
            <h2 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                <x-heroicon-o-bolt class="w-6 h-6 text-amber-500" />
                Quick Access
            </h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
            <a href="/admin/users" class="quick-action-card group !from-blue-500">
                <div class="quick-action-icon text-blue-600 group-hover:text-blue-700">
                    <x-heroicon-o-users class="w-6 h-6" />
                </div>
                <span class="quick-action-text">Users</span>
            </a>
            
            <a href="/admin/service-entries" class="quick-action-card group !from-purple-500">
                <div class="quick-action-icon text-purple-600 group-hover:text-purple-700">
                    <x-heroicon-o-briefcase class="w-6 h-6" />
                </div>
                <span class="quick-action-text">Services</span>
            </a>
            
            <a href="/admin/merchants" class="quick-action-card group !from-emerald-500">
                <div class="quick-action-icon text-emerald-600 group-hover:text-emerald-700">
                    <x-heroicon-o-building-storefront class="w-6 h-6" />
                </div>
                <span class="quick-action-text">Merchants</span>
            </a>
            
            <a href="/admin/job-posts" class="quick-action-card group !from-cyan-500">
                <div class="quick-action-icon text-cyan-600 group-hover:text-cyan-700">
                    <x-heroicon-o-academic-cap class="w-6 h-6" />
                </div>
                <span class="quick-action-text">Jobs</span>
            </a>

            <a href="/admin/donors" class="quick-action-card group !from-red-500">
                <div class="quick-action-icon text-red-600 group-hover:text-red-700">
                    <x-heroicon-o-heart class="w-6 h-6" />
                </div>
                <span class="quick-action-text">Blood Bank</span>
            </a>

            <a href="/admin/events" class="quick-action-card group !from-violet-500">
                <div class="quick-action-icon text-violet-600 group-hover:text-violet-700">
                    <x-heroicon-o-calendar-days class="w-6 h-6" />
                </div>
                <span class="quick-action-text">Events</span>
            </a>

            <a href="/admin/withdraw-requests" class="quick-action-card group !from-slate-700">
                <div class="quick-action-icon text-slate-700 group-hover:text-slate-900">
                    <x-heroicon-o-document-chart-bar class="w-6 h-6" />
                </div>
                <span class="quick-action-text">Reports</span>
            </a>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
