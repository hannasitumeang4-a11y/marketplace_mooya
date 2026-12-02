<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\User;
use App\Rules\PasswordKuat;
use App\Rules\TeleponIndonesia;
use App\Services\OtpService;
use App\Services\SesiLoginService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthWebController extends Controller
{
    public function __construct(private OtpService $otp, private SesiLoginService $sesi)
    {
    }

    /**
     * Login: email ATAU no. HP + password. Tanpa kode OTP.
     * OTP email hanya dipakai saat mendaftar (atau bila pendaftaran belum selesai diverifikasi).
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => 'required|string|max:150',
            'password' => 'required|string',
        ], [
            'identifier.required' => 'Masukkan email atau no. HP.',
        ]);

        $identifier = trim($data['identifier']);

        // "0812...", "+62812..." dan "62812..." dihitung satu kunci supaya pembatasan percobaan tidak bisa dilewati.
        $kunci = 'login:' . (User::normalisasiTelepon($identifier) ?? Str::lower($identifier)) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);
            throw ValidationException::withMessages(['identifier' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."]);
        }

        $user = User::cariDariIdentifier($identifier);

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($kunci, 300);
            throw ValidationException::withMessages(['identifier' => 'Email/no. HP atau password salah.']);
        }

        RateLimiter::clear($kunci);

        if (! $user->is_active) {
            return back()->withErrors(['identifier' => 'Akun kamu sedang dinonaktifkan.'])->onlyInput('identifier');
        }

        // Pendaftaran belum selesai (email belum diverifikasi): lanjutkan dengan kode OTP pendaftaran.
        if (! $user->email_verified_at) {
            return $this->mulaiOtp($request, $user, OtpService::DAFTAR);
        }

        $url = $this->sesi->masuk($request, $user);

        return redirect()->to($url)->with('success', 'Berhasil masuk. Selamat datang, ' . $user->name . '!');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => ['required', 'string', 'confirmed', new PasswordKuat($request->input('email'), $request->input('name'))],
            'role' => 'required|in:pembeli,mitra',
            'telepon' => ['nullable', 'string', 'max:20', new TeleponIndonesia],
            'nama_usaha' => 'nullable|required_if:role,mitra|string|max:150',
            'kategori' => 'nullable|required_if:role,mitra|string|max:80',
            'kategori_lain' => 'nullable|required_if:kategori,Lainnya|string|max:80',
            'alamat' => 'nullable|string|max:500',
            'foto' => 'nullable|image|max:2048',
            'asal' => 'nullable|required_if:role,mitra|in:kelas_sendiri,kelas_lain',
            'kontak' => 'nullable|required_if:role,mitra|string|max:100',
        ]);

        $pathFoto = $request->hasFile('foto') ? $request->file('foto')->store($data['role'] === 'mitra' ? 'logo' : 'avatar', 'public') : null;

        $user = DB::transaction(function () use ($data, $pathFoto) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'telepon' => $data['telepon'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'avatar' => $pathFoto,
            ]);

            if ($data['role'] === 'mitra') {
                Mitra::create([
                    'user_id' => $user->id,
                    'nama_usaha' => $data['nama_usaha'],
                    'kategori' => $data['kategori'] === 'Lainnya' ? ($data['kategori_lain'] ?? 'Lainnya') : $data['kategori'],
                    'alamat' => $data['alamat'] ?? null,
                    'logo' => $pathFoto,
                    'asal' => $data['asal'],
                    'kontak' => $data['kontak'],
                    'status_verifikasi' => 'menunggu',
                ]);
            }

            return $user;
        });

        try {
            return $this->mulaiOtp($request, $user, OtpService::DAFTAR);
        } catch (ValidationException $e) {
            return redirect()->route('pembeli.akses')
                ->withErrors(['email' => 'Akun dibuat, tetapi email kode verifikasi gagal terkirim. Silakan masuk untuk meminta kode baru.']);
        }
    }

    public function logout(Request $request)
    {
        try {
            if ($request->user()) {
                $request->user()->tokens()->delete();
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel token belum tersedia
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Kamu berhasil logout.');
    }

    private function mulaiOtp(Request $request, User $user, string $tujuan)
    {
        // Bila kode sebelumnya masih dalam masa jeda, tidak kirim ulang; cukup lanjut ke halaman kode.
        if ($this->otp->sisaJeda($user, $tujuan) === 0) {
            $this->otp->kirim($user, $tujuan);
        }

        $request->session()->put(['otp_user_id' => $user->id, 'otp_tujuan' => $tujuan]);

        return redirect()->route('otp.form');
    }
}