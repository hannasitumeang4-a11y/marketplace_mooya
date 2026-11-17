<?php

namespace App\Http\Controllers\Api\Mitra;

use App\Http\Controllers\Concerns\MitraSaatIni;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    use MitraSaatIni;

    public function show(Request $r)
    {
        return $this->mitra($r)->load('user:id,name,email,telepon');
    }

    public function update(Request $r)
    {
        $mitra = $this->mitra($r);

        $d = $r->validate([
            'nama_usaha' => 'sometimes|required|string|max:150',
            'kategori' => 'sometimes|required|string|max:80',
            'kontak' => 'sometimes|required|string|max:100',
            'alamat' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string|max:2000',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('logo')) {
            if ($mitra->logo) {
                Storage::disk('public')->delete($mitra->logo);
            }
            $d['logo'] = $r->file('logo')->store('mitra', 'public');
        }

        $mitra->update($d);

        return $mitra->fresh();
    }

    /** Ringkasan untuk halaman dashboard mitra. */
    public function dashboard(Request $r, KeuanganService $keuangan)
    {
        $mitra = $this->mitra($r);

        return [
            'status_verifikasi' => $mitra->status_verifikasi,
            'jumlah_produk' => $mitra->produks()->count(),
            'produk_aktif' => $mitra->produks()->where('aktif', true)->count(),
            'stok_menipis' => $mitra->produks()->whereColumn('stok', '<=', 'stok_minimum')->count(),
            'pesanan_baru' => $mitra->orders()->whereIn('status', ['dibayar'])->count(),
            'total_pesanan_dibayar' => $mitra->orders()->whereIn('status', Order::STATUS_SUDAH_BAYAR)->count(),
            'saldo' => $keuangan->saldo($mitra->id),
            'ulasan_belum_dibalas' => \App\Models\Ulasan::whereHas('produk', fn ($q) => $q->where('mitra_id', $mitra->id))
                ->whereNull('balasan_mitra')->count(),
        ];
    }
}
