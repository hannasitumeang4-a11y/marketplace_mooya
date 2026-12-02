{{-- Peta pelacakan kurir (Leaflet + OpenStreetMap, gratis). Pakai: @include('partials.lacak-modal') lalu onclick="bukaLacak('ORD-...')" --}}
<style>
    .lc-overlay{position:fixed;inset:0;z-index:10000;background:rgba(31,41,55,.62);backdrop-filter:blur(6px);display:none;align-items:center;justify-content:center;padding:18px}
    .lc-overlay.show{display:flex}
    .lc-panel{width:min(1080px,100%);max-height:94vh;background:#fff;border-radius:22px;overflow:hidden;display:grid;grid-template-columns:1.5fr 1fr;box-shadow:0 40px 90px -20px rgba(0,0,0,.5);font-family:'Poppins',sans-serif;color:#1F2937}
    .lc-map{position:relative;min-height:520px;isolation:isolate}
    #lc-peta{position:absolute;inset:0}
    .lc-side{padding:22px;overflow:auto;display:flex;flex-direction:column;gap:16px}
    .lc-head{display:flex;justify-content:space-between;align-items:flex-start;gap:10px}
    .lc-head h3{font-size:17px}
    .lc-head small{color:#6B7280;font-size:11px}
    .lc-x{border:0;background:#F0ECE2;width:34px;height:34px;border-radius:10px;cursor:pointer;display:grid;place-items:center;color:#1F2937}
    .lc-resi{background:linear-gradient(135deg,#800020 0%,#991B1B 100%);color:#fff;border-radius:16px;padding:14px 16px}
    .lc-resi small{opacity:.75;font-size:10px;letter-spacing:1px}
    .lc-resi strong{display:block;font-size:17px;letter-spacing:1.5px;margin-top:2px}
    .lc-status{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:600}
    .lc-dot{width:10px;height:10px;border-radius:50%;background:#D4AF37;box-shadow:0 0 0 0 rgba(212,175,55,.6);animation:lcp 1.6s infinite}
    .lc-dot.done{animation:none;background:#D4AF37}
    @keyframes lcp{70%{box-shadow:0 0 0 10px rgba(212,175,55,0)}100%{box-shadow:0 0 0 0 rgba(212,175,55,0)}}
    .lc-bar{height:8px;background:#EFEADD;border-radius:8px;overflow:hidden}
    .lc-bar i{display:block;height:100%;width:0;background:linear-gradient(90deg,#D4AF37 0%,#B8962E 100%);border-radius:8px;transition:width 1s linear}
    .lc-row{display:flex;justify-content:space-between;font-size:11px;color:#6B7280;margin-top:6px}
    .lc-kurir{display:flex;gap:12px;align-items:center;border:1px solid #EAE6DC;border-radius:14px;padding:12px}
    .lc-av{width:42px;height:42px;border-radius:12px;background:#F6EFD2;color:#8A6D1F;display:grid;place-items:center}
    .lc-kurir strong{font-size:13px;display:block}
    .lc-kurir span{font-size:11px;color:#6B7280}
    .lc-tl{list-style:none;position:relative;padding-left:18px;margin:0}
    .lc-tl::before{content:'';position:absolute;left:5px;top:6px;bottom:6px;width:2px;background:#E9E3D3}
    .lc-tl li{position:relative;font-size:12px;margin-bottom:12px;line-height:1.5}
    .lc-tl li::before{content:'';position:absolute;left:-18px;top:5px;width:12px;height:12px;border-radius:50%;background:#D4AF37;border:2px solid #fff}
    .lc-tl small{display:block;color:#8B8F97;font-size:10px}
    .lc-note{font-size:10px;color:#8B8F97;line-height:1.6;background:#FAF9F6;border-radius:10px;padding:9px 11px}
    .lc-pin{width:30px;height:30px;border-radius:50%;display:grid;place-items:center;color:#fff;border:3px solid #fff;box-shadow:0 6px 14px rgba(0,0,0,.3)}
    .lc-pin svg{width:15px;height:15px}
    @media(max-width:860px){.lc-panel{grid-template-columns:1fr;overflow:auto}.lc-map{min-height:320px}}
</style>

<div class="lc-overlay" id="lcOverlay" onclick="if(event.target===this)tutupLacak()">
    <div class="lc-panel" role="dialog" aria-modal="true" aria-label="Lacak paket">
        <div class="lc-map"><div id="lc-peta"></div></div>
        <div class="lc-side">
            <div class="lc-head">
                <div><h3>Lacak Paket</h3><small id="lcOrder">-</small></div>
                <button type="button" class="lc-x" onclick="tutupLacak()" aria-label="Tutup"><i data-lucide="x"></i></button>
            </div>
            <div class="lc-resi"><small>NOMOR RESI</small><strong id="lcResi">-</strong></div>
            <div>
                <div class="lc-status"><span class="lc-dot" id="lcDot"></span><span id="lcStatus">Memuat…</span></div>
                <div class="lc-bar" style="margin-top:10px"><i id="lcBar"></i></div>
                <div class="lc-row"><span id="lcJarak">-</span><span id="lcEta">-</span></div>
            </div>
            <div class="lc-kurir">
                <div class="lc-av"><i data-lucide="bike"></i></div>
                <div><strong id="lcKurir">-</strong><span id="lcKendaraan">-</span></div>
            </div>
            <ul class="lc-tl" id="lcTl"></ul>
            <div class="lc-note">Kurir virtual Mooya Express untuk keperluan proyek. Posisi diperbarui otomatis tiap 3 detik dan perjalanan dipercepat agar mudah didemokan.</div>
        </div>
    </div>
</div>

<script>
(function () {
    var TOKEN = @json(session('mooya_token')) || sessionStorage.getItem('mooya_token');
    var map, marker, plan, jejak, timer, anim, orderAktif, posisiLama, ruteAktif = [];
    var LEAFLET = 'https://unpkg.com/leaflet@1.9.4/dist/';

    function $(id) { return document.getElementById(id); }

    function muatLeaflet() {
        return new Promise(function (ok, gagal) {
            if (window.L) { return ok(); }
            var css = document.createElement('link');
            css.rel = 'stylesheet'; css.href = LEAFLET + 'leaflet.css';
            document.head.appendChild(css);
            var js = document.createElement('script');
            js.src = LEAFLET + 'leaflet.js'; js.onload = ok;
            js.onerror = function () { gagal(new Error('Peta gagal dimuat. Periksa koneksi internet.')); };
            document.head.appendChild(js);
        });
    }

    function pin(warna, ikon) {
        return L.divIcon({ className: '', iconSize: [30, 30], iconAnchor: [15, 15],
            html: '<div class="lc-pin" style="background:' + warna + '"><i data-lucide="' + ikon + '"></i></div>' });
    }

    function hms(detik) {
        var m = Math.floor(detik / 60), s = detik % 60;
        return m + ':' + String(s).padStart(2, '0');
    }

    async function ambil(rute) {
        if (!TOKEN) { throw new Error('Sesi habis. Silakan keluar lalu masuk lagi.'); }
        var r = await fetch('/api/pelacakan/' + encodeURIComponent(orderAktif) + (rute ? '?rute=1' : ''), {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + TOKEN }
        });
        var d = await r.json().catch(function () { return {}; });
        if (!r.ok) { throw new Error(d.message || 'Gagal memuat data pelacakan.'); }
        return d;
    }

    function geser(ke) {
        if (!posisiLama) { marker.setLatLng(ke); posisiLama = ke; return; }
        var dari = posisiLama, t0 = performance.now(), dur = 2800;
        cancelAnimationFrame(anim);
        (function langkah(t) {
            var f = Math.min(1, (t - t0) / dur);
            marker.setLatLng([dari[0] + (ke[0] - dari[0]) * f, dari[1] + (ke[1] - dari[1]) * f]);
            if (f < 1) { anim = requestAnimationFrame(langkah); }
        })(t0);
        posisiLama = ke;
    }

    function gambarJejak(pos) {
        var idx = 0, min = Infinity;
        ruteAktif.forEach(function (p, i) {
            var d = Math.pow(p[0] - pos[0], 2) + Math.pow(p[1] - pos[1], 2);
            if (d < min) { min = d; idx = i; }
        });
        jejak.setLatLngs(ruteAktif.slice(0, idx + 1).concat([pos]));
    }

    function isi(d) {
        if (!d.ada) {
            $('lcStatus').textContent = d.pesan || 'Belum ada pengiriman.';
            $('lcDot').classList.add('done');
            return false;
        }
        $('lcOrder').textContent = d.order_id;
        $('lcResi').textContent = d.resi;
        $('lcStatus').textContent = d.status.label;
        $('lcDot').classList.toggle('done', d.progres >= 1);
        $('lcBar').style.width = Math.round(d.progres * 100) + '%';
        $('lcJarak').textContent = d.jarak_km + ' km · ' + Math.round(d.progres * 100) + '%';
        $('lcEta').textContent = d.progres >= 1 ? 'Sudah tiba' : 'Tiba ± ' + hms(d.sisa_detik);
        $('lcKurir').textContent = d.kurir.nama + ' · ' + d.kurir.plat;
        $('lcKendaraan').textContent = d.kurir.kendaraan + ' · ' + d.kurir.hp;
        $('lcTl').innerHTML = d.events.slice().reverse().map(function (e) {
            var w = new Date(e.waktu).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            return '<li>' + e.keterangan.replace(/[<>&]/g, '') + '<small>' + w + '</small></li>';
        }).join('');
        return true;
    }

    async function putaran() {
        try {
            var d = await ambil(false);
            if (!isi(d)) { return; }
            var pos = [d.posisi.lat, d.posisi.lng];
            geser(pos); gambarJejak(pos);
            if (d.progres >= 1) { clearInterval(timer); }
        } catch (e) { $('lcStatus').textContent = e.message; }
    }

    window.bukaLacak = async function (orderId) {
        orderAktif = orderId; posisiLama = null;
        $('lcOverlay').classList.add('show');
        $('lcStatus').textContent = 'Memuat…';
        try {
            await muatLeaflet();
            var d = await ambil(true);
            if (!isi(d)) { return; }

            if (map) { map.remove(); }
            map = L.map('lc-peta', { zoomControl: true }).setView([d.posisi.lat, d.posisi.lng], 14);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);

            ruteAktif = d.rute;
            plan = L.polyline(ruteAktif, { color: '#E6D79A', weight: 6, opacity: .9 }).addTo(map);
            jejak = L.polyline([], { color: '#D4AF37', weight: 6 }).addTo(map);
            L.marker([d.asal.lat, d.asal.lng], { icon: pin('#800020', 'store') }).addTo(map).bindPopup('Toko');
            L.marker([d.tujuan.lat, d.tujuan.lng], { icon: pin('#991B1B', 'map-pin') }).addTo(map).bindPopup('Alamat tujuan');
            marker = L.marker([d.posisi.lat, d.posisi.lng], { icon: pin('#D4AF37', 'bike'), zIndexOffset: 1000 }).addTo(map);
            posisiLama = [d.posisi.lat, d.posisi.lng];
            if (window.lucide) { lucide.createIcons(); } // ikon pin toko/kurir dibuat setelah halaman dimuat
            map.fitBounds(plan.getBounds().pad(0.2));
            setTimeout(function () { map.invalidateSize(); }, 250);
            gambarJejak(posisiLama);

            clearInterval(timer);
            if (d.progres < 1) { timer = setInterval(putaran, 3000); }
        } catch (e) { $('lcStatus').textContent = e.message; }
    };

    window.tutupLacak = function () {
        clearInterval(timer); cancelAnimationFrame(anim);
        $('lcOverlay').classList.remove('show');
    };
})();
</script>