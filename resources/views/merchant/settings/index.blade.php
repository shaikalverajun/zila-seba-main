@extends('layouts.merchant')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-slate-900">Settings</h1>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-2xl font-semibold">
            {{ session('success') }}
        </div>
    @endif
    
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-100 text-rose-600 px-6 py-4 rounded-2xl font-semibold">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
        <!-- Sidebar Tabs -->
        <div class="glass-card rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-row md:flex-col overflow-x-auto md:overflow-x-visible space-x-2 md:space-x-0 md:space-y-2 whitespace-nowrap md:whitespace-normal pb-3 md:pb-4 sticky top-6 custom-scrollbar">
            <button onclick="switchTab('profile')" id="tab-btn-profile" class="text-left px-4 py-3 rounded-xl font-bold bg-indigo-50 text-indigo-700 transition">Shop Profile</button>
            <button onclick="switchTab('payment')" id="tab-btn-payment" class="text-left px-4 py-3 rounded-xl font-bold text-slate-600 hover:bg-slate-50 transition">Payment Details</button>
            <button onclick="switchTab('security')" id="tab-btn-security" class="text-left px-4 py-3 rounded-xl font-bold text-slate-600 hover:bg-slate-50 transition">Security</button>
            <button onclick="switchTab('danger')" id="tab-btn-danger" class="text-left px-4 py-3 rounded-xl font-bold text-rose-600 hover:bg-rose-50 transition md:mt-4">Danger Zone</button>
        </div>

        <!-- Content Area -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- Profile Settings -->
            <div id="tab-profile" class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100 tab-content block">
                <h3 class="font-bold text-slate-900 text-lg mb-4">Shop Profile</h3>
                <form action="{{ route('merchant.settings.update-profile') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Shop Name</label>
                        <input type="text" name="shop_name" value="{{ old('shop_name', $merchant->shop_name ?? $user->shop_name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone', $merchant->shop_phone ?? $user->phone) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Support Email</label>
                            <input type="email" name="shop_email" value="{{ old('shop_email', $merchant->shop_email ?? '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Shop Address / Location</label>
                        <textarea name="shop_address" rows="2" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('shop_address', $merchant->shop_address ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Shop Description</label>
                        <textarea name="shop_description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('shop_description', $merchant->shop_description ?? $user->shop_description) }}</textarea>
                    </div>
                    
                    <div class="flex items-center space-x-3 pt-2">
                        <input type="checkbox" name="notification_enabled" id="notification_enabled" value="1" {{ (old('notification_enabled', $merchant->notification_enabled ?? true)) ? 'checked' : '' }} class="w-5 h-5 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                        <label for="notification_enabled" class="text-sm font-bold text-slate-700">Receive Order Notifications via Email/SMS</label>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <button type="submit" class="bg-indigo-600 text-white font-bold rounded-xl py-2 px-6 hover:bg-indigo-700 transition shadow-md">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Payment Details -->
            <div id="tab-payment" class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100 tab-content hidden">
                <h3 class="font-bold text-slate-900 text-lg mb-4">Payment Details</h3>
                <p class="text-sm text-slate-500 mb-6">These numbers will be used for withdrawing your funds.</p>
                <form action="{{ route('merchant.settings.update-profile') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <!-- Hidden fields to pass validation since we reuse updateProfile -->
                    <input type="hidden" name="shop_name" value="{{ $merchant->shop_name ?? $user->shop_name }}">
                    <input type="hidden" name="phone" value="{{ $merchant->shop_phone ?? $user->phone }}">
                    <input type="hidden" name="shop_address" value="{{ $merchant->shop_address ?? '' }}">
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">bKash Number</label>
                        <input type="text" name="bkash_number" value="{{ old('bkash_number', $merchant->bkash_number ?? '') }}" placeholder="017XXXXXXXX" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nagad Number</label>
                        <input type="text" name="nagad_number" value="{{ old('nagad_number', $merchant->nagad_number ?? '') }}" placeholder="017XXXXXXXX" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <button type="submit" class="bg-indigo-600 text-white font-bold rounded-xl py-2 px-6 hover:bg-indigo-700 transition shadow-md">
                            Save Payment Details
                        </button>
                    </div>
                </form>
            </div>

            <!-- Security (Password) -->
            <div id="tab-security" class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100 tab-content hidden">
                <h3 class="font-bold text-slate-900 text-lg mb-4">Change Password</h3>
                <form action="{{ route('merchant.settings.update-password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Current Password</label>
                        <input type="password" name="current_password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">New Password</label>
                        <input type="password" name="password" required minlength="8" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" required minlength="8" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <button type="submit" class="bg-indigo-600 text-white font-bold rounded-xl py-2 px-6 hover:bg-indigo-700 transition shadow-md">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Danger Zone -->
            <div id="tab-danger" class="glass-card rounded-2xl p-6 shadow-sm border border-rose-100 bg-rose-50/30 tab-content hidden">
                <h3 class="font-bold text-rose-700 text-lg mb-2">Danger Zone</h3>
                <p class="text-sm text-slate-600 mb-6">Once you delete your account, there is no going back. Please be certain.</p>
                <form action="{{ route('merchant.settings.delete-account') }}" method="POST" onsubmit="return confirm('Are you absolutely sure you want to delete your account? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-1">Enter Password to Confirm</label>
                        <input type="password" name="password_confirmation" required class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    </div>

                    <button type="submit" class="bg-rose-600 text-white font-bold rounded-xl py-2 px-6 hover:bg-rose-700 transition shadow-md">
                        Delete Account
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>

<script>
    function switchTab(tabId) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('block'));
        
        // Reset all buttons
        document.querySelectorAll('[id^="tab-btn-"]').forEach(el => {
            el.classList.remove('bg-indigo-50', 'text-indigo-700', 'bg-rose-100', 'text-rose-800');
            el.classList.add('text-slate-600');
        });
        
        // Ensure danger stays rose if not active
        document.getElementById('tab-btn-danger').classList.add('text-rose-600');
        
        // Show target tab
        document.getElementById('tab-' + tabId).classList.remove('hidden');
        document.getElementById('tab-' + tabId).classList.add('block');
        
        // Highlight active button
        if(tabId !== 'danger') {
            document.getElementById('tab-btn-' + tabId).classList.add('bg-indigo-50', 'text-indigo-700');
            document.getElementById('tab-btn-' + tabId).classList.remove('text-slate-600');
        } else {
            document.getElementById('tab-btn-' + tabId).classList.add('bg-rose-100', 'text-rose-800');
        }
    }
</script>
@endsection
