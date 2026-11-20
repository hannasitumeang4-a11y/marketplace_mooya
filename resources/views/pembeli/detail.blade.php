<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - Mooya</title>
</head>
<body>

    <header>
        <h1>Mooya</h1>
        <p>Detail Produk</p>
        <a href="/katalog">Kembali ke Katalog</a>
    </header>

    <main>
        <div id="productDetail">
            Memuat detail produk...
        </div>
    </main>

    <script>
        const productSlug = @json($slug);
        const productDetail = document.getElementById('productDetail');

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(value || 0));
        }

        async function loadProductDetail() {
            try {
                const response = await fetch(
                    `/api/produk/${encodeURIComponent(productSlug)}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (response.status === 404) {
                    throw new Error('Produk tidak ditemukan atau sudah tidak tersedia.');
                }

                const product = await response.json();

                if (!response.ok) {
                    throw new Error(
                        product.message || 'Gagal mengambil detail produk.'
                    );
                }

                document.title = `${product.nama} - Mooya`;

                const image = product.foto_utama_url
                    ? `
                        <img
                            src="${escapeHTML(product.foto_utama_url)}"
                            alt="${escapeHTML(product.nama)}"
                            width="250"
                        >
                    `
                    : '<p>Foto produk belum tersedia.</p>';

                const stockMessage = Number(product.stok) > 0
                    ? `Tersedia (${escapeHTML(product.stok)} stok)`
                    : 'Stok habis';

                productDetail.innerHTML = `
                    <article>
                        ${image}

                        <h2>${escapeHTML(product.nama)}</h2>

                        <p>
                            Harga:
                            <strong>${formatRupiah(product.harga)}</strong>
                        </p>

                        <p>
                            Stok:
                            ${stockMessage}
                        </p>

                        <p>
                            Kategori:
                            ${escapeHTML(product.kategori?.nama || '-')}
                        </p>

                        <h3>Deskripsi Produk</h3>
                        <p>
                            ${escapeHTML(product.deskripsi || 'Belum ada deskripsi produk.')}
                        </p>

                        <hr>

                        <h3>Informasi Mitra</h3>

                        <p>
                            Nama usaha:
                            ${escapeHTML(product.mitra?.nama_usaha || '-')}
                        </p>

                        <p>
                            Kategori usaha:
                            ${escapeHTML(product.mitra?.kategori || '-')}
                        </p>

                        <p>
                            Kontak:
                            ${escapeHTML(product.mitra?.kontak || 'Belum tersedia')}
                        </p>

                        <p>
                            Rating:
                            ${
                                product.rating_rata !== null
                                    ? escapeHTML(product.rating_rata)
                                    : 'Belum ada ulasan'
                            }
                        </p>

                        <p>
                            Jumlah ulasan:
                            ${escapeHTML(product.ulasans_count || 0)}
                        </p>
                    </article>
                `;

            } catch (error) {
                console.error(error);

                productDetail.innerHTML = `
                    <p>${escapeHTML(error.message)}</p>
                    <a href="/katalog">Kembali ke Katalog</a>
                `;
            }
        }

        loadProductDetail();
    </script>

</body>
</html>
