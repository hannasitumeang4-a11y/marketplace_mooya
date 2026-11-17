<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $r)
    {
        return Wishlist::where('user_id', $r->user()->id)
            ->with(['produk' => fn ($q) => $q->with(['fotos', 'mitra:id,nama_usaha'])])
            ->latest()
            ->paginate(20);
    }

    /** Tekan sekali = tambah, tekan lagi = hapus. */
    public function toggle(Request $r, Produk $produk)
    {
        $w = Wishlist::where('user_id', $r->user()->id)->where('produk_id', $produk->id)->first();

        if ($w) {
            $w->delete();
            return response()->json(['disukai' => false, 'message' => 'Dihapus dari daftar suka.']);
        }

        Wishlist::create(['user_id' => $r->user()->id, 'produk_id' => $produk->id]);

        return response()->json(['disukai' => true, 'message' => 'Ditambahkan ke daftar suka.'], 201);
    }

    public function cek(Request $r, Produk $produk)
    {
        return response()->json([
            'disukai' => Wishlist::where('user_id', $r->user()->id)->where('produk_id', $produk->id)->exists(),
        ]);
    }
}
