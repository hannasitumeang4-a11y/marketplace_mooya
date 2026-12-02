<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mooya - Marketplace Produk Lokal</title>
    <meta name="description" content="Mooya mempertemukan pembeli dengan mitra usaha lokal. Belanja produk dan jasa lokal, bayar aman, lacak kurir langsung di peta.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
    <style>
        :root{--maroon:#800020;--maroon-2:#991B1B;--maroon-dark:#4A0014;--gold:#D4AF37;--cream:#FAF9F6;--charcoal:#1F2937;--muted:#6B7280;--line:#EAE6DC;
              --radius:16px;--shadow:0 1px 2px rgba(31,41,55,.05),0 12px 30px -16px rgba(31,41,55,.22)}
        *{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{font-family:'Plus Jakarta Sans',sans-serif;font-size:16px;line-height:1.6;color:var(--charcoal);background:var(--cream);-webkit-font-smoothing:antialiased}
        a{color:inherit;text-decoration:none}
        img{max-width:100%;display:block}
        svg.lucide{width:1.2em;height:1.2em;vertical-align:-.2em}
        .wrap{max-width:1180px;margin:0 auto;padding:0 24px}
        section{padding:96px 0}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:48px;padding:0 26px;border-radius:12px;font:700 15px 'Plus Jakarta Sans',sans-serif;cursor:pointer;border:1px solid transparent;transition:.25s}
        .btn-primary{background:var(--maroon);color:#fff;box-shadow:0 14px 26px -14px rgba(128,0,32,.8)}
        .btn-primary:hover{background:var(--maroon-2);transform:translateY(-2px)}
        .btn-secondary{background:#fff;color:var(--charcoal);border-color:#DDD6C5}
        .btn-secondary:hover{border-color:var(--maroon);color:var(--maroon)}
        .btn-gold{background:var(--gold);color:var(--maroon-dark)}
        .btn-gold:hover{transform:translateY(-2px);filter:brightness(1.05)}
        .badge{display:inline-flex;align-items:center;gap:8px;background:var(--gold);color:var(--maroon-dark);font-weight:700;font-size:13px;padding:7px 16px;border-radius:999px}
        h1,h2,h3{line-height:1.2;letter-spacing:-.4px}
        .sec-head{text-align:center;max-width:620px;margin:0 auto 52px}
        .sec-head h2{font-size:38px;color:var(--maroon);margin:14px 0 12px}
        .sec-head p{color:var(--muted)}

        /* NAV */
        .nav{position:sticky;top:0;z-index:50;background:rgba(250,249,246,.9);backdrop-filter:blur(14px);border-bottom:1px solid var(--line)}
        .nav .wrap{display:flex;align-items:center;justify-content:space-between;height:76px;gap:20px}
        .logo{font-size:27px;font-weight:800;letter-spacing:4px;color:var(--charcoal)}
        .logo span{color:var(--gold)}
        .menu{display:flex;align-items:center;gap:30px;font-weight:600;font-size:15px}
        .menu a:not(.btn):hover{color:var(--maroon)}
        .nav-act{display:flex;gap:10px;align-items:center}
        .burger{display:none;width:48px;height:48px;border-radius:12px;border:1px solid #DDD6C5;background:#fff;cursor:pointer;place-items:center}

        /* HERO */
        .hero{padding:64px 0 96px}
        .hero .wrap{display:grid;grid-template-columns:1.02fr 1fr;gap:56px;align-items:center}
        .hero h1{font-size:54px;font-weight:800;margin:22px 0 20px}
        .hero h1 em{font-style:normal;color:var(--maroon)}
        .hero p{font-size:18px;color:var(--muted);max-width:500px;margin-bottom:32px}
        .hero .cta{display:flex;gap:14px;flex-wrap:wrap}
        .hero-art svg{width:100%;height:auto;filter:drop-shadow(0 30px 40px rgba(128,0,32,.12))}

        /* ANGKA */
        .trust{padding:0}
        .trust-grid{background:#fff;border:1px solid var(--line);border-radius:20px;box-shadow:var(--shadow);display:grid;grid-template-columns:repeat(4,1fr);margin-top:-30px;position:relative;z-index:2}
        .trust-item{padding:30px 24px;text-align:center;border-right:1px solid var(--line)}
        .trust-item:last-child{border:0}
        .trust-item strong{display:block;font-size:34px;font-weight:800;color:var(--maroon);line-height:1.1}
        .trust-item span{font-size:14px;color:var(--muted)}
        .stars{display:inline-flex;gap:2px;vertical-align:middle}
        .stars svg{width:17px;height:17px;color:#D9D3C2}.stars svg.on{color:var(--gold);fill:var(--gold)}

        /* UNTUK SIAPA */
        .cards3{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
        .card{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px 28px;box-shadow:var(--shadow);transition:.3s}
        .card:hover{transform:translateY(-6px)}
        .ico{width:56px;height:56px;border-radius:16px;background:var(--maroon);color:var(--gold);display:grid;place-items:center;margin-bottom:20px}
        .ico svg{width:26px;height:26px}
        .card h3{font-size:21px;margin-bottom:10px}
        .card p{color:var(--muted);font-size:15.5px}

        /* PRODUK */
        .produk-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
        .pcard{background:#fff;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);transition:.3s;display:flex;flex-direction:column}
        .pcard:hover{transform:translateY(-6px)}
        .pimg{aspect-ratio:1;background:#F0ECE2;position:relative;overflow:hidden}
        .pimg img{width:100%;height:100%;object-fit:cover}
        .pimg .tag{position:absolute;top:12px;left:12px;background:var(--gold);color:var(--maroon-dark);font-weight:800;font-size:12px;padding:4px 10px;border-radius:8px}
        .pbody{padding:16px 18px 20px;display:grid;gap:4px}
        .pbody small{color:var(--muted);font-size:13px}
        .pbody strong{font-size:16px;line-height:1.35}
        .price{font-size:20px;font-weight:800;color:var(--maroon);margin-top:4px}
        .price s{font-size:13px;font-weight:500;color:var(--gold);margin-left:6px}
        .kosong{grid-column:1/-1;text-align:center;padding:48px 20px;background:#fff;border:1px dashed #DDD6C5;border-radius:var(--radius);color:var(--muted)}

        /* CARA KERJA */
        .steps{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;position:relative}
        .step{text-align:center;padding:0 12px}
        .num{width:64px;height:64px;border-radius:50%;background:var(--gold);color:var(--maroon-dark);font-weight:800;font-size:26px;display:grid;place-items:center;margin:0 auto 20px;box-shadow:0 12px 24px -12px rgba(184,150,46,.9)}
        .step h3{font-size:20px;margin-bottom:8px}.step p{color:var(--muted)}

        /* TESTIMONI */
        .testi{background:#fff;border-block:1px solid var(--line)}
        .score{display:inline-flex;align-items:center;gap:14px;margin-top:6px}
        .score strong{font-size:34px;color:var(--maroon)}
        .tgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
        .tcard{background:var(--cream);border:1px solid var(--line);border-radius:var(--radius);padding:28px;display:flex;flex-direction:column;gap:16px}
        .tcard p{color:#374151;flex:1}
        .who{display:flex;gap:12px;align-items:center}
        .av{width:44px;height:44px;border-radius:14px;background:var(--maroon);color:var(--gold);display:grid;place-items:center;font-weight:800}
        .who strong{display:block;font-size:15px;line-height:1.3}.who small{color:var(--muted);font-size:13px}

        /* CTA & FOOTER */
        .cta-final{background:linear-gradient(135deg,var(--maroon-dark),var(--maroon) 55%,var(--maroon-2));color:#fff;text-align:center;position:relative;overflow:hidden}
        .cta-final::before{content:'';position:absolute;right:-80px;top:-100px;width:340px;height:340px;border-radius:50%;background:radial-gradient(circle,rgba(212,175,55,.35),transparent 65%)}
        .cta-final .wrap{position:relative}
        .cta-final h2{font-size:40px;margin-bottom:14px}
        .cta-final p{max-width:560px;margin:0 auto 32px;opacity:.9}
        footer{background:var(--charcoal);color:#D1D5DB;padding:64px 0 28px}
        .fgrid{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:40px;margin-bottom:40px}
        footer .logo{color:#fff;display:inline-block;margin-bottom:14px}
        footer h4{color:#fff;margin-bottom:14px;font-size:15px}
        footer a{display:block;margin-bottom:10px;font-size:15px}footer a:hover{color:var(--gold)}
        .copy{border-top:1px solid rgba(255,255,255,.12);padding-top:22px;font-size:14px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px}

        .reveal{opacity:0;transform:translateY(22px);transition:opacity .7s ease,transform .7s cubic-bezier(.2,.8,.2,1)}.reveal.in{opacity:1;transform:none}

        @media(max-width:980px){
            section{padding:48px 0}.hero{padding:36px 0 56px}
            .hero .wrap{grid-template-columns:1fr;gap:34px}.hero h1{font-size:38px}.sec-head h2{font-size:30px}
            .trust-grid{grid-template-columns:repeat(2,1fr)}.trust-item:nth-child(2){border-right:0}.trust-item:nth-child(-n+2){border-bottom:1px solid var(--line)}
            .cards3,.tgrid,.steps{grid-template-columns:1fr}.produk-grid{grid-template-columns:repeat(2,1fr);gap:14px}
            .fgrid{grid-template-columns:1fr}.cta-final h2{font-size:30px}
            .burger{display:grid}
            .menu{position:absolute;left:0;right:0;top:76px;background:var(--cream);border-bottom:1px solid var(--line);flex-direction:column;align-items:stretch;gap:0;padding:8px 24px 20px;display:none}
            .menu.open{display:flex}.menu a:not(.btn){padding:14px 0;border-bottom:1px solid var(--line)}
            .nav-act{margin-top:14px;flex-direction:column;align-items:stretch}
        }
    </style>
</head>
<body>

<header class="nav">
    <div class="wrap">
        <a href="/" class="logo">MOOYA<span>.</span></a>
        <button type="button" class="burger" id="burger" aria-label="Buka menu"><i data-lucide="menu"></i></button>
        <nav class="menu" id="menu">
            <a href="#untuk-siapa">Untuk Siapa</a>
            <a href="#produk">Produk</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#ulasan">Ulasan</a>
            <div class="nav-act">
                @auth
                    <a href="{{ route('dashboard.redirect') }}" class="btn btn-primary">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" onsubmit="sessionStorage.removeItem('mooya_token')">
                        @csrf<button type="submit" class="btn btn-secondary" style="width:100%">Logout</button>
                    </form>
                @else
                    <a href="/akses" class="btn btn-secondary">Masuk</a>
                    <a href="/akses" class="btn btn-primary">Daftar</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

<main>
    {{-- 1. HERO --}}
    <section class="hero">
        <div class="wrap">
            <div>
                <span class="badge"><i data-lucide="sparkles"></i> Marketplace Produk Lokal</span>
                <h1>Belanja Lokal,<br><em>Dukung Karya Lokal.</em></h1>
                <p>Temukan produk dan jasa dari mitra usaha lokal, bayar dengan aman, dan lacak kurirnya langsung di peta.</p>
                <div class="cta">
                    <a href="/katalog" class="btn btn-primary">Mulai Belanja <i data-lucide="arrow-right"></i></a>
                    <a href="/akses" class="btn btn-secondary">Gabung Jadi Mitra</a>
                </div>
            </div>
            <div class="hero-art" aria-hidden="true">
                <svg viewBox="0 0 600 460" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="gBg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#F8EAE6"/><stop offset="1" stop-color="#F3DCD4"/></linearGradient>
                        <linearGradient id="gGold" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#EBD27B"/><stop offset="1" stop-color="#B8962E"/></linearGradient>
                        <linearGradient id="gMar" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#800020"/><stop offset="1" stop-color="#991B1B"/></linearGradient>
                        <linearGradient id="gPhone" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2B3646"/><stop offset="1" stop-color="#1F2937"/></linearGradient>
                    </defs>
                    <rect width="600" height="460" rx="36" fill="url(#gBg)"/>
                    <ellipse cx="310" cy="408" rx="250" ry="26" fill="#C98A8A" opacity=".35"/>
                    <g fill="#fff" opacity=".9"><circle cx="118" cy="132" r="24"/><circle cx="148" cy="118" r="32"/><circle cx="182" cy="134" r="22"/><circle cx="130" cy="148" r="22"/><circle cx="238" cy="104" r="14"/><circle cx="258" cy="100" r="17"/></g>
                    <g fill="#D4AF37"><path d="M66 118 Q66 130 78 130 Q66 130 66 142 Q66 130 54 130 Q66 130 66 118Z"/><path d="M528 100 Q528 124 552 124 Q528 124 528 148 Q528 124 504 124 Q528 124 528 100Z"/></g>
                    <!-- kotak -->
                    <rect x="62" y="270" width="104" height="92" rx="6" fill="url(#gGold)"/><rect x="104" y="270" width="16" height="92" fill="#F3E3A8" opacity=".65"/>
                    <rect x="78" y="206" width="76" height="68" rx="6" fill="url(#gGold)"/><rect x="108" y="206" width="14" height="68" fill="#F3E3A8" opacity=".65"/>
                    <!-- ponsel -->
                    <g transform="rotate(-6 250 230)">
                        <rect x="168" y="66" width="176" height="326" rx="30" fill="url(#gPhone)"/>
                        <rect x="179" y="78" width="154" height="302" rx="22" fill="#FAF9F6"/>
                        <rect x="196" y="98" width="104" height="14" rx="7" fill="#800020"/>
                        <rect x="196" y="128" width="120" height="84" rx="14" fill="#FAF9F6" stroke="#D4AF37" stroke-width="2"/>
                        <rect x="196" y="226" width="56" height="54" rx="11" fill="#F2DEDC"/><rect x="262" y="226" width="54" height="54" rx="11" fill="#F4E9C6"/>
                        <rect x="196" y="322" width="120" height="36" rx="18" fill="#800020"/>
                    </g>
                    <!-- tas belanja -->
                    <path d="M338 336 v-20 a22 22 0 0 1 44 0 v20" stroke="#800020" stroke-width="6" fill="none" stroke-linecap="round"/>
                    <rect x="324" y="336" width="72" height="76" fill="#991B1B"/>
                    <path d="M418 366 v-14 a16 16 0 0 1 32 0 v14" stroke="#D4AF37" stroke-width="6" fill="none" stroke-linecap="round"/>
                    <rect x="402" y="366" width="64" height="46" fill="#1F2937"/>
                    <!-- keranjang -->
                    <path d="M404 176 L428 184 L450 296 L526 290 L546 196" stroke="#800020" stroke-width="7" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    <g stroke="#800020" stroke-width="4" opacity=".55"><path d="M436 226 L540 220"/><path d="M444 262 L532 256"/><path d="M468 190 L474 294"/><path d="M500 188 L504 292"/></g>
                    <rect x="446" y="136" width="82" height="62" rx="8" fill="url(#gGold)" transform="rotate(-8 487 167)"/>
                    <rect x="494" y="116" width="74" height="62" rx="8" fill="url(#gGold)" transform="rotate(6 531 147)"/>
                    <circle cx="466" cy="326" r="15" fill="#1F2937"/><circle cx="466" cy="326" r="5" fill="#D4AF37"/>
                    <circle cx="524" cy="322" r="15" fill="#1F2937"/><circle cx="524" cy="322" r="5" fill="#D4AF37"/>
                    <!-- pita -->
                    <path d="M236 408 C330 372 430 396 568 356 L568 372 C440 412 340 392 262 424 Z" fill="#1F2937" opacity=".92"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- 2. ANGKA KEPERCAYAAN --}}
    <section class="trust">
        <div class="wrap">
            <div class="trust-grid reveal">
                <div class="trust-item"><strong>{{ number_format($stat['mitra']) }}</strong><span>Mitra terverifikasi</span></div>
                <div class="trust-item"><strong>{{ number_format($stat['produk']) }}</strong><span>Produk &amp; jasa</span></div>
                <div class="trust-item"><strong>{{ number_format($stat['pesanan']) }}</strong><span>Pesanan berhasil</span></div>
                <div class="trust-item">
                    <strong>{{ $jumlahUlasanPlatform ? number_format($ratingPlatform, 1) : '-' }}</strong>
                    <span class="stars">@for ($i = 1; $i <= 5; $i++)<i data-lucide="star" class="{{ $i <= round($ratingPlatform) ? 'on' : '' }}"></i>@endfor</span>
                    <span style="display:block">Rating platform</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. UNTUK SIAPA --}}
    <section id="untuk-siapa">
        <div class="wrap">
            <div class="sec-head reveal"><span class="badge">Untuk Siapa</span><h2>Satu platform, tiga manfaat</h2><p>Mooya dirancang agar belanja, berjualan, dan menawarkan jasa lokal terasa mudah.</p></div>
            <div class="cards3">
                <div class="card reveal"><div class="ico"><i data-lucide="shopping-bag"></i></div><h3>Pembeli</h3><p>Jelajahi produk lokal pilihan, ikuti flash sale, bayar aman lewat Midtrans, lalu pantau kurir di peta sampai paket tiba.</p></div>
                <div class="card reveal"><div class="ico"><i data-lucide="store"></i></div><h3>Mitra Usaha</h3><p>Buka toko online tanpa ribet: kelola produk, terima pesanan, balas chat pembeli, dan lihat grafik penjualan.</p></div>
                <div class="card reveal"><div class="ico"><i data-lucide="hand-helping"></i></div><h3>Pelaku Jasa</h3><p>Tawarkan layanan Anda tanpa pengiriman. Pembeli cukup memesan dan membayar, tanpa perlu mengisi alamat.</p></div>
            </div>
        </div>
    </section>

    {{-- 4. PRODUK UNGGULAN --}}
    <section id="produk" style="background:#fff;border-block:1px solid var(--line)">
        <div class="wrap">
            <div class="sec-head reveal"><span class="badge">Produk Unggulan</span><h2>Pilihan terbaru dari mitra kami</h2><p>Karya pelaku usaha lokal yang siap sampai ke tanganmu.</p></div>
            <div class="produk-grid">
                @forelse ($unggulan as $p)
                    <a href="{{ route('pembeli.detail', $p->slug) }}" class="pcard reveal">
                        <div class="pimg">
                            @if ($p->foto_utama_url)<img src="{{ $p->foto_utama_url }}" alt="{{ $p->nama }}" loading="lazy">@endif
                            @if ($p->flash)<span class="tag">-{{ $p->flash['diskon_persen'] }}%</span>@endif
                        </div>
                        <div class="pbody">
                            <small>{{ $p->mitra->nama_usaha ?? 'Mitra Mooya' }}</small>
                            <strong>{{ \Illuminate\Support\Str::limit($p->nama, 48) }}</strong>
                            <div class="price">Rp {{ number_format($p->harga_efektif, 0, ',', '.') }}@if ($p->flash)<s>Rp {{ number_format($p->harga, 0, ',', '.') }}</s>@endif</div>
                        </div>
                    </a>
                @empty
                    <div class="kosong">Produk akan tampil di sini setelah mitra menambahkannya.</div>
                @endforelse
            </div>
            <div style="text-align:center;margin-top:40px"><a href="/katalog" class="btn btn-secondary">Lihat Semua Produk <i data-lucide="arrow-right"></i></a></div>
        </div>
    </section>

    {{-- 5. CARA KERJA --}}
    <section id="cara-kerja">
        <div class="wrap">
            <div class="sec-head reveal"><span class="badge">Cara Kerja</span><h2>Belanja dalam tiga langkah</h2></div>
            <div class="steps">
                <div class="step reveal"><div class="num">1</div><h3>Pilih &amp; Pesan</h3><p>Cari produk atau jasa, masukkan ke keranjang, dan tanyakan detailnya lewat chat penjual.</p></div>
                <div class="step reveal"><div class="num">2</div><h3>Bayar Aman</h3><p>Selesaikan pembayaran melalui Midtrans. Status pesanan diperbarui otomatis.</p></div>
                <div class="step reveal"><div class="num">3</div><h3>Lacak &amp; Beri Ulasan</h3><p>Pantau kurir di peta, terima paketmu, lalu bagikan ulasan lengkap dengan foto.</p></div>
            </div>
        </div>
    </section>

    {{-- 6. TESTIMONI --}}
    <section class="testi" id="ulasan">
        <div class="wrap">
            <div class="sec-head reveal">
                <span class="badge">Ulasan Platform</span><h2>Apa kata pengguna Mooya</h2>
                <div class="score"><strong>{{ $jumlahUlasanPlatform ? number_format($ratingPlatform, 1) : '-' }}</strong>
                    <span class="stars">@for ($i = 1; $i <= 5; $i++)<i data-lucide="star" class="{{ $i <= round($ratingPlatform) ? 'on' : '' }}"></i>@endfor</span>
                    <small style="color:var(--muted)">{{ $jumlahUlasanPlatform ? 'dari ' . $jumlahUlasanPlatform . ' ulasan' : 'Belum ada ulasan' }}</small></div>
            </div>
            @if ($ulasanPlatform->isNotEmpty())
                <div class="tgrid">
                    @foreach ($ulasanPlatform as $u)
                        <article class="tcard reveal">
                            <span class="stars">@for ($i = 1; $i <= 5; $i++)<i data-lucide="star" class="{{ $i <= $u->rating ? 'on' : '' }}"></i>@endfor</span>
                            <p>{{ $u->komentar ?: 'Pengalaman yang menyenangkan bersama Mooya.' }}</p>
                            <div class="who"><div class="av">{{ strtoupper(mb_substr($u->user->name ?? 'M', 0, 1)) }}</div>
                                <div><strong>{{ $u->user->name ?? 'Pengguna' }}</strong><small>{{ $u->user?->role === 'mitra' ? 'Mitra Usaha' : 'Pembeli' }}</small></div></div>
                        </article>
                    @endforeach
                </div>
            @endif
            <div style="text-align:center;margin-top:36px">
                <a href="{{ auth()->check() ? route('profil') : '/akses' }}" class="btn btn-secondary">Beri Penilaian untuk Mooya</a>
            </div>
        </div>
    </section>

    {{-- 7. CTA PENUTUP --}}
    <section class="cta-final">
        <div class="wrap">
            <h2>Siap belanja atau berjualan bersama Mooya?</h2>
            <p>Gabung sekarang. Gratis mendaftar, aman bertransaksi, dan mudah dipantau.</p>
            <a href="/akses" class="btn btn-gold">Daftar Sekarang <i data-lucide="arrow-right"></i></a>
        </div>
    </section>
</main>

<footer>
    <div class="wrap">
        <div class="fgrid">
            <div><a href="/" class="logo">MOOYA<span>.</span></a><p style="max-width:340px;font-size:15px">Marketplace produk dan jasa lokal yang mempertemukan pembeli dengan mitra usaha terpercaya.</p></div>
            <div><h4>Jelajahi</h4><a href="/katalog">Semua Produk</a><a href="/flash-sale">Flash Sale</a><a href="#cara-kerja">Cara Kerja</a></div>
            <div><h4>Akun</h4><a href="/akses">Masuk / Daftar</a><a href="#ulasan">Ulasan</a></div>
        </div>
        <div class="copy"><span>© 2026 Mooya Marketplace. Semua hak dilindungi.</span><span>Dibuat untuk mendukung usaha lokal.</span></div>
    </div>
</footer>

<script>
    document.getElementById('burger').addEventListener('click', function () { document.getElementById('menu').classList.toggle('open'); });
    document.querySelectorAll('#menu a[href^="#"]').forEach(function (a) { a.addEventListener('click', function () { document.getElementById('menu').classList.remove('open'); }); });
</script>
</body>
</html>
