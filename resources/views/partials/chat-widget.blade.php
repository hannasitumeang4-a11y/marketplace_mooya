{{-- Widget chat pembeli (tombol melayang). Buka percakapan dari mana saja: bukaChat(mitraId, 'KODE-PESANAN') --}}
@auth
    @if (auth()->user()->role === 'pembeli')
        <link rel="stylesheet" href="/css/mooya-chat.css">
        <style>
            .mcw-fab{position:fixed;right:22px;bottom:22px;z-index:9000;width:58px;height:58px;border-radius:50%;border:0;cursor:pointer;color:#fff;background:linear-gradient(135deg,#800020,#991B1B);box-shadow:0 18px 34px -10px rgba(128,0,32,.7);display:grid;place-items:center}
            .mcw-fab svg{width:26px;height:26px}
            .mcw-fab em{position:absolute;top:-4px;right:-4px;background:#D4AF37;color:#1F2937;font-style:normal;font-size:11px;font-weight:800;min-width:22px;height:22px;border-radius:11px;display:none;place-items:center;padding:0 6px;border:2px solid #fff}
            .mcw-panel{position:fixed;right:22px;bottom:92px;z-index:9000;width:min(400px,calc(100vw - 24px));height:min(560px,calc(100vh - 120px));display:none;border-radius:20px;overflow:hidden;box-shadow:0 30px 70px -16px rgba(31,41,55,.45)}
            .mcw-panel.show{display:block}
            .mcw-panel .mc{border-radius:20px}
        </style>
        <button type="button" class="mcw-fab" id="mcwFab" aria-label="Buka chat"><i data-lucide="message-circle"></i><em id="mcwBadge">0</em></button>
        <div class="mcw-panel" id="mcwPanel"><div id="mcwRoot" style="height:100%"></div></div>
        <script src="/js/mooya-chat.js"></script>
        <script>
            (function () {
                var token = @json(session('mooya_token')) || sessionStorage.getItem('mooya_token');
                var panel = document.getElementById('mcwPanel'), badge = document.getElementById('mcwBadge');
                var kontrol = MooyaChat.mount({ root: document.getElementById('mcwRoot'), token: token, mode: 'widget' });

                function buka() { panel.classList.add('show'); kontrol.muatDaftar(); }
                document.getElementById('mcwFab').addEventListener('click', function () { panel.classList.toggle('show'); if (panel.classList.contains('show')) kontrol.muatDaftar(); });
                document.addEventListener('mooya:chat-unread', function (e) {
                    badge.textContent = e.detail; badge.style.display = e.detail > 0 ? 'grid' : 'none';
                });
                window.bukaChat = function (mitraId, orderKode) {
                    if (!mitraId) { return; }
                    buka();
                    kontrol.bukaToko(mitraId, orderKode || null).catch(function (e) { alert(e.message); });
                };
                window.toggleChat = function () { panel.classList.toggle('show'); if (panel.classList.contains('show')) kontrol.muatDaftar(); };
            })();
        </script>
    @endif
@endauth
