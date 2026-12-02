<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Wajah - Mooya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/mooya-auth.css">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
</head>
<body>
<nav class="nav">
    <a href="/" class="logo">MOO<span>YA.</span></a>
    <a href="{{ route('pembeli.katalog') }}" class="back"><i data-lucide="arrow-left"></i> Kembali ke Katalog</a>
</nav>

<main class="wrap">
    <div class="box sempit">
        <div class="side center">
            <div class="ico-big"><i data-lucide="scan-face"></i></div>
            <div class="head">
                <h2>Verifikasi Wajah</h2>
                <p>Daftarkan wajahmu sekali, lalu masuk tanpa password dan kode email. Hanya data angka yang disimpan (terenkripsi), bukan foto.</p>
            </div>

            @if (session('success'))<div class="alert ok" style="margin-top:18px">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="alert err" style="margin-top:18px">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

            @if ($aktif)
                <div class="alert ok" style="margin-top:20px"><i data-lucide="shield-check"></i> Verifikasi wajah sedang <strong>aktif</strong> di akunmu.</div>

                <button type="button" class="btn sage" id="btnMulai" style="margin-bottom:10px"><i data-lucide="refresh-cw"></i> Daftarkan Ulang Wajah</button>

                <form method="POST" action="{{ route('pembeli.wajah.hapus') }}" style="text-align:left;margin-top:14px">
                    @csrf @method('DELETE')
                    <div class="fg"><label for="pw">Nonaktifkan: masukkan password</label>
                        <input class="fc" type="password" id="pw" name="password" placeholder="Password akunmu" required autocomplete="current-password"></div>
                    <button class="btn ghost" type="submit"><i data-lucide="trash-2"></i> Nonaktifkan Verifikasi Wajah</button>
                </form>
            @else
                <button type="button" class="btn" id="btnMulai" style="margin-top:20px"><i data-lucide="camera"></i> Mulai Pindai Wajah</button>
            @endif

            <div id="areaKamera" class="hide">
                <div class="cam scan" id="cam"><video id="video" playsinline muted></video></div>
                <div class="camstat" id="camStat">Menyiapkan kamera…</div>
            </div>
            <p class="mute" style="margin-top:16px">Tips: wajah menghadap lurus, cahaya cukup, tanpa masker/kacamata gelap. Kamu akan diminta membuka mulut lebar (atau berkedip) sebagai bukti bahwa ini wajah asli.</p>
        </div>
    </div>
</main>

<script src="/js/mooya-face.js"></script>
<script>
    const $ = (i) => document.getElementById(i);
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const stat = (t, e) => { $('camStat').textContent = t; $('camStat').classList.toggle('err', !!e); };

    $('btnMulai').addEventListener('click', async function () {
        this.disabled = true; $('areaKamera').classList.remove('hide');
        try {
            stat('Memuat pemindai wajah…');
            await MooyaFace.siapkan();
            await MooyaFace.nyalakan($('video'));
            const sampel = await MooyaFace.ambilSampel($('video'), 4, stat);
            stat('Menyimpan…');
            const res = await fetch(@json(route('pembeli.wajah.simpan')), {
                method: 'POST', credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ sampel })
            });
            const d = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error((d.errors && Object.values(d.errors)[0][0]) || d.message || 'Gagal menyimpan.');
            stat('Verifikasi wajah aktif!');
            setTimeout(() => location.href = @json(route('pembeli.katalog')), 1200);
        } catch (e) {
            stat(e.message, true); this.disabled = false;
        } finally { MooyaFace.matikan($('video')); }
    });
</script>
</body>
</html>