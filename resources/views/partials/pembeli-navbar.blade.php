{{-- Navbar area belanja pembeli (gelap & ramai promo). Pakai: @include('partials.pembeli-navbar', ['aktif' => 'produk']) --}}
@php
    $flashBerakhir = \App\Models\FlashSale::berjalan()->whereColumn('terjual', '<', 'stok_promo')->min('selesai_at');
    $flashIso = $flashBerakhir ? \Illuminate\Support\Carbon::parse($flashBerakhir)->toIso8601String() : null;
    $aktif = $aktif ?? '';
    $pembeli = auth()->check() && auth()->user()->role === 'pembeli';
@endphp
<link href="https://fonts.googleapis.com/css2?family=Bowlby+One&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    body{background:#F5F4F0!important}
    .pb-announce{background:#1F2937;color:#fff;text-align:center;font:600 12.5px 'Plus Jakarta Sans',sans-serif;padding:9px 12px;letter-spacing:.2px}
    .pb-announce b{color:#D4AF37}
    .pb-head{background:linear-gradient(135deg,#4A0014 0%,#800020 55%,#991B1B 100%);position:sticky;top:0;z-index:900;box-shadow:0 12px 30px -16px rgba(74,0,20,.7);font-family:'Plus Jakarta Sans',sans-serif}
    .pb-row{max-width:1240px;margin:0 auto;padding:14px 24px;display:flex;align-items:center;gap:18px}
    .pb-logo{font-size:28px;font-weight:800;letter-spacing:4px;color:#fff;text-decoration:none;white-space:nowrap}
    .pb-logo span{color:#D4AF37}
    .pb-flash{display:inline-flex;align-items:center;gap:10px;background:#D4AF37;color:#4A0014;padding:8px 14px 8px 12px;border-radius:999px;text-decoration:none;box-shadow:0 8px 22px -8px rgba(0,0,0,.5);white-space:nowrap}
    .pb-flash b{font-family:'Bowlby One','Plus Jakarta Sans',sans-serif;font-weight:400;font-size:17px;letter-spacing:1px}
    .pb-flash svg{width:20px;height:20px}
    .pb-cd{display:inline-flex;gap:4px}
    .pb-cd i{font-style:normal;background:#1F2937;color:#D4AF37;font:700 13px 'Plus Jakarta Sans',sans-serif;border-radius:6px;padding:4px 6px;min-width:28px;text-align:center}
    .pb-search{flex:1;display:flex;min-width:0;border-radius:12px;overflow:hidden;background:#FAF9F6;max-width:520px}
    .pb-search input{flex:1;border:0;background:transparent;padding:0 16px;font:500 14px 'Plus Jakarta Sans',sans-serif;min-height:46px;outline:none;min-width:0}
    .pb-search button{border:0;background:#D4AF37;color:#4A0014;font:800 14px 'Plus Jakarta Sans',sans-serif;padding:0 22px;cursor:pointer;min-height:46px}
    .pb-nav{display:flex;align-items:center;gap:6px;margin-left:auto}
    .pb-nav a,.pb-nav button.pb-link{color:#fff;text-decoration:none;font:600 14px 'Plus Jakarta Sans',sans-serif;padding:11px 14px;border-radius:12px;position:relative;background:transparent;border:0;cursor:pointer;min-height:44px;display:inline-flex;align-items:center;gap:7px}
    .pb-nav a:hover,.pb-nav a.on,.pb-nav button.pb-link:hover{background:rgba(255,255,255,.14)}
    .pb-nav .pb-count{background:#D4AF37;color:#1F2937;font:800 11px 'Plus Jakarta Sans',sans-serif;min-width:20px;height:20px;border-radius:10px;display:none;place-items:center;padding:0 5px}
    .pb-nav .pb-out{border:1px solid rgba(255,255,255,.35)}
    .pb-burger{display:none;margin-left:auto;border:0;background:rgba(255,255,255,.14);color:#fff;width:46px;height:46px;border-radius:12px;cursor:pointer}
    @media(max-width:1000px){
        .pb-row{flex-wrap:wrap;padding:12px 16px;gap:12px}
        .pb-burger{display:grid;place-items:center}
        .pb-search{order:5;flex-basis:100%;max-width:none}
        .pb-nav{order:6;flex-basis:100%;display:none;flex-direction:column;align-items:stretch;margin:0}
        .pb-nav.open{display:flex}
    }
    @media(max-width:520px){.pb-flash b{font-size:14px}.pb-cd i{min-width:24px;font-size:12px}.pb-logo{font-size:23px}}
</style>

<div class="pb-announce">Produk lokal pilihan &nbsp;•&nbsp; Pembayaran aman via <b>Midtrans</b> &nbsp;•&nbsp; Lacak kurir langsung di peta</div>
<header class="pb-head">
    <div class="pb-row">
        <a href="/" class="pb-logo">MOOYA<span>.</span></a>
        <a href="/flash-sale" class="pb-flash" aria-label="Flash Sale">
            <i data-lucide="zap"></i><b>FLASH SALE</b>
            <span class="pb-cd" id="pbCd" data-akhir="{{ $flashIso }}"><i>00</i><i>00</i><i>00</i></span>
        </a>
        <button type="button" class="pb-burger" id="pbBurger" aria-label="Menu"><i data-lucide="menu"></i></button>

        <form class="pb-search" action="/katalog" method="GET">
            <input type="search" name="q" placeholder="Cari produk lokal..." value="{{ request('q') }}">
            <button type="submit">Cari</button>
        </form>

        <nav class="pb-nav" id="pbNav">
            <a href="/katalog" class="{{ $aktif === 'produk' ? 'on' : '' }}">Produk</a>
            @auth
                @if ($pembeli)
                    <a href="/pembeli/pesanan" class="{{ $aktif === 'pesanan' ? 'on' : '' }}">Pesanan</a>
                    <button type="button" class="pb-link" onclick="window.toggleChat && window.toggleChat()"><i data-lucide="message-circle"></i> Chat <span class="pb-count" id="pbChat">0</span></button>
                    <a href="/pembeli/keranjang" class="{{ $aktif === 'keranjang' ? 'on' : '' }}"><i data-lucide="shopping-cart"></i> Keranjang <span class="pb-count" id="pbCart">0</span></a>
                @else
                    <a href="{{ route('dashboard.redirect') }}">Dashboard</a>
                @endif
                <a href="{{ route('profil') }}"><i data-lucide="user-round"></i> Profil</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline" onsubmit="sessionStorage.removeItem('mooya_token')">
                    @csrf
                    <button type="submit" class="pb-link pb-out">Logout</button>
                </form>
            @else
                <a href="/akses" class="pb-out" style="border:1px solid rgba(255,255,255,.35)">Masuk / Daftar</a>
            @endauth
        </nav>
    </div>
</header>

<script>
    (function () {
        document.getElementById('pbBurger').addEventListener('click', function () { document.getElementById('pbNav').classList.toggle('open'); });

        // hitung mundur flash sale terdekat berakhir
        var cd = document.getElementById('pbCd'), akhir = cd.dataset.akhir ? new Date(cd.dataset.akhir).getTime() : null;
        var kotak = cd.querySelectorAll('i');
        function p(n) { return String(n).padStart(2, '0'); }
        function tik() {
            if (!akhir) { cd.style.display = 'none'; return; }
            var s = Math.max(0, Math.floor((akhir - Date.now()) / 1000));
            kotak[0].textContent = p(Math.floor(s / 3600)); kotak[1].textContent = p(Math.floor(s % 3600 / 60)); kotak[2].textContent = p(s % 60);
            if (s <= 0) { cd.style.display = 'none'; }
        }
        tik(); setInterval(tik, 1000);

        @if ($pembeli)
        var token = @json(session('mooya_token')) || sessionStorage.getItem('mooya_token');
        if (token) {
            fetch('/api/keranjang', { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token } })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (d) { var b = document.getElementById('pbCart'); if (d && d.jumlah_item > 0 && b) { b.textContent = d.jumlah_item; b.style.display = 'grid'; } })
                .catch(function () {});
        }
        document.addEventListener('mooya:chat-unread', function (e) {
            var b = document.getElementById('pbChat'); if (!b) return;
            b.textContent = e.detail; b.style.display = e.detail > 0 ? 'grid' : 'none';
        });
        @endif
    })();
</script>
