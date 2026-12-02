<?php

namespace App\Services;

use App\Mail\KodeOtpMail;
use App\Models\KodeOtp;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class OtpService
{
    public const LOGIN = 'login';
    public const DAFTAR = 'daftar';

    /** Detik yang tersisa sebelum kode boleh dikirim ulang (0 = boleh sekarang). */
    public function sisaJeda(User $user, string $tujuan): int
    {
        $terakhir = KodeOtp::where('user_id', $user->id)->where('tujuan', $tujuan)->latest('id')->first();
        if (! $terakhir) {
            return 0;
        }

        $boleh = $terakhir->created_at->copy()->addSeconds((int) config('keamanan.otp_jeda_kirim'));

        return $boleh->isFuture() ? (int) now()->diffInSeconds($boleh) + 1 : 0;
    }

    /** Buat kode baru lalu kirim ke email pengguna. Kode lama otomatis hangus. */
    public function kirim(User $user, string $tujuan): void
    {
        if ($sisa = $this->sisaJeda($user, $tujuan)) {
            throw ValidationException::withMessages(['kode' => "Tunggu {$sisa} detik sebelum meminta kode baru."]);
        }

        KodeOtp::where('user_id', $user->id)->where('tujuan', $tujuan)->whereNull('dipakai_at')
            ->update(['dipakai_at' => now()]);

        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $menit = (int) config('keamanan.otp_menit');

        $otp = KodeOtp::create([
            'user_id' => $user->id,
            'tujuan' => $tujuan,
            'kode_hash' => $this->hash($kode),
            'kedaluwarsa_at' => now()->addMinutes($menit),
        ]);

        try {
            Mail::to($user->email)->send(new KodeOtpMail($user, $kode, $tujuan, $menit));
        } catch (\Throwable $e) {
            $otp->delete();
            report($e);

            throw ValidationException::withMessages([
                'kode' => 'Email kode verifikasi gagal dikirim. Periksa pengaturan MAIL_* di .env atau coba lagi.',
            ]);
        }
    }

    public function verifikasi(User $user, string $tujuan, string $kode): bool
    {
        $otp = KodeOtp::where('user_id', $user->id)->where('tujuan', $tujuan)
            ->whereNull('dipakai_at')->latest('id')->first();

        if (! $otp || $otp->kedaluwarsa_at->isPast()) {
            return false;
        }
        if ($otp->percobaan >= (int) config('keamanan.otp_maks_percobaan')) {
            return false;
        }

        $otp->increment('percobaan');

        if (! hash_equals($otp->kode_hash, $this->hash(trim($kode)))) {
            return false;
        }

        $otp->update(['dipakai_at' => now()]);

        return true;
    }

    private function hash(string $kode): string
    {
        return hash_hmac('sha256', $kode, (string) config('app.key'));
    }
}
