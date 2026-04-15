<?php

namespace App\Http\Controllers;

use App\Mail\VerifyOtpMail;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;

class SellerAuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.seller.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'store_name' => ['required', 'string', 'max:255', 'unique:stores,name'],
            'store_slug' => ['nullable', 'string', 'max:255', 'unique:stores,slug'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'seller',
        ]);

        $slug = $request->store_slug ?: str($request->store_name)->slug();

        Store::create([
            'user_id' => $user->id,
            'name' => $request->store_name,
            'slug' => $slug,
            'is_active' => true,
        ]);

        // Generate OTP
        $otp = (string) random_int(100000, 999999);
        Cache::put('otp_' . $user->id, $otp, now()->addMinutes(15));

        // Send Email
        Mail::to($user->email)->send(new VerifyOtpMail($otp));

        Auth::login($user);

        return redirect()->route('seller.verify.show');
    }

    public function showVerify()
    {
        if (Auth::user()->email_verified_at) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.seller.verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp1' => ['required', 'digits:1'],
            'otp2' => ['required', 'digits:1'],
            'otp3' => ['required', 'digits:1'],
            'otp4' => ['required', 'digits:1'],
            'otp5' => ['required', 'digits:1'],
            'otp6' => ['required', 'digits:1'],
        ]);

        $enteredOtp = $request->otp1 . $request->otp2 . $request->otp3 . $request->otp4 . $request->otp5 . $request->otp6;
        $user = Auth::user();

        $cachedOtp = Cache::get('otp_' . $user->id);

        if (!$cachedOtp || $cachedOtp !== $enteredOtp) {
            return back()->withErrors(['otp1' => 'Kode OTP salah atau telah kadaluarsa.']);
        }

        // OTP is correct
        $user->email_verified_at = now();
        $user->save();

        Cache::forget('otp_' . $user->id);

        return redirect()->route('admin.dashboard')->with('status', 'Toko berhasil dibuat! Selamat datang di Toko Kelontong.');
    }

    public function resendOtp(Request $request)
    {
        $user = Auth::user();

        if ($user->email_verified_at) {
            return redirect()->route('admin.dashboard');
        }

        // Throttling basic logic
        if (Cache::has('otp_throttle_' . $user->id)) {
            return back()->with('error', 'Tunggu beberapa saat sebelum mengirim ulang OTP.');
        }

        $otp = (string) random_int(100000, 999999);
        Cache::put('otp_' . $user->id, $otp, now()->addMinutes(15));
        Cache::put('otp_throttle_' . $user->id, true, now()->addSeconds(60));

        Mail::to($user->email)->send(new VerifyOtpMail($otp));

        return back()->with('status', 'Kode OTP baru telah dikirim ke email Anda.');
    }
}
