<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Produk - Mooya</title>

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

        /* BREADCRUMB & MAIN */
        .main-wrap {
            flex: 1;
            padding: 36px 8% 80px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 26px;
        }

        .breadcrumb-trail {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
        }

        .breadcrumb-trail a:hover {
            color: var(--green-dark);
        }

        .breadcrumb-trail span.current {
            color: #1F2937;
            font-weight: 600;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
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

        /* DETAIL GRID */
        .detail-grid {
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            gap: 34px;
            align-items: start;
        }

        .image-card {
            background: white;
            border-radius: 22px;
            border: 1px solid var(--border);
            padding: 20px;
            box-shadow: var(--shadow);
        }

        .image-frame {
            width: 100%;
            height: 410px;
            border-radius: 16px;
            overflow: hidden;
            background: #EAE6DC;
            display: grid;
            place-items: center;
            position: relative;
        }

        .image-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-placeholder {
            display: grid;
            place-items: center;
            gap: 8px;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
        }

        .image-placeholder span {
            font-size: 46px;
        }

        .thumb-list {
            display: flex;
            gap: 10px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .thumb-item {
            width: 68px;
            height: 68px;
            border-radius: 10px;
            overflow: hidden;
            border: 2px solid transparent;
            cursor: pointer;
            background: #EAE6DC;
            transition: .2s;
        }

        .thumb-item.active,
        .thumb-item:hover {
            border-color: var(--green);
        }

        .thumb-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* INFO CARD */
        .info-stack {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .product-card-box,
        .mitra-card-box {
            background: white;
            border-radius: 22px;
            border: 1px solid var(--border);
            padding: 32px;
            box-shadow: var(--shadow);
        }

        .badge-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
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
        }

        .stock-badge {
            display: inline-block;
            background: #F7F5EF;
            color: var(--green-dark);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        .stock-badge.empty {
            background: #FEE2E2;
            color: #991B1B;
        }

        .product-title {
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 800;
            line-height: 1.25;
            color: #1F2937;
            margin-bottom: 12px;
        }

        .meta-rating {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .meta-rating strong {
            color: #1F2937;
        }

        .price-box {
            background: var(--cream);
            padding: 18px 22px;
            border-radius: 14px;
            border: 1px solid var(--border);
            margin-bottom: 22px;
        }

        .price-label {
            font-size: 11px;
            color: var(--muted);
            display: block;
            margin-bottom: 2px;
        }

        .price-value {
            font-size: 28px;
            font-weight: 800;
            color: #1F2937;
        }

        .section-sub {
            font-size: 14px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 8px;
        }

        .product-desc {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.9;
            margin-bottom: 24px;
            white-space: pre-line;
        }

        /* PURCHASE CONTROLS */
        .purchase-bar {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .qty-control {
            display: inline-flex;
            align-items: center;
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            height: 46px;
        }

        .qty-btn {
            width: 40px;
            height: 100%;
            border: none;
            background: transparent;
            font-size: 17px;
            font-weight: 700;
            color: #1F2937;
            cursor: pointer;
            transition: .2s;
        }

        .qty-btn:hover {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .qty-input {
            width: 50px;
            text-align: center;
            border: none;
            background: transparent;
            font-size: 14px;
            font-weight: 700;
            color: #1F2937;
            outline: none;
        }

        .btn-add-cart {
            flex: 1;
            min-width: 160px;
            height: 46px;
            font-size: 13px;
        }

        /* MITRA CARD */
        .mitra-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .mitra-avatar {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: var(--green-light);
            color: var(--green-dark);
            display: grid;
            place-items: center;
            font-size: 22px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .mitra-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #1F2937;
        }

        .mitra-header span {
            font-size: 12px;
            color: var(--green-dark);
            font-weight: 600;
        }

        .mitra-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .mitra-item {
            background: var(--cream);
            padding: 13px 16px;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .mitra-item small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 2px;
        }

        .mitra-item strong {
            font-size: 13px;
            color: #1F2937;
        }

        /* STATE MESSAGE */
        .state-box {
            background: white;
            border-radius: 20px;
            border: 1px dashed #DDD6C5;
            padding: 65px 24px;
            text-align: center;
            color: var(--muted);
        }

        .state-box .icon {
            display: block;
            font-size: 38px;
            margin-bottom: 12px;
        }

        .state-box strong {
            display: block;
            font-size: 18px;
            color: #1F2937;
            margin-bottom: 6px;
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

        /* TOAST */
        .toast {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 200;
            max-width: min(360px, calc(100% - 44px));
            padding: 14px 18px;
            border-radius: 12px;
            background: var(--navy);
            color: white;
            box-shadow: 0 12px 30px #5a141430;
            font-size: 13px;
            opacity: 0;
            pointer-events: none;
            transform: translateY(15px);
            transition: .3s ease;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 900px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }
            .image-frame {
                height: 320px;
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
            .product-card-box,
            .mitra-card-box {
                padding: 22px;
            }
            .mitra-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="/css/mooya-ui.css">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
</head>
<body>

    <!-- NAVBAR -->
    @include('partials.pembeli-navbar', ['aktif' => 'produk'])

    <!-- MAIN CONTENT -->
    <main class="main-wrap">
        <div class="breadcrumb">
            <div class="breadcrumb-trail">
                <a href="/">Beranda</a>
                <span>/</span>
                <a href="/katalog">Katalog</a>
                <span>/</span>
                <span class="current" id="breadcrumbTitle">Detail Produk</span>
            </div>

            <a href="/katalog" class="back-link">← Kembali ke Katalog</a>
        </div>

        <div id="productDetail">
            <div class="state-box">
                <span class="icon"><i data-lucide="loader"></i></span>
                <strong>Memuat Detail Produk</strong>
                Mohon tunggu sebentar...
            </div>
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
                <p><a href="{{ route('profil') }}">Profil Saya</a></p>
            @else
                <p><a href="/akses">Masuk / Daftar</a></p>
            @endauth
        </div>

        <div>
            <strong>Mooya Marketplace</strong>
            <p>© 2026 Mooya. All rights reserved.</p>
        </div>
    </footer>

    <div class="toast" id="toast"></div>

    <script>
        const SESSION_TOKEN = @json(session('mooya_token'));
        if (SESSION_TOKEN) {
            sessionStorage.setItem('mooya_token', SESSION_TOKEN);
        }

        const productSlug = @json($slug);
        const LOGGED_IN = @json(auth()->check());
        const USER_ROLE = @json(auth()->user()?->role);
        const productDetail = document.getElementById('productDetail');
        const breadcrumbTitle = document.getElementById('breadcrumbTitle');
        const toast = document.getElementById('toast');
        let toastTimer = null;

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(value || 0));
        }

        function showToast(message) {
            toast.textContent = message;
            toast.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function changeMainImage(src, el) {
            const mainImg = document.getElementById('mainProductImage');
            if (mainImg) {
                mainImg.src = src;
            }
            document.querySelectorAll('.thumb-item').forEach(item => item.classList.remove('active'));
            if (el) el.classList.add('active');
        }

        function updateQty(delta, maxStok) {
            const input = document.getElementById('qtyInput');
            if (!input) return;
            let current = parseInt(input.value || '1', 10) + delta;
            if (current < 1) current = 1;
            if (maxStok > 0 && current > maxStok) current = maxStok;
            input.value = current;
        }

        // "Beli Sekarang": langsung ke checkout hanya untuk produk ini. Isi keranjang tidak disentuh.
        function beliSekarang() {
            if (!LOGGED_IN) {
                showToast('Silakan masuk terlebih dahulu untuk belanja.');
                setTimeout(() => window.location.href = '/akses', 1100);
                return;
            }
            if (USER_ROLE !== 'pembeli') {
                showToast('Hanya akun pembeli yang bisa berbelanja.');
                return;
            }
            const qty = Math.max(1, parseInt(document.getElementById('qtyInput')?.value || '1', 10));
            window.location.href = `/pembeli/keranjang?langsung=${encodeURIComponent(productSlug)}&qty=${qty}`;
        }

        async function addToCart(produkId, namaProduk) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const token = SESSION_TOKEN || sessionStorage.getItem('mooya_token');
            const qty = parseInt(document.getElementById('qtyInput')?.value || '1', 10);

            try {
                const headers = {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf
                };
                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }

                const response = await fetch('/api/keranjang', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers,
                    body: JSON.stringify({ produk_id: produkId, jumlah: qty })
                });

                if (response.status === 401) {
                    showToast('Silakan masuk terlebih dahulu untuk belanja.');
                    setTimeout(() => window.location.href = '/akses', 1100);
                    return;
                }

                const result = await response.json();
                if (!response.ok) {
                    showToast(result.message || 'Gagal menambahkan produk ke keranjang.');
                    return;
                }

                showToast(`✓ ${qty}x "${namaProduk}" ditambahkan ke keranjang!`);
            } catch (error) {
                showToast('Terjadi kesalahan jaringan saat menambahkan ke keranjang.');
            }
        }

        async function loadProductDetail() {
            try {
                const response = await fetch(
                    `/api/produk/${encodeURIComponent(productSlug)}`,
                    {
                        headers: { 'Accept': 'application/json' }
                    }
                );

                if (response.status === 404) {
                    throw new Error('Produk tidak ditemukan atau sudah tidak tersedia.');
                }

                const product = await response.json();

                if (!response.ok) {
                    throw new Error(product.message || 'Gagal mengambil detail produk.');
                }

                document.title = `${product.nama} - Mooya`;
                breadcrumbTitle.textContent = product.nama;

                const stok = Number(product.stok || 0);
                const fotos = Array.isArray(product.fotos) ? product.fotos : [];
                const primaryImage = product.foto_utama_url
                    || (fotos[0]?.url)
                    || (fotos[0]?.path ? `/storage/${fotos[0].path}` : null);

                const imageHtml = primaryImage
                    ? `<img id="mainProductImage" src="${escapeHTML(primaryImage)}" alt="${escapeHTML(product.nama)}">`
                    : `<div class="image-placeholder"><span><i data-lucide="package"></i></span><p>Foto produk belum tersedia</p></div>`;

                const thumbsHtml = fotos.length > 1
                    ? `<div class="thumb-list">
                        ${fotos.map((f, idx) => {
                            const url = f.url || (f.path ? `/storage/${f.path}` : '');
                            return `
                                <div class="thumb-item ${idx === 0 ? 'active' : ''}" onclick="changeMainImage('${escapeHTML(url)}', this)">
                                    <img src="${escapeHTML(url)}" alt="Foto ${idx + 1}">
                                </div>
                            `;
                        }).join('')}
                       </div>`
                    : '';

                const stockMessage = stok > 0
                    ? `Tersedia (${escapeHTML(stok)} stok)`
                    : 'Stok habis';

                const ratingText = product.rating_rata !== null && product.rating_rata !== undefined
                    ? `<i data-lucide="star"></i> ${escapeHTML(product.rating_rata)} (${escapeHTML(product.ulasans_count || 0)} ulasan)`
                    : `<i data-lucide="star"></i> Belum ada ulasan (${escapeHTML(product.ulasans_count || 0)})`;

                const namaUsaha = product.mitra?.nama_usaha || 'Mitra Mooya';
                const inisialUsaha = namaUsaha.charAt(0).toUpperCase();

                productDetail.innerHTML = `
                    <div class="detail-grid">
                        <div class="image-card">
                            <div class="image-frame">
                                ${imageHtml}
                            </div>
                            ${thumbsHtml}
                        </div>

                        <div class="info-stack">
                            <section class="product-card-box">
                                <div class="badge-row">
                                    <span class="tag">${escapeHTML(product.kategori?.nama || 'Produk Lokal')}</span>
                                    <span class="stock-badge ${stok > 0 ? '' : 'empty'}">${stockMessage}</span>
                                </div>

                                <h1 class="product-title">${escapeHTML(product.nama)}</h1>

                                <div class="meta-rating">
                                    <span>${ratingText}</span>
                                    <span>•</span>
                                    <span>Oleh <strong>${escapeHTML(namaUsaha)}</strong></span>
                                </div>

                                <div class="price-box">
                                    <span class="price-label">Harga Produk</span>
                                    <div class="price-value">${product.flash
                                ? `${formatRupiah(product.harga_efektif)} <s style="font-size:15px;color:#8B8F97;font-weight:500">${formatRupiah(product.harga)}</s> <span class="badge-flash">FLASH SALE -${product.flash.diskon_persen}%</span>`
                                : formatRupiah(product.harga)}</div>
                            <button type="button" class="btn btn-outline" style="margin-top:14px" onclick="bukaChat(${Number(product.mitra?.id || 0)})">
                                <i data-lucide="message-circle"></i> Chat Penjual
                            </button>
                                </div>

                                <h2 class="section-sub">Deskripsi Produk</h2>
                                <p class="product-desc">${escapeHTML(product.deskripsi || 'Belum ada deskripsi produk.')}</p>

                                <div class="purchase-bar">
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn" onclick="updateQty(-1, ${stok})" ${stok <= 0 ? 'disabled' : ''}>−</button>
                                        <input type="text" id="qtyInput" class="qty-input" value="1" readonly>
                                        <button type="button" class="qty-btn" onclick="updateQty(1, ${stok})" ${stok <= 0 ? 'disabled' : ''}>+</button>
                                    </div>

                                    ${stok > 0 ? `
                                    <button
                                        type="button"
                                        class="btn btn-outline btn-add-cart"
                                        onclick="addToCart(${Number(product.id)}, '${escapeHTML(product.nama)}')">
                                        <i data-lucide="shopping-cart"></i> Tambah ke Keranjang
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-add-cart"
                                        onclick="beliSekarang()">
                                        <i data-lucide="zap"></i> Beli Sekarang
                                    </button>` : `
                                    <button type="button" class="btn btn-add-cart" disabled>Stok Habis</button>`}
                                </div>
                            </section>

                            <section class="mitra-card-box">
                                <div class="mitra-header">
                                    <div class="mitra-avatar">${escapeHTML(inisialUsaha)}</div>
                                    <div>
                                        <h3>${escapeHTML(namaUsaha)}</h3>
                                        <span><i data-lucide="store"></i> Mitra Usaha Mooya</span>
                                    </div>
                                </div>

                                <div class="mitra-details">
                                    <div class="mitra-item">
                                        <small>Kategori Usaha</small>
                                        <strong>${escapeHTML(product.mitra?.kategori || '-')}</strong>
                                    </div>

                                    <div class="mitra-item">
                                        <small>Kontak Usaha</small>
                                        <strong>${escapeHTML(product.mitra?.kontak || 'Belum tersedia')}</strong>
                                    </div>

                                    <div class="mitra-item">
                                        <small>Rating Toko</small>
                                        <strong>${product.rating_rata !== null && product.rating_rata !== undefined ? escapeHTML(product.rating_rata) + ' / 5' : 'Belum ada ulasan'}</strong>
                                    </div>

                                    <div class="mitra-item">
                                        <small>Jumlah Ulasan</small>
                                        <strong>${escapeHTML(product.ulasans_count || 0)} ulasan</strong>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                `;

            } catch (error) {
                console.error(error);

                productDetail.innerHTML = `
                    <div class="state-box">
                        <span class="icon"><i data-lucide="triangle-alert"></i></span>
                        <strong>Produk Tidak Ditemukan</strong>
                        <p style="margin-bottom:18px;">${escapeHTML(error.message)}</p>
                        <a href="/katalog" class="btn">← Kembali ke Katalog</a>
                    </div>
                `;
            }
        }

        loadProductDetail();
    </script>

@include('partials.chat-widget')
</body>
</html>