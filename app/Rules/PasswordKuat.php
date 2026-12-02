<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Password kuat (tanpa perlu internet):
 * min. 10 karakter, huruf besar + kecil, angka, simbol, tidak ada 3 karakter sama berurutan,
 * tidak memuat nama/email, dan bukan password umum.
 */
class PasswordKuat implements ValidationRule
{
    private const UMUM = [
        'password', 'passw0rd', 'qwerty', 'qwertyuiop', 'asdfghjkl', 'zxcvbnm', 'abc123', 'admin',
        'welcome', 'letmein', 'iloveyou', 'mooya', 'marketplace', '12345678', '123456789', '1234567890',
        'bismillah', 'indonesia', 'sayangku', 'rahasia',
    ];

    public function __construct(private ?string $email = null, private ?string $nama = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $p = (string) $value;
        $kecil = mb_strtolower($p);

        if (mb_strlen($p) < 10) {
            $fail('Password minimal 10 karakter.');
            return;
        }
        if (! preg_match('/[a-z]/', $p) || ! preg_match('/[A-Z]/', $p)) {
            $fail('Password harus memuat huruf besar dan huruf kecil.');
            return;
        }
        if (! preg_match('/\d/', $p)) {
            $fail('Password harus memuat minimal satu angka.');
            return;
        }
        if (! preg_match('/[^A-Za-z0-9]/', $p)) {
            $fail('Password harus memuat minimal satu simbol, misalnya ! @ # $ %.');
            return;
        }
        if (preg_match('/(.)\1{2,}/u', $p)) {
            $fail('Password tidak boleh memuat tiga karakter yang sama berurutan.');
            return;
        }

        foreach (self::UMUM as $umum) {
            if (str_contains($kecil, $umum)) {
                $fail('Password terlalu mudah ditebak. Hindari kata umum seperti "' . $umum . '".');
                return;
            }
        }

        $bagian = [];
        if ($this->email) {
            $bagian[] = mb_strtolower(explode('@', $this->email)[0]);
        }
        if ($this->nama) {
            foreach (preg_split('/\s+/', mb_strtolower($this->nama)) as $kata) {
                $bagian[] = $kata;
            }
        }
        foreach ($bagian as $b) {
            if (mb_strlen($b) >= 4 && str_contains($kecil, $b)) {
                $fail('Password tidak boleh memuat nama atau email kamu.');
                return;
            }
        }
    }
}
