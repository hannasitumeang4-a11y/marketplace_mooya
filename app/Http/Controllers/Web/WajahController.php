<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SesiLoginService;
use App\Services\WajahService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WajahController extends Controller
{
    public function __construct(private WajahService $wajah)
    {
    }

    /** Halaman pendaftaran wajah (pembeli yang sudah login). */
    public function halaman(Request $request)
    {
        return view('pembeli.wajah', ['aktif' => (bool) $request->user()->wajah_aktif]);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'sampel' => 'required|array|min:3|max:6',
            'sampel.*' => 'required|array|size:' . WajahService::DIMENSI,
            'sampel.*.*' => 'required|numeric|between:-5,5',
        ], ['sampel.min' => 'Pindaian wajah kurang lengkap. Ulangi sekali lagi.']);

        $this->wajah->daftarkan($request->user(), $request->input('sampel'));

        return response()->json(['ok' => true, 'message' => 'Verifikasi wajah aktif. Sekarang kamu bisa masuk tanpa password.']);
    }

    public function hapus(Request $request)
    {
        $request->validate(['password' => 'required|string']);

        if (! Hash::check($request->password, $request->user()->password)) {
            throw ValidationException::withMessages(['password' => 'Password salah.']);
        }

        $this->wajah->hapus($request->user());

        return redirect()->route('pembeli.wajah')->with('success', 'Verifikasi wajah dinonaktifkan.');
    }

    /** "Nanti saja" pada popup ajakan: tidak ditanyakan lagi selama sesi ini. */
    public function tunda(Request $request)
    {
        $request->session()->put('wajah_tunda', true);

        return response()->noContent();
    }

    /** Login hanya dengan wajah (halaman /akses), tanpa password dan OTP. */
    public function masuk(Request $request, SesiLoginService $sesi)
    {
        $data = $request->validate([
            'identifier' => 'required|string|max:150',
            'descriptor' => 'required|array|size:' . WajahService::DIMENSI,
            'descriptor.*' => 'required|numeric|between:-5,5',
        ]);

        $kunci = 'wajah:' . (User::normalisasiTelepon($data['identifier']) ?? Str::lower(trim($data['identifier']))) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return response()->json(['ok' => false, 'message' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."], 429);
        }

        $user = User::cariDariIdentifier($data['identifier']);

        $lolos = $user
            && $user->role === 'pembeli'
            && $user->is_active
            && $user->email_verified_at
            && $this->wajah->cocok($user, $data['descriptor']);

        if (! $lolos) {
            RateLimiter::hit($kunci, 600);

            return response()->json([
                'ok' => false,
                'message' => 'Wajah tidak dikenali, atau verifikasi wajah belum diaktifkan untuk akun ini. Gunakan password.',
            ], 422);
        }

        RateLimiter::clear($kunci);

        return response()->json(['ok' => true, 'redirect' => $sesi->masuk($request, $user)]);
    }
}