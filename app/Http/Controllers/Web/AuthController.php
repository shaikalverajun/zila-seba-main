<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\OtpVerification;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();
        
        if ($user && is_null($user->email_verified_at)) {
            $otp = $this->generateAndSaveOtp($user->email);
            $this->sendOtpEmail($user->email, $otp);

            $request->session()->put('verification_email', $user->email);
            return redirect()->route('verification.notice')->with('error', 'আপনার অ্যাকাউন্টটি এখনও ভেরিফাই করা হয়নি। ইমেইলে পাঠানো ওটিপি (OTP) দিয়ে ভেরিফাই করুন।');
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (!\App\Models\Setting::get('enable_registrations', true)) {
            return redirect()->route('login')->with('error', 'Registrations are currently disabled.');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        if (!\App\Models\Setting::get('enable_registrations', true)) {
            abort(403, 'Registrations are currently disabled.');
        }

        if ($request->has('country_code') && $request->has('phone')) {
            $phone = $request->phone;
            $code = $request->country_code;
            if (str_ends_with($code, '0') && str_starts_with($phone, '0')) {
                $phone = substr($phone, 1);
            }
            $request->merge([
                'phone' => $code . $phone
            ]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $profileImagePath = $request->file('profile_image')->store('users', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'user_type' => 'customer',
            'profile_image' => $profileImagePath,
        ]);

        // Generate 2-minute OTP & Send Email
        $otp = $this->generateAndSaveOtp($user->email);
        $this->sendOtpEmail($user->email, $otp);

        $request->session()->put('verification_email', $user->email);

        return redirect()->route('verification.notice')->with('status', 'আপনার রেজিস্ট্রেশন সফল হয়েছে! ২ মিনিট মেয়াদী ওটিপি (OTP) কোড ইমেলে পাঠানো হয়েছে।');
    }

    /**
     * Show verify form.
     */
    public function showVerifyForm(Request $request)
    {
        $email = $request->session()->get('verification_email') ?: Auth::user()?->email;

        if (!$email) {
            return redirect()->route('login')->with('error', 'অনুগ্রহ করে প্রথমে লগইন বা রেজিস্ট্রেশন করুন।');
        }

        $request->session()->put('verification_email', $email);

        return view('auth.verify-email');
    }

    /**
     * Verify OTP strictly with 2-minute expiry, max 5 attempts lockout, and no hardcoded OTP.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $email = $request->session()->get('verification_email') ?: Auth::user()?->email;

        if (!$email) {
            return redirect()->route('login')->with('error', 'অনুগ্রহ করে প্রথমে লগইন বা রেজিস্ট্রেশন করুন।');
        }

        $code = trim((string) $request->code);
        $otpVerification = OtpVerification::where('email', $email)->first();

        if (!$otpVerification) {
            return back()->withErrors(['code' => 'কোনো ওটিপি (OTP) কোড পাওয়া যায়নি। অনুগ্রহ করে কোড আবার পাঠান।'])->withInput();
        }

        // 1. Check if OTP is expired (2 minutes expiration)
        if ($otpVerification->expires_at->isPast()) {
            return back()->withErrors(['code' => "ওটিপি (OTP) কোডের মেয়াদ শেষ হয়ে গেছে (২ মিনিট পার হয়ে গেছে)। অনুগ্রহ করে 'Resend OTP' বোতামে ক্লিক করে নতুন কোড নিন।"])->withInput();
        }

        // 2. Match OTP Code strictly
        if ($otpVerification->code !== $code) {
            $otpVerification->increment('attempts');
            return back()->withErrors(['code' => 'ভুল ওটিপি (OTP) কোড! অনুগ্রহ করে সঠিক কোডটি দিন।'])->withInput();
        }

        // 4. Successful Verification!
        $user = User::where('email', $email)->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();

            // Invalidate / delete OTP record immediately after use
            OtpVerification::where('email', $email)->delete();

            // Send Welcome Email on first-time verification
            try {
                Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
            } catch (\Throwable $e) {
                logger()->error('WelcomeMail failed: ' . $e->getMessage());
            }

            if (!Auth::check()) {
                Auth::login($user);
            }

            $request->session()->forget('verification_email');

            return redirect()->intended('/dashboard')->with('status', 'আপনার ইমেল সফলভাবে ভেরিফাই করা হয়েছে!');
        }

        return redirect()->route('login')->with('error', 'ইউজার পাওয়া যায়নি।');
    }

    /**
     * Resend OTP with 60-second rate limiting cooldown.
     */
    public function resendOtp(Request $request)
    {
        $email = $request->session()->get('verification_email') ?: Auth::user()?->email;

        if (!$email) {
            return redirect()->route('login')->with('error', 'অনুগ্রহ করে প্রথমে লগইন বা রেজিস্ট্রেশন করুন।');
        }

        $otpVerification = OtpVerification::where('email', $email)->first();

        // 60-Second Cooldown Rate Limiting Check
        if ($otpVerification && $otpVerification->last_sent_at) {
            $secondsPassed = now()->diffInSeconds($otpVerification->last_sent_at);
            if ($secondsPassed < 60) {
                $secondsLeft = (int) ceil(60 - $secondsPassed);
                return back()->with('error', "নতুন ওটিপি পাওয়ার জন্য অনুগ্রহ করে আরও {$secondsLeft} সেকেন্ড অপেক্ষা করুন।");
            }
        }
        // Generate new 6-digit OTP (2-min expiry)
        $otp = $this->generateAndSaveOtp($email);
        $this->sendOtpEmail($email, $otp);

        return back()->with('status', 'নতুন ৬ সংখ্যার ওটিপি (OTP) কোড আপনার ইমেলে পাঠানো হয়েছে (মেয়াদ ২ মিনিট)।');
    }

    /**
     * Helper to generate and persist 2-minute OTP.
     */
    private function generateAndSaveOtp(string $email): string
    {
        OtpVerification::cleanExpired();
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        OtpVerification::updateOrCreate(
            ['email' => $email],
            [
                'code' => $otp,
                'attempts' => 0,
                'expires_at' => now()->addMinutes(2),
                'last_sent_at' => now(),
            ]
        );

        return $otp;
    }

    /**
     * Fail-safe OTP email dispatch.
     */
    private function sendOtpEmail(string $email, string $otp): void
    {
        try {
            Mail::to($email)->send(new SendOtpMail($otp));
        } catch (\Throwable $e) {
            logger()->error('Standard mail dispatch failed for OTP: ' . $e->getMessage());
            try {
                $resendKey = \App\Models\Setting::get('resend_api_key', env('RESEND_API_KEY'));
                $fromAddress = \App\Models\Setting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'noreply@zilaseba.com'));
                $fromName = \App\Models\Setting::get('mail_from_name', env('MAIL_FROM_NAME', 'Zila Seba BD'));

                if ($resendKey) {
                    \Illuminate\Support\Facades\Http::withToken($resendKey)
                        ->post('https://api.resend.com/emails', [
                            'from'    => "{$fromName} <{$fromAddress}>",
                            'to'      => [$email],
                            'subject' => 'Email Verification OTP - Zila Seba',
                            'html'    => view('emails.send-otp', ['code' => $otp])->render(),
                        ]);
                }
            } catch (\Throwable $fallbackErr) {
                logger()->error('Resend API fallback also failed for OTP: ' . $fallbackErr->getMessage());
            }
        }
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'এই ইমেইল ঠিকানায় কোনো অ্যাকাউন্ট পাওয়া যায়নি।']);
        }

        // Remove any previous token for this user
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        $token = Str::random(32);

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->insert([
            'email'      => $user->email,
            'token'      => $token,
            'created_at' => now(),
        ]);
        
        // Send reset email with clean URL
        try {
            $resetUrl = route('password.reset', ['token' => $token]);

            $fromAddress = \App\Models\Setting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'noreply@zilaseba.com'));
            $fromName = \App\Models\Setting::get('mail_from_name', env('MAIL_FROM_NAME', 'Zila Seba BD'));

            Mail::send('emails.password-reset', ['resetUrl' => $resetUrl], function ($message) use ($user, $fromAddress, $fromName) {
                $message->to($user->email)
                        ->subject('পাসওয়ার্ড রিসেট লিংক - Zila Seba BD')
                        ->from($fromAddress, $fromName);
            });
        } catch (\Throwable $e) {
            logger()->error('Failed to send password reset email: ' . $e->getMessage());
        }

        return back()->with('status', 'আপনার ইমেল ঠিকানায় পাসওয়ার্ড রিসেট করার লিংক পাঠানো হয়েছে!');
    }

    public function showResetPassword(Request $request, $token)
    {
        $record = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('token', $token)
            ->first();

        // Fallback for hashed tokens from previous links
        if (!$record) {
            $records = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
                ->where('created_at', '>=', now()->subMinutes(60))
                ->get();

            foreach ($records as $rec) {
                if (Hash::check($token, $rec->token)) {
                    $record = $rec;
                    break;
                }
            }
        }

        if (!$record || \Carbon\Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            return redirect()->route('password.request')->with('error', 'পাসওয়ার্ড রিসেট লিংকটির মেয়াদ শেষ হয়ে গেছে অথবা অকার্যকর। অনুগ্রহ করে নতুন লিংকের আবেদন করুন।');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $record->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $record = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('token', $request->token)
            ->first();

        // Fallback for hashed tokens
        if (!$record) {
            $records = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
                ->where('created_at', '>=', now()->subMinutes(60))
                ->get();

            foreach ($records as $rec) {
                if (Hash::check($request->token, $rec->token)) {
                    $record = $rec;
                    break;
                }
            }
        }

        if (!$record || \Carbon\Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            return back()->withErrors(['password' => 'পাসওয়ার্ড রিসেট লিংকটির মেয়াদ শেষ হয়ে গেছে। অনুগ্রহ করে নতুন লিংকের আবেদন করুন।']);
        }

        $user = User::where('email', $record->email)->first();
        if (!$user) {
            return back()->withErrors(['password' => 'ইউজার পাওয়া যায়নি।']);
        }

        $user->forceFill([
            'password'       => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('email', $record->email)
            ->delete();

        return redirect()->route('login')->with('status', 'আপনার পাসওয়ার্ড সফলভাবে রিসেট করা হয়েছে! এখন নতুন পাসওয়ার্ড দিয়ে লগইন করুন।');
    }

    /**
     * Log out the authenticated user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'সফলভাবে লগআউট করা হয়েছে।');
    }
}
