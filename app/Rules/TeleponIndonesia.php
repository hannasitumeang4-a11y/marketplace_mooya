<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** No. HP seluler Indonesia yang valid dan belum dipakai akun lain. */
class TeleponIndonesia implements ValidationRule
{
    public function __construct(private ?int $abaikanUserId = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $nomor = User::normalisasiTelepon((string) $value);

        if (! $nomor) {
            $fail('No. HP tidak valid. Gunakan format 08xxxxxxxxxx.');

            return;
        }

        $dipakai = User::where('telepon', $nomor)
            ->when($this->abaikanUserId, fn ($q, $id) => $q->where('id', '!=', $id))
            ->exists();

        if ($dipakai) {
            $fail('No. HP ini sudah terdaftar di akun lain.');
        }
    }
}