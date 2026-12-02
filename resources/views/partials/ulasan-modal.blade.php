{{-- Form ulasan produk (rating + komentar + foto) untuk pembeli. Dipanggil: bukaUlasan(produkId, namaProduk) --}}
<style>
    .ul-overlay{position:fixed;inset:0;z-index:10000;background:rgba(31,41,55,.6);backdrop-filter:blur(6px);display:none;align-items:center;justify-content:center;padding:18px}
    .ul-overlay.show{display:flex}
    .ul-box{width:min(520px,100%);max-height:92vh;overflow:auto;background:#fff;border-radius:22px;padding:26px;font-family:'Poppins',sans-serif;color:#1F2937;box-shadow:0 40px 90px -20px rgba(0,0,0,.5)}
    .ul-box h3{font-size:18px;margin-bottom:2px}.ul-box .sub{font-size:12px;color:#6B7280;margin-bottom:16px}
    .ul-stars{display:flex;gap:6px;margin-bottom:14px}
    .ul-star{border:0;background:none;cursor:pointer;color:#D9D3C2;padding:2px}.ul-star svg{width:34px;height:34px;transition:.15s}
    .ul-star.on{color:#D4AF37}.ul-star.on svg{fill:#D4AF37}.ul-star:hover svg{transform:scale(1.15)}
    .ul-box textarea{width:100%;border:1px solid #E2DDCF;border-radius:12px;padding:12px 14px;font:13px 'Poppins';background:#F8F6F0;resize:vertical;outline:none}
    .ul-box textarea:focus{border-color:#D4AF37;box-shadow:0 0 0 4px rgba(212,175,55,.18)}
    .ul-drop{display:flex;align-items:center;gap:10px;margin-top:12px;border:1.5px dashed #E6D79A;border-radius:12px;padding:13px;font-size:12px;color:#8A6D1F;cursor:pointer;font-weight:600}
    .ul-prev{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
    .ul-prev div{position:relative}.ul-prev img{width:70px;height:70px;object-fit:cover;border-radius:10px}
    .ul-prev button{position:absolute;top:-6px;right:-6px;width:20px;height:20px;border-radius:50%;border:0;background:#C5221F;color:#fff;cursor:pointer;font-size:12px;line-height:1}
    .ul-msg{font-size:12px;margin-top:12px;min-height:18px;color:#C5221F}.ul-msg.ok{color:#1E6B38}
    .ul-act{display:flex;gap:10px;margin-top:16px}
    .ul-act button{flex:1;padding:13px;border-radius:12px;border:0;font:600 13px 'Poppins';cursor:pointer}
    .ul-act .a{background:linear-gradient(135deg,#800020 0%,#991B1B 100%);color:#fff}.ul-act .b{background:#F0ECE2;color:#1F2937}
</style>

<div class="ul-overlay" id="ulOverlay" onclick="if(event.target===this)tutupUlasan()">
    <div class="ul-box" role="dialog" aria-modal="true">
        <h3>Beri Ulasan</h3>
        <div class="sub" id="ulNama">-</div>
        <div class="ul-stars" id="ulBintang">
            @for ($i = 1; $i <= 5; $i++)<button type="button" class="ul-star" data-v="{{ $i }}" aria-label="{{ $i }} bintang"><i data-lucide="star"></i></button>@endfor
        </div>
        <textarea id="ulKomentar" rows="4" maxlength="1000" placeholder="Bagaimana kualitas produknya? (opsional)"></textarea>
        <label class="ul-drop" for="ulFoto"><i data-lucide="image-plus"></i> Tambah foto (maks. 5, masing-masing 3 MB)</label>
        <input type="file" id="ulFoto" accept="image/*" multiple style="display:none">
        <div class="ul-prev" id="ulPrev"></div>
        <div class="ul-msg" id="ulMsg"></div>
        <div class="ul-act"><button type="button" class="b" onclick="tutupUlasan()">Batal</button><button type="button" class="a" id="ulKirim" onclick="kirimUlasan()">Kirim Ulasan</button></div>
    </div>
</div>

<script>
(function () {
    var TOKEN = @json(session('mooya_token')) || sessionStorage.getItem('mooya_token');
    var produkId = null, nilai = 0, berkas = [];
    var $ = function (id) { return document.getElementById(id); };
    var bintang = Array.prototype.slice.call(document.querySelectorAll('#ulBintang .ul-star'));

    function warnai(n) { bintang.forEach(function (b) { b.classList.toggle('on', +b.dataset.v <= n); }); }
    bintang.forEach(function (b) {
        b.addEventListener('click', function () { nilai = +b.dataset.v; warnai(nilai); });
        b.addEventListener('mouseenter', function () { warnai(+b.dataset.v); });
        b.addEventListener('mouseleave', function () { warnai(nilai); });
    });

    function pesan(t, ok) { $('ulMsg').textContent = t || ''; $('ulMsg').className = 'ul-msg' + (ok ? ' ok' : ''); }

    function gambarPreview() {
        $('ulPrev').innerHTML = '';
        berkas.forEach(function (f, i) {
            var d = document.createElement('div'), img = document.createElement('img'), x = document.createElement('button');
            img.src = URL.createObjectURL(f); x.type = 'button'; x.textContent = '×';
            x.onclick = function () { berkas.splice(i, 1); gambarPreview(); };
            d.appendChild(img); d.appendChild(x); $('ulPrev').appendChild(d);
        });
    }

    $('ulFoto').addEventListener('change', function () {
        Array.prototype.slice.call(this.files).forEach(function (f) {
            if (berkas.length >= 5) { pesan('Maksimal 5 foto.'); return; }
            if (f.size > 3 * 1024 * 1024) { pesan('Foto "' + f.name + '" lebih dari 3 MB.'); return; }
            berkas.push(f);
        });
        this.value = ''; gambarPreview();
    });

    window.bisaUlas = function (order, item) {
        return ['dikirim', 'selesai'].indexOf(order.status) !== -1 && !item.sudah_diulas;
    };

    window.bukaUlasan = function (id, nama) {
        produkId = id; nilai = 0; berkas = []; warnai(0); gambarPreview(); pesan('');
        $('ulKomentar').value = ''; $('ulNama').textContent = nama;
        $('ulOverlay').classList.add('show');
    };
    window.tutupUlasan = function () { $('ulOverlay').classList.remove('show'); };

    window.kirimUlasan = async function () {
        if (!nilai) { pesan('Pilih jumlah bintang terlebih dahulu.'); return; }
        var fd = new FormData();
        fd.append('rating', nilai);
        if ($('ulKomentar').value.trim()) fd.append('komentar', $('ulKomentar').value.trim());
        berkas.forEach(function (f) { fd.append('foto[]', f); });

        $('ulKirim').disabled = true; pesan('Mengirim…', true);
        try {
            var r = await fetch('/api/produk/' + produkId + '/ulasan', {
                method: 'POST', credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + TOKEN },
                body: fd
            });
            var d = await r.json().catch(function () { return {}; });
            if (!r.ok) {
                var m = (d.errors && Object.values(d.errors)[0][0]) || d.message || 'Gagal mengirim ulasan.';
                throw new Error(m);
            }
            pesan('Terima kasih! Ulasanmu terkirim dan bisa dilihat mitra.', true);
            setTimeout(function () { tutupUlasan(); if (window.muatPesanan) { window.muatPesanan(window.halamanSekarang || 1); } }, 900);
        } catch (e) { pesan(e.message); }
        $('ulKirim').disabled = false;
    };
})();
</script>
