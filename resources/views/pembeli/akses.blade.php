<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Pembeli - Mooya</title>
</head>
<body>

    <h1>Akses Pembeli Mooya</h1>

    <a href="/katalog">Kembali ke Katalog</a>

    <hr>

    <button type="button" id="tabLogin">Login</button>
    <button type="button" id="tabRegister">Registrasi</button>

    <p id="message" role="status" aria-live="polite"></p>

    <!-- FORM LOGIN -->
    <section id="loginSection">

        <h2>Login Pembeli</h2>

        <form id="loginForm">

            <div>
                <label for="loginEmail">Email</label>
                <input
                    type="email"
                    id="loginEmail"
                    required
                    autocomplete="email"
                >
            </div>

            <div>
                <label for="loginPassword">Password</label>
                <input
                    type="password"
                    id="loginPassword"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" id="loginButton">
                Login
            </button>

        </form>

    </section>

    <!-- FORM REGISTRASI -->
    <section id="registerSection" hidden>

        <h2>Registrasi Pembeli</h2>

        <form id="registerForm">

            <div>
                <label for="registerName">Nama Lengkap</label>
                <input
                    type="text"
                    id="registerName"
                    maxlength="100"
                    required
                    autocomplete="name"
                >
            </div>

            <div>
                <label for="registerEmail">Email</label>
                <input
                    type="email"
                    id="registerEmail"
                    maxlength="150"
                    required
                    autocomplete="email"
                >
            </div>

            <div>
                <label for="registerPhone">Nomor Telepon</label>
                <input
                    type="tel"
                    id="registerPhone"
                    maxlength="20"
                    autocomplete="tel"
                >
            </div>

            <div>
                <label for="registerPassword">Password</label>
                <input
                    type="password"
                    id="registerPassword"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div>
                <label for="confirmPassword">Konfirmasi Password</label>
                <input
                    type="password"
                    id="confirmPassword"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" id="registerButton">
                Daftar sebagai Pembeli
            </button>

        </form>

    </section>

    <script>
        const API_BASE = '/api';

        const loginSection = document.getElementById('loginSection');
        const registerSection = document.getElementById('registerSection');
        const messageBox = document.getElementById('message');

        // BERPINDAH FORM
        document.getElementById('tabLogin').addEventListener('click', () => {
            loginSection.hidden = false;
            registerSection.hidden = true;
            messageBox.textContent = '';
        });

        document.getElementById('tabRegister').addEventListener('click', () => {
            loginSection.hidden = true;
            registerSection.hidden = false;
            messageBox.textContent = '';
        });

        // MENAMPILKAN PESAN
        function showMessage(message) {
            messageBox.textContent = message;
        }

        // REQUEST API
        async function sendRequest(endpoint, data) {
            const response = await fetch(API_BASE + endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (!response.ok) {
                let errorMessage = result.message || 'Permintaan gagal.';

                if (result.errors) {
                    errorMessage = Object.values(result.errors)
                        .flat()
                        .join(' ');
                }

                throw new Error(errorMessage);
            }

            return result;
        }

        // SIMPAN TOKEN PEMBELI
        function saveBuyerSession(result) {
            if (!result.user || result.user.role !== 'pembeli') {
                throw new Error(
                    'Halaman ini hanya dapat digunakan oleh akun pembeli.'
                );
            }

            if (!result.token) {
                throw new Error('Token autentikasi tidak ditemukan.');
            }

            sessionStorage.setItem('mooya_token', result.token);

            sessionStorage.setItem(
                'mooya_user',
                JSON.stringify(result.user)
            );
        }

        // LOGIN PEMBELI
        document.getElementById('loginForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            const button = document.getElementById('loginButton');

            button.disabled = true;
            showMessage('Sedang memproses login...');

            try {
                const result = await sendRequest('/login', {
                    email: document.getElementById('loginEmail').value.trim(),
                    password: document.getElementById('loginPassword').value
                });

                saveBuyerSession(result);

                const params = new URLSearchParams(window.location.search);
const tujuan = params.get('redirect') || '/katalog';

showMessage('Login berhasil. Mengalihkan...');
window.location.href = tujuan;

            } catch (error) {
                showMessage(error.message);
            } finally {
                button.disabled = false;
            }
        });

        // REGISTRASI PEMBELI
        document.getElementById('registerForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            const button = document.getElementById('registerButton');

            const password = document.getElementById('registerPassword').value;
            const confirmation = document.getElementById('confirmPassword').value;

            if (password !== confirmation) {
                showMessage('Konfirmasi password tidak sama.');
                return;
            }

            button.disabled = true;
            showMessage('Sedang memproses registrasi...');

            try {
                const result = await sendRequest('/register', {
                    name: document.getElementById('registerName').value.trim(),
                    email: document.getElementById('registerEmail').value.trim(),
                    telepon: document.getElementById('registerPhone').value.trim(),
                    password: password,
                    password_confirmation: confirmation,
                    role: 'pembeli'
                });

                saveBuyerSession(result);

                showMessage('Registrasi berhasil. Mengalihkan ke katalog...');

                window.location.href = '/katalog';

            } catch (error) {
                showMessage(error.message);
            } finally {
                button.disabled = false;
            }
        });
    </script>

</body>
</html>
