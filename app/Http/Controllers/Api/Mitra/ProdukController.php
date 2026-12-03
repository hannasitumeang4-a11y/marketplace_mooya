<?php

namespace App\Http\Controllers\Api\Mitra;

use App\Http\Controllers\Concerns\MitraSaatIni;
use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    use MitraSaatIni;

    /** Semua query dibatasi ke produk milik mitra yang login (produk mitra lain = 404). */
    private function milik(Request $r): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->mitra($r)->produks();
    }

    public function index(Request $r)
    {
        return $this->milik($r)->with(['fotos', 'kategori:id,nama'])
            ->withAvg('ulasans as rating_rata', 'rating')
            ->withCount(['ulasans', 'wishlists'])
            ->when($r->q, fn ($x, $v) => $x->where('nama', 'like', "%$v%"))
            ->when($r->has('aktif'), fn ($x) => $x->where('aktif', $r->boolean('aktif')))
            ->when($r->boolean('stok_menipis'), fn ($x) => $x->whereColumn('stok', '<=', 'stok_minimum'))
            ->latest()->paginate(15);
    }

    public function show(Request $r, int $id)
    {
        return $this->milik($r)->with(['fotos', 'kategori:id,nama'])->findOrFail($id);
    }

    public function store(Request $r, StokService $stok)
    {
        $mitra = $this->mitra($r);

        abort_unless(
            $mitra->status_verifikasi === 'terverifikasi',
            403,
            'Toko belum diverifikasi admin. Produk baru bisa ditambahkan setelah toko terverifikasi.'
        );

        $d = $r->validate([
            'nama' => 'required|string|max:150',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'deskripsi' => 'nullable|string|max:3000',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
            'aktif' => 'nullable|boolean',
            'foto' => 'nullable|array|max:5',
            'foto.*' => 'image|max:3072',
        ]);

        $produk = DB::transaction(function () use ($d, $r, $mitra, $stok) {
            $produk = Produk::create([
                'mitra_id' => $mitra->id,
                'kategori_id' => $d['kategori_id'] ?? null,
                'nama' => $d['nama'],
                'slug' => Str::slug($d['nama']) . '-' . Str::lower(Str::random(5)),
                'deskripsi' => $d['deskripsi'] ?? null,
                'harga' => $d['harga'],
                'stok' => 0,
                'stok_minimum' => $d['stok_minimum'] ?? 5,
                'aktif' => $d['aktif'] ?? true,
            ]);

            if ($d['stok'] > 0) {
                $stok->ubah($produk, 'awal', $d['stok'], 'Stok awal', $r->user()->id);
            }
            $this->simpanFoto($produk, $r->file('foto', []));

            return $produk;
        });

        return response()->json($produk->load('fotos'), 201);
    }

    /** Stok tidak diubah lewat sini, gunakan endpoint stok supaya tercatat di riwayat. */
    public function update(Request $r, int $id)
    {
        $produk = $this->milik($r)->findOrFail($id);

        $d = $r->validate([
            'nama' => 'sometimes|required|string|max:150',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'deskripsi' => 'nullable|string|max:3000',
            'harga' => 'sometimes|required|integer|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
            'aktif' => 'sometimes|boolean',
        ]);

        if (array_key_exists('aktif', $d)) {
            $d['nonaktif_otomatis'] = false; // pilihan mitra sendiri
        }

        $produk->update($d);

        return $produk->load('fotos');
    }

    public function destroy(Request $r, int $id)
    {
        $produk = $this->milik($r)->with('fotos')->findOrFail($id);

        // Produk yang pernah dipesan tidak dihapus agar riwayat pesanan tetap utuh; cukup dinonaktifkan.
        if (\App\Models\OrderItem::where('produk_id', $produk->id)->exists()) {
            $produk->update(['aktif' => false]);
            return response()->json(['message' => 'Produk pernah dipesan, jadi hanya dinonaktifkan.']);
        }

        foreach ($produk->fotos as $f) {
            Storage::disk('public')->delete($f->path);
        }
        $produk->delete();

        return response()->json(['message' => 'Produk dihapus.']);
    }

    // ---- Foto produk ----

    public function tambahFoto(Request $r, int $id)
    {
        $produk = $this->milik($r)->findOrFail($id);
        $r->validate(['foto' => 'required|array|max:5', 'foto.*' => 'image|max:3072']);

        abort_if($produk->fotos()->count() + count($r->file('foto')) > 8, 422, 'Maksimal 8 foto per produk.');

        $this->simpanFoto($produk, $r->file('foto'));

        return $produk->load('fotos');
    }

    public function jadikanUtama(Request $r, int $id, int $fotoId)
    {
        $produk = $this->milik($r)->findOrFail($id);
        $foto = $produk->fotos()->findOrFail($fotoId);

        $produk->fotos()->update(['is_utama' => false]);
        $foto->update(['is_utama' => true]);

        return $produk->load('fotos');
    }

    public function hapusFoto(Request $r, int $id, int $fotoId)
    {
        $produk = $this->milik($r)->findOrFail($id);
        $foto = $produk->fotos()->findOrFail($fotoId);

        Storage::disk('public')->delete($foto->path);
        $foto->delete();

        if (! $produk->fotos()->where('is_utama', true)->exists() && ($first = $produk->fotos()->first())) {
            $first->update(['is_utama' => true]);
        }

        return response()->json(['message' => 'Foto dihapus.']);
    }

    private function simpanFoto(Produk $produk, array $files): void
    {
        $urutan = (int) $produk->fotos()->max('urutan');
        $adaUtama = $produk->fotos()->where('is_utama', true)->exists();

        foreach ($files as $f) {
            $produk->fotos()->create([
                'path' => $f->store('produk', 'public'),
                'is_utama' => ! $adaUtama,
                'urutan' => ++$urutan,
            ]);
            $adaUtama = true;
        }
    }
}