<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthWebController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun kamu sedang dinonaktifkan.',
            ]);
        }

        $token = $user->createToken('web-session')->plainTextToken;
        session(['mooya_token' => $token]);

        return $this->redirectByRole($user);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:pembeli,mitra',
            'telepon' => 'nullable|string|max:20',
            'nama_usaha' => 'nullable|required_if:role,mitra|string|max:150',
            'kategori' => 'nullable|required_if:role,mitra|string|max:80',
            'asal' => 'nullable|required_if:role,mitra|in:kelas_sendiri,kelas_lain',
            'kontak' => 'nullable|required_if:role,mitra|string|max:100',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'telepon' => $data['telepon'] ?? null,
            ]);

            if ($data['role'] === 'mitra') {
                Mitra::create([
                    'user_id' => $user->id,
                    'nama_usaha' => $data['nama_usaha'],
                    'kategori' => $data['kategori'],
                    'asal' => $data['asal'],
                    'kontak' => $data['kontak'],
                    'status_verifikasi' => 'menunggu',
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $token = $user->createToken('web-session')->plainTextToken;
        session(['mooya_token' => $token]);

        if ($user->role === 'mitra') {
            return redirect()->route('mitra.dashboard')
                ->with('success', 'Pendaftaran berhasil! Akun mitra Anda menunggu verifikasi admin.');
        }

        return redirect()->route('pembeli.katalog')
            ->with('success', 'Selamat datang di Mooya!');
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

        return redirect()->route('home')
            ->with('success', 'Kamu berhasil logout.');
    }

    private function redirectByRole(User $user)
    {
        return match ($user->role) {
            'pembeli' => redirect()->route('pembeli.katalog'),
            'mitra' => redirect()->route('mitra.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => abort(403, 'Role tidak dikenali.'),
        };
    }
}