<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index() { return Kategori::withCount('produks')->orderBy('nama')->get(); }

    public function store(Request $r)
    {
        $d = $r->validate(['nama' => 'required|string|max:80|unique:kategoris,nama']);

        return response()->json(Kategori::create($d + ['slug' => Str::slug($d['nama'])]), 201);
    }

    public function update(Request $r, Kategori $kategori)
    {
        $d = $r->validate(['nama' => ['required', 'string', 'max:80', Rule::unique('kategoris', 'nama')->ignore($kategori->id)]]);
        $kategori->update($d + ['slug' => Str::slug($d['nama'])]);

        return $kategori;
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete(); // produk jadi tanpa kategori (nullOnDelete)

        return response()->json(['message' => 'Kategori dihapus.']);
    }
}
