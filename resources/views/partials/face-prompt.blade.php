{{-- Popup ajakan aktifkan verifikasi wajah: tampil untuk pembeli yang belum mengaktifkannya. --}}
@auth
    @if (auth()->user()->role === 'pembeli' && ! auth()->user()->wajah_aktif && ! session('wajah_tunda'))
        <div id="fpOverlay" style="position:fixed;inset:0;z-index:9990;background:rgba(31,41,55,.55);backdrop-filter:blur(5px);display:none;align-items:center;justify-content:center;padding:18px;font-family:'Poppins',sans-serif">
            <div style="width:min(420px,100%);background:#fff;border-radius:24px;padding:30px 28px;text-align:center;box-shadow:0 40px 90px -20px rgba(0,0,0,.5)">
                <div style="width:74px;height:74px;margin:0 auto 16px;border-radius:22px;background:linear-gradient(135deg,#800020 0%,#991B1B 100%);color:#fff;display:grid;place-items:center">
                    <i data-lucide="scan-face" style="width:36px;height:36px"></i>
                </div>
                <h3 style="font-size:19px;color:#1F2937;margin-bottom:8px">Aktifkan Verifikasi Wajah?</h3>
                <p style="font-size:12.5px;color:#6B7280;line-height:1.8;margin-bottom:22px">
                    Masuk lebih cepat tanpa mengetik password dan kode email. Cukup pindai wajah. Yang disimpan hanya data angka, bukan fotomu.
                </p>
                <a href="{{ route('pembeli.wajah') }}" style="display:block;background:linear-gradient(135deg,#800020 0%,#991B1B 100%);color:#fff;padding:13px;border-radius:12px;font-size:13px;font-weight:600;text-decoration:none;margin-bottom:10px">Aktifkan Sekarang</a>
                <button type="button" id="fpNanti" style="width:100%;border:0;background:#F0ECE2;color:#1F2937;padding:12px;border-radius:12px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit">Nanti Saja</button>
            </div>
        </div>
        <script>
            (function () {
                var o = document.getElementById('fpOverlay');
                setTimeout(function () { o.style.display = 'flex'; }, 1200);
                document.getElementById('fpNanti').addEventListener('click', function () {
                    o.style.display = 'none';
                    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || @json(csrf_token());
                    fetch(@json(route('pembeli.wajah.tunda')), { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
                });
            })();
        </script>
    @endif
@endauth
