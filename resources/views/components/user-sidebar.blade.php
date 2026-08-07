@php
    $user = $user ?? auth()->user();
@endphp

<div class="lg:col-span-4 space-y-8">
    
    <!-- Quick Actions -->
    <div class="bg-white p-6 md:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-primary via-emerald-400 to-teal-400 opacity-80 group-hover:opacity-100 transition-opacity"></div>
        <h3 class="font-black text-slate-800 mb-6 text-xl tracking-tight flex items-center gap-3">
            <span class="w-10 h-10 rounded-2xl bg-amber-50 flex items-center justify-center text-lg shadow-sm border border-amber-100/50"><i class="fas fa-bolt text-amber-500"></i></span>
            Quick Actions
        </h3>
        <div class="grid grid-cols-1 gap-3.5">
            <a href="/zila-hat" class="flex items-center space-x-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-primary/40 hover:bg-white hover:shadow-[0_8px_30px_rgb(16,185,129,0.08)] hover:-translate-y-0.5 transition-all duration-300 group/item">
                <div class="w-12 h-12 bg-white rounded-[1rem] shadow-sm border border-slate-100 flex items-center justify-center text-xl group-hover/item:scale-110 group-hover/item:shadow-md transition-all">🛍️</div>
                <div>
                    <span class="block font-black text-slate-800 text-sm group-hover/item:text-primary transition-colors">Buy Products</span>
                    <span class="block text-[10px] text-slate-500 font-extrabold uppercase tracking-widest mt-1">Zila Hat</span>
                </div>
            </a>
            <a href="/marketplace/create" class="flex items-center space-x-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-indigo-400/40 hover:bg-white hover:shadow-[0_8px_30px_rgb(79,70,229,0.08)] hover:-translate-y-0.5 transition-all duration-300 group/item">
                <div class="w-12 h-12 bg-white rounded-[1rem] shadow-sm border border-slate-100 flex items-center justify-center text-xl group-hover/item:scale-110 group-hover/item:shadow-md transition-all">📢</div>
                <div>
                    <span class="block font-black text-slate-800 text-sm group-hover/item:text-indigo-600 transition-colors">Post Marketplace Ad</span>
                    <span class="block text-[10px] text-slate-500 font-extrabold uppercase tracking-widest mt-1">Sell items</span>
                </div>
            </a>
            <a href="/blood/request/create" class="flex items-center space-x-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-rose-400/40 hover:bg-white hover:shadow-[0_8px_30px_rgb(225,29,72,0.08)] hover:-translate-y-0.5 transition-all duration-300 group/item">
                <div class="w-12 h-12 bg-white rounded-[1rem] shadow-sm border border-slate-100 flex items-center justify-center text-xl group-hover/item:scale-110 group-hover/item:shadow-md transition-all">🩸</div>
                <div>
                    <span class="block font-black text-slate-800 text-sm group-hover/item:text-rose-600 transition-colors">Request Blood</span>
                    <span class="block text-[10px] text-slate-500 font-extrabold uppercase tracking-widest mt-1">Emergency</span>
                </div>
            </a>
            <a href="{{ route('dashboard.job-requests') }}" class="flex items-center space-x-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-teal-400/40 hover:bg-white hover:shadow-[0_8px_30px_rgb(20,184,166,0.08)] hover:-translate-y-0.5 transition-all duration-300 group/item">
                <div class="w-12 h-12 bg-white rounded-[1rem] shadow-sm border border-slate-100 flex items-center justify-center text-xl group-hover/item:scale-110 group-hover/item:shadow-md transition-all">📋</div>
                <div>
                    <span class="block font-black text-slate-800 text-sm group-hover/item:text-teal-600 transition-colors">Job Requests</span>
                    <span class="block text-[10px] text-slate-500 font-extrabold uppercase tracking-widest mt-1">Review Apps</span>
                </div>
            </a>
            <a href="{{ route('dashboard.my-applications') }}" class="flex items-center space-x-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-blue-400/40 hover:bg-white hover:shadow-[0_8px_30px_rgb(59,130,246,0.08)] hover:-translate-y-0.5 transition-all duration-300 group/item">
                <div class="w-12 h-12 bg-white rounded-[1rem] shadow-sm border border-slate-100 flex items-center justify-center text-xl group-hover/item:scale-110 group-hover/item:shadow-md transition-all">📄</div>
                <div>
                    <span class="block font-black text-slate-800 text-sm group-hover/item:text-blue-600 transition-colors">My Applications</span>
                    <span class="block text-[10px] text-slate-500 font-extrabold uppercase tracking-widest mt-1">Track Status</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Merchant Card -->
    <div class="relative bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-900 p-8 rounded-[2.5rem] text-white shadow-[0_15px_40px_rgba(5,150,105,0.25)] overflow-hidden group hover:shadow-[0_20px_50px_rgba(5,150,105,0.35)] hover:-translate-y-1 transition-all duration-300">
        <!-- Abstract Shapes -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-400/20 rounded-full blur-2xl group-hover:bg-emerald-400/30 group-hover:scale-150 transition-all duration-700"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-teal-400/20 rounded-full blur-2xl group-hover:bg-teal-400/30 group-hover:scale-150 transition-all duration-700"></div>
        
        <div class="relative z-10">
            <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-2xl mb-6 backdrop-blur-md border border-white/20 shadow-lg group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-500">
                🏪
            </div>
            <h3 class="font-black text-2xl mb-2 tracking-tight">Be a Merchant</h3>
            <p class="text-emerald-50 text-sm font-medium leading-relaxed mb-8 opacity-90">Start selling your products on Zila Hat and reach thousands of verified customers in your district.</p>
            <a href="/merchant/apply" class="inline-flex items-center justify-between w-full bg-white text-emerald-700 px-6 py-4 rounded-2xl font-black shadow-[0_8px_20px_rgba(255,255,255,0.15)] hover:shadow-[0_8px_25px_rgba(255,255,255,0.3)] hover:bg-slate-50 transition-all">
                <span>Apply Now</span>
                <span class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:translate-x-1 transition-transform">
                    <i class="fas fa-arrow-right text-sm"></i>
                </span>
            </a>
        </div>
    </div>

    <!-- Blood Availability Card -->
    <div class="bg-white p-6 md:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative">
        <div class="flex items-center justify-between mb-8">
            <h3 class="font-black text-slate-800 text-xl tracking-tight flex items-center gap-3">
                <span class="w-10 h-10 rounded-2xl bg-rose-50 flex items-center justify-center text-lg shadow-sm border border-rose-100/50"><i class="fas fa-heart text-rose-500"></i></span>
                Donor Status
            </h3>
        </div>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-5 bg-slate-50/80 rounded-[1.5rem] border border-slate-100">
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Blood Group</p>
                    <p class="text-3xl font-black text-rose-600 mt-1 tracking-tight">{{ $user->blood_group ?? 'N/A' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-2.5">Availability</p>
                    @if($user->is_available_for_donation)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-black uppercase tracking-widest bg-emerald-100 text-emerald-700 shadow-sm border border-emerald-200">
                            <span class="relative flex h-2 w-2">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            Active
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-black uppercase tracking-widest bg-slate-200 text-slate-500 shadow-sm border border-slate-300">
                            <span class="w-2 h-2 rounded-full bg-slate-400"></span> Inactive
                        </span>
                    @endif
                </div>
            </div>
            
            <a href="/profile/edit" class="flex items-center justify-between w-full bg-slate-800 hover:bg-slate-900 text-white px-6 py-4 rounded-2xl font-black text-sm transition-all shadow-md hover:shadow-xl hover:-translate-y-0.5 group">
                <span>Update Availability</span>
                <i class="fas fa-cog text-slate-400 group-hover:rotate-90 transition-transform duration-500"></i>
            </a>
        </div>
    </div>
</div>
