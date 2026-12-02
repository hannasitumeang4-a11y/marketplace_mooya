<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\UlasanPlatform;
use App\Rules\PasswordKuat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/** Halaman profil untuk semua peran (pembeli, mitra, admin). */
class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load('mitra');
        $ulasanSaya = UlasanPlatform::where('user_id', $user->id)->first();

        return view('profil', compact('user', 'ulasanSaya'));
    }

    public function update(Request $request)
    {
        $d = $request->validate([
            'name' => 'required|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user = $request->user();

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $d['avatar'] = $request->file('avatar')->store('avatar', 'public');
        }

        $user->update($d);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $user = $request->user();

        $d = $request->validate([
            'password_lama' => 'required|string',
            'password' => ['required', 'string', 'confirmed', 'different:password_lama', new PasswordKuat($user->email, $user->name)],
        ], ['password.different' => 'Password baru harus berbeda dari password lama.']);

        if (! Hash::check($d['password_lama'], $user->password)) {
            throw ValidationException::withMessages(['password_lama' => 'Password lama salah.']);
        }

        $user->update(['password' => $d['password']]);

        return back()->with('success', 'Password berhasil diganti.');
    }

    /** Data toko (khusus mitra). */
    public function toko(Request $request)
    {
        $mitra = $request->user()->mitra;
        abort_unless($mitra, 403, 'Profil mitra tidak ditemukan.');

        $d = $request->validate([
            'nama_usaha' => 'required|string|max:150',
            'kategori' => 'required|string|max:80',
            'kontak' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string|max:2000',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($mitra->logo) {
                Storage::disk('public')->delete($mitra->logo);
            }
            $d['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $mitra->update($d);

        return back()->with('success', 'Data toko berhasil diperbarui.');
    }

    /** Penilaian untuk platform Mooya (pembeli & mitra). Satu per pengguna, boleh diubah. */
    public function ulasanPlatform(Request $request)
    {
        abort_if($request->user()->role === 'admin', 403, 'Admin tidak menilai platform.');

        $d = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:500',
        ], ['rating.required' => 'Pilih jumlah bintang terlebih dahulu.']);

        UlasanPlatform::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['rating' => $d['rating'], 'komentar' => $d['komentar'] ?? null, 'tampil' => true]
        );

        return back()->with('success', 'Terima kasih! Penilaianmu untuk Mooya sudah tersimpan.');
    }
}
