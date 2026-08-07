<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $merchant = $user->merchant;
        return view('merchant.settings.index', compact('user', 'merchant'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'shop_email' => 'nullable|email',
            'shop_address' => 'required|string',
            'shop_description' => 'nullable|string',
            'bkash_number' => 'nullable|string',
            'nagad_number' => 'nullable|string',
            'notification_enabled' => 'nullable',
        ]);

        $user = Auth::user();
        $merchant = $user->merchant;

        // Update User Model (shared fields)
        $user->update([
            'shop_name' => $request->shop_name,
            'phone' => $request->phone,
            'shop_description' => $request->shop_description,
        ]);

        // Update Merchant Model (specific fields)
        if ($merchant) {
            $merchant->update([
                'shop_name' => $request->shop_name,
                'shop_address' => $request->shop_address,
                'shop_phone' => $request->phone,
                'shop_email' => $request->shop_email,
                'shop_description' => $request->shop_description,
                'bkash_number' => $request->bkash_number,
                'nagad_number' => $request->nagad_number,
                'notification_enabled' => $request->has('notification_enabled'),
            ]);
        }

        return back()->with('success', 'Shop settings updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password_confirmation' => 'required'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_confirmation, $user->password)) {
            return back()->withErrors(['password_confirmation' => 'Password does not match']);
        }

        // Logic to disable account instead of deleting might be better, but implementing delete as requested
        Auth::logout();
        $user->delete();

        return redirect('/')->with('success', 'Account deleted successfully.');
    }
}
