/**
 * Chat pembeli <-> mitra (polling tiap 3 detik, tanpa websocket/queue).
 * Pembeli bisa memilih pesanan mana yang ingin ditanyakan lewat pop-up (seperti marketplace besar).
 */
(function (w) {
    'use strict';

    function el(tag, cls, text) {
        var e = document.createElement(tag);
        if (cls) { e.className = cls; }
        if (text !== undefined) { e.textContent = text; }
        return e;
    }
    function rp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }
    function jam(iso) { return new Date(iso).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }); }
    function hari(iso) { return new Date(iso).toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }); }
    function status(s) { return String(s || '').replace(/_/g, ' '); }

    function mount(opt) {
        var token = opt.token;
        var root = opt.root;
        var mode = opt.mode || 'page';          // 'page' (dua kolom) | 'widget' (satu kolom)
        var S = { daftar: [], aktif: null, terakhirId: 0, orderPilih: null, tik: 0, ringkasPesanan: {} };

        function api(path, o) {
            o = o || {};
            return fetch('/api/chat' + path, {
                method: o.method || 'GET', credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: o.body ? JSON.stringify(o.body) : undefined
            }).then(function (r) {
                return r.json().catch(function () { return {}; }).then(function (d) {
                    if (!r.ok) { throw new Error(d.message || 'Terjadi kesalahan.'); }
                    return d;
                });
            });
        }

        // ---------- kerangka ----------
        root.innerHTML = '';
        root.classList.add('mc', 'mc-' + mode);
        var kiri = el('div', 'mc-list');
        var kanan = el('div', 'mc-thread');
        root.appendChild(kiri); root.appendChild(kanan);

        var listHead = el('div', 'mc-list-head', 'Chat');
        var listBody = el('div', 'mc-list-body');
        kiri.appendChild(listHead); kiri.appendChild(listBody);

        var thHead = el('div', 'mc-th-head');
        var btnBack = el('button', 'mc-back'); btnBack.type = 'button'; btnBack.innerHTML = '<i data-lucide="chevron-left"></i>';
        var thNama = el('div', 'mc-th-nama', 'Pilih percakapan');
        var btnPesanan = el('button', 'mc-btn-order'); btnPesanan.type = 'button'; btnPesanan.innerHTML = '<i data-lucide="package-search"></i> Pilih Pesanan';
        thHead.appendChild(btnBack); thHead.appendChild(thNama); thHead.appendChild(btnPesanan);
        var msgs = el('div', 'mc-msgs');
        var chip = el('div', 'mc-chip'); chip.hidden = true;
        var form = el('form', 'mc-form');
        var input = el('input'); input.type = 'text'; input.maxLength = 1000; input.placeholder = 'Tulis pesan…'; input.autocomplete = 'off';
        var kirimBtn = el('button', 'mc-send'); kirimBtn.type = 'submit'; kirimBtn.innerHTML = '<i data-lucide="send"></i>';
        form.appendChild(input); form.appendChild(kirimBtn);
        var picker = el('div', 'mc-picker'); picker.hidden = true;
        kanan.appendChild(thHead); kanan.appendChild(msgs); kanan.appendChild(chip); kanan.appendChild(form); kanan.appendChild(picker);

        function tampilan(thread) {
            root.classList.toggle('mc-show-thread', !!thread);
        }
        tampilan(false);
        btnBack.addEventListener('click', function () { S.aktif = null; tampilan(false); muatDaftar(); });

        // ---------- daftar percakapan ----------
        function gambarDaftar() {
            listBody.innerHTML = '';
            if (!S.daftar.length) {
                listBody.appendChild(el('div', 'mc-empty', mode === 'widget'
                    ? 'Belum ada percakapan. Buka halaman produk atau pesananmu lalu tekan "Chat Penjual".'
                    : 'Belum ada pesan masuk dari pembeli.'));
                return;
            }
            S.daftar.forEach(function (c) {
                var row = el('button', 'mc-item' + (S.aktif && S.aktif.id === c.id ? ' on' : '')); row.type = 'button';
                var av = el('div', 'mc-av');
                if (c.foto) { var im = el('img'); im.src = c.foto; im.alt = ''; av.appendChild(im); } else { av.textContent = (c.nama || '?').charAt(0).toUpperCase(); }
                var tx = el('div', 'mc-item-tx');
                tx.appendChild(el('strong', '', c.nama));
                tx.appendChild(el('span', '', c.terakhir));
                row.appendChild(av); row.appendChild(tx);
                if (c.belum_dibaca > 0) { row.appendChild(el('em', 'mc-badge', String(c.belum_dibaca))); }
                row.addEventListener('click', function () { buka(c.id, c.nama); });
                listBody.appendChild(row);
            });
        }

        function kabarBelumDibaca() {
            var n = S.daftar.reduce(function (a, c) { return a + c.belum_dibaca; }, 0);
            document.dispatchEvent(new CustomEvent('mooya:chat-unread', { detail: n }));
        }

        function muatDaftar() {
            return api('').then(function (d) { S.daftar = d; gambarDaftar(); kabarBelumDibaca(); }).catch(function () {});
        }

        // ---------- thread ----------
        function gelembung(p) {
            var b = el('div', 'mc-msg ' + (p.saya ? 'me' : 'them'));
            if (p.order) {
                var o = el('div', 'mc-order');
                o.appendChild(el('b', '', 'Pesanan #' + p.order.order_id));
                o.appendChild(el('span', '', p.order.ringkas));
                o.appendChild(el('small', '', rp(p.order.total) + ' · ' + status(p.order.status)));
                b.appendChild(o);
            }
            b.appendChild(el('div', 'mc-text', p.isi));
            b.appendChild(el('time', '', jam(p.waktu)));
            return b;
        }

        function tambahPesan(list) {
            if (!list.length) { return; }
            var bawah = msgs.scrollHeight - msgs.scrollTop - msgs.clientHeight < 80;
            list.forEach(function (p) {
                var tgl = hari(p.waktu);
                if (S.tglTerakhir !== tgl) { msgs.appendChild(el('div', 'mc-day', tgl)); S.tglTerakhir = tgl; }
                msgs.appendChild(gelembung(p));
                S.terakhirId = Math.max(S.terakhirId, p.id);
            });
            if (bawah || S.terakhirId === list[list.length - 1].id && list.length > 1) { msgs.scrollTop = msgs.scrollHeight; }
        }

        function ambilPesan(awal) {
            if (!S.aktif) { return Promise.resolve(); }
            var id = S.aktif.id;
            return api('/' + id + '/pesan' + (S.terakhirId ? '?setelah=' + S.terakhirId : '')).then(function (list) {
                if (!S.aktif || S.aktif.id !== id) { return; }
                tambahPesan(list);
                if (awal) { msgs.scrollTop = msgs.scrollHeight; }
            }).catch(function () {});
        }

        function buka(id, nama) {
            S.aktif = { id: id, nama: nama }; S.terakhirId = 0; S.tglTerakhir = null; S.orderPilih = null;
            msgs.innerHTML = ''; chip.hidden = true; picker.hidden = true;
            thNama.textContent = nama;
            tampilan(true); gambarDaftar();
            return ambilPesan(true).then(function () { muatDaftar(); input.focus(); });
        }

        // ---------- pilih pesanan (pop-up) ----------
        function setOrder(o) {
            S.orderPilih = o;
            chip.hidden = !o;
            chip.innerHTML = '';
            if (o) {
                chip.appendChild(el('span', '', 'Menanyakan pesanan #' + o.order_id + (o.ringkas ? ' · ' + o.ringkas : '')));
                var x = el('button', ''); x.type = 'button'; x.textContent = '×'; x.setAttribute('aria-label', 'Lepas pesanan');
                x.addEventListener('click', function () { setOrder(null); });
                chip.appendChild(x);
            }
        }

        btnPesanan.addEventListener('click', function () {
            if (!S.aktif) { return; }
            picker.hidden = false; picker.innerHTML = '';
            var head = el('div', 'mc-picker-head');
            head.appendChild(el('strong', '', 'Pilih pesanan yang ingin ditanyakan'));
            var tutup = el('button', ''); tutup.type = 'button'; tutup.textContent = '×';
            tutup.addEventListener('click', function () { picker.hidden = true; });
            head.appendChild(tutup); picker.appendChild(head);
            var body = el('div', 'mc-picker-body', 'Memuat…'); picker.appendChild(body);

            api('/' + S.aktif.id + '/pesanan').then(function (list) {
                body.innerHTML = '';
                if (!list.length) { body.appendChild(el('div', 'mc-empty', 'Belum ada pesanan di toko ini.')); return; }
                list.forEach(function (o) {
                    var k = el('button', 'mc-order-card'); k.type = 'button';
                    k.appendChild(el('b', '', '#' + o.order_id));
                    k.appendChild(el('span', '', o.ringkas));
                    k.appendChild(el('small', '', o.tanggal + ' · ' + rp(o.total) + ' · ' + status(o.status)));
                    k.addEventListener('click', function () { setOrder(o); picker.hidden = true; input.focus(); });
                    body.appendChild(k);
                });
            }).catch(function (e) { body.textContent = e.message; });
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var isi = input.value.trim();
            if (!S.aktif || !isi) { return; }
            kirimBtn.disabled = true;
            api('/' + S.aktif.id + '/pesan', { method: 'POST', body: { isi: isi, order_id: S.orderPilih ? S.orderPilih.order_id : null } })
                .then(function (p) { input.value = ''; setOrder(null); tambahPesan([p]); msgs.scrollTop = msgs.scrollHeight; muatDaftar(); })
                .catch(function (err) { alert(err.message); })
                .then(function () { kirimBtn.disabled = false; });
        });

        // ---------- polling ----------
        setInterval(function () {
            if (root.offsetParent === null && mode === 'widget') { S.tik++; if (S.tik % 3 === 0) { muatDaftar(); } return; }
            ambilPesan(false);
            S.tik++;
            if (S.tik % 3 === 0) { muatDaftar(); }
        }, 3000);

        muatDaftar();

        return {
            muatDaftar: muatDaftar,
            /** Buka percakapan dengan toko (dibuat bila belum ada), opsional dengan pesanan terpilih. */
            bukaToko: function (mitraId, orderKode) {
                return api('/mulai', { method: 'POST', body: { mitra_id: mitraId } }).then(function (c) {
                    return buka(c.id, c.nama).then(function () {
                        if (orderKode) { setOrder({ order_id: orderKode, ringkas: '' }); }
                        return muatDaftar();
                    });
                });
            }
        };
    }

    w.MooyaChat = { mount: mount };
})(window);
