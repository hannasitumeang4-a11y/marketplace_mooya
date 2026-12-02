<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Mooya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/mooya-auth.css">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
</head>
<body>
<nav class="nav"><a href="/" class="logo">MOO<span>YA.</span></a></nav>

<main class="wrap">
    <div class="box sempit">
        <div class="side center">
            <div class="ico-big"><i data-lucide="mail-check"></i></div>
            <div class="head">
                <h2>Cek Emailmu</h2>
                <p>
                    @if ($tujuan === 'daftar') Satu langkah lagi untuk mengaktifkan akun. @else Demi keamanan, konfirmasi bahwa ini benar kamu. @endif
                    Kami mengirim 6 digit kode ke <strong>{{ $email }}</strong>. Berlaku {{ $menit }} menit.
                </p>
            </div>

            @if ($errors->any())<div class="alert err" style="margin-top:18px">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
            @if (session('success'))<div class="alert ok" style="margin-top:18px">{{ session('success') }}</div>@endif

            <form method="POST" action="{{ route('otp.verifikasi') }}" id="formOtp">
                @csrf
                <input type="hidden" name="kode" id="kode">
                <div class="otp" id="kotak">
                    @for ($i = 0; $i < 6; $i++)
                        <input type="text" inputmode="numeric" maxlength="1" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}" aria-label="Digit {{ $i + 1 }}">
                    @endfor
                </div>
                <button class="btn" type="submit">Verifikasi & Masuk <i data-lucide="arrow-right"></i></button>
            </form>

            <div style="margin-top:22px" class="mute">
                Belum menerima kode? Periksa folder spam.<br>
                <form method="POST" action="{{ route('otp.kirim-ulang') }}" style="display:inline">
                    @csrf
                    <button class="link" id="btnUlang" type="submit" data-jeda="{{ $jeda }}">Kirim ulang kode</button>
                </form>
                &nbsp;·&nbsp;
                <form method="POST" action="{{ route('otp.batal') }}" style="display:inline">@csrf<button class="link" type="submit">Ganti akun</button></form>
            </div>
        </div>
    </div>
</main>

<script>
    const kotak = [...document.querySelectorAll('#kotak input')];
    const gabung = () => document.getElementById('kode').value = kotak.map(k => k.value).join('');

    kotak.forEach((el, i) => {
        el.addEventListener('input', () => {
            el.value = el.value.replace(/\D/g, '').slice(-1);
            if (el.value && kotak[i + 1]) kotak[i + 1].focus();
            gabung();
            if (kotak.every(k => k.value)) document.getElementById('formOtp').requestSubmit();
        });
        el.addEventListener('keydown', (e) => { if (e.key === 'Backspace' && !el.value && kotak[i - 1]) kotak[i - 1].focus(); });
        el.addEventListener('paste', (e) => {
            const t = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6);
            if (!t) return; e.preventDefault();
            [...t].forEach((c, j) => kotak[j] && (kotak[j].value = c));
            gabung(); (kotak[Math.min(t.length, 5)]).focus();
            if (t.length === 6) document.getElementById('formOtp').requestSubmit();
        });
    });
    kotak[0].focus();

    // hitung mundur kirim ulang
    const u = document.getElementById('btnUlang'); let s = parseInt(u.dataset.jeda, 10) || 0;
    if (s > 0) { u.disabled = true; const t = setInterval(() => { s--; u.textContent = s > 0 ? 'Kirim ulang dalam ' + s + ' dtk' : 'Kirim ulang kode'; if (s <= 0) { u.disabled = false; clearInterval(t); } }, 1000); u.textContent = 'Kirim ulang dalam ' + s + ' dtk'; }
</script>
</body>
</html>
