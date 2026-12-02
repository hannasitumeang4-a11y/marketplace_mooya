# Mooya: Paket Revisi v3 (menggantikan v2)

Ekstrak ke root proyek (folder yang berisi `artisan`), timpa semua, lalu:

```bash
php artisan optimize:clear
php artisan view:clear
php artisan migrate
```

Tidak ada paket Composer/NPM baru. Excel dibuat dengan ekstensi `zip` bawaan PHP (di XAMPP biasanya sudah aktif; jika error, aktifkan `extension=zip` di `php.ini`).

## Yang diperbaiki
| Masalah | Penyebab | Perbaikan |
| --- | --- | --- |
| Riwayat Pesanan & Monitoring Transaksi error `Table 'mooya.pengirimen' doesn't exist` | Laravel menebak nama tabel model `Pengiriman` menjadi `pengirimen` | Nama tabel ditulis eksplisit di model |
| Komisi pesanan baru bernilai 0 (bug di v2) | Kolom komisi belum masuk `$fillable` di model `Order`, jadi tidak tersimpan | Diperbaiki, dan `migrate` menghitung ulang pesanan yang terlanjur 0 beserta catatan pengeluaran komisi mitra |
| Logout admin tidak terlihat | Sidebar lebih tinggi dari layar dan tidak bisa digulir | Menu sidebar bisa digulir, logout selalu menempel di bawah |

## Palet baru
Marun `#800020`/`#991B1B`, emas `#D4AF37`, krem `#FAF9F6`, charcoal `#1F2937` di semua halaman. Warna status (hijau lunas, dll.) tetap karena bermakna.

## Landing page
Ditulis ulang sesuai ketentuanmu: Hero (headline 2 baris, 1 kalimat, 2 tombol, ilustrasi SVG ponsel-keranjang-kotak emas), angka kepercayaan (mitra, produk, pesanan, rating), Untuk Siapa, Produk Unggulan (dari database), Cara Kerja 3 langkah, Testimoni, CTA penutup marun, Footer charcoal. Font Plus Jakarta Sans, isi 16px, jarak section 96px (48px di HP), menu hamburger, tombol minimal 44px.
Area belanja pembeli berbeda suasana: header marun gelap dengan pil FLASH SALE + hitung mundur, kolom cari, badge keranjang dan chat.

## Pembeli
- **Alamat saat bayar:** otomatis alamat profil/pendaftaran; centang "Kirim ke alamat lain" untuk mengganti **hanya untuk pesanan itu** (profil tidak berubah). Form daftar kini punya kolom alamat.
- **Jasa:** produk bisa diberi jenis *Jasa*. Jika keranjang hanya berisi jasa, kolom alamat hilang, tidak ada pengiriman/resi, dan mitra cukup menekan **Layanan Selesai**.
- **Chat:** tombol **Chat Penjual** di halaman produk dan di tiap pesanan. Di dalam chat ada tombol **Pilih Pesanan** (pop-up daftar pesanan) agar pertanyaan merujuk ke pesanan tertentu.
- **Flash Sale:** halaman `/flash-sale` (Sedang Berlangsung / Akan Datang, bar terjual, hitung mundur). Harga promo otomatis berlaku di katalog, keranjang, dan checkout (dihitung di server).

## Mitra
- **Daftar:** kategori berupa pilihan lengkap + "Lainnya" (isi sendiri), bisa unggah logo/foto toko dan alamat toko.
- **Chat Pembeli:** daftar percakapan, balas real-time (diperbarui tiap 3 detik), kartu pesanan yang ditanyakan tampil di atas pesan.
- **Laporan & Grafik:** grafik penjualan harian + jumlah pesanan, produk terlaris, filter tanggal, tombol **Unduh Excel** (3 sheet: Ringkasan, Pesanan, Produk Terlaris).
- **Flash Sale:** pilih produk dari menu, tentukan harga promo, kuota, jam mulai dan selesai. Ketentuan: diskon 5%-90%, durasi 1-24 jam, dijadwalkan maksimal 14 hari ke depan, kuota tidak melebihi stok, tidak boleh bertabrakan jam untuk produk yang sama, bisa dibatalkan. Hanya mitra terverifikasi.
- Jenis produk (Barang/Jasa) dipilih di form tambah/edit produk.

## Admin
- Grafik komisi: batang komisi harian + garis omzet, dan donat komisi per mitra, pada menu **Komisi Admin**.
- Sidebar sudah bisa digulir dan logout terlihat.

## Cek cepat
1. Buka `/admin/transaksi` dan `/pembeli/pesanan`: tidak error lagi.
2. Pembeli checkout & bayar, lalu admin buka **Komisi Admin**: komisi bertambah dan grafik muncul.
3. Mitra buat flash sale (mulai sekarang) → muncul di `/flash-sale` → harga promo ikut ke keranjang.
4. Pembeli klik **Chat Penjual** pada sebuah pesanan → mitra membalas di menu **Chat Pembeli**.
5. Mitra buka **Laporan & Grafik** → **Unduh Excel** → buka di Excel.

## Batasan
- Belum teruji di Laravel-mu (aku tidak bisa menjalankan PHP di sini). Struktur file Excel kuuji dengan pustaka lain, dan tampilan beranda/flash sale kupratinjau di browser, tetapi alur PHP perlu kamu jalankan. Jika ada error, kirim isi `storage/logs/laravel.log`.
- Chat memakai polling 3 detik (bukan websocket), cukup untuk tugas kuliah.
- Kuota flash sale terpakai saat pembayaran berhasil (sama seperti stok).
- Ilustrasi hero dan palet mengikuti gambar referensimu, tetapi dibuat ulang dengan SVG sendiri.
