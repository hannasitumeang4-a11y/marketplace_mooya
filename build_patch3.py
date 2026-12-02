import re, os
SRC='/home/claude/zipcek/'; OUT='/home/claude/mooya-revisi/'
def rds(p): return open(SRC+p,encoding='utf-8',errors='replace').read().replace('\r\n','\n')
def rdo(p): return open(OUT+p,encoding='utf-8').read().replace('\r\n','\n')
def wr(p,t):
    os.makedirs(os.path.dirname(OUT+p),exist_ok=True); open(OUT+p,'w',encoding='utf-8',newline='\n').write(t)
def rep(t,old,new,n=1):
    c=t.count(old); assert c==n,(old[:80],c,n); return t.replace(old,new)
def rex(t,pat,new,n=1,flags=re.S):
    r,c=re.subn(pat,new,t,flags=flags); assert c==n,(pat[:80],c,n); return r

# ---- PesananService: harga flash sale, jasa, hitung terjual ----
t=rdo('app/Services/PesananService.php')
t=rep(t,"use App\\Models\\Pengaturan;\n","use App\\Models\\FlashSale;\nuse App\\Models\\Pengaturan;\n")
t=rex(t,r"(\$produks = Produk::tampil\(\)\n\s*->whereIn\(\$tabel \. '\.id', \$keranjang->items->pluck\('produk_id'\)\)\n)(\s*->lockForUpdate\(\))",r"\1                ->with('flashSaleAktif')\n\2")
t=rep(t,"""                $total += $p->harga * $item->jumlah;

                $baris[] = [
                    'produk_id' => $p->id,
                    'nama_produk' => $p->nama,
                    'harga' => $p->harga,
                    'jumlah' => $item->jumlah
                ];""","""                // Harga flash sale berlaku bila sedang berjalan dan kuota promo masih cukup untuk jumlah ini.
                $flash = $p->flashSaleAktif;
                $pakaiFlash = $flash && $flash->sisa >= $item->jumlah;
                $harga = $pakaiFlash ? (int) $flash->harga_promo : (int) $p->harga;

                $total += $harga * $item->jumlah;

                $baris[] = [
                    'produk_id' => $p->id,
                    'nama_produk' => $p->nama,
                    'harga' => $harga,
                    'jumlah' => $item->jumlah,
                    'flash_sale_id' => $pakaiFlash ? $flash->id : null,
                ];""")
t=rep(t,"""            $order = Order::create([
                'order_id' => $this->kodeBaru(),""","""            // Jasa murni: tidak ada pengiriman, jadi tidak perlu alamat (alamat profil hanya sebagai keterangan).
            $semuaJasa = $produks->isNotEmpty() && $produks->every(fn ($x) => $x->jenis === 'jasa');

            $order = Order::create([
                'order_id' => $this->kodeBaru(),
                'jenis' => $semuaJasa ? 'jasa' : 'barang',""")
t=rep(t,"'alamat_pengiriman' => $data['alamat_pengiriman'],","'alamat_pengiriman' => $semuaJasa ? ($user->alamat ?: '-') : $data['alamat_pengiriman'],")
t=rep(t,"""        $catatan = $order->catatan;

        if ($peringatan) {""","""        // Kuota flash sale terpakai ketika pembayaran berhasil (sama seperti stok).
        foreach ($order->items as $item) {
            if ($item->flash_sale_id) {
                FlashSale::whereKey($item->flash_sale_id)->increment('terjual', $item->jumlah);
            }
        }

        $catatan = $order->catatan;

        if ($peringatan) {""")
wr('app/Services/PesananService.php',t)

# ---- KeranjangController: harga efektif + jasa ----
t=rds('app/Http/Controllers/Api/Pembeli/KeranjangController.php')
t=rep(t,"$k->load(['items.produk.fotos', 'items.produk.mitra:id,nama_usaha']);","$k->load(['items.produk.fotos', 'items.produk.mitra:id,nama_usaha', 'items.produk.flashSaleAktif']);")
t=rep(t,"            $subtotal = $p->harga * $i->jumlah;","            $f = $p->flashSaleAktif;\n            $harga = ($f && $f->sisa >= $i->jumlah) ? (int) $f->harga_promo : (int) $p->harga;\n            $subtotal = $harga * $i->jumlah;")
t=rep(t,"                'harga' => (int) $p->harga,","                'harga' => $harga,\n                'harga_normal' => (int) $p->harga,\n                'jenis' => $p->jenis,")
t=rep(t,"            'bisa_checkout' =>","            'semua_jasa' => $items->isNotEmpty() && $items->every(fn ($x) => $x['jenis'] === 'jasa'),\n            'bisa_checkout' =>")
wr('app/Http/Controllers/Api/Pembeli/KeranjangController.php',t)

# ---- KatalogController: muat flash sale ----
t=rds('app/Http/Controllers/Api/KatalogController.php')
t=rep(t,"->with(['mitra:id,nama_usaha,kategori', 'kategori:id,nama', 'fotos'])","->with(['mitra:id,nama_usaha,kategori', 'kategori:id,nama', 'fotos', 'flashSaleAktif'])")
t=rep(t,"$produk->load(['mitra:id,nama_usaha,kategori,kontak,logo', 'kategori:id,nama', 'fotos'])","$produk->load(['mitra:id,nama_usaha,kategori,kontak,logo', 'kategori:id,nama', 'fotos', 'flashSaleAktif'])")
wr('app/Http/Controllers/Api/KatalogController.php',t)

# ---- DashboardController: jenis produk + jasa tidak dikirim ----
t=rdo('app/Http/Controllers/Web/DashboardController.php')
t=rep(t,"            'kategori_id' => 'nullable|exists:kategoris,id',\n            'harga'       => 'required|integer|min:100',","            'kategori_id' => 'nullable|exists:kategoris,id',\n            'jenis'       => 'nullable|in:barang,jasa',\n            'harga'       => 'required|integer|min:100',",2)
t=rep(t,"                'stok'         => $data['stok'],\n                'stok_minimum' => 5,","                'jenis'        => $data['jenis'] ?? 'barang',\n                'stok'         => $data['stok'],\n                'stok_minimum' => 5,")
t=rep(t,"                'harga'       => $data['harga'],\n                'stok'        => $stokBaru,","                'jenis'       => $data['jenis'] ?? $produk->jenis,\n                'harga'       => $data['harga'],\n                'stok'        => $stokBaru,")
t=rep(t,"        $order->update(['status' => $data['status']]);\n\n        // Resi","        if ($order->jenis === 'jasa' && $data['status'] === 'dikirim') {\n            return back()->with('error', 'Pesanan jasa tidak dikirim. Setelah dikerjakan, langsung tandai Selesai.');\n        }\n\n        $order->update(['status' => $data['status']]);\n\n        // Resi")
wr('app/Http/Controllers/Web/DashboardController.php',t)

# ---- AuthWebController: kategori pilihan, foto, alamat ----
t=rdo('app/Http/Controllers/Web/AuthWebController.php')
t=rep(t,"            'kategori' => 'nullable|required_if:role,mitra|string|max:80',","            'kategori' => 'nullable|required_if:role,mitra|string|max:80',\n            'kategori_lain' => 'nullable|required_if:kategori,Lainnya|string|max:80',\n            'alamat' => 'nullable|string|max:500',\n            'foto' => 'nullable|image|max:2048',")
t=rep(t,"        $user = DB::transaction(function () use ($data) {","        $pathFoto = $request->hasFile('foto') ? $request->file('foto')->store($data['role'] === 'mitra' ? 'logo' : 'avatar', 'public') : null;\n\n        $user = DB::transaction(function () use ($data, $pathFoto) {")
t=rep(t,"                'telepon' => $data['telepon'] ?? null,\n            ]);","                'telepon' => $data['telepon'] ?? null,\n                'alamat' => $data['alamat'] ?? null,\n                'avatar' => $pathFoto,\n            ]);")
t=rep(t,"                    'kategori' => $data['kategori'],","                    'kategori' => $data['kategori'] === 'Lainnya' ? ($data['kategori_lain'] ?? 'Lainnya') : $data['kategori'],\n                    'alamat' => $data['alamat'] ?? null,\n                    'logo' => $pathFoto,")
wr('app/Http/Controllers/Web/AuthWebController.php',t)

# ---- AdminExtraController: data grafik komisi ----
t=rdo('app/Http/Controllers/Web/AdminExtraController.php')
t=rep(t,"        $komisiSeluruhnya = Order::whereIn('status', self::STATUS_SUKSES)->sum('komisi_nominal');\n","""        $komisiSeluruhnya = Order::whereIn('status', self::STATUS_SUKSES)->sum('komisi_nominal');

        // grafik: komisi harian pada periode + komisi per mitra
        $harian = [];
        for ($d = \\Illuminate\\Support\\Carbon::parse($dari); $d->lte(\\Illuminate\\Support\\Carbon::parse($sampai)); $d->addDay()) {
            $harian[$d->toDateString()] = ['komisi' => 0, 'omzet' => 0];
        }
        foreach ($orders as $o) {
            $k = $o->dibayar_at->toDateString();
            if (isset($harian[$k])) {
                $harian[$k]['komisi'] += $o->komisi_nominal;
                $harian[$k]['omzet'] += $o->total;
            }
        }
        $grafik = [
            'label' => collect($harian)->keys()->map(fn ($k) => \\Illuminate\\Support\\Carbon::parse($k)->format('d M'))->values(),
            'komisi' => collect($harian)->pluck('komisi')->values(),
            'omzet' => collect($harian)->pluck('omzet')->values(),
            'mitraLabel' => $rekapMitra->pluck('mitra')->take(8)->values(),
            'mitraKomisi' => $rekapMitra->pluck('komisi')->take(8)->values(),
        ];
""")
t=rep(t,"'dari', 'sampai', 'orders', 'persen', 'totalOmzet', 'totalKomisi', 'totalBersih', 'rekapMitra', 'komisiSeluruhnya'","'dari', 'sampai', 'orders', 'persen', 'totalOmzet', 'totalKomisi', 'totalBersih', 'rekapMitra', 'komisiSeluruhnya', 'grafik'")
wr('app/Http/Controllers/Web/AdminExtraController.php',t)
print('PATCH3 backend OK')
