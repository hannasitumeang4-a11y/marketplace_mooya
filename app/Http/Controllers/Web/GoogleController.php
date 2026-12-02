<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SesiLoginService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/** Login dengan akun Google. Akun baru otomatis menjadi pembeli (email Google sudah terverifikasi, tanpa OTP). */
class GoogleController extends Controller
{
    private function gagal(string $pesan)
    {
        return redirect()->route('pembeli.akses')->withErrors(['identifier' => $pesan]);
    }

    public function redirect()
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return $this->gagal('Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di .env.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request, SesiLoginService $sesi)
    {
        if ($request->has('error')) {
            return $this->gagal('Login dengan Google dibatalkan.');
        }

        try {
            $g = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return $this->gagal('Login dengan Google gagal. Silakan coba lagi.');
        }

        $email = Str::lower(trim((string) $g->getEmail()));
        $raw = (array) ($g->user ?? []);
        $terverifikasi = $raw['email_verified'] ?? $raw['verified_email'] ?? true;

        if ($email === '' || ! $terverifikasi) {
            return $this->gagal('Email akun Google belum terverifikasi.');
        }

        $user = User::where('google_id', $g->getId())->first() ?? User::where('email', $email)->first();

        if ($user) {
            if (! $user->is_active) {
                return $this->gagal('Akun kamu sedang dinonaktifkan.');
            }
            if ($user->role === 'admin') {
                return $this->gagal('Akun admin tidak bisa masuk dengan Google. Gunakan email dan password.');
            }
            if ($user->google_id && $user->google_id !== (string) $g->getId()) {
                return $this->gagal('Email ini sudah tertaut ke akun Google lain.');
            }

            $user->forceFill([
                'google_id' => $user->google_id ?: $g->getId(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        } else {
            $user = User::create([
                'name' => $g->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'password' => Str::random(40), // tidak dipakai; otomatis di-hash oleh cast User
                'role' => 'pembeli',
            ]);
            $user->forceFill(['google_id' => $g->getId(), 'email_verified_at' => now()])->save();
        }

        $url = $sesi->masuk($request, $user);

        return redirect()->to($url)->with('success', 'Berhasil masuk dengan Google. Selamat datang, ' . $user->name . '!');
    }
}