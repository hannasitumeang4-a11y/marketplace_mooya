<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MitraController extends Controller
{
    public function index(Request $r)
    {
        return Mitra::with('user:id,name,email,is_active')->withCount('produks')
            ->when($r->status, fn ($q, $v) => $q->where('status_verifikasi', $v))
            ->when($r->asal, fn ($q, $v) => $q->where('asal', $v))
            ->when($r->q, fn ($q, $v) => $q->where('nama_usaha', 'like', "%$v%"))
            ->latest()->paginate(15);
    }

    public function show(Mitra $mitra)
    {
        return $mitra->load('user:id,name,email,telepon,is_active')->loadCount(['produks', 'orders']);
    }

    /** Admin menambah mitra langsung (akun + usaha), langsung terverifikasi. */
    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'nama_usaha' => 'required|string|max:150',
            'kategori' => 'required|string|max:80',
            'asal' => 'required|in:kelas_sendiri,kelas_lain',
            'kontak' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string|max:2000',
        ]);

        $mitra = DB::transaction(function () use ($d) {
            $user = User::create(['name' => $d['name'], 'email' => $d['email'], 'password' => $d['password'], 'role' => 'mitra']);

            return Mitra::create([
                'user_id' => $user->id, 'nama_usaha' => $d['nama_usaha'], 'kategori' => $d['kategori'], 'asal' => $d['asal'],
                'kontak' => $d['kontak'], 'alamat' => $d['alamat'] ?? null, 'deskripsi' => $d['deskripsi'] ?? null,
                'status_verifikasi' => 'terverifikasi', 'verified_at' => now(),
            ]);
        });

        return response()->json($mitra->load('user:id,name,email'), 201);
    }

    public function update(Request $r, Mitra $mitra)
    {
        $d = $r->validate([
            'nama_usaha' => 'sometimes|required|string|max:150',
            'kategori' => 'sometimes|required|string|max:80',
            'asal' => 'sometimes|in:kelas_sendiri,kelas_lain',
            'kontak' => 'sometimes|required|string|max:100',
            'alamat' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string|max:2000',
        ]);

        $mitra->update($d);

        return $mitra;
    }

    public function verifikasi(Request $r, Mitra $mitra)
    {
        $d = $r->validate([
            'status_verifikasi' => 'required|in:menunggu,terverifikasi,ditolak',
            'catatan_verifikasi' => 'nullable|string|max:500',
        ]);

        $mitra->update($d + ['verified_at' => $d['status_verifikasi'] === 'terverifikasi' ? now() : null]);

        return $mitra;
    }

    public function destroy(Mitra $mitra)
    {
        abort_if($mitra->orders()->exists(), 422, 'Mitra punya riwayat pesanan; nonaktifkan akunnya saja.');

        $mitra->user->delete(); // mitra ikut terhapus (cascade)

        return response()->json(['message' => 'Mitra dihapus.']);
    }
}
