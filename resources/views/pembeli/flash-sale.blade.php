<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Flash Sale - Mooya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="/css/mooya-ui.css">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
    <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:'Plus Jakarta Sans',sans-serif;color:#1F2937}
        .fs-wrap{max-width:1240px;margin:0 auto;padding:28px 24px 80px}
        .fs-banner{background:linear-gradient(135deg,#4A0014 0%,#800020 55%,#991B1B 100%);border-radius:24px;padding:30px 34px;color:#fff;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;position:relative;overflow:hidden}
        .fs-banner::after{content:'';position:absolute;right:-60px;top:-80px;width:280px;height:280px;border-radius:50%;background:radial-gradient(circle,rgba(212,175,55,.45),transparent 65%)}
        .fs-title{display:inline-flex;align-items:center;gap:12px;background:#D4AF37;color:#4A0014;padding:12px 22px;border-radius:999px;box-shadow:0 14px 30px -10px rgba(0,0,0,.5);position:relative;z-index:1}
        .fs-title b{font-family:'Bowlby One',sans-serif;font-weight:400;font-size:28px;letter-spacing:1.5px}
        .fs-title svg{width:30px;height:30px}
        .fs-cd{display:flex;align-items:center;gap:10px;position:relative;z-index:1}
        .fs-cd small{font-weight:600;opacity:.85;font-size:13px}
        .fs-cd span{display:flex;gap:6px}
        .fs-cd i{font-style:normal;background:#1F2937;color:#D4AF37;font-weight:800;font-size:22px;border-radius:10px;padding:8px 12px;min-width:52px;text-align:center}
        .fs-tabs{display:flex;gap:10px;margin:28px 0 20px}
        .fs-tab{border:1px solid #DDD6C5;background:#fff;color:#1F2937;font:700 14px 'Plus Jakarta Sans',sans-serif;padding:12px 22px;border-radius:999px;cursor:pointer;min-height:44px}
        .fs-tab.on{background:#800020;color:#fff;border-color:#800020}
        .fs-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:18px}
        .fs-card{background:#fff;border-radius:18px;overflow:hidden;border:1px solid #EAE6DC;box-shadow:0 1px 2px rgba(31,41,55,.05),0 10px 26px -14px rgba(31,41,55,.18);text-decoration:none;color:inherit;display:flex;flex-direction:column;transition:.3s;position:relative}
        .fs-card:hover{transform:translateY(-6px);box-shadow:0 22px 40px -16px rgba(31,41,55,.3)}
        .fs-img{aspect-ratio:1;background:#F0ECE2;overflow:hidden;position:relative}
        .fs-img img{width:100%;height:100%;object-fit:cover}
        .fs-off{position:absolute;top:10px;left:10px;background:#D4AF37;color:#4A0014;font-weight:800;font-size:12px;padding:5px 10px;border-radius:8px}
        .fs-info{padding:14px 15px 16px;display:grid;gap:5px}
        .fs-name{font-weight:700;font-size:14px;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
        .fs-shop{font-size:12px;color:#6B7280}
        .fs-price{font-weight:800;font-size:19px;color:#800020}
        .fs-price s{font-size:12px;color:#8B8F97;font-weight:500;margin-left:6px}
        .fs-bar{height:16px;border-radius:9px;background:#EAE6DC;overflow:hidden;position:relative;margin-top:4px}
        .fs-bar i{display:block;height:100%;background:linear-gradient(90deg,#991B1B,#800020);border-radius:9px}
        .fs-bar span{position:absolute;inset:0;display:grid;place-items:center;font-size:10px;font-weight:800;color:#fff;text-shadow:0 1px 2px rgba(0,0,0,.35)}
        .fs-btn{margin-top:8px;background:#800020;color:#fff;text-align:center;padding:11px;border-radius:12px;font-weight:700;font-size:13px;min-height:44px;display:grid;place-items:center}
        .fs-btn.soon{background:#F6EFD2;color:#5C0016}
        .fs-empty{grid-column:1/-1;text-align:center;padding:60px 20px;color:#6B7280;background:#fff;border:1px dashed #DDD6C5;border-radius:18px}
        @media(max-width:600px){.fs-banner{padding:22px}.fs-title b{font-size:21px}.fs-grid{grid-template-columns:repeat(2,1fr);gap:12px}.fs-cd i{font-size:17px;min-width:42px}}
    </style>
</head>
<body>
@include('partials.pembeli-navbar', ['aktif' => 'flash'])

<main class="fs-wrap">
    <section class="fs-banner">
        <div class="fs-title"><i data-lucide="zap"></i><b>FLASH SALE</b></div>
        <div class="fs-cd"><small id="fsLabel">Memuat promo…</small><span id="fsCd"><i>00</i><i>00</i><i>00</i></span></div>
    </section>

    <div class="fs-tabs">
        <button class="fs-tab on" id="tabBerjalan" type="button">Sedang Berlangsung</button>
        <button class="fs-tab" id="tabAkan" type="button">Akan Datang</button>
    </div>

    <div class="fs-grid" id="fsGrid"></div>
</main>

@include('partials.chat-widget')

<script>
    const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    const esc = (s) => { const d = document.createElement('div'); d.textContent = s ?? ''; return d.innerHTML; };
    let data = { berjalan: [], akan_datang: [] }, tab = 'berjalan', selisih = 0;

    function kartu(f, soon) {
        const persen = Math.min(100, Math.round(f.terjual / Math.max(1, f.stok_promo) * 100));
        const sisa = Math.max(0, f.stok_promo - f.terjual);
        const mulai = new Date(f.mulai_at).toLocaleString('id-ID', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
        return `<a class="fs-card" href="/produk/${encodeURIComponent(f.slug)}">
            <div class="fs-img">${f.foto_url ? `<img src="${esc(f.foto_url)}" alt="${esc(f.nama)}" loading="lazy">` : ''}<span class="fs-off">-${f.diskon_persen}%</span></div>
            <div class="fs-info">
                <div class="fs-name">${esc(f.nama)}</div>
                <div class="fs-shop">${esc(f.mitra || '')}</div>
                <div class="fs-price">${rp(f.harga_promo)}<s>${rp(f.harga_normal)}</s></div>
                ${soon ? `<div class="fs-shop">Mulai ${mulai}</div>` : `<div class="fs-bar"><i style="width:${persen}%"></i><span>${sisa <= 5 ? 'Segera habis · sisa ' + sisa : 'Terjual ' + f.terjual}</span></div>`}
                <div class="fs-btn ${soon ? 'soon' : ''}">${soon ? 'Lihat Produk' : 'Beli Sekarang'}</div>
            </div></a>`;
    }

    function gambar() {
        const list = tab === 'berjalan' ? data.berjalan : data.akan_datang;
        document.getElementById('fsGrid').innerHTML = list.length
            ? list.map((f) => kartu(f, tab !== 'berjalan')).join('')
            : `<div class="fs-empty">${tab === 'berjalan' ? 'Belum ada flash sale yang sedang berlangsung.' : 'Belum ada flash sale yang dijadwalkan.'}</div>`;
        document.getElementById('tabBerjalan').classList.toggle('on', tab === 'berjalan');
        document.getElementById('tabAkan').classList.toggle('on', tab !== 'berjalan');
    }

    function hitung() {
        const p = (n) => String(n).padStart(2, '0');
        const now = Date.now() + selisih;
        const target = data.berjalan.length
            ? Math.min(...data.berjalan.map((f) => new Date(f.selesai_at).getTime()))
            : (data.akan_datang.length ? Math.min(...data.akan_datang.map((f) => new Date(f.mulai_at).getTime())) : null);
        const label = document.getElementById('fsLabel');
        const k = document.querySelectorAll('#fsCd i');
        if (!target) { label.textContent = 'Nantikan promo berikutnya'; k.forEach((e) => e.textContent = '00'); return; }
        const s = Math.max(0, Math.floor((target - now) / 1000));
        label.textContent = data.berjalan.length ? 'Berakhir dalam' : 'Dimulai dalam';
        k[0].textContent = p(Math.floor(s / 3600)); k[1].textContent = p(Math.floor(s % 3600 / 60)); k[2].textContent = p(s % 60);
        if (s <= 0) { muat(); }
    }

    async function muat() {
        try {
            const r = await fetch('/api/flash-sale', { headers: { 'Accept': 'application/json' } });
            data = await r.json();
            selisih = new Date(data.sekarang).getTime() - Date.now();
            gambar();
        } catch (e) { document.getElementById('fsGrid').innerHTML = '<div class="fs-empty">Gagal memuat flash sale.</div>'; }
    }

    document.getElementById('tabBerjalan').onclick = () => { tab = 'berjalan'; gambar(); };
    document.getElementById('tabAkan').onclick = () => { tab = 'akan'; gambar(); };
    muat(); setInterval(hitung, 1000); setInterval(muat, 30000);
</script>
</body>
</html>
