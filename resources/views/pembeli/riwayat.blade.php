
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Mooya</title>
</head>
<body>

    <header>
        <a href="/katalog">← Kembali ke Katalog</a>
        <h1>Belanja Mooya</h1>
        <a href="/keranjang">Keranjang Belanja</a>
    </header>

    <main>
        <h2>Riwayat Pesanan</h2>
        <p>Lihat transaksi dan status pesanan kamu.</p>

        <div id="pesan" role="status" aria-live="polite"></div>
        <div id="daftar-pesanan">Memuat riwayat pesanan...</div>
        <div id="pagination"></div>
    </main>

    <script>
        const API = '/api';
        const token = sessionStorage.getItem('mooya_token');

        const daftarPesanan = document.getElementById('daftar-pesanan');
        const pesan = document.getElementById('pesan');
        const pagination = document.getElementById('pagination');

        let halamanSekarang = 1;

        if (!token) {
            alert('Silakan login terlebih dahulu.');
            window.location.href = '/akses?redirect=/pesanan';
        }

        function rupiah(nilai) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(nilai || 0));
        }

        function escapeHTML(nilai) {
            return String(nilai ?? '').replace(/[&<>"']/g, function (karakter) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[karakter];
            });
        }

        function tanggal(nilai) {
            if (!nilai) return '-';

            return new Date(nilai).toLocaleString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function namaStatus(status) {
            const daftar = {
                menunggu_pembayaran: 'Menunggu Pembayaran',
                dibayar: 'Sudah Dibayar',
                diproses: 'Sedang Diproses',
                dikirim: 'Sedang Dikirim',
                selesai: 'Selesai',
                dibatalkan: 'Dibatalkan',
                kedaluwarsa: 'Kedaluwarsa'
            };

            return daftar[status] || status || '-';
        }

        function namaStatusPembayaran(status) {
            const daftar = {
                pending: 'Menunggu Pembayaran',
                settlement: 'Berhasil',
                capture: 'Berhasil',
                deny: 'Ditolak',
                cancel: 'Dibatalkan',
                expire: 'Kedaluwarsa',
                failure: 'Gagal',
                refund: 'Dikembalikan',
                partial_refund: 'Dikembalikan Sebagian'
            };

            return daftar[status] || status || '-';
        }

        function tampilPesan(teks) {
            pesan.textContent = teks;
        }

        async function requestAPI(url, method = 'GET', body = null) {
            const opsi = {
                method,
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            };

            if (body !== null) {
                opsi.headers['Content-Type'] = 'application/json';
                opsi.body = JSON.stringify(body);
            }

            const response = await fetch(url, opsi);
            const hasil = await response.json().catch(() => ({}));

            if (response.status === 401) {
                sessionStorage.removeItem('mooya_token');
                sessionStorage.removeItem('mooya_user');

                alert('Sesi login berakhir. Silakan login kembali.');

                window.location.href = '/akses?redirect=/pesanan';

                throw new Error('Sesi login berakhir.');
            }

            if (!response.ok) {
                throw new Error(
                    hasil.message || 'Terjadi kesalahan saat menghubungi server.'
                );
            }

            return hasil;
        }

        function tampilkanPesanan(data) {
            if (!data.length) {
                daftarPesanan.innerHTML = '<p>Belum ada riwayat pesanan.</p>';
                return;
            }

            daftarPesanan.innerHTML = data.map(order => {
                const items = order.items || [];

                const daftarProduk = items.map(item => `
                    <div>
                        <strong>${escapeHTML(item.nama_produk)}</strong>
                        <p>
                            ${rupiah(item.harga)} × ${Number(item.jumlah || 0)}
                        </p>
                        <p>
                            Subtotal:
                            ${rupiah(
                                Number(item.harga || 0) *
                                Number(item.jumlah || 0)
                            )}
                        </p>
                    </div>
                    <hr>
                `).join('');

                const pembayaran = order.pembayaran || {};

                const statusBayar = pembayaran.status
                    ? namaStatusPembayaran(pembayaran.status)
                    : '-';

                const expired = order.expired_at
                    ? new Date(order.expired_at)
                    : null;

                const masihBisaBayar =
                    order.status === 'menunggu_pembayaran' &&
                    expired !== null &&
                    expired.getTime() > Date.now();

                const tombolBayar = masihBisaBayar
                    ? `<button type="button"
                         onclick="bayarPesanan('${escapeHTML(order.order_id)}')">
                         Bayar Sekarang
                       </button>`
                    : '';

                const tombolCek = order.status === 'menunggu_pembayaran'
                    ? `<button type="button"
                         onclick="cekStatus('${escapeHTML(order.order_id)}')">
                         Cek Status Pembayaran
                       </button>`
                    : '';

                return `
                    <article>
                        <hr>

                        <h3>${escapeHTML(order.order_id)}</h3>

                        <p>
                            Tanggal:
                            ${tanggal(order.created_at)}
                        </p>

                        <p>
                            Mitra:
                            ${escapeHTML(order.mitra?.nama_usaha || '-')}
                        </p>

                        <p>
                            Status Pesanan:
                            <strong>${namaStatus(order.status)}</strong>
                        </p>

                        <h4>Produk Pesanan</h4>
                        ${daftarProduk}

                        <p>
                            Total Pesanan:
                            <strong>${rupiah(order.total)}</strong>
                        </p>

                        <p>
                            Alamat Pengiriman:
                            ${escapeHTML(order.alamat_pengiriman || '-')}
                        </p>

                        <p>
                            Status Pembayaran:
                            <strong>${escapeHTML(statusBayar)}</strong>
                        </p>

                        <p>
                            Metode Pembayaran:
                            ${escapeHTML(pembayaran.metode || '-')}
                        </p>

                        <p>
                            Waktu Pembayaran:
                            ${tanggal(pembayaran.waktu_bayar)}
                        </p>

                        ${expired && order.status === 'menunggu_pembayaran'
                            ? `<p>Batas pembayaran: ${tanggal(order.expired_at)}</p>`
                            : ''
                        }

                        ${tombolBayar}
                        ${tombolCek}
                    </article>
                `;
            }).join('');
        }

        async function muatPesanan(halaman = 1) {
            halamanSekarang = halaman;

            daftarPesanan.textContent = 'Memuat riwayat pesanan...';
            pagination.innerHTML = '';

            try {
                const hasil = await requestAPI(
                    `${API}/pesanan?page=${halaman}`
                );

                tampilkanPesanan(hasil.data || []);

                const current = Number(hasil.current_page || 1);
                const last = Number(hasil.last_page || 1);

                if (last > 1) {
                    pagination.innerHTML = `
                        <p>Halaman ${current} dari ${last}</p>

                        <button type="button"
                            ${!hasil.prev_page_url ? 'disabled' : ''}
                            onclick="muatPesanan(${current - 1})">
                            Sebelumnya
                        </button>

                        <button type="button"
                            ${!hasil.next_page_url ? 'disabled' : ''}
                            onclick="muatPesanan(${current + 1})">
                            Selanjutnya
                        </button>
                    `;
                }

            } catch (error) {
                daftarPesanan.textContent = error.message;
            }
        }

        function muatSnap(url, clientKey) {
            return new Promise((resolve, reject) => {
                if (window.snap) {
                    resolve();
                    return;
                }

                const script = document.createElement('script');

                script.src = url;
                script.setAttribute('data-client-key', clientKey);

                script.onload = () => resolve();

                script.onerror = () => reject(
                    new Error('Gagal memuat layanan pembayaran Midtrans.')
                );

                document.head.appendChild(script);
            });
        }

        async function bayarPesanan(orderId) {
            if (!confirm('Lanjutkan pembayaran untuk pesanan ini?')) {
                return;
            }

            try {
                tampilPesan('Menyiapkan pembayaran...');

                const hasil = await requestAPI(
                    `${API}/pesanan/${encodeURIComponent(orderId)}/bayar`,
                    'POST'
                );

                if (
                    !hasil.snap_token ||
                    !hasil.snap_js_url ||
                    !hasil.client_key
                ) {
                    throw new Error(
                        'Informasi pembayaran dari server tidak lengkap.'
                    );
                }

                await muatSnap(
                    hasil.snap_js_url,
                    hasil.client_key
                );

                tampilPesan('');

                window.snap.pay(hasil.snap_token, {
                    onSuccess: async function () {
                        tampilPesan(
                            'Pembayaran berhasil. Memperbarui status...'
                        );

                        await cekStatus(orderId);
                    },

                    onPending: async function () {
                        tampilPesan(
                            'Pembayaran sedang menunggu penyelesaian.'
                        );

                        await cekStatus(orderId);
                    },

                    onError: function () {
                        tampilPesan(
                            'Pembayaran mengalami kendala. Silakan coba kembali.'
                        );
                    },

                    onClose: function () {
                        tampilPesan('Popup pembayaran ditutup.');
                        muatPesanan(halamanSekarang);
                    }
                });

            } catch (error) {
                tampilPesan(error.message);
            }
        }

        async function cekStatus(orderId) {
            try {
                tampilPesan('Memeriksa status pembayaran...');

                const hasil = await requestAPI(
                    `${API}/pesanan/${encodeURIComponent(orderId)}/cek-status`,
                    'POST'
                );

                const statusPesanan = namaStatus(hasil.status);

                const statusPembayaran = namaStatusPembayaran(
                    hasil.pembayaran?.status
                );

                tampilPesan(
                    'Pesanan ' + hasil.order_id +
                    ' | Status pesanan: ' + statusPesanan +
                    ' | Status pembayaran: ' + statusPembayaran
                );

                await muatPesanan(halamanSekarang);

            } catch (error) {
                tampilPesan(error.message);
            }
        }

        if (token) {
            muatPesanan();
        }
    </script>

</body>
</html>
