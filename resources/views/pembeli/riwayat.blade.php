<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Pesanan - Mooya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #172C45;
            --navy-dark: #102237;
            --green: #72977A;
            --green-dark: #527B5A;
            --green-light: #E4EDE4;
            --cream: #F8F6F1;
            --white: #FFFFFF;
            --text: #172C45;
            --muted: #687486;
            --border: #ECEAE4;
            --shadow: 0 12px 35px #172c4510;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
        }

        button, input {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* NAVBAR */
        .navbar {
            height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 15px #172c450b;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logo span {
            color: var(--green);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--green);
            font-weight: 600;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 9px;
            background: var(--navy);
            color: white;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--green);
            transform: translateY(-2px);
        }

        .btn:disabled {
            background: #CBD2D9;
            cursor: not-allowed;
            transform: none;
        }

        .btn-outline {
            background: transparent;
            color: var(--navy);
            border: 1px solid var(--navy);
        }

        .btn-outline:hover {
            background: var(--navy);
            color: white;
        }

        .btn-sage {
            background: var(--green);
            color: white;
        }

        .btn-sage:hover {
            background: var(--green-dark);
        }

        /* MAIN SECTION */
        .main-wrap {
            flex: 1;
            padding: 38px 8% 85px;
        }

        .page-top {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
        }

        .tag {
            display: inline-block;
            background: var(--green-light);
            color: var(--green-dark);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 8px;
        }

        .page-top h1 {
            font-size: clamp(26px, 3.5vw, 34px);
            font-weight: 800;
            color: var(--navy);
            line-height: 1.2;
        }

        .page-top p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 4px;
        }

        .top-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 18px;
            border-radius: 9px;
            background: white;
            border: 1px solid var(--border);
            color: var(--navy);
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .back-link:hover {
            border-color: var(--green);
            color: var(--green-dark);
        }

        /* STATUS MESSAGE */
        .status-banner {
            display: none;
            background: var(--green-light);
            color: var(--green-dark);
            border: 1px solid #C6DAC8;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 22px;
        }

        .status-banner.visible {
            display: block;
        }

        /* ORDER LIST */
        .order-list {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .order-card {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 26px 28px;
            box-shadow: var(--shadow);
        }

        .order-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 14px;
            padding-bottom: 18px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--border);
        }

        .order-id {
            font-size: 17px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: .3px;
        }

        .order-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }

        .order-meta strong {
            color: var(--navy);
        }

        /* STATUS BADGES */
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .badge-paid {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .badge-process {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .badge-done {
            background: #E4EDE4;
            color: #2E5A36;
        }

        .badge-cancel {
            background: #FEE2E2;
            color: #991B1B;
        }

        /* ORDER ITEMS */
        .items-box {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        .order-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            background: var(--cream);
            padding: 13px 16px;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .order-item-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
        }

        .order-item-calc {
            font-size: 12px;
            color: var(--muted);
        }

        .order-item-sub {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
            white-space: nowrap;
        }

        /* ORDER INFO GRID */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }

        .info-cell {
            background: var(--cream);
            padding: 12px 15px;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .info-cell small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 2px;
        }

        .info-cell strong {
            font-size: 12px;
            color: var(--navy);
            word-break: break-word;
        }

        .address-box {
            background: #FAF9F6;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .address-box strong {
            color: var(--navy);
        }

        /* ORDER FOOTER */
        .order-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            padding-top: 16px;
            border-top: 1px dashed #D6DDD5;
        }

        .total-wrap span {
            font-size: 12px;
            color: var(--muted);
            display: block;
        }

        .total-wrap strong {
            font-size: 20px;
            font-weight: 800;
            color: var(--green-dark);
        }

        .order-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* EMPTY & STATE */
        .empty-state {
            background: white;
            border-radius: 20px;
            border: 1px dashed #D3D7D0;
            text-align: center;
            padding: 60px 24px;
            color: var(--muted);
        }

        .empty-state .icon {
            display: block;
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty-state strong {
            display: block;
            font-size: 18px;
            color: var(--navy);
            margin-bottom: 6px;
        }

        /* PAGINATION */
        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 28px;
            background: white;
            padding: 16px 22px;
            border-radius: 14px;
            border: 1px solid var(--border);
            font-size: 13px;
            color: var(--muted);
        }

        .pagination-btns {
            display: flex;
            gap: 10px;
        }

        /* FOOTER */
        footer {
            background: var(--navy-dark);
            color: white;
            padding: 40px 8%;
            display: flex;
            justify-content: space-between;
            gap: 25px;
            flex-wrap: wrap;
        }

        footer p {
            color: #B6C0CA;
            font-size: 11px;
            margin-top: 10px;
        }

        @media (max-width: 900px) {
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 0 5%;
            }
            .nav-links .optional {
                display: none;
            }
            .main-wrap {
                padding: 26px 5% 65px;
            }
            .order-card {
                padding: 20px;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="logo">MOO<span>YA.</span></a>

        <div class="nav-links">
            <a href="/">Beranda</a>
            <a href="/katalog">Produk</a>

            @auth
                <a href="/pembeli/pesanan" class="active">Pesanan Saya</a>
                <a href="/keranjang" class="btn btn-outline">🛒 Keranjang</a>
                <a href="{{ route('dashboard.redirect') }}" class="btn">Akun ({{ auth()->user()->name }})</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline" onsubmit="sessionStorage.removeItem('mooya_token')">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="padding:11px 16px">Logout</button>
                </form>
            @else
                <a href="/keranjang" class="btn btn-outline">🛒 Keranjang</a>
                <a href="/akses" class="btn">Masuk / Daftar</a>
            @endauth
        </div>
    </nav>

    <!-- MAIN -->
    <main class="main-wrap">
        <div class="page-top">
            <div>
                <span class="tag">🧾 Transaksi Pembeli</span>
                <h1>Riwayat Pesanan</h1>
                <p>Pantau status pesanan dan selesaikan pembayaran transaksimu.</p>
            </div>

            <div class="top-actions">
                <a href="/katalog" class="back-link">← Kembali ke Katalog</a>
                <a href="/keranjang" class="back-link">🛒 Keranjang Belanja</a>
            </div>
        </div>

        <div id="pesan" class="status-banner" role="status" aria-live="polite"></div>

        <div id="daftar-pesanan" class="order-list">
            <div class="empty-state">
                <span class="icon">⏳</span>
                <strong>Memuat Riwayat Pesanan</strong>
                Mohon tunggu sebentar...
            </div>
        </div>

        <div id="pagination"></div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div>
            <div class="logo">MOO<span>YA.</span></div>
            <p>Marketplace lokal untuk semua.</p>
        </div>

        <div>
            <strong>Jelajahi</strong>
            <p><a href="/">Beranda</a></p>
            <p><a href="/katalog">Katalog Produk</a></p>
            <p><a href="/pembeli/pesanan">Pesanan Saya</a></p>
        </div>

        <div>
            <strong>Mooya Marketplace</strong>
            <p>© 2026 Mooya. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const SESSION_TOKEN = @json(session('mooya_token'));
        if (SESSION_TOKEN) {
            sessionStorage.setItem('mooya_token', SESSION_TOKEN);
        }

        const API = '/api';
        const token = SESSION_TOKEN || sessionStorage.getItem('mooya_token');

        const daftarPesanan = document.getElementById('daftar-pesanan');
        const pesan = document.getElementById('pesan');
        const pagination = document.getElementById('pagination');

        let halamanSekarang = 1;

        if (!token) {
            window.location.href = '/akses?redirect=/pesanan';
        }

        function rupiah(nilai) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(nilai || 0));
        }

        function escapeHTML(nilai) {
            return String(nilai ?? '').replace(/[&<>"']/g, function (karakter) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[karakter];
            });
        }

        function tanggal(nilai) {
            if (!nilai) return '-';

            return new Date(nilai).toLocaleString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function namaStatus(status) {
            const daftar = {
                menunggu_pembayaran: 'Menunggu Pembayaran',
                dibayar: 'Sudah Dibayar',
                diproses: 'Sedang Diproses',
                dikirim: 'Sedang Dikirim',
                selesai: 'Selesai',
                dibatalkan: 'Dibatalkan',
                kedaluwarsa: 'Kedaluwarsa'
            };

            return daftar[status] || status || '-';
        }

        function badgeClass(status) {
            if (status === 'menunggu_pembayaran') return 'badge-pending';
            if (status === 'dibayar') return 'badge-paid';
            if (status === 'diproses' || status === 'dikirim') return 'badge-process';
            if (status === 'selesai') return 'badge-done';
            if (status === 'dibatalkan' || status === 'kedaluwarsa') return 'badge-cancel';
            return 'badge-pending';
        }

        function namaStatusPembayaran(status) {
            const daftar = {
                pending: 'Menunggu Pembayaran',
                settlement: 'Berhasil',
                capture: 'Berhasil',
                deny: 'Ditolak',
                cancel: 'Dibatalkan',
                expire: 'Kedaluwarsa',
                failure: 'Gagal',
                refund: 'Dikembalikan',
                partial_refund: 'Dikembalikan Sebagian'
            };

            return daftar[status] || status || '-';
        }

        function tampilPesan(teks) {
            if (!teks) {
                pesan.classList.remove('visible');
                pesan.textContent = '';
                return;
            }
            pesan.textContent = teks;
            pesan.classList.add('visible');
        }

        async function requestAPI(url, method = 'GET', body = null) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const opsi = {
                method,
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                    'Authorization': 'Bearer ' + token
                }
            };

            if (body !== null) {
                opsi.headers['Content-Type'] = 'application/json';
                opsi.body = JSON.stringify(body);
            }

            const response = await fetch(url, opsi);
            const hasil = await response.json().catch(() => ({}));

            if (response.status === 401) {
                sessionStorage.removeItem('mooya_token');
                sessionStorage.removeItem('mooya_user');
                window.location.href = '/akses?redirect=/pesanan';
                throw new Error('Sesi login berakhir.');
            }

            if (!response.ok) {
                throw new Error(
                    hasil.message || 'Terjadi kesalahan saat menghubungi server.'
                );
            }

            return hasil;
        }

        function tampilkanPesanan(data) {
            if (!data.length) {
                daftarPesanan.innerHTML = `
                    <div class="empty-state">
                        <span class="icon">📦</span>
                        <strong>Belum Ada Riwayat Pesanan</strong>
                        <p style="margin-bottom:18px;">Kamu belum memiliki transaksi. Yuk mulai belanja produk lokal dari mitra Mooya!</p>
                        <a href="/katalog" class="btn">Jelajahi Produk →</a>
                    </div>
                `;
                return;
            }

            daftarPesanan.innerHTML = data.map(order => {
                const items = order.items || [];

                const daftarProduk = items.map(item => `
                    <div class="order-item-row">
                        <div>
                            <div class="order-item-name">${escapeHTML(item.nama_produk)}</div>
                            <div class="order-item-calc">${rupiah(item.harga)} × ${Number(item.jumlah || 0)} item</div>
                        </div>
                        <div class="order-item-sub">
                            ${rupiah(Number(item.harga || 0) * Number(item.jumlah || 0))}
                        </div>
                    </div>
                `).join('');

                const pembayaran = order.pembayaran || {};

                const statusBayar = pembayaran.status
                    ? namaStatusPembayaran(pembayaran.status)
                    : '-';

                const expired = order.expired_at
                    ? new Date(order.expired_at)
                    : null;

                const masihBisaBayar =
                    order.status === 'menunggu_pembayaran' &&
                    (expired === null || expired.getTime() > Date.now());

                const tombolBayar = masihBisaBayar
                    ? `<button type="button" class="btn btn-sage"
                         onclick="bayarPesanan('${escapeHTML(order.order_id)}')">
                         💳 Bayar Sekarang
                       </button>`
                    : '';

                const tombolCek = order.status === 'menunggu_pembayaran'
                    ? `<button type="button" class="btn btn-outline"
                         onclick="cekStatus('${escapeHTML(order.order_id)}')">
                         🔄 Cek Status Pembayaran
                       </button>`
                    : '';

                const tombolTerima = order.status === 'dikirim'
                    ? `<button type="button" class="btn btn-sage"
                         onclick="terimaPesanan('${escapeHTML(order.order_id)}')">
                         ✓ Konfirmasi Pesanan Diterima
                       </button>`
                    : '';

                return `
                    <article class="order-card">
                        <div class="order-head">
                            <div>
                                <div class="order-id">${escapeHTML(order.order_id)}</div>
                                <div class="order-meta">
                                    <span>📅 ${tanggal(order.created_at)}</span>
                                    <span>•</span>
                                    <span>🏪 Mitra: <strong>${escapeHTML(order.mitra?.nama_usaha || '-')}</strong></span>
                                </div>
                            </div>

                            <span class="badge ${badgeClass(order.status)}">
                                ${namaStatus(order.status)}
                            </span>
                        </div>

                        <div class="items-box">
                            ${daftarProduk}
                        </div>

                        <div class="info-grid">
                            <div class="info-cell">
                                <small>Status Pembayaran</small>
                                <strong>${escapeHTML(statusBayar)}</strong>
                            </div>

                            <div class="info-cell">
                                <small>Metode Pembayaran</small>
                                <strong>${escapeHTML(pembayaran.metode || '-')}</strong>
                            </div>

                            <div class="info-cell">
                                <small>Waktu Pembayaran</small>
                                <strong>${tanggal(pembayaran.waktu_bayar)}</strong>
                            </div>

                            <div class="info-cell">
                                <small>Batas Pembayaran</small>
                                <strong>${expired && order.status === 'menunggu_pembayaran' ? tanggal(order.expired_at) : '-'}</strong>
                            </div>
                        </div>

                        <div class="address-box">
                            <strong>Alamat Pengiriman:</strong> ${escapeHTML(order.alamat_pengiriman || '-')}
                        </div>

                        <div class="order-foot">
                            <div class="total-wrap">
                                <span>Total Pesanan</span>
                                <strong>${rupiah(order.total)}</strong>
                            </div>

                            <div class="order-actions">
                                ${tombolCek}
                                ${tombolBayar}
                                ${tombolTerima}
                            </div>
                        </div>
                    </article>
                `;
            }).join('');
        }

        async function muatPesanan(halaman = 1) {
            halamanSekarang = halaman;
            pagination.innerHTML = '';

            try {
                const hasil = await requestAPI(`${API}/pesanan?page=${halaman}`);
                tampilkanPesanan(hasil.data || []);

                const current = Number(hasil.current_page || 1);
                const last = Number(hasil.last_page || 1);

                if (last > 1) {
                    pagination.innerHTML = `
                        <div class="pagination-wrap">
                            <span>Halaman <strong>${current}</strong> dari <strong>${last}</strong></span>
                            <div class="pagination-btns">
                                <button type="button" class="btn btn-outline"
                                    ${!hasil.prev_page_url ? 'disabled' : ''}
                                    onclick="muatPesanan(${current - 1})">
                                    ← Sebelumnya
                                </button>

                                <button type="button" class="btn"
                                    ${!hasil.next_page_url ? 'disabled' : ''}
                                    onclick="muatPesanan(${current + 1})">
                                    Selanjutnya →
                                </button>
                            </div>
                        </div>
                    `;
                }

            } catch (error) {
                daftarPesanan.innerHTML = `
                    <div class="empty-state">
                        <span class="icon">⚠️</span>
                        <strong>Gagal Memuat Riwayat Pesanan</strong>
                        <p>${escapeHTML(error.message)}</p>
                    </div>
                `;
            }
        }

        function muatSnap(url, clientKey) {
            return new Promise((resolve, reject) => {
                if (window.snap) {
                    resolve();
                    return;
                }

                const script = document.createElement('script');
                script.src = url;
                script.setAttribute('data-client-key', clientKey);

                script.onload = () => resolve();
                script.onerror = () => reject(
                    new Error('Gagal memuat layanan pembayaran Midtrans.')
                );

                document.head.appendChild(script);
            });
        }

        async function bayarPesanan(orderId) {
            if (!confirm('Lanjutkan pembayaran untuk pesanan ini?')) {
                return;
            }

            try {
                tampilPesan('Menyiapkan pembayaran...');
                window.scrollTo({ top: 0, behavior: 'smooth' });

                const hasil = await requestAPI(
                    `${API}/pesanan/${encodeURIComponent(orderId)}/bayar`,
                    'POST'
                );

                // Jika mode simulasi aktif (Midtrans key belum diisi di .env)
                if (hasil.simulated) {
                    tampilPesan('✓ ' + (hasil.message || 'Pembayaran berhasil!'));
                    await muatPesanan(halamanSekarang);
                    return;
                }

                if (!hasil.snap_token || !hasil.snap_js_url || !hasil.client_key) {
                    throw new Error('Informasi pembayaran dari server tidak lengkap.');
                }

                await muatSnap(hasil.snap_js_url, hasil.client_key);

                tampilPesan('');

                window.snap.pay(hasil.snap_token, {
                    onSuccess: async function () {
                        tampilPesan('✓ Pembayaran berhasil. Memperbarui status...');
                        await cekStatus(orderId);
                    },
                    onPending: async function () {
                        tampilPesan('Pembayaran sedang menunggu penyelesaian.');
                        await cekStatus(orderId);
                    },
                    onError: function () {
                        tampilPesan('Pembayaran mengalami kendala. Silakan coba kembali.');
                    },
                    onClose: function () {
                        tampilPesan('Popup pembayaran ditutup.');
                        muatPesanan(halamanSekarang);
                    }
                });

            } catch (error) {
                tampilPesan(error.message);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        async function cekStatus(orderId) {
            try {
                tampilPesan('Memeriksa status pembayaran...');
                window.scrollTo({ top: 0, behavior: 'smooth' });

                const hasil = await requestAPI(
                    `${API}/pesanan/${encodeURIComponent(orderId)}/cek-status`,
                    'POST'
                );

                const statusPesanan = namaStatus(hasil.status);
                const statusPembayaran = namaStatusPembayaran(hasil.pembayaran?.status);

                tampilPesan(
                    'Pesanan ' + hasil.order_id +
                    ' | Status pesanan: ' + statusPesanan +
                    ' | Status pembayaran: ' + statusPembayaran
                );

                await muatPesanan(halamanSekarang);

            } catch (error) {
                tampilPesan(error.message);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        async function terimaPesanan(orderId) {
            if (!confirm('Konfirmasi bahwa pesanan sudah kamu terima dengan baik?')) {
                return;
            }

            try {
                tampilPesan('Memperbarui status pesanan...');
                window.scrollTo({ top: 0, behavior: 'smooth' });

                const hasil = await requestAPI(
                    `${API}/pesanan/${encodeURIComponent(orderId)}/terima`,
                    'POST'
                );

                tampilPesan('✓ ' + (hasil.message || 'Pesanan selesai!'));
                await muatPesanan(halamanSekarang);
            } catch (error) {
                tampilPesan(error.message);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        if (token) {
            muatPesanan();
        }
    </script>

</body>
</html>