<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\User;
use App\Rules\PasswordKuat;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $r, OtpService $otp)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => ['required', 'string', 'confirmed', new PasswordKuat($r->input('email'), $r->input('name'))],
            'role' => 'nullable|in:pembeli,mitra',
            'telepon' => 'nullable|string|max:20',
            'nama_usaha' => 'required_if:role,mitra|string|max:150',
            'kategori' => 'required_if:role,mitra|string|max:80',
            'asal' => 'required_if:role,mitra|in:kelas_sendiri,kelas_lain',
            'kontak' => 'required_if:role,mitra|string|max:100',
        ]);

        $role = $d['role'] ?? 'pembeli';

        $user = DB::transaction(function () use ($d, $role) {
            $user = User::create([
                'name' => $d['name'], 'email' => $d['email'], 'password' => $d['password'],
                'role' => $role, 'telepon' => $d['telepon'] ?? null,
            ]);
            if ($role === 'mitra') {
                Mitra::create([
                    'user_id' => $user->id, 'nama_usaha' => $d['nama_usaha'], 'kategori' => $d['kategori'],
                    'asal' => $d['asal'], 'kontak' => $d['kontak'], 'status_verifikasi' => 'menunggu',
                ]);
            }
            return $user;
        });

        $otp->kirim($user, OtpService::DAFTAR);

        return response()->json([
            'message' => 'Pendaftaran berhasil. Kode verifikasi dikirim ke email. Kirim ke POST /api/login/otp untuk mendapat token.',
            'otp_required' => true,
        ], 201);
    }

    /** Langkah 1: password benar -> kode OTP dikirim ke email. Token baru diberikan setelah OTP benar. */
    public function login(Request $r, OtpService $otp)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required|string']);

        $user = User::where('email', $d['email'])->first();
        if (! $user || ! Hash::check($d['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }
        if (! $user->is_active) {
            return response()->json(['message' => 'Akun Anda dinonaktifkan. Hubungi admin.'], 403);
        }

        $tujuan = $user->email_verified_at ? OtpService::LOGIN : OtpService::DAFTAR;
        if ($otp->sisaJeda($user, $tujuan) === 0) {
            $otp->kirim($user, $tujuan);
        }

        return response()->json(['message' => 'Kode verifikasi dikirim ke email.', 'otp_required' => true, 'tujuan' => $tujuan]);
    }

    /** Langkah 2: kirim email + kode 6 digit -> token. */
    public function loginOtp(Request $r, OtpService $otp)
    {
        $d = $r->validate(['email' => 'required|email', 'kode' => 'required|digits:6']);

        $user = User::where('email', $d['email'])->first();
        $tujuan = $user && $user->email_verified_at ? OtpService::LOGIN : OtpService::DAFTAR;

        if (! $user || ! $user->is_active || ! $otp->verifikasi($user, $tujuan, $d['kode'])) {
            throw ValidationException::withMessages(['kode' => 'Kode salah atau sudah kedaluwarsa.']);
        }

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return response()->json([
            'message' => 'Login berhasil.',
            'user' => $user->load('mitra'),
            'token' => $user->createToken('api')->plainTextToken,
        ]);
    }

    public function logout(Request $r)
    {
        $r->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }

    public function me(Request $r)
    {
        return response()->json($r->user()->load('mitra'));
    }

    public function updateProfil(Request $r)
    {
        $d = $r->validate([
            'name' => 'sometimes|required|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('avatar')) {
            if ($r->user()->avatar) {
                Storage::disk('public')->delete($r->user()->avatar);
            }
            $d['avatar'] = $r->file('avatar')->store('avatar', 'public');
        }

        $r->user()->update($d);

        return response()->json($r->user()->fresh()->load('mitra'));
    }

    public function gantiPassword(Request $r)
    {
        $d = $r->validate([
            'password_lama' => 'required|string',
            'password' => ['required', 'string', 'confirmed', new PasswordKuat($r->user()->email, $r->user()->name)],
        ]);

        if (! Hash::check($d['password_lama'], $r->user()->password)) {
            throw ValidationException::withMessages(['password_lama' => 'Password lama salah.']);
        }

        $r->user()->update(['password' => $d['password']]);

        return response()->json(['message' => 'Password berhasil diganti.']);
    }
}
