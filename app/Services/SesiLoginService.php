<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Satu pintu untuk menyelesaikan login (setelah password+OTP atau setelah wajah cocok). */
class SesiLoginService
{
    public function masuk(Request $request, User $user): string
    {
        Auth::login($user);
        $request->session()->regenerate();

        $request->session()->forget(['otp_user_id', 'otp_tujuan']);
        session(['mooya_token' => $user->createToken('web-session')->plainTextToken]);

        return match ($user->role) {
            'mitra' => route('mitra.dashboard'),
            'admin' => route('admin.dashboard'),
            default => route('pembeli.katalog'),
        };
    }
}
