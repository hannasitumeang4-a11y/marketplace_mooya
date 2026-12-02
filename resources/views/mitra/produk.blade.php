@extends('layouts.mitra')

@section('title', 'Produk Saya')
@section('page-title', 'Produk Saya')

@push('styles')
<style>
    .card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 24px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        font-family: inherit;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-primary { background: var(--navy); color: white; }
    .btn-primary:hover { background: #5C0016; }
    .btn-green { background: var(--green); color: white; }
    .btn-outline { background: white; border: 1px solid var(--border); color: var(--text); }
    .btn-danger { background: #FCE8E6; color: #C5221F; }
    .btn-sm { padding: 6px 11px; font-size: 11px; }

    table { width: 100%; border-collapse: collapse; font-size: 12px; }
    th {
        text-align: left;
        padding: 12px 10px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
        border-bottom: 1px solid var(--border);
    }
    td {
        padding: 14px 10px;
        border-bottom: 1px solid #F0ECE2;
        vertical-align: middle;
    }

    .prod-thumb {
        width: 52px;
        height: 52px;
        border-radius: 9px;
        object-fit: cover;
        background: #F0ECE2;
        border: 1px solid var(--border);
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }
    .badge-active { background: #E6F4EA; color: #1E6B38; }
    .badge-inactive { background: #F0ECE2; color: #5F6368; }
    .badge-low { background: #FEF7E0; color: #B06000; }

    /* Modal */
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(31,41,55, 0.55);
        z-index: 999;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .modal-backdrop.open { display: flex; }

    .modal-box {
        background: white;
        width: 100%;
        max-width: 520px;
        border-radius: 15px;
        padding: 26px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border);
    }

    .form-group { margin-bottom: 14px; }
    .form-group label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--text);
    }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #DDD6C5;
        border-radius: 8px;
        font-size: 12px;
        font-family: inherit;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--green);
    }
    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
</style>
@endpush

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;flex-wrap:wrap;gap:12px">
    <div>
        <h2 style="font-size:21px;margin-bottom:4px">Kelola Produk Toko</h2>
        <p style="font-size:12px;color:var(--muted)">Tambah, ubah harga/stok, atau perbarui foto produk milik {{ $mitra->nama_usaha }}.</p>
    </div>

    <button type="button" class="btn btn-primary" onclick="openModal('modalTambah')">
        <i data-lucide="plus"></i> Tambah Produk Baru
    </button>
</div>

<div class="card">
    @if($produks->isEmpty())
        <div style="text-align:center;padding:45px 20px;color:var(--muted)">
            <i data-lucide="package-open" style="font-size:36px;margin-bottom:12px;color:#C7CBD1"></i>
            <p style="font-size:13px;margin-bottom:14px">Belum ada produk di tokomu.</p>
            <button type="button" class="btn btn-green" onclick="openModal('modalTambah')">
                <i data-lucide="plus"></i> Tambah Produk Pertama
            </button>
        </div>
    @else
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produks as $produk)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px">
                                    @if($produk->foto_utama_url)
                                        <img src="{{ $produk->foto_utama_url }}" alt="{{ $produk->nama }}" class="prod-thumb">
                                    @else
                                        <div class="prod-thumb" style="display:grid;place-items:center;color:#A0A5AE">
                                            <i data-lucide="image"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div style="font-weight:600;color:#1F2937">{{ $produk->nama }}</div>
                                        <div style="font-size:10px;color:var(--muted)">
                                            {{ Str::limit($produk->deskripsi, 45) ?: 'Tanpa deskripsi' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $produk->kategori->nama ?? '-' }}</td>
                            <td style="font-weight:600">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td>
                                <span style="font-weight:600">{{ $produk->stok }}</span>
                                @if($produk->stok <= $produk->stok_minimum)
                                    <span class="badge badge-low" style="margin-left:4px">Menipis</span>
                                @endif
                            </td>
                            <td>
                                @if($produk->aktif)
                                    <span class="badge badge-active">Aktif</span>
                                @else
                                    <span class="badge badge-inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <div style="display:inline-flex;gap:6px">
                                    <button type="button"
                                            class="btn btn-outline btn-sm"
                                            onclick='openEditModal(@json($produk))'>
                                        <i data-lucide="pencil"></i> Edit
                                    </button>

                                    <form action="{{ route('mitra.produk.destroy', $produk->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk {{ $produk->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i data-lucide="trash-2"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- MODAL TAMBAH PRODUK -->
<div class="modal-backdrop" id="modalTambah">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size:16px">Tambah Produk Baru</h3>
            <button type="button" onclick="closeModal('modalTambah')" style="background:none;border:none;font-size:18px;cursor:pointer">&times;</button>
        </div>

        <form action="{{ route('mitra.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Produk *</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Keripik Pisang Coklat Lumer" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori_id" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis</label>
                <select name="jenis" class="form-control">
                    <option value="barang">Barang (dikirim kurir)</option>
                    <option value="jasa">Jasa / layanan (tanpa pengiriman)</option>
                </select>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Harga (Rp) *</label>
                    <input type="number" name="harga" class="form-control" min="100" placeholder="15000" required>
                </div>
                <div class="form-group">
                    <label>Stok Awal *</label>
                    <input type="number" name="stok" class="form-control" min="0" value="10" required>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" rows="3" class="form-control" placeholder="Jelaskan rasa, ukuran, atau keunggulan produk..."></textarea>
            </div>

            <div class="form-group">
                <label>Foto Utama Produk (JPG/PNG/WEBP, maks 2MB)</label>
                <input type="file" name="foto" accept="image/*" class="form-control">
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalTambah')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PRODUK -->
<div class="modal-backdrop" id="modalEdit">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size:16px">Edit Produk</h3>
            <button type="button" onclick="closeModal('modalEdit')" style="background:none;border:none;font-size:18px;cursor:pointer">&times;</button>
        </div>

        <form id="formEditProduk" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Produk *</label>
                <input type="text" name="nama" id="edit_nama" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori_id" id="edit_kategori_id" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis</label>
                <select name="jenis" id="edit_jenis" class="form-control">
                    <option value="barang">Barang (dikirim kurir)</option>
                    <option value="jasa">Jasa / layanan (tanpa pengiriman)</option>
                </select>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Harga (Rp) *</label>
                    <input type="number" name="harga" id="edit_harga" class="form-control" min="100" required>
                </div>
                <div class="form-group">
                    <label>Stok *</label>
                    <input type="number" name="stok" id="edit_stok" class="form-control" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label>Status Tampil di Katalog</label>
                <select name="aktif" id="edit_aktif" class="form-control">
                    <option value="1">Aktif (Tampil)</option>
                    <option value="0">Nonaktif (Disembunyikan)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Ganti Foto Utama (Kosongkan jika tidak diubah)</label>
                <input type="file" name="foto" accept="image/*" class="form-control">
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEdit')">Batal</button>
                <button type="submit" class="btn btn-green">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.add('open');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    function openEditModal(produk) {
        const form = document.getElementById('formEditProduk');
        form.action = `/mitra/produk/${produk.id}`;

        document.getElementById('edit_nama').value = produk.nama;
        document.getElementById('edit_kategori_id').value = produk.kategori_id ?? '';
        document.getElementById('edit_jenis').value = produk.jenis ?? 'barang';
        document.getElementById('edit_harga').value = produk.harga;
        document.getElementById('edit_stok').value = produk.stok;
        document.getElementById('edit_aktif').value = produk.aktif ? '1' : '0';
        document.getElementById('edit_deskripsi').value = produk.deskripsi ?? '';

        openModal('modalEdit');
    }
</script>
@endpush