
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Produk - Mooya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #A71930;
            --green-dark: #741326;
            --green-light: #FCEBED;
            --cream: #FFF5F5;
            --white: #ffffff;
            --text: #332429;
            --muted: #88777D;
            --border: #F0E2E5;
            --orange: #C62828;
            --shadow: 0 12px 35px rgba(100, 20, 40, .08);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            color: var(--text);
            line-height: 1.6;
        }

        button, input, select {
            font: inherit;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1180px, calc(100% - 40px));
            margin: auto;
        }

        /* HEADER */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }

        .navbar {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1.2px;
            color: var(--green);
        }

        .brand-mark {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: white;
            background: var(--green);
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            color: #647168;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a {
            transition: color .2s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--green);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 17px;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: white;
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s ease;
        }

        .nav-button:hover {
            border-color: var(--green);
            transform: translateY(-2px);
        }

        .nav-button.primary {
            color: white;
            background: var(--green);
            border-color: var(--green);
        }

        .nav-button.primary:hover {
            background: var(--green-dark);
        }

        /* HERO */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 66px 0;
            background:
                radial-gradient(circle at 85% 15%, rgba(232, 194, 137, .30), transparent 28%),
                linear-gradient(115deg, #FCEBED 0%, #FFF8F8 55%, #FBEAEC 100%);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(167,25,48,.10);
            border-radius: 50%;
            right: -100px;
            top: -130px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            border: 1px solid rgba(167,25,48,.10);
            border-radius: 50%;
            right: 70px;
            bottom: -150px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 720px;
            animation: rise .7s ease both;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 13px;
            border-radius: 30px;
            background: rgba(167,25,48,.09);
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .hero h1 {
            max-width: 680px;
            margin: 19px 0 14px;
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: clamp(36px, 5vw, 57px);
            line-height: 1.13;
            letter-spacing: -1.5px;
        }

        .hero h1 span {
            color: #A71930;
        }

        .hero p {
            max-width: 540px;
            color: #68766c;
            font-size: 15px;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 27px;
        }

        .hero-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 21px;
            border-radius: 30px;
            background: var(--green);
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: .25s ease;
        }

        .hero-button:hover {
            background: var(--green-dark);
            transform: translateY(-3px);
            box-shadow: 0 9px 20px rgba(167,25,48,.18);
        }

        .hero-button.secondary {
            color: var(--green);
            background: white;
            border: 1px solid #F0CDD4;
        }

        /* BENEFITS */
        .benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 25px 0;
            border-bottom: 1px solid var(--border);
        }

        .benefit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: var(--green);
        }

        .benefit-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--green-light);
            font-size: 18px;
        }

        .benefit strong {
            display: block;
            font-size: 13px;
        }

        .benefit small {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        /* CATALOG */
        .catalog-section {
            padding: 65px 0 80px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 27px;
        }

        .section-kicker {
            color: #A71930;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            margin-top: 5px;
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 34px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        /* SEARCH AND FILTER */
        .filter-panel {
            padding: 19px;
            margin-bottom: 28px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 7px 25px rgba(100,20,40,.04);
        }

        .filter-top {
            display: grid;
            grid-template-columns: 1fr 220px;
            gap: 13px;
        }

        .search-box {
            position: relative;
        }

        .search-box span {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #839087;
            font-size: 17px;
        }

        .search-box input,
        .sort-select {
            width: 100%;
            height: 48px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            background: #FFFAFA;
            color: var(--text);
            font-size: 13px;
            transition: .2s ease;
        }

        .search-box input {
            padding: 0 15px 0 45px;
        }

        .sort-select {
            padding: 0 13px;
            cursor: pointer;
        }

        .search-box input:focus,
        .sort-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(167,25,48,.08);
        }

        .category-title {
            margin: 19px 0 10px;
            color: #78847c;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .category-chip {
            padding: 8px 14px;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: white;
            color: #69766d;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s ease;
        }

        .category-chip:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .category-chip.active {
            border-color: var(--green);
            background: var(--green);
            color: white;
        }

        .result-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 0 0 17px;
            color: var(--muted);
            font-size: 12px;
        }

        .result-info strong {
            color: var(--green);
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
            border: 1px solid #edf0eb;
            border-radius: 16px;
            background: white;
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
            animation: rise .5s ease both;
        }

        .product-card:hover {
            transform: translateY(-7px);
            border-color: #EFCBD2;
            box-shadow: var(--shadow);
        }

        .product-image-wrap {
            position: relative;
            display: grid;
            place-items: center;
            height: 205px;
            overflow: hidden;
            background: #FFF5F5;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.07);
        }

        .image-placeholder {
            display: grid;
            place-items: center;
            gap: 7px;
            color: #a1aca1;
            font-size: 12px;
            text-align: center;
        }

        .image-placeholder span {
            font-size: 36px;
        }

        .stock-label {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 5px 9px;
            border-radius: 20px;
            background: rgba(255,255,255,.93);
            color: var(--green);
            font-size: 10px;
            font-weight: 800;
        }

        .stock-label.empty {
            color: #b64b42;
        }

        .product-info {
            padding: 16px;
        }

        .product-category {
            margin-bottom: 6px;
            color: #A71930;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .product-name {
            min-height: 46px;
            margin-bottom: 7px;
            color: var(--green-dark);
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
        }

        .product-partner {
            overflow: hidden;
            margin-bottom: 13px;
            color: #8a958d;
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .product-price {
            margin-bottom: 14px;
            color: var(--green);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .product-price small {
            color: #929c94;
            font-size: 10px;
            font-weight: 500;
        }

        .product-actions {
            display: grid;
            grid-template-columns: 1fr 43px;
            gap: 8px;
        }

        .detail-button,
        .cart-button {
            min-height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 9px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            transition: .2s ease;
        }

        .detail-button {
            background: var(--green-light);
            color: var(--green);
        }

        .detail-button:hover {
            background: #F8DDE2;
        }

        .cart-button {
            background: var(--green);
            color: white;
            font-size: 17px;
        }

        .cart-button:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
        }

        .cart-button:disabled {
            background: #c4ccc5;
            cursor: not-allowed;
            transform: none;
        }

        /* EMPTY / LOADING / ERROR */
        .state-message {
            grid-column: 1 / -1;
            padding: 55px 20px;
            border: 1px dashed #dce5dc;
            border-radius: 15px;
            color: var(--muted);
            text-align: center;
        }

        .state-message .state-icon {
            display: block;
            margin-bottom: 10px;
            font-size: 35px;
        }

        .state-message strong {
            display: block;
            margin-bottom: 5px;
            color: var(--green-dark);
            font-size: 16px;
        }

        .retry-button {
            margin-top: 15px;
            padding: 9px 17px;
            border: 0;
            border-radius: 25px;
            background: var(--green);
            color: white;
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
            min-width: 37px;
            height: 37px;
            padding: 0 11px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: #68756c;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .page-button:hover,
        .page-button.active {
            border-color: var(--green);
            background: var(--green);
            color: white;
        }

        .page-button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        /* FOOTER */
        .footer {
            padding: 35px 0;
            background: var(--green-dark);
            color: white;
        }

        .footer-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .footer-brand {
            font-size: 22px;
            font-weight: 800;
        }

        .footer p {
            margin-top: 5px;
            color: rgba(255,255,255,.65);
            font-size: 12px;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            color: rgba(255,255,255,.8);
            font-size: 12px;
        }

        /* NOTIFICATION */
        .toast {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 200;
            max-width: min(360px, calc(100% - 44px));
            padding: 14px 18px;
            border-radius: 12px;
            background: var(--green-dark);
            color: white;
            box-shadow: var(--shadow);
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

        /* ANIMATION */
        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {
            .product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .nav-links {
                gap: 17px;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                min-height: 68px;
                flex-wrap: wrap;
                padding: 12px 0;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: center;
                padding-top: 7px;
                border-top: 1px solid var(--border);
            }

            .brand {
                font-size: 22px;
            }

            .nav-button {
                padding: 9px 12px;
                font-size: 11px;
            }

            .hero {
                padding: 48px 0;
            }

            .hero h1 {
                font-size: 39px;
            }

            .benefits {
                gap: 10px;
            }

            .benefit {
                justify-content: flex-start;
                gap: 7px;
            }

            .benefit-icon {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }

            .benefit strong {
                font-size: 10px;
            }

            .benefit small {
                font-size: 9px;
            }

            .catalog-section {
                padding: 45px 0 60px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 5px;
            }

            .section-heading h2 {
                font-size: 29px;
            }

            .filter-top {
                grid-template-columns: 1fr;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 13px;
            }

            .product-image-wrap {
                height: 155px;
            }

            .product-info {
                padding: 12px;
            }

            .product-name {
                min-height: 44px;
                font-size: 13px;
            }

            .product-price {
                font-size: 16px;
            }

            .footer-content {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 390px) {
            .container {
                width: min(100% - 26px, 1180px);
            }

            .product-grid {
                gap: 9px;
            }

            .product-image-wrap {
                height: 135px;
            }

            .product-info {
                padding: 10px;
            }

            .product-actions {
                grid-template-columns: 1fr 37px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="topbar">
        <div class="container navbar">
            <a href="/katalog" class="brand">
                <span class="brand-mark">M</span>
                <span>mooya.</span>
            </a>

            <nav class="nav-links">
                <a href="/katalog" class="active">Beranda</a>
                <a href="#katalog">Produk</a>
                <a href="/akses">Akun Saya</a>
            </nav>

            <div class="nav-actions">
                <a href="/akses" class="nav-button">Masuk</a>
                <a href="/keranjang" class="nav-button primary">🛒 Keranjang</a>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span class="eyebrow">✦ Temukan produk pilihanmu</span>

                <h1>
                    Belanja produk lokal,
                    <span>lebih dekat.</span>
                </h1>

                <p>
                    Temukan berbagai produk pilihan dari mitra Mooya.
                    Jelajahi produk, kenali penjualnya, dan temukan
                    kebutuhan favoritmu dalam satu tempat.
                </p>

                <div class="hero-actions">
                    <a href="#katalog" class="hero-button">
                        Jelajahi Produk <span>→</span>
                    </a>
                    <a href="/akses" class="hero-button secondary">
                        Masuk / Daftar
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- BENEFITS -->
    <section class="container benefits">
        <div class="benefit">
            <span class="benefit-icon">🛍️</span>
            <div>
                <strong>Produk Pilihan</strong>
                <small>Beragam produk mitra</small>
            </div>
        </div>

        <div class="benefit">
            <span class="benefit-icon">🤝</span>
            <div>
                <strong>Dukung Mitra Lokal</strong>
                <small>Belanja dari para mitra</small>
            </div>
        </div>

        <div class="benefit">
            <span class="benefit-icon">🔒</span>
            <div>
                <strong>Transaksi Terintegrasi</strong>
                <small>Proses melalui sistem Mooya</small>
            </div>
        </div>
    </section>

    <!-- CATALOG -->
    <main class="container catalog-section" id="katalog">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Koleksi Mooya</span>
                <h2>Jelajahi Produk</h2>
            </div>
            <p>Temukan produk yang sesuai dengan kebutuhanmu.</p>
        </div>

        <section class="filter-panel">
            <div class="filter-top">
                <div class="search-box">
                    <span>⌕</span>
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
                <span class="state-icon">⏳</span>
                <strong>Memuat produk</strong>
                Mohon tunggu sebentar...
            </div>
        </section>

        <nav class="pagination" id="pagination" aria-label="Navigasi halaman"></nav>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-content">
            <div>
                <div class="footer-brand">mooya.</div>
                <p>Temukan produk pilihan dari mitra Mooya.</p>
            </div>

            <div class="footer-links">
                <a href="/katalog">Beranda</a>
                <a href="/akses">Akun Pembeli</a>
                <a href="/akses">Masuk / Daftar</a>
            </div>
        </div>
    </footer>

    <div class="toast" id="toast"></div>

    <script>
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
            if (Array.isArray(response)) {
                return response;
            }

            if (Array.isArray(response?.data)) {
                return response.data;
            }

            if (Array.isArray(response?.data?.data)) {
                return response.data.data;
            }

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
                    headers: {
                        'Accept': 'application/json'
                    }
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
                headers: {
                    'Accept': 'application/json'
                }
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
            return product.kategori?.nama
                || product.kategori_nama
                || 'Produk';
        }

        function getCategoryId(product) {
            return String(
                product.kategori?.id
                ?? product.kategori_id
                ?? ''
            );
        }

        function getPartnerName(product) {
            return product.mitra?.nama_usaha
                || product.mitra?.name
                || 'Mitra Mooya';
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

                const matchesKeyword =
                    productName.includes(keyword)
                    || partnerName.includes(keyword)
                    || categoryName.includes(keyword);

                const matchesCategory =
                    selectedCategory === 'all'
                    || getCategoryId(product) === selectedCategory;

                return matchesKeyword && matchesCategory;
            });

            const sortValue = sortSelect.value;

            filteredProducts.sort((a, b) => {
                const priceA = Number(a.harga || 0);
                const priceB = Number(b.harga || 0);
                const nameA = String(a.nama || '').toLowerCase();
                const nameB = String(b.nama || '').toLowerCase();

                if (sortValue === 'price_asc') return priceA - priceB;
                if (sortValue === 'price_desc') return priceB - priceA;
                if (sortValue === 'name_asc') return nameA.localeCompare(nameB);
                if (sortValue === 'name_desc') return nameB.localeCompare(nameA);

                return Number(b.id || 0) - Number(a.id || 0);
            });

            const totalPages = Math.max(
                1,
                Math.ceil(filteredProducts.length / ITEMS_PER_PAGE)
            );

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            renderProducts();
            renderPagination();
        }

        function renderProducts() {
            const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
            const pageProducts = filteredProducts.slice(
                startIndex,
                startIndex + ITEMS_PER_PAGE
            );

            resultCount.textContent =
                `Menampilkan ${filteredProducts.length} produk`;

            if (pageProducts.length === 0) {
                productList.innerHTML = `
                    <div class="state-message">
                        <span class="state-icon">🔎</span>
                        <strong>Produk tidak ditemukan</strong>
                        Coba gunakan kata kunci atau kategori yang berbeda.
                    </div>
                `;
                return;
            }

            productList.innerHTML = pageProducts.map((product, index) => {
                const imageUrl = product.foto_utama_url || '';
                const stock = Number(product.stok || 0);
                const categoryName = getCategoryName(product);
                const partnerName = getPartnerName(product);
                const detailUrl = `/produk/${encodeURIComponent(product.slug || '')}`;

                const imageHTML = imageUrl
                    ? `
                        <img
                            class="product-image"
                            src="${escapeHTML(imageUrl)}"
                            alt="${escapeHTML(product.nama)}"
                            loading="lazy"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
                        >
                        <div class="image-placeholder" style="display:none">
                            <span>📦</span>
                            Foto tidak tersedia
                        </div>
                    `
                    : `
                        <div class="image-placeholder">
                            <span>📦</span>
                            Foto belum tersedia
                        </div>
                    `;

                return `
                    <article class="product-card" style="animation-delay:${Math.min(index * 45, 350)}ms">
                        <div class="product-image-wrap">
                            ${imageHTML}
                            <span class="stock-label ${stock <= 0 ? 'empty' : ''}">
                                ${stock > 0 ? `Stok ${escapeHTML(stock)}` : 'Stok habis'}
                            </span>
                        </div>

                        <div class="product-info">
                            <div class="product-category">
                                ${escapeHTML(categoryName)}
                            </div>

                            <h3 class="product-name">
                                ${escapeHTML(product.nama)}
                            </h3>

                            <p class="product-partner">
                                Oleh ${escapeHTML(partnerName)}
                            </p>

                            <div class="product-price">
                                ${formatRupiah(product.harga)}
                            </div>

                            <div class="product-actions">
                                <a class="detail-button" href="${detailUrl}">
                                    Lihat Detail
                                </a>

                                <button
                                    class="cart-button"
                                    type="button"
                                    title="Tambah ke keranjang"
                                    aria-label="Tambah ${escapeHTML(product.nama)} ke keranjang"
                                    data-product-id="${escapeHTML(product.id)}"
                                    ${stock <= 0 ? 'disabled' : ''}
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </article>
                `;
            }).join('');

            productList.querySelectorAll('.cart-button').forEach(button => {
                button.addEventListener('click', () => {
                    addToCart(button.dataset.productId, button);
                });
            });
        }

        function renderPagination() {
            const totalPages = Math.ceil(
                filteredProducts.length / ITEMS_PER_PAGE
            );

            if (totalPages <= 1) {
                pagination.innerHTML = '';
                return;
            }

            let html = `
                <button class="page-button" data-page="${currentPage - 1}"
                    ${currentPage === 1 ? 'disabled' : ''}>
                    ‹
                </button>
            `;

            for (let page = 1; page <= totalPages; page++) {
                if (
                    page === 1
                    || page === totalPages
                    || Math.abs(page - currentPage) <= 1
                ) {
                    html += `
                        <button
                            class="page-button ${page === currentPage ? 'active' : ''}"
                            data-page="${page}">
                            ${page}
                        </button>
                    `;
                } else if (
                    page === currentPage - 2
                    || page === currentPage + 2
                ) {
                    html += `<span>…</span>`;
                }
            }

            html += `
                <button class="page-button" data-page="${currentPage + 1}"
                    ${currentPage === totalPages ? 'disabled' : ''}>
                    ›
                </button>
            `;

            pagination.innerHTML = html;

            pagination.querySelectorAll('button[data-page]').forEach(button => {
                button.addEventListener('click', () => {
                    const nextPage = Number(button.dataset.page);

                    if (nextPage < 1 || nextPage > totalPages) return;

                    currentPage = nextPage;
                    renderProducts();
                    renderPagination();

                    document.getElementById('katalog').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            });
        }

        async function addToCart(productId, button) {
            const token = sessionStorage.getItem('mooya_token');

            if (!token) {
                showToast('Silakan login terlebih dahulu untuk berbelanja.');
                setTimeout(() => {
                    window.location.href = '/akses';
                }, 1200);
                return;
            }

            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = '…';

            try {
                const response = await fetch(`${API_URL}/keranjang`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        produk_id: Number(productId),
                        jumlah: 1
                    })
                });

                const result = await response.json();

                if (response.status === 401 || response.status === 403) {
                    showToast('Sesi login tidak berlaku. Silakan login kembali.');
                    return;
                }

                if (!response.ok) {
                    throw new Error(
                        result.message || 'Produk gagal ditambahkan ke keranjang.'
                    );
                }

                showToast(result.message || 'Produk berhasil ditambahkan ke keranjang.');
            } catch (error) {
                showToast(error.message || 'Terjadi kesalahan saat menambahkan produk.');
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        }

        async function initializeCatalog() {
            productList.innerHTML = `
                <div class="state-message">
                    <span class="state-icon">⏳</span>
                    <strong>Sedang memuat katalog</strong>
                    Mengambil data produk dari Mooya...
                </div>
            `;

            try {
                const [products, categories] = await Promise.all([
                    fetchAllProducts(),
                    fetchCategories()
                ]);

                allProducts = products;
                allCategories = categories;

                renderCategories();
                applyFilters();
            } catch (error) {
                console.error('Catalog error:', error);

                resultCount.textContent = 'Katalog belum dapat dimuat';

                productList.innerHTML = `
                    <div class="state-message">
                        <span class="state-icon">⚠️</span>
                        <strong>Gagal memuat katalog</strong>
                        ${escapeHTML(error.message)}
                        <br>
                        <button class="retry-button" id="retryButton">
                            Coba Lagi
                        </button>
                    </div>
                `;

                document.getElementById('retryButton').addEventListener(
                    'click',
                    initializeCatalog
                );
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

        initializeCatalog();
    </script>
</body>
</html>
