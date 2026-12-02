<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * Verifikasi wajah berbasis descriptor 128 angka dari face-api.js (dihitung di browser).
 * Foto wajah TIDAK pernah dikirim atau disimpan; hanya vektor angka, dienkripsi di database.
 */
class WajahService
{
    public const DIMENSI = 128;

    public function jarak(array $a, array $b): float
    {
        $sum = 0.0;
        for ($i = 0; $i < self::DIMENSI; $i++) {
            $d = (float) $a[$i] - (float) $b[$i];
            $sum += $d * $d;
        }

        return sqrt($sum);
    }

    public function cocok(User $user, array $descriptor): bool
    {
        $simpan = $user->wajah_descriptor;
        if (! $user->wajah_aktif || ! is_array($simpan) || count($simpan) !== self::DIMENSI) {
            return false;
        }

        return $this->jarak($simpan, $descriptor) <= (float) config('keamanan.wajah_ambang');
    }

    /** Rata-rata beberapa sampel; menolak bila sampel saling berbeda jauh (bukan orang yang sama / terlalu gelap). */
    public function daftarkan(User $user, array $sampel): void
    {
        $n = count($sampel);
        $rata = array_fill(0, self::DIMENSI, 0.0);

        foreach ($sampel as $s) {
            for ($i = 0; $i < self::DIMENSI; $i++) {
                $rata[$i] += (float) $s[$i] / $n;
            }
        }

        foreach ($sampel as $s) {
            if ($this->jarak($rata, $s) > 0.4) {
                throw ValidationException::withMessages([
                    'sampel' => 'Pindaian wajah kurang konsisten. Pastikan hanya satu wajah, cahaya cukup, lalu ulangi.',
                ]);
            }
        }

        $user->forceFill(['wajah_descriptor' => $rata, 'wajah_aktif_at' => now()])->save();
    }

    public function hapus(User $user): void
    {
        $user->forceFill(['wajah_descriptor' => null, 'wajah_aktif_at' => null])->save();
    }
}
