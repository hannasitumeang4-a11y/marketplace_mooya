<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja - Mooya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #800020;
            --navy-dark: #4A0014;
            --green: #D4AF37;
            --green-dark: #8A6D1F;
            --green-light: #F6EFD2;
            --cream: #FAF9F6;
            --white: #FFFFFF;
            --text: #1F2937;
            --muted: #6B7280;
            --border: #EAE6DC;
            --shadow: 0 12px 35px #5a141410;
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

        button, input, textarea {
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
            box-shadow: 0 2px 15px #5a14140b;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logo span {
            color: var(--green-dark);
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
            color: var(--green-dark);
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
            background: #D5D8DD;
            cursor: not-allowed;
            transform: none;
        }

        .btn-outline {
            background: transparent;
            color: #1F2937;
            border: 1px solid var(--navy);
        }

        .btn-outline:hover {
            background: var(--navy);
            color: white;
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
            margin-bottom: 30px;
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
            color: #1F2937;
            line-height: 1.2;
        }

        .page-top p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 4px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 18px;
            border-radius: 9px;
            background: white;
            border: 1px solid var(--border);
            color: #1F2937;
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
            border: 1px solid #F3EBC8;
            padding: 13px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 22px;
        }

        .status-banner.visible {
            display: block;
        }

        /* CART LAYOUT */
        .cart-grid {
            display: grid;
            grid-template-columns: 1.25fr .75fr;
            gap: 28px;
            align-items: start;
        }

        .panel-card {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 28px;
            box-shadow: var(--shadow);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 16px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .panel-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #1F2937;
        }

        /* CART ITEM CARD */
        .cart-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 74px 1fr auto;
            gap: 18px;
            align-items: center;
            padding: 18px;
            border-radius: 16px;
            background: var(--cream);
            border: 1px solid var(--border);
            transition: .2s;
        }

        .cart-item:hover {
            border-color: #DDD6C5;
        }

        .item-thumb {
            width: 74px;
            height: 74px;
            border-radius: 12px;
            background: #EAE6DC;
            display: grid;
            place-items: center;
            font-size: 28px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .item-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-details h4 {
            font-size: 15px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 3px;
        }

        .item-mitra {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .item-price {
            font-size: 14px;
            font-weight: 700;
            color: var(--green-dark);
        }

        .item-controls {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }

        .qty-box {
            display: inline-flex;
            align-items: center;
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
            height: 36px;
        }

        .qty-btn {
            width: 34px;
            height: 100%;
            border: none;
            background: transparent;
            color: #1F2937;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .qty-btn:hover:not(:disabled) {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .qty-btn:disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        .qty-value {
            min-width: 34px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #1F2937;
        }

        .item-subtotal {
            font-size: 12px;
            color: var(--muted);
        }

        .item-subtotal strong {
            color: #1F2937;
            font-size: 14px;
        }

        .btn-remove {
            background: #FEE2E2;
            color: #991B1B;
            border: none;
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-remove:hover {
            background: #FCA5A5;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--muted);
        }

        .empty-state .icon {
            display: block;
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty-state strong {
            display: block;
            font-size: 17px;
            color: #1F2937;
            margin-bottom: 6px;
        }

        /* SUMMARY & CHECKOUT SIDEBAR */
        .sidebar-stack {
            display: flex;
            flex-direction: column;
            gap: 22px;
            position: sticky;
            top: 104px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .summary-row strong {
            color: #1F2937;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            margin-top: 14px;
            border-top: 1px dashed #DDD6C5;
            font-size: 14px;
            font-weight: 700;
            color: #1F2937;
        }

        .summary-total strong {
            font-size: 22px;
            font-weight: 800;
            color: var(--green-dark);
        }

        /* FORM */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--cream);
            color: #1F2937;
            font-size: 13px;
            outline: none;
            resize: vertical;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--green);
            background: white;
            box-shadow: 0 0 0 3px rgba(212,175,55, .15);
        }

        .btn-checkout {
            width: 100%;
            height: 48px;
            font-size: 14px;
            margin-top: 4px;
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
            color: #C7CBD1;
            font-size: 11px;
            margin-top: 10px;
        }

        @media (max-width: 960px) {
            .cart-grid {
                grid-template-columns: 1fr;
            }
            .sidebar-stack {
                position: static;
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
            .panel-card {
                padding: 20px;
            }
            .cart-item {
                grid-template-columns: 60px 1fr;
            }
            .item-controls {
                grid-column: 1 / -1;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding-top: 12px;
                border-top: 1px solid var(--border);
            }
        }
    </style>
    <link rel="stylesheet" href="/css/mooya-ui.css">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
</head>
<body>

    <!-- NAVBAR -->
    @include('partials.pembeli-navbar', ['aktif' => 'keranjang'])

    <!-- MAIN -->
    <main class="main-wrap">
        <div class="page-top">
            <div>
                <span class="tag"><i data-lucide="shopping-bag"></i> Belanja Mooya</span>
                <h1>Keranjang Belanja</h1>
                <p>Periksa kembali produk pilihanmu sebelum melanjutkan ke pembayaran.</p>
            </div>

            <a href="/katalog" class="back-link">← Lanjut Belanja</a>
        </div>

        <div id="message" class="status-banner" role="status"></div>

        <div class="cart-grid">
            <!-- LEFT: CART ITEMS -->
            <section class="panel-card">
                <div class="panel-header">
                    <h3 id="cartTitle">Produk dalam Keranjang</h3>
                </div>

                <div id="cartItems" class="cart-list">
                    <div class="empty-state">
                        <span class="icon"><i data-lucide="loader"></i></span>
                        <strong>Memuat Keranjang</strong>
                        Mohon tunggu sebentar...
                    </div>
                </div>
            </section>

            <!-- RIGHT: SUMMARY & CHECKOUT -->
            <aside class="sidebar-stack">
                <section class="panel-card">
                    <div class="panel-header">
                        <h3>Ringkasan Belanja</h3>
                    </div>

                    <div class="summary-row">
                        <span>Jumlah produk</span>
                        <strong id="totalProducts">0 item</strong>
                    </div>

                    <div class="summary-total">
                        <span>Total Belanja</span>
                        <strong id="totalPrice">Rp 0</strong>
                    </div>
                </section>

                <section class="panel-card">
                    <div class="panel-header">
                        <h3>Alamat Pengiriman</h3>
                    </div>

                    <form id="checkoutForm">
                        <div id="blokAlamat">
                            <div style="background:#F6EFD2;border:1px solid #E6D79A;border-radius:14px;padding:14px 16px;margin-bottom:12px">
                                <strong style="font-size:13px">Alamat dari profilmu</strong>
                                <p style="font-size:13px;margin:6px 0 8px;line-height:1.6">{{ trim(auth()->user()->alamat ?? '') ?: 'Belum ada alamat di profil. Isi alamat pengiriman di bawah.' }}</p>
                                <a href="{{ route('profil') }}" style="font-size:12px;font-weight:700;color:#800020">Ubah alamat di profil</a>
                            </div>
                            <label style="display:flex;gap:10px;align-items:center;font-size:13px;font-weight:600;margin-bottom:12px;cursor:pointer;min-height:44px">
                                <input type="checkbox" id="alamatLain"> Kirim ke alamat lain (hanya untuk pesanan ini)
                            </label>
                            <div class="form-group" id="alamatLainBox" hidden>
                                <label for="alamat">Alamat lengkap penerima *</label>
                                <textarea id="alamat" name="alamat_pengiriman" class="form-control" rows="4" minlength="10" maxlength="500"
                                    placeholder="Masukkan alamat lengkap penerima (jalan, nomor rumah, kelurahan, kecamatan, kota)..."></textarea>
                                <small style="color:#6B7280">Alamat ini hanya dipakai untuk pesanan ini. Alamat di profilmu tidak berubah.</small>
                            </div>
                        </div>
                        <div id="catatanJasa" hidden style="background:#F6EFD2;border-radius:14px;padding:14px 16px;margin-bottom:14px;font-size:13px;line-height:1.7">
                            <strong>Pesanan layanan jasa</strong><br>Tidak perlu mengisi alamat pengiriman. Mitra akan menghubungimu lewat chat.
                        </div>

                        <div class="form-group">
                            <label for="catatan">Catatan untuk penjual (opsional)</label>
                            <textarea
                                id="catatan"
                                name="catatan"
                                class="form-control"
                                rows="3"
                                maxlength="255"
                                placeholder="Tambahkan catatan warna, ukuran, atau instruksi pengiriman..."
                            ></textarea>
                        </div>

                        <button type="submit" id="checkoutButton" class="btn btn-checkout">
                            Lanjut Pembayaran →
                        </button>
                    </form>
                </section>
            </aside>
        </div>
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
            @auth
                <p><a href="/pembeli/pesanan">Pesanan Saya</a></p>
            @else
                <p><a href="/akses">Masuk / Daftar</a></p>
            @endauth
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

        const API_URL = window.location.origin + '/api';

        // Mode "Beli Sekarang": /pembeli/keranjang?langsung=<slug>&qty=<n>
        // Hanya produk itu yang dibayar; isi keranjang asli tidak berubah.
        const PARAMS = new URLSearchParams(window.location.search);
        const LANGSUNG_SLUG = PARAMS.get('langsung');
        const LANGSUNG_QTY = Math.max(1, parseInt(PARAMS.get('qty') || '1', 10) || 1);
        const MODE_LANGSUNG = !!LANGSUNG_SLUG;

        const cartItems = document.getElementById('cartItems');
        const cartTitle = document.getElementById('cartTitle');
        const totalProducts = document.getElementById('totalProducts');
        const totalPrice = document.getElementById('totalPrice');
        const message = document.getElementById('message');
        const checkoutButton = document.getElementById('checkoutButton');

        let currentCart = null;
        let isProcessing = false;

        function getToken() {
            return SESSION_TOKEN || sessionStorage.getItem('mooya_token');
        }

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(value) || 0);
        }

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        function showMessage(text) {
            if (!text) {
                message.classList.remove('visible');
                message.textContent = '';
                return;
            }
            message.textContent = text;
            message.classList.add('visible');
        }

        async function apiRequest(url, options = {}) {
            const token = getToken();
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
                ...(options.headers || {})
            };

            const response = await fetch(API_URL + url, {
                ...options,
                credentials: 'same-origin',
                headers
            });

            const result = await response.json().catch(() => ({}));

            if (response.status === 401 || response.status === 403) {
                sessionStorage.removeItem('mooya_token');
                sessionStorage.removeItem('mooya_user');
                window.location.href = '/akses';
                throw new Error('Sesi login berakhir. Silakan login kembali.');
            }

            if (!response.ok) {
                throw new Error(
                    result.message || 'Permintaan gagal diproses.'
                );
            }

            return result;
        }

        async function loadLangsung() {
            const res = await fetch(`${API_URL}/produk/${encodeURIComponent(LANGSUNG_SLUG)}`, { headers: { 'Accept': 'application/json' } });
            const p = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(p.message || 'Produk tidak ditemukan atau sudah tidak tersedia.');

            const stok = Number(p.stok || 0);
            if (stok <= 0) throw new Error('Stok produk ini habis.');

            const jumlah = Math.min(LANGSUNG_QTY, stok);
            const harga = Number(p.harga_efektif ?? p.harga);
            const foto = p.foto_utama_url || (p.fotos && p.fotos[0] ? (p.fotos[0].url || '/storage/' + p.fotos[0].path) : null);

            currentCart = {
                total: harga * jumlah,
                semua_jasa: p.jenis === 'jasa',
                items: [{
                    id: 0, produk_id: p.id, nama: p.nama, mitra: p.mitra?.nama_usaha || '-',
                    harga, jumlah, subtotal: harga * jumlah, stok, foto_url: foto
                }]
            };

            document.title = 'Beli Sekarang - Mooya';
            const h1 = document.querySelector('.page-top h1');
            const sub = document.querySelector('.page-top p');
            if (h1) h1.textContent = 'Beli Sekarang';
            if (sub) sub.textContent = 'Hanya produk ini yang dibayar. Isi keranjangmu tidak berubah.';
        }

        async function loadCart() {
            try {
                if (MODE_LANGSUNG) {
                    await loadLangsung();
                } else {
                    const result = await apiRequest('/keranjang');
                    currentCart = result.ringkasan || result.data || result;
                }
                renderCart();
            } catch (error) {
                cartItems.innerHTML = `
                    <div class="empty-state">
                        <span class="icon"><i data-lucide="triangle-alert"></i></span>
                        <strong>Gagal Memuat Keranjang</strong>
                        <p>${escapeHTML(error.message)}</p>
                    </div>
                `;
                showMessage(error.message);
            }
        }

        function renderCart() {
            const items = currentCart?.items || [];

            cartTitle.textContent = MODE_LANGSUNG ? 'Produk yang Dibeli' : `Produk dalam Keranjang (${items.length})`;

            if (items.length === 0) {
                cartItems.innerHTML = `
                    <div class="empty-state">
                        <span class="icon"><i data-lucide="shopping-cart"></i></span>
                        <strong>Keranjang belanjamu masih kosong</strong>
                        <p style="margin-bottom:18px;">Yuk temukan berbagai produk lokal menarik dari mitra Mooya.</p>
                        <a href="/katalog" class="btn">Mulai Belanja →</a>
                    </div>
                `;

                totalProducts.textContent = '0 item';
                totalPrice.textContent = formatRupiah(0);
                checkoutButton.disabled = true;
                return;
            }

            checkoutButton.disabled = false;

            cartItems.innerHTML = items.map(item => {
                const imgUrl = item.foto_url || item.foto || null;
                return `
                    <article class="cart-item">
                        <div class="item-thumb">
                            ${imgUrl
                                ? `<img src="${escapeHTML(imgUrl)}" alt="${escapeHTML(item.nama)}">`
                                : `<i data-lucide="package"></i>`
                            }
                        </div>

                        <div class="item-details">
                            <h4>${escapeHTML(item.nama)}</h4>
                            <div class="item-mitra"><i data-lucide="store"></i> Mitra: ${escapeHTML(item.mitra || '-')}</div>
                            <div class="item-price">${formatRupiah(item.harga)}</div>
                        </div>

                        <div class="item-controls">
                            <div class="qty-box">
                                <button
                                    type="button"
                                    class="qty-btn"
                                    onclick="changeQuantity(${Number(item.id)}, ${Number(item.jumlah) - 1})"
                                >−</button>

                                <span class="qty-value">${Number(item.jumlah)}</span>

                                <button
                                    type="button"
                                    class="qty-btn"
                                    onclick="changeQuantity(${Number(item.id)}, ${Number(item.jumlah) + 1})"
                                    ${Number(item.jumlah) >= Number(item.stok) ? 'disabled' : ''}
                                >+</button>
                            </div>

                            <div class="item-subtotal">
                                Subtotal: <strong>${formatRupiah(item.subtotal)}</strong>
                            </div>

                            <button
                                type="button"
                                class="btn-remove"
                                onclick="deleteItem(${Number(item.id)})"
                            >
                                Hapus
                            </button>
                        </div>
                    </article>
                `;
            }).join('');

            const jumlah = items.reduce(
                (total, item) => total + Number(item.jumlah),
                0
            );

            totalProducts.textContent = `${jumlah} item`;
            totalPrice.textContent = formatRupiah(currentCart.total);
        }

        async function changeQuantity(itemId, quantity) {
            if (MODE_LANGSUNG) {
                const it = currentCart.items[0];
                if (quantity < 1) return;
                if (quantity > it.stok) { showMessage(`Stok tersedia hanya ${it.stok}.`); return; }
                it.jumlah = quantity;
                it.subtotal = it.harga * quantity;
                currentCart.total = it.subtotal;
                renderCart();
                return;
            }
            if (isProcessing) return;

            if (quantity <= 0) {
                await deleteItem(itemId);
                return;
            }

            isProcessing = true;
            showMessage('Memperbarui jumlah produk...');

            try {
                await apiRequest(`/keranjang/${itemId}`, {
                    method: 'PUT',
                    body: JSON.stringify({
                        jumlah: quantity
                    })
                });

                showMessage('✓ Jumlah produk berhasil diperbarui.');
                await loadCart();
            } catch (error) {
                showMessage(error.message);
            } finally {
                isProcessing = false;
            }
        }

        async function deleteItem(itemId) {
            if (MODE_LANGSUNG) {
                if (confirm('Batalkan pembelian ini?')) {
                    if (history.length > 1) { history.back(); } else { window.location.href = '/katalog'; }
                }
                return;
            }
            if (isProcessing) return;

            const yakin = confirm('Apakah kamu yakin ingin menghapus produk ini?');
            if (!yakin) return;

            isProcessing = true;
            showMessage('Menghapus produk...');

            try {
                await apiRequest(`/keranjang/${itemId}`, {
                    method: 'DELETE'
                });

                showMessage('✓ Produk berhasil dihapus dari keranjang.');
                await loadCart();
            } catch (error) {
                showMessage(error.message);
            } finally {
                isProcessing = false;
            }
        }

        async function loadMidtransScript(snapJsUrl, clientKey) {
            if (window.snap) return;

            const script = document.createElement('script');
            script.src = snapJsUrl;
            script.setAttribute('data-client-key', clientKey);
            script.async = true;

            await new Promise((resolve, reject) => {
                script.onload = resolve;
                script.onerror = () => reject(
                    new Error('Gagal memuat layanan pembayaran Midtrans.')
                );
                document.head.appendChild(script);
            });

            if (!window.snap) {
                throw new Error('Midtrans Snap tidak berhasil dimuat.');
            }
        }

        const ALAMAT_PROFIL = @json(trim(auth()->user()->alamat ?? ''));

        // Tampilkan blok alamat sesuai isi keranjang: jasa murni = tanpa alamat; barang = alamat profil atau alamat lain.
        function aturAlamat() {
            const jasa = !!(currentCart && currentCart.semua_jasa);
            const lain = document.getElementById('alamatLain');
            const pakaiLain = lain.checked || !ALAMAT_PROFIL;
            document.getElementById('blokAlamat').hidden = jasa;
            document.getElementById('catatanJasa').hidden = !jasa;
            document.getElementById('alamatLainBox').hidden = jasa || !pakaiLain;
            if (!ALAMAT_PROFIL) { lain.checked = true; lain.disabled = true; }
        }
        setInterval(aturAlamat, 400);
        document.getElementById('alamatLain').addEventListener('change', aturAlamat);

        async function checkout(event) {
            event.preventDefault();

            if (isProcessing) return;

            const items = currentCart?.items || [];
            if (items.length === 0) {
                showMessage('Keranjang masih kosong.');
                return;
            }

            const semuaJasa = !!currentCart?.semua_jasa;
            const pakaiLain = document.getElementById('alamatLain').checked || !ALAMAT_PROFIL;
            const alamat = semuaJasa ? '' : (pakaiLain ? document.getElementById('alamat').value.trim() : ALAMAT_PROFIL);
            const catatan = document.getElementById('catatan').value.trim();

            if (!semuaJasa && alamat.length < 10) {
                showMessage('Alamat pengiriman minimal 10 karakter.');
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }

            isProcessing = true;
            checkoutButton.disabled = true;
            checkoutButton.textContent = 'Memproses Checkout...';
            showMessage('Sedang membuat pesanan...');

            try {
                const token = getToken();
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

                const response = await fetch(API_URL + (MODE_LANGSUNG ? '/checkout/langsung' : '/checkout'), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                        ...(token ? { 'Authorization': `Bearer ${token}` } : {})
                    },
                    body: JSON.stringify({
                        alamat_pengiriman: alamat || null,
                        catatan: catatan || null,
                        ...(MODE_LANGSUNG ? { produk_id: items[0].produk_id, jumlah: items[0].jumlah } : {})
                    })
                });

                const result = await response.json().catch(() => ({}));

                if (response.status === 401 || response.status === 403) {
                    sessionStorage.removeItem('mooya_token');
                    window.location.href = '/akses';
                    return;
                }

                // Jika pesanan berhasil dibuat (201) atau dibuat tapi Midtrans belum terkonfigurasi (502)
                if (response.status === 502 && result.order) {
                    showMessage(result.message || 'Pesanan berhasil dibuat! Mengalihkan ke halaman pesanan...');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    setTimeout(() => {
                        window.location.href = '/pembeli/pesanan';
                    }, 1200);
                    return;
                }

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal memproses checkout.');
                }

                if (!result.snap_token || !result.snap_js_url || !result.client_key) {
                    showMessage('Pesanan berhasil dibuat! Mengalihkan ke halaman pesanan...');
                    setTimeout(() => {
                        window.location.href = '/pembeli/pesanan';
                    }, 1000);
                    return;
                }

                await loadMidtransScript(result.snap_js_url, result.client_key);

                showMessage('Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');

                window.snap.pay(result.snap_token, {
                    onSuccess: function() {
                        window.location.href = '/pembeli/pesanan';
                    },
                    onPending: function() {
                        window.location.href = '/pembeli/pesanan';
                    },
                    onError: function() {
                        alert('Pembayaran mengalami kendala. Kamu dapat mencoba bayar ulang di halaman Pesanan.');
                        window.location.href = '/pembeli/pesanan';
                    },
                    onClose: function() {
                        window.location.href = '/pembeli/pesanan';
                    }
                });

            } catch (error) {
                showMessage(error.message);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } finally {
                isProcessing = false;
                checkoutButton.disabled = !(currentCart?.items?.length > 0);
                checkoutButton.textContent = 'Lanjut Pembayaran →';
            }
        }

        document.getElementById('checkoutForm').addEventListener('submit', checkout);

        loadCart();
    </script>

@include('partials.chat-widget')
</body>
</html>