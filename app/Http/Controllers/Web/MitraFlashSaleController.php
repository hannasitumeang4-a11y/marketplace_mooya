<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * Flash sale oleh mitra. Ketentuan (mengikuti pola marketplace besar):
 *  - diskon minimal 5% dan maksimal 90% dari harga normal
 *  - durasi 1 sampai 24 jam, mulai paling lambat 14 hari ke depan
 *  - kuota promo tidak boleh melebihi stok
 *  - satu produk tidak boleh punya dua flash sale yang jamnya bertabrakan
 */
class MitraFlashSaleController extends Controller
{
    private function mitra(Request $r)
    {
        $m = $r->user()->mitra;
        abort_unless($m, 403, 'Profil mitra tidak ditemukan.');
        abort_unless($m->status_verifikasi === 'terverifikasi', 403, 'Mitra harus terverifikasi untuk membuat flash sale.');

        return $m;
    }

    public function index(Request $r)
    {
        $mitra = $this->mitra($r);

        $produks = Produk::where('mitra_id', $mitra->id)->where('aktif', true)->where('stok', '>', 0)->orderBy('nama')->get(['id', 'nama', 'harga', 'stok']);
        $flashSales = FlashSale::with('produk:id,nama,harga')->where('mitra_id', $mitra->id)->latest('mulai_at')->get();

        return view('mitra.flash-sale', compact('produks', 'flashSales'));
    }

    public function store(Request $r)
    {
        $mitra = $this->mitra($r);

        $d = $r->validate([
            'produk_id' => 'required|integer',
            'harga_promo' => 'required|integer|min:100',
            'stok_promo' => 'required|integer|min:1',
            'mulai_at' => 'required|date',
            'selesai_at' => 'required|date|after:mulai_at',
        ], [
            'selesai_at.after' => 'Waktu selesai harus setelah waktu mulai.',
        ]);

        $produk = Produk::where('mitra_id', $mitra->id)->where('aktif', true)->findOrFail($d['produk_id']);
        $mulai = Carbon::parse($d['mulai_at']);
        $selesai = Carbon::parse($d['selesai_at']);
        $salah = [];

        if ($mulai->lt(now()->subMinutes(5))) {
            $salah['mulai_at'] = 'Waktu mulai tidak boleh di masa lalu.';
        }
        if ($mulai->gt(now()->addDays(14))) {
            $salah['mulai_at'] = 'Flash sale maksimal dijadwalkan 14 hari ke depan.';
        }
        $durasi = $mulai->diffInMinutes($selesai);
        if ($durasi < 60 || $durasi > 24 * 60) {
            $salah['selesai_at'] = 'Durasi flash sale minimal 1 jam dan maksimal 24 jam.';
        }
        if ($d['harga_promo'] > (int) floor($produk->harga * 0.95)) {
            $salah['harga_promo'] = 'Harga promo harus diskon minimal 5% dari harga normal (maksimal Rp ' . number_format((int) floor($produk->harga * 0.95), 0, ',', '.') . ').';
        }
        if ($d['harga_promo'] < (int) ceil($produk->harga * 0.10)) {
            $salah['harga_promo'] = 'Diskon maksimal 90% dari harga normal.';
        }
        if ($d['stok_promo'] > $produk->stok) {
            $salah['stok_promo'] = "Kuota promo tidak boleh melebihi stok produk ({$produk->stok}).";
        }

        $bentrok = FlashSale::where('produk_id', $produk->id)->whereNull('dibatalkan_at')
            ->where('mulai_at', '<', $selesai)->where('selesai_at', '>', $mulai)->exists();
        if ($bentrok) {
            $salah['produk_id'] = 'Produk ini sudah punya flash sale pada jam tersebut.';
        }

        if ($salah) {
            throw ValidationException::withMessages($salah);
        }

        FlashSale::create([
            'produk_id' => $produk->id,
            'mitra_id' => $mitra->id,
            'harga_promo' => $d['harga_promo'],
            'stok_promo' => $d['stok_promo'],
            'mulai_at' => $mulai,
            'selesai_at' => $selesai,
        ]);

        return back()->with('success', 'Flash sale dijadwalkan. Otomatis tampil di halaman Flash Sale saat waktunya tiba.');
    }

    public function batal(Request $r, int $id)
    {
        $mitra = $this->mitra($r);
        $fs = FlashSale::where('mitra_id', $mitra->id)->findOrFail($id);

        if ($fs->selesai_at->isPast()) {
            return back()->with('error', 'Flash sale ini sudah berakhir.');
        }

        $fs->update(['dibatalkan_at' => now()]);

        return back()->with('success', 'Flash sale dibatalkan.');
    }
}
