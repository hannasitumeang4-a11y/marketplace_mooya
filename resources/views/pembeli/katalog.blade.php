<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Produk - Mooya</title>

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
            line-height: 1.6;
        }

        button, input, select {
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

        .btn-outline {
            background: transparent;
            color: #1F2937;
            border: 1px solid var(--navy);
        }

        .btn-outline:hover {
            background: var(--navy);
            color: white;
        }

        /* HERO */
        .hero {
            padding: 70px 8% 55px;
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            align-items: center;
            gap: 45px;
        }

        .tag {
            display: inline-block;
            background: var(--green-light);
            color: var(--green-dark);
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(34px, 4.5vw, 52px);
            line-height: 1.2;
            margin-bottom: 18px;
            font-weight: 800;
        }

        .hero h1 span {
            color: var(--green-dark);
        }

        .hero p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.95;
            max-width: 520px;
            margin-bottom: 26px;
        }

        .hero-buttons {
            display: flex;
            gap: 13px;
            flex-wrap: wrap;
        }

        .hero-image {
            min-height: 310px;
            border-radius: 22px;
            background:
                linear-gradient(140deg, #5a141455, #72977A33),
                url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1000')
                center/cover;
            position: relative;
        }

        .floating {
            position: absolute;
            bottom: 20px;
            left: -20px;
            background: white;
            border-radius: 13px;
            padding: 15px 20px;
            box-shadow: 0 8px 30px #5a14141c;
            font-size: 12px;
        }

        .floating strong {
            display: block;
            font-size: 15px;
            color: var(--green-dark);
        }

        /* BENEFITS */
        .benefits-wrap {
            background: white;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 28px 8%;
        }

        .benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .benefit {
            display: flex;
            align-items: center;
            gap: 14px;
            background: var(--cream);
            padding: 16px 20px;
            border-radius: 14px;
        }

        .benefit-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--green-light);
            font-size: 20px;
            flex-shrink: 0;
        }

        .benefit strong {
            display: block;
            font-size: 13px;
            color: #1F2937;
        }

        .benefit small {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        /* CATALOG */
        .catalog-section {
            padding: 65px 8% 85px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 28px;
        }

        .section-heading h2 {
            font-size: 30px;
            font-weight: 800;
            margin-top: 4px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        /* FILTER PANEL */
        .filter-panel {
            padding: 22px;
            margin-bottom: 26px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: white;
            box-shadow: var(--shadow);
        }

        .filter-top {
            display: grid;
            grid-template-columns: 1fr 220px;
            gap: 14px;
        }

        .search-box {
            position: relative;
        }

        .search-box span {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 16px;
        }

        .search-box input,
        .sort-select {
            width: 100%;
            height: 48px;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            background: var(--cream);
            color: #1F2937;
            font-size: 13px;
            transition: .2s ease;
        }

        .search-box input {
            padding: 0 16px 0 44px;
        }

        .sort-select {
            padding: 0 14px;
            cursor: pointer;
        }

        .search-box input:focus,
        .sort-select:focus {
            border-color: var(--green);
            background: white;
            box-shadow: 0 0 0 3px rgba(212,175,55, .15);
        }

        .category-title {
            margin: 18px 0 10px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .category-chip {
            padding: 8px 16px;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: var(--cream);
            color: #1F2937;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: .2s ease;
        }

        .category-chip:hover {
            border-color: var(--green);
            color: var(--green-dark);
        }

        .category-chip.active {
            border-color: var(--navy);
            background: var(--navy);
            color: white;
            font-weight: 600;
        }

        .result-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 12px;
        }

        .result-info strong {
            color: var(--green-dark);
        }

        /* PRODUCT GRID */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }

        .product-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: white;
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .product-image-wrap {
            position: relative;
            display: grid;
            place-items: center;
            height: 205px;
            overflow: hidden;
            background: #EAE6DC;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.06);
        }

        .image-placeholder {
            display: grid;
            place-items: center;
            gap: 6px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        .image-placeholder span {
            font-size: 34px;
        }

        .stock-label {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 5px 11px;
            border-radius: 20px;
            background: rgba(255,255,255, .94);
            color: var(--green-dark);
            font-size: 10px;
            font-weight: 700;
        }

        .stock-label.empty {
            color: #991B1B;
            background: #FEE2E2;
        }

        .product-info {
            padding: 18px;
        }

        .product-category {
            margin-bottom: 6px;
            color: var(--green-dark);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .product-name {
            min-height: 44px;
            margin-bottom: 6px;
            color: #1F2937;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.45;
        }

        .product-partner {
            overflow: hidden;
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .product-price {
            margin-bottom: 14px;
            color: #1F2937;
            font-size: 18px;
            font-weight: 800;
        }

        .product-actions {
            display: grid;
            grid-template-columns: 1fr 44px;
            gap: 8px;
        }

        .detail-button,
        .cart-button {
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 9px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: .25s ease;
        }

        .detail-button {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .detail-button:hover {
            background: var(--green);
            color: white;
        }

        .cart-button {
            background: var(--navy);
            color: white;
            font-size: 16px;
        }

        .cart-button:hover {
            background: var(--green);
        }

        .cart-button:disabled {
            background: #D5D8DD;
            cursor: not-allowed;
        }

        /* STATE MESSAGE */
        .state-message {
            grid-column: 1 / -1;
            padding: 55px 20px;
            border: 1px dashed #DDD6C5;
            border-radius: 16px;
            background: white;
            color: var(--muted);
            text-align: center;
        }

        .state-message .state-icon {
            display: block;
            margin-bottom: 10px;
            font-size: 34px;
        }

        .state-message strong {
            display: block;
            margin-bottom: 5px;
            color: #1F2937;
            font-size: 16px;
        }

        .retry-button {
            margin-top: 15px;
            padding: 10px 20px;
            border: 0;
            border-radius: 9px;
            background: var(--navy);
            color: white;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 35px;
        }

        .page-button {
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: #1F2937;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: .2s ease;
        }

        .page-button:hover,
        .page-button.active {
            border-color: var(--navy);
            background: var(--navy);
            color: white;
        }

        .page-button:disabled {
            opacity: .4;
            cursor: not-allowed;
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

        @media (max-width: 950px) {
            .product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            .hero {
                grid-template-columns: 1fr;
                padding: 55px 6%;
            }
            .floating {
                left: 12px;
            }
        }

        @media (max-width: 750px) {
            .navbar {
                padding: 0 5%;
            }
            .nav-links {
                gap: 12px;
            }
            .nav-links .optional {
                display: none;
            }
            .benefits {
                grid-template-columns: 1fr;
            }
            .catalog-section {
                padding: 50px 6% 70px;
            }
            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 6px;
            }
            .filter-top {
                grid-template-columns: 1fr;
            }
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                height: 70px;
            }
            .logo {
                font-size: 22px;
            }
            .nav-links {
                font-size: 11px;
            }
            .btn {
                padding: 10px 14px;
                font-size: 12px;
            }
            .product-image-wrap {
                height: 150px;
            }
            .product-info {
                padding: 12px;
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

    <!-- HERO -->
    <header class="hero">
        <div>
            <span class="tag"><i data-lucide="sparkles"></i> Temukan Produk Pilihanmu</span>

            <h1>
                Belanja Produk Lokal,<br>
                Lebih <span>Dekat.</span>
            </h1>

            <p>
                Temukan berbagai produk pilihan dari mitra Mooya.
                Jelajahi produk, kenali penjualnya, dan temukan
                kebutuhan favoritmu dalam satu tempat.
            </p>

            <div class="hero-buttons">
                <a href="#katalog" class="btn">Jelajahi Produk →</a>
                @auth
                    <a href="/keranjang" class="btn btn-outline">Lihat Keranjang</a>
                @else
                    <a href="/akses" class="btn btn-outline">Masuk / Daftar</a>
                @endauth
            </div>
        </div>

        <div class="hero-image">
            <div class="floating">
                <strong>Katalog Lokal</strong>
                Produk terbaik langsung dari mitra usaha Mooya.
            </div>
        </div>
    </header>

    <!-- BENEFITS -->
    <section class="benefits-wrap">
        <div class="benefits">
            <div class="benefit">
                <span class="benefit-icon"><i data-lucide="shopping-bag"></i></span>
                <div>
                    <strong>Produk Pilihan</strong>
                    <small>Beragam produk mitra lokal</small>
                </div>
            </div>

            <div class="benefit">
                <span class="benefit-icon"><i data-lucide="handshake"></i></span>
                <div>
                    <strong>Dukung Mitra Lokal</strong>
                    <small>Belanja langsung dari para mitra</small>
                </div>
            </div>

            <div class="benefit">
                <span class="benefit-icon"><i data-lucide="lock"></i></span>
                <div>
                    <strong>Transaksi Terintegrasi</strong>
                    <small>Proses aman melalui sistem Mooya</small>
                </div>
            </div>
        </div>
    </section>

    <!-- CATALOG -->
    <main class="catalog-section" id="katalog">
        <div class="section-heading">
            <div>
                <span class="tag" style="margin-bottom:10px;">KOLEKSI MOOYA</span>
                <h2>Jelajahi Produk</h2>
            </div>
            <p>Temukan produk yang sesuai dengan kebutuhanmu.</p>
        </div>

        <section class="filter-panel">
            <div class="filter-top">
                <div class="search-box">
                    <span><i data-lucide="search"></i></span>
                    <input
                        type="search"
                        id="searchInput"
                        placeholder="Cari nama produk atau mitra..."
                        autocomplete="off"
                    >
                </div>

                <select id="sortSelect" class="sort-select">
                    <option value="latest">Urutan terbaru</option>
                    <option value="price_asc">Harga terendah</option>
                    <option value="price_desc">Harga tertinggi</option>
                    <option value="name_asc">Nama A - Z</option>
                    <option value="name_desc">Nama Z - A</option>
                </select>
            </div>

            <div class="category-title">Pilih kategori</div>
            <div class="category-list" id="categoryList">
                <button class="category-chip active" type="button" data-category="all">
                    Semua Produk
                </button>
            </div>
        </section>

        <div class="result-info">
            <span id="resultCount">Memuat produk...</span>
            <span>Produk <strong>Mooya</strong></span>
        </div>

        <section class="product-grid" id="productList">
            <div class="state-message">
                <span class="state-icon"><i data-lucide="loader"></i></span>
                <strong>Memuat produk</strong>
                Mohon tunggu sebentar...
            </div>
        </section>

        <nav class="pagination" id="pagination" aria-label="Navigasi halaman"></nav>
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

        const API_URL = '/api';
        const ITEMS_PER_PAGE = 12;

        let allProducts = [];
        let filteredProducts = [];
        let allCategories = [];
        let selectedCategory = 'all';
        let currentPage = 1;
        let toastTimer = null;

        const productList = document.getElementById('productList');
        const categoryList = document.getElementById('categoryList');
        const searchInput = document.getElementById('searchInput');
        searchInput.value = new URLSearchParams(location.search).get('q') || '';
        const sortSelect = document.getElementById('sortSelect');
        const resultCount = document.getElementById('resultCount');
        const pagination = document.getElementById('pagination');
        const toast = document.getElementById('toast');

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        function formatRupiah(value) {
            const number = Number(value || 0);
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(number);
        }

        function getItems(response) {
            if (Array.isArray(response)) return response;
            if (Array.isArray(response?.data)) return response.data;
            if (Array.isArray(response?.data?.data)) return response.data.data;
            return [];
        }

        function getNextPage(response) {
            return response?.links?.next
                || response?.meta?.next_page_url
                || response?.next_page_url
                || null;
        }

        async function fetchAllProducts() {
            let url = `${API_URL}/produk`;
            const collected = [];
            const visited = new Set();

            while (url && !visited.has(url)) {
                visited.add(url);

                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data produk dari server.');
                }

                const result = await response.json();
                collected.push(...getItems(result));
                url = getNextPage(result);
            }

            return collected;
        }

        async function fetchCategories() {
            const response = await fetch(`${API_URL}/kategori`, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil kategori produk.');
            }

            const result = await response.json();
            return getItems(result);
        }

        function showToast(message) {
            toast.textContent = message;
            toast.classList.add('show');

            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function getCategoryName(product) {
            return product.kategori?.nama || product.kategori_nama || 'Produk';
        }

        function getCategoryId(product) {
            return String(product.kategori?.id ?? product.kategori_id ?? '');
        }

        function getPartnerName(product) {
            return product.mitra?.nama_usaha || product.mitra?.name || 'Mitra Mooya';
        }

        function getProductImage(product) {
            if (product.foto_utama_url) return product.foto_utama_url;
            if (Array.isArray(product.fotos) && product.fotos.length > 0) {
                const utama = product.fotos.find(f => f.is_utama) || product.fotos[0];
                if (utama?.url) return utama.url;
                if (utama?.path) return `/storage/${utama.path}`;
            }
            return null;
        }

        function renderCategories() {
            const buttons = [
                `<button
                    class="category-chip ${selectedCategory === 'all' ? 'active' : ''}"
                    type="button"
                    data-category="all">
                    Semua Produk
                </button>`
            ];

            allCategories.forEach(category => {
                const id = String(category.id);
                buttons.push(`
                    <button
                        class="category-chip ${selectedCategory === id ? 'active' : ''}"
                        type="button"
                        data-category="${escapeHTML(id)}">
                        ${escapeHTML(category.nama || category.name || 'Kategori')}
                    </button>
                `);
            });

            categoryList.innerHTML = buttons.join('');

            categoryList.querySelectorAll('.category-chip').forEach(button => {
                button.addEventListener('click', () => {
                    selectedCategory = button.dataset.category;
                    currentPage = 1;
                    renderCategories();
                    applyFilters();
                });
            });
        }

        function applyFilters() {
            const keyword = searchInput.value.trim().toLowerCase();

            filteredProducts = allProducts.filter(product => {
                const productName = String(product.nama || '').toLowerCase();
                const partnerName = String(getPartnerName(product)).toLowerCase();
                const categoryName = String(getCategoryName(product)).toLowerCase();

                const matchKeyword = !keyword
                    || productName.includes(keyword)
                    || partnerName.includes(keyword)
                    || categoryName.includes(keyword);

                const matchCategory = selectedCategory === 'all'
                    || getCategoryId(product) === selectedCategory;

                return matchKeyword && matchCategory;
            });

            const sortBy = sortSelect.value;
            filteredProducts.sort((a, b) => {
                if (sortBy === 'price_asc') return Number(a.harga || 0) - Number(b.harga || 0);
                if (sortBy === 'price_desc') return Number(b.harga || 0) - Number(a.harga || 0);
                if (sortBy === 'name_asc') return String(a.nama || '').localeCompare(String(b.nama || ''), 'id');
                if (sortBy === 'name_desc') return String(b.nama || '').localeCompare(String(a.nama || ''), 'id');
                return Number(b.id || 0) - Number(a.id || 0);
            });

            renderProducts();
            renderPagination();
        }

        function renderProducts() {
            const total = filteredProducts.length;
            resultCount.innerHTML = `Menampilkan <strong>${total}</strong> produk`;

            if (total === 0) {
                productList.innerHTML = `
                    <div class="state-message">
                        <span class="state-icon"><i data-lucide="search"></i></span>
                        <strong>Produk tidak ditemukan</strong>
                        Coba ubah kata kunci pencarian atau pilih kategori lain.
                    </div>
                `;
                return;
            }

            const start = (currentPage - 1) * ITEMS_PER_PAGE;
            const pageItems = filteredProducts.slice(start, start + ITEMS_PER_PAGE);

            productList.innerHTML = pageItems.map(product => {
                const stok = Number(product.stok || 0);
                const imgUrl = getProductImage(product);
                const detailUrl = `/produk/${escapeHTML(product.slug || product.id)}`;

                return `
                    <article class="product-card">
                        <a href="${detailUrl}" class="product-image-wrap">
                            <span class="stock-label ${stok > 0 ? '' : 'empty'}">
                                ${stok > 0 ? `Stok: ${stok}` : 'Stok Habis'}
                            </span>
                            ${imgUrl
                                ? `<img src="${escapeHTML(imgUrl)}" alt="${escapeHTML(product.nama)}" class="product-image" loading="lazy">`
                                : `<div class="image-placeholder"><span><i data-lucide="package"></i></span><small>Belum ada foto</small></div>`
                            }
                        </a>

                        <div class="product-info">
                            <div class="product-category">${escapeHTML(getCategoryName(product))}</div>
                            <h3 class="product-name">
                                <a href="${detailUrl}">${escapeHTML(product.nama)}</a>
                            </h3>
                            <div class="product-partner"><i data-lucide="store"></i> ${escapeHTML(getPartnerName(product))}</div>
                            <div class="product-price">${product.flash
                            ? `<span style="color:#800020">${formatRupiah(product.harga_efektif)}</span> <s style="font-size:12px;color:#8B8F97;font-weight:500">${formatRupiah(product.harga)}</s> <span class="badge-flash">-${product.flash.diskon_persen}%</span>`
                            : formatRupiah(product.harga)}</div>

                            <div class="product-actions">
                                <a href="${detailUrl}" class="detail-button">Lihat Detail</a>
                                <button
                                    type="button"
                                    class="cart-button"
                                    title="Tambah ke keranjang"
                                    ${stok <= 0 ? 'disabled' : ''}
                                    onclick="addToCart(${Number(product.id)}, '${escapeHTML(product.nama)}')">
                                    <i data-lucide="shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                `;
            }).join('');
        }

        function renderPagination() {
            const totalPages = Math.ceil(filteredProducts.length / ITEMS_PER_PAGE);
            if (totalPages <= 1) {
                pagination.innerHTML = '';
                return;
            }

            let html = `
                <button class="page-button" type="button" ${currentPage === 1 ? 'disabled' : ''} onclick="goToPage(${currentPage - 1})">
                    ←
                </button>
            `;

            for (let i = 1; i <= totalPages; i++) {
                html += `
                    <button class="page-button ${i === currentPage ? 'active' : ''}" type="button" onclick="goToPage(${i})">
                        ${i}
                    </button>
                `;
            }

            html += `
                <button class="page-button" type="button" ${currentPage === totalPages ? 'disabled' : ''} onclick="goToPage(${currentPage + 1})">
                    →
                </button>
            `;

            pagination.innerHTML = html;
        }

        function goToPage(page) {
            currentPage = page;
            renderProducts();
            renderPagination();
            document.getElementById('katalog').scrollIntoView({ behavior: 'smooth' });
        }

        async function addToCart(produkId, namaProduk) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const token = SESSION_TOKEN || sessionStorage.getItem('mooya_token');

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

                const response = await fetch(`${API_URL}/keranjang`, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers,
                    body: JSON.stringify({ produk_id: produkId, jumlah: 1 })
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

                showToast(`✓ "${namaProduk}" ditambahkan ke keranjang!`);
            } catch (error) {
                showToast('Terjadi kesalahan jaringan saat menambahkan ke keranjang.');
            }
        }

        async function initCatalog() {
            try {
                const [products, categories] = await Promise.all([
                    fetchAllProducts(),
                    fetchCategories().catch(() => [])
                ]);

                allProducts = products;
                allCategories = categories;

                renderCategories();
                applyFilters();
            } catch (error) {
                resultCount.textContent = 'Gagal memuat produk';
                productList.innerHTML = `
                    <div class="state-message">
                        <span class="state-icon"><i data-lucide="triangle-alert"></i></span>
                        <strong>Gagal memuat katalog</strong>
                        ${escapeHTML(error.message)}
                        <br>
                        <button type="button" class="retry-button" onclick="initCatalog()">Coba Lagi</button>
                    </div>
                `;
            }
        }

        searchInput.addEventListener('input', () => {
            currentPage = 1;
            applyFilters();
        });

        sortSelect.addEventListener('change', () => {
            currentPage = 1;
            applyFilters();
        });

        initCatalog();
    </script>

@include('partials.face-prompt')
@include('partials.chat-widget')
</body>
</html>