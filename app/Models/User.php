<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'telepon', 'alamat', 'avatar', 'is_active'];
    protected $hidden = ['password', 'remember_token', 'wajah_descriptor', 'google_id'];
    protected $appends = ['avatar_url', 'wajah_aktif'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'wajah_aktif_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'wajah_descriptor' => 'encrypted:array',
        ];
    }

    /**
     * Saat is_active berubah (dari halaman web, API, maupun cara lain):
     * - dinonaktifkan: produk mitra ikut nonaktif, sesi dan token login dicabut (langsung keluar)
     * - diaktifkan lagi: produk yang tadi dinonaktifkan otomatis menyala kembali
     */
    protected static function booted(): void
    {
        static::updated(function (User $user) {
            if (! $user->wasChanged('is_active')) {
                return;
            }

            if ($user->mitra) {
                app(\App\Services\AkunMitraService::class)->sinkron($user->mitra);
            }

            if (! $user->is_active && auth()->id() !== $user->id) {
                try {
                    $user->tokens()->delete();
                    DB::table('sessions')->where('user_id', $user->id)->delete();
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        });
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? Storage::disk('public')->url($this->avatar) : null;
    }

    public function getWajahAktifAttribute(): bool
    {
        return $this->wajah_aktif_at !== null && ! empty($this->attributes['wajah_descriptor'] ?? null);
    }

    /**
     * Ubah no. HP ke format baku 08xxxxxxxxxx.
     * "+62 812-3456-789", "62812...", "812..." dan "0812..." semuanya menjadi "0812...".
     * Mengembalikan null bila bukan nomor seluler Indonesia yang valid.
     */
    public static function normalisasiTelepon(?string $nomor): ?string
    {
        $d = preg_replace('/\D+/', '', (string) $nomor);
        if ($d === '') {
            return null;
        }
        if (str_starts_with($d, '62')) {
            $d = '0' . substr($d, 2);
        } elseif (str_starts_with($d, '8')) {
            $d = '0' . $d;
        }

        return preg_match('/^08\d{8,12}$/', $d) ? $d : null;
    }

    /** Setiap penyimpanan no. HP otomatis dibakukan, jadi login memakai no. HP selalu cocok. */
    public function setTeleponAttribute($nilai): void
    {
        $nilai = is_string($nilai) ? trim($nilai) : $nilai;
        $this->attributes['telepon'] = ($nilai === null || $nilai === '')
            ? null
            : (static::normalisasiTelepon((string) $nilai) ?? (string) $nilai);
    }

    /**
     * Cari akun dari "email atau no. HP". No. HP yang dipakai lebih dari satu akun dianggap tidak cocok
     * (null), supaya tidak salah masuk ke akun orang lain.
     */
    public static function cariDariIdentifier(string $identifier): ?self
    {
        $identifier = trim($identifier);

        if (str_contains($identifier, '@')) {
            return static::where('email', $identifier)->first();
        }

        $nomor = static::normalisasiTelepon($identifier);
        if (! $nomor) {
            return null;
        }

        $cocok = static::where('telepon', $nomor)->limit(2)->get();

        return $cocok->count() === 1 ? $cocok->first() : null;
    }

    public function isRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function mitra(): HasOne { return $this->hasOne(Mitra::class); }
    public function wishlists(): HasMany { return $this->hasMany(Wishlist::class); }
    public function ulasans(): HasMany { return $this->hasMany(Ulasan::class); }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
}