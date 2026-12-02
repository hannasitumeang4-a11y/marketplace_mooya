<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use App\Services\SesiLoginService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class OtpController extends Controller
{
    public function __construct(private OtpService $otp, private SesiLoginService $sesi)
    {
    }

    private function pengguna(Request $request): ?User
    {
        $id = $request->session()->get('otp_user_id');

        return $id ? User::find($id) : null;
    }

    public function form(Request $request)
    {
        $user = $this->pengguna($request);
        if (! $user) {
            return redirect()->route('pembeli.akses');
        }

        $tujuan = $request->session()->get('otp_tujuan', OtpService::LOGIN);
        [$nama, $domain] = explode('@', $user->email);
        $email = mb_substr($nama, 0, 2) . str_repeat('•', max(2, mb_strlen($nama) - 2)) . '@' . $domain;

        return view('auth.otp', [
            'email' => $email,
            'tujuan' => $tujuan,
            'jeda' => $this->otp->sisaJeda($user, $tujuan),
            'menit' => (int) config('keamanan.otp_menit'),
        ]);
    }

    public function verifikasi(Request $request)
    {
        $user = $this->pengguna($request);
        if (! $user) {
            return redirect()->route('pembeli.akses');
        }

        $data = $request->validate(['kode' => 'required|digits:6'], [
            'kode.required' => 'Masukkan 6 digit kode dari email.',
            'kode.digits' => 'Kode terdiri dari 6 angka.',
        ]);

        $tujuan = $request->session()->get('otp_tujuan', OtpService::LOGIN);
        $kunci = 'otp:' . $user->id . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 8)) {
            throw ValidationException::withMessages(['kode' => 'Terlalu banyak percobaan. Tunggu beberapa menit lalu minta kode baru.']);
        }

        if (! $this->otp->verifikasi($user, $tujuan, $data['kode'])) {
            RateLimiter::hit($kunci, 300);
            throw ValidationException::withMessages(['kode' => 'Kode salah atau sudah kedaluwarsa.']);
        }

        RateLimiter::clear($kunci);

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $url = $this->sesi->masuk($request, $user);

        $pesan = $user->role === 'mitra' && $tujuan === OtpService::DAFTAR
            ? 'Email terverifikasi! Akun mitra kamu menunggu verifikasi admin.'
            : 'Berhasil masuk. Selamat datang, ' . $user->name . '!';

        return redirect()->to($url)->with('success', $pesan);
    }

    public function kirimUlang(Request $request)
    {
        $user = $this->pengguna($request);
        if (! $user) {
            return redirect()->route('pembeli.akses');
        }

        $this->otp->kirim($user, $request->session()->get('otp_tujuan', OtpService::LOGIN));

        return back()->with('success', 'Kode baru sudah dikirim ke emailmu.');
    }

    public function batal(Request $request)
    {
        $request->session()->forget(['otp_user_id', 'otp_tujuan']);

        return redirect()->route('pembeli.akses');
    }
}
