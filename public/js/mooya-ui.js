/* Mooya UI: ikon Lucide otomatis (juga untuk konten yang dirender lewat JavaScript) + animasi muncul. */
(function () {
    function ikon() {
        if (window.lucide && window.lucide.createIcons) {
            window.lucide.createIcons();
        }
    }

    function reveal() {
        var els = document.querySelectorAll('.reveal:not(.in)');
        if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
        var io = new IntersectionObserver(function (list) {
            list.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } });
        }, { threshold: .12 });
        els.forEach(function (e) { io.observe(e); });
    }

    function mulai() {
        ikon();
        reveal();

        // Halaman pembeli merender kartu lewat fetch: pantau DOM dan gambar ulang ikon baru.
        var tunda = null;
        new MutationObserver(function () {
            clearTimeout(tunda);
            tunda = setTimeout(function () { ikon(); reveal(); }, 40);
        }).observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', mulai); } else { mulai(); }
})();
