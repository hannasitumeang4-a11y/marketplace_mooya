
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Mooya</title>
</head>
<body>

    <header>
        <a href="/katalog">← Kembali</a>
        <h1>Belanja Mooya</h1>
    </header>

    <main>
        <h2>Keranjang Belanja</h2>
        <p>Periksa kembali produk yang ingin kamu beli.</p>

        <section>
            <h3 id="cartTitle">Produk dalam Keranjang</h3>
            <div id="cartItems">
                Memuat keranjang...
            </div>
        </section>

        <section>
            <h3>Ringkasan Belanja</h3>

            <p>
                Jumlah produk:
                <strong id="totalProducts">0 item</strong>
            </p>

            <p>
                Total Belanja:
                <strong id="totalPrice">Rp 0</strong>
            </p>
        </section>

        <section>
            <h3>Alamat Pengiriman</h3>

            <form id="checkoutForm">
                <p>
                    <label for="alamat">Alamat lengkap:</label>
                    <br>
                    <textarea
                        id="alamat"
                        name="alamat_pengiriman"
                        rows="4"
                        minlength="10"
                        maxlength="500"
                        required
                        placeholder="Masukkan alamat lengkap penerima..."
                    ></textarea>
                </p>

                <p>
                    <label for="catatan">Catatan (opsional):</label>
                    <br>
                    <textarea
                        id="catatan"
                        name="catatan"
                        rows="3"
                        maxlength="255"
                        placeholder="Tambahkan catatan jika diperlukan..."
                    ></textarea>
                </p>

                <button type="submit" id="checkoutButton">
                    Lanjut Pembayaran
                </button>
            </form>
        </section>

        <p id="message" role="status"></p>
    </main>

    <script>
        const API_URL = window.location.origin + '/api';

        const cartItems = document.getElementById('cartItems');
        const cartTitle = document.getElementById('cartTitle');
        const totalProducts = document.getElementById('totalProducts');
        const totalPrice = document.getElementById('totalPrice');
        const message = document.getElementById('message');
        const checkoutButton = document.getElementById('checkoutButton');

        let currentCart = null;
        let isProcessing = false;

        function getToken() {
            return sessionStorage.getItem('mooya_token');
        }

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(value) || 0);
        }

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        function showMessage(text) {
            message.textContent = text;
        }

        async function apiRequest(url, options = {}) {
            const token = getToken();

            if (!token) {
                window.location.href = '/akses';
                throw new Error('Silakan login terlebih dahulu.');
            }

            const response = await fetch(API_URL + url, {
                ...options,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`,
                    ...(options.headers || {})
                }
            });

            const result = await response.json().catch(() => ({}));

            if (response.status === 401 || response.status === 403) {
                sessionStorage.removeItem('mooya_token');
                sessionStorage.removeItem('mooya_user');
                window.location.href = '/akses';
                throw new Error('Sesi login berakhir. Silakan login kembali.');
            }

            if (!response.ok) {
                throw new Error(
                    result.message || 'Permintaan gagal diproses.'
                );
            }

            return result;
        }

        async function loadCart() {
            cartItems.textContent = 'Memuat keranjang...';

            try {
                const result = await apiRequest('/keranjang');

                currentCart = result.ringkasan || result.data || result;

                renderCart();

            } catch (error) {
                cartItems.textContent = error.message;
                showMessage(error.message);
            }
        }

        function renderCart() {
            const items = currentCart?.items || [];

            cartTitle.textContent =
                `Produk dalam Keranjang (${items.length})`;

            if (items.length === 0) {
                cartItems.innerHTML = `
                    <p>Keranjang belanjamu masih kosong.</p>
                    <p>
                        <a href="/katalog">Mulai Belanja</a>
                    </p>
                `;

                totalProducts.textContent = '0 item';
                totalPrice.textContent = formatRupiah(0);
                checkoutButton.disabled = true;
                return;
            }

            checkoutButton.disabled = false;

            cartItems.innerHTML = items.map(item => `
                <article>
                    <p>📦</p>

                    <h4>${escapeHTML(item.nama)}</h4>

                    <p>
                        Mitra: ${escapeHTML(item.mitra || '-')}
                    </p>

                    <p>
                        ${formatRupiah(item.harga)}
                    </p>

                    <p>
                        <button
                            type="button"
                            onclick="changeQuantity(${Number(item.id)}, ${Number(item.jumlah) - 1})"
                            ${Number(item.jumlah) <= 1 ? '' : ''}
                        >−</button>

                        <strong>${Number(item.jumlah)}</strong>

                        <button
                            type="button"
                            onclick="changeQuantity(${Number(item.id)}, ${Number(item.jumlah) + 1})"
                            ${Number(item.jumlah) >= Number(item.stok) ? 'disabled' : ''}
                        >+</button>
                    </p>

                    <p>
                        Subtotal:
                        <strong>${formatRupiah(item.subtotal)}</strong>
                    </p>

                    <button
                        type="button"
                        onclick="deleteItem(${Number(item.id)})"
                    >
                        Hapus
                    </button>

                    <hr>
                </article>
            `).join('');

            const jumlah = items.reduce(
                (total, item) => total + Number(item.jumlah),
                0
            );

            totalProducts.textContent = `${jumlah} item`;
            totalPrice.textContent = formatRupiah(currentCart.total);
        }

        async function changeQuantity(itemId, quantity) {
            if (isProcessing) return;

            if (quantity <= 0) {
                await deleteItem(itemId);
                return;
            }

            isProcessing = true;
            showMessage('Memperbarui jumlah produk...');

            try {
                await apiRequest(`/keranjang/${itemId}`, {
                    method: 'PUT',
                    body: JSON.stringify({
                        jumlah: quantity
                    })
                });

                showMessage('Jumlah produk berhasil diperbarui.');
                await loadCart();

            } catch (error) {
                showMessage(error.message);
            } finally {
                isProcessing = false;
            }
        }

        async function deleteItem(itemId) {
            if (isProcessing) return;

            const yakin = confirm(
                'Apakah kamu yakin ingin menghapus produk ini?'
            );

            if (!yakin) return;

            isProcessing = true;
            showMessage('Menghapus produk...');

            try {
                await apiRequest(`/keranjang/${itemId}`, {
                    method: 'DELETE'
                });

                showMessage('Produk berhasil dihapus.');
                await loadCart();

            } catch (error) {
                showMessage(error.message);
            } finally {
                isProcessing = false;
            }
        }

        async function loadMidtransScript(snapJsUrl, clientKey) {
            if (window.snap) return;

            const script = document.createElement('script');

            script.src = snapJsUrl;
            script.setAttribute('data-client-key', clientKey);
            script.async = true;

            await new Promise((resolve, reject) => {
                script.onload = resolve;
                script.onerror = () => reject(
                    new Error('Gagal memuat layanan pembayaran Midtrans.')
                );

                document.head.appendChild(script);
            });

            if (!window.snap) {
                throw new Error('Midtrans Snap tidak berhasil dimuat.');
            }
        }

        async function checkout(event) {
            event.preventDefault();

            if (isProcessing) return;

            const items = currentCart?.items || [];

            if (items.length === 0) {
                showMessage('Keranjang masih kosong.');
                return;
            }

            const alamat = document.getElementById('alamat').value.trim();
            const catatan = document.getElementById('catatan').value.trim();

            if (alamat.length < 10) {
                showMessage('Alamat pengiriman minimal 10 karakter.');
                return;
            }

            isProcessing = true;
            checkoutButton.disabled = true;
            checkoutButton.textContent = 'Memproses Checkout...';
            showMessage('Sedang membuat pesanan...');

            try {
                const result = await apiRequest('/checkout', {
                    method: 'POST',
                    body: JSON.stringify({
                        alamat_pengiriman: alamat,
                        catatan: catatan || null
                    })
                });

                if (!result.snap_token) {
                    throw new Error(
                        result.message ||
                        'Pesanan dibuat, tetapi token pembayaran tidak tersedia.'
                    );
                }

                if (!result.snap_js_url || !result.client_key) {
                    throw new Error(
                        'Konfigurasi Midtrans belum tersedia dari server.'
                    );
                }

                await loadMidtransScript(
                    result.snap_js_url,
                    result.client_key
                );

                showMessage('Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');

                window.snap.pay(result.snap_token, {
                    onSuccess: function(paymentResult) {
                        showMessage('Pembayaran berhasil. Terima kasih telah berbelanja di Mooya.');
                        alert('Pembayaran berhasil!');

                        loadCart();
                    },

                    onPending: function(paymentResult) {
                        showMessage('Pembayaran masih menunggu penyelesaian.');
                        alert('Pembayaran masih menunggu. Silakan selesaikan pembayaran sesuai instruksi Midtrans.');

                        loadCart();
                    },

                    onError: function(paymentResult) {
                        showMessage('Pembayaran mengalami kendala. Silakan coba kembali melalui halaman pesanan.');
                        alert('Pembayaran gagal atau mengalami kendala.');
                    },

                    onClose: function() {
                        showMessage(
                            'Popup pembayaran ditutup. Pesanan sudah dibuat dan pembayaran belum dipastikan selesai.'
                        );

                        loadCart();
                    }
                });

            } catch (error) {
                showMessage(error.message);
            } finally {
                isProcessing = false;
                checkoutButton.disabled =
                    !(currentCart?.items?.length > 0);

                checkoutButton.textContent = 'Lanjut Pembayaran';
            }
        }

        document.getElementById('checkoutForm').addEventListener(
            'submit',
            checkout
        );

        loadCart();
    </script>

</body>
</html>
