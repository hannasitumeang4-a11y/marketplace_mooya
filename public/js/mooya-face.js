/**
 * Verifikasi wajah di browser (face-api.js, gratis, tanpa server AI).
 * Yang dikirim ke server hanya 128 angka (descriptor), BUKAN foto.
 * Anti-foto sederhana: pengguna wajib membuka mulut lebar ATAU berkedip (liveness) sebelum pindaian diterima.
 */
(function (w) {
    'use strict';

    var CDN = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.13';
    var siap = null;
    var stream = null;

    var tidur = function (ms) { return new Promise(function (r) { setTimeout(r, ms); }); };

    function muatSkrip() {
        return new Promise(function (ok, gagal) {
            if (w.faceapi) { return ok(); }
            var s = document.createElement('script');
            s.src = CDN + '/dist/face-api.js';
            s.onload = ok;
            s.onerror = function () { gagal(new Error('Gagal memuat pustaka wajah. Periksa koneksi internet.')); };
            document.head.appendChild(s);
        });
    }

    function siapkan() {
        if (siap) { return siap; }
        siap = muatSkrip().then(function () {
            var m = CDN + '/model/';
            return Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(m),
                faceapi.nets.faceLandmark68Net.loadFromUri(m),
                faceapi.nets.faceRecognitionNet.loadFromUri(m)
            ]);
        }).catch(function (e) { siap = null; throw e; });
        return siap;
    }

    async function nyalakan(video) {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            throw new Error('Kamera tidak tersedia. Gunakan localhost/HTTPS dan browser terbaru.');
        }
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }, audio: false });
        } catch (e) {
            throw new Error('Izin kamera ditolak atau kamera tidak ditemukan.');
        }
        video.srcObject = stream;
        await video.play();
    }

    function matikan(video) {
        if (stream) { stream.getTracks().forEach(function (t) { t.stop(); }); stream = null; }
        if (video) { video.srcObject = null; }
    }

    function opsi() { return new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.5 }); }

    // Untuk memantau kedipan: lebih kecil & tanpa descriptor supaya cukup cepat menangkap kedipan singkat
    function opsiCepat() { return new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.4 }); }

    async function deteksiRingan(video) {
        var h = await faceapi.detectSingleFace(video, opsiCepat()).withFaceLandmarks();
        return h || null;
    }

    async function deteksi(video) {
        var semua = await faceapi.detectAllFaces(video, opsi()).withFaceLandmarks().withFaceDescriptors();
        if (semua.length === 0) { return null; }
        if (semua.length > 1) { throw new Error('Terdeteksi lebih dari satu wajah. Pastikan hanya kamu di depan kamera.'); }
        return semua[0];
    }

    function jarak(a, b) { return Math.hypot(a.x - b.x, a.y - b.y); }

    // Eye Aspect Ratio: turun tajam saat mata menutup
    function ear(p) {
        return (jarak(p[1], p[5]) + jarak(p[2], p[4])) / (2 * jarak(p[0], p[3]));
    }

    // Mouth Aspect Ratio (bibir dalam, titik 60-67): naik tajam saat mulut dibuka
    function marMulut(d) {
        var p = d.landmarks.positions;
        return (jarak(p[61], p[67]) + jarak(p[62], p[66]) + jarak(p[63], p[65])) / (3 * jarak(p[60], p[64]));
    }

    function rasioMata(d) {
        var pts = d.landmarks.positions;
        return (ear(pts.slice(36, 42)) + ear(pts.slice(42, 48))) / 2;
    }

    /** Setelah gerakan terdeteksi: ambil gambar wajah netral (mulut tertutup, mata terbuka) untuk descriptor. */
    async function ambilNetral(video, puncak, mulutDasar) {
        for (var u = 0; u < 12; u++) {
            var akhir = await deteksi(video);
            if (akhir) {
                var mataOk = !puncak || rasioMata(akhir) > puncak * 0.85;
                var mulutOk = marMulut(akhir) < mulutDasar + 0.12;
                if (mataOk && mulutOk) { return Array.from(akhir.descriptor); }
            }
            await tidur(200);
        }
        return null;
    }

    /**
     * Liveness: pengguna harus BUKA MULUT lebar ATAU BERKEDIP (mana yang lebih dulu), lalu kembalikan
     * descriptor wajah (array 128 angka). Ambang RELATIF terhadap keadaan wajah pengguna sendiri, jadi
     * tidak bergantung bentuk mata/mulut, jarak, atau kamera. Foto diam tidak lolos karena tidak ada perubahan.
     * Debug: isi window.MOOYA_DEBUG = true di Console untuk melihat nilai mata & mulut.
     */
    async function pindaiDenganKedip(video, status, batasMs) {
        var t0 = Date.now();
        batasMs = batasMs || 25000;
        status('Lihat ke kamera, lalu buka mulut lebar atau berkedip');

        var puncak = 0;          // rasio mata saat terbuka (rata-rata bergerak)
        var mulutDasar = null;   // rasio mulut saat tertutup
        var bingkai = 0, sepi = 0, mulutBuka = 0;
        var tutup = false, tutupSejak = 0;

        while (Date.now() - t0 < batasMs) {
            var d = await deteksiRingan(video);

            if (!d) {
                if (++sepi > 6) { status('Wajah belum terlihat. Dekatkan wajah dan cukupkan cahaya'); }
                await tidur(15);
                continue;
            }
            sepi = 0;
            bingkai++;
            var e = rasioMata(d);
            var m = marMulut(d);
            if (w.MOOYA_DEBUG) { console.log('mata', e.toFixed(3), 'puncak', puncak.toFixed(3), 'mulut', m.toFixed(3), 'dasar', mulutDasar === null ? '-' : mulutDasar.toFixed(3)); }

            // ---- Pelajari keadaan netral pengguna ----
            if (mulutDasar === null || m < mulutDasar) { mulutDasar = m; }
            else if (m < mulutDasar + 0.12) { mulutDasar = mulutDasar * 0.9 + m * 0.1; }

            // ---- Gerakan 1: buka mulut lebar ----
            if (bingkai >= 6 && m > mulutDasar + 0.22 && m > 0.25) {
                if (++mulutBuka >= 2) {
                    status('Terdeteksi! Tutup mulut dan tahan sebentar…');
                    await tidur(500);
                    var hasil = await ambilNetral(video, puncak, mulutDasar);
                    if (hasil) { return hasil; }
                    mulutBuka = 0;
                }
            } else {
                mulutBuka = 0;
            }

            // ---- Gerakan 2: berkedip ----
            if (!tutup) {
                puncak = puncak === 0 ? e : (e > puncak ? puncak * 0.7 + e * 0.3 : puncak * 0.97 + e * 0.03);
                if (bingkai >= 6 && puncak > 0.15 && e < puncak * 0.75 && (puncak - e) > 0.04) {
                    tutup = true;
                    tutupSejak = Date.now();
                }
            } else if (e > puncak * 0.88) {
                status('Kedipan terdeteksi, tahan sebentar…');
                await tidur(350);
                var hasil2 = await ambilNetral(video, puncak, mulutDasar);
                if (hasil2) { return hasil2; }
                tutup = false;
            } else if (Date.now() - tutupSejak > 2500) {
                tutup = false;
            }

            await tidur(10);
        }
        throw new Error('Gerakan tidak terdeteksi. Hadapkan wajah lurus, cahaya cukup, lalu buka mulut lebar atau berkedip pelan.');
    }

    /** Ambil beberapa sampel wajah (setelah liveness) untuk pendaftaran. */
    async function ambilSampel(video, jumlah, status) {
        var hasil = [];
        var pertama = await pindaiDenganKedip(video, status);
        hasil.push(pertama);

        while (hasil.length < jumlah) {
            status('Sampel ' + (hasil.length + 1) + ' dari ' + jumlah + '. Tetap menghadap kamera');
            await tidur(700);
            var d = await deteksi(video);
            if (d) { hasil.push(Array.from(d.descriptor)); }
        }
        return hasil;
    }

    w.MooyaFace = { siapkan: siapkan, nyalakan: nyalakan, matikan: matikan, pindaiDenganKedip: pindaiDenganKedip, ambilSampel: ambilSampel };
})(window);