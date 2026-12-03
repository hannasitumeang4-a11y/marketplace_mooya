<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $r)
    {
        return Produk::with(['mitra:id,nama_usaha', 'fotos'])
            ->when($r->mitra_id, fn ($q, $v) => $q->where('mitra_id', $v))
            ->when($r->q, fn ($q, $v) => $q->where('nama', 'like', "%$v%"))
            ->latest()->paginate(20);
    }

    public function toggleAktif(Produk $produk)
    {
        $produk->update(['aktif' => ! $produk->aktif, 'nonaktif_otomatis' => false]);

        return $produk;
    }

    public function destroy(Produk $produk)
    {
        if (OrderItem::where('produk_id', $produk->id)->exists()) {
            $produk->update(['aktif' => false]);
            return response()->json(['message' => 'Produk pernah dipesan, jadi hanya dinonaktifkan.']);
        }

        foreach ($produk->fotos as $f) {
            Storage::disk('public')->delete($f->path);
        }
        $produk->delete();

        return response()->json(['message' => 'Produk dihapus.']);
    }
}