<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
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

        return response()->json([
            'message' => $role === 'mitra'
                ? 'Pendaftaran berhasil. Akun mitra menunggu verifikasi admin.'
                : 'Pendaftaran berhasil.',
            'user' => $user->load('mitra'),
            'token' => $user->createToken('api')->plainTextToken,
        ], 201);
    }

    public function login(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required|string']);

        $user = User::where('email', $d['email'])->first();
        if (! $user || ! Hash::check($d['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }
        if (! $user->is_active) {
            return response()->json(['message' => 'Akun Anda dinonaktifkan. Hubungi admin.'], 403);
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
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check($d['password_lama'], $r->user()->password)) {
            throw ValidationException::withMessages(['password_lama' => 'Password lama salah.']);
        }

        $r->user()->update(['password' => $d['password']]);

        return response()->json(['message' => 'Password berhasil diganti.']);
    }
}
