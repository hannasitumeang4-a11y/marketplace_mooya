<!DOCTYPE html>
<html lang="id">
<body style="margin:0;background:#F4F1E8;font-family:Arial,Helvetica,sans-serif;color:#1F2937;">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 12px;">
    <tr><td align="center">
        <table width="480" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border-radius:20px;overflow:hidden;">
            <tr>
                <td style="background:#800020;background-image:linear-gradient(135deg,#800020 0%,#991B1B 100%);padding:28px 32px;color:#ffffff;">
                    <div style="font-size:22px;font-weight:800;letter-spacing:2px;">MOO<span style="color:#EFE3A8;">YA.</span></div>
                    <div style="font-size:12px;opacity:.8;margin-top:4px;">Marketplace Produk Lokal</div>
                </td>
            </tr>
            <tr>
                <td style="padding:32px;">
                    <p style="margin:0 0 6px;font-size:15px;">Halo, <strong>{{ $user->name }}</strong></p>
                    <p style="margin:0 0 22px;font-size:13px;line-height:1.7;color:#4B5563;">
                        @if ($tujuan === 'daftar')
                            Selamat datang di Mooya! Masukkan kode berikut untuk memverifikasi email dan menyelesaikan pendaftaran.
                        @else
                            Ada permintaan masuk ke akun Mooya kamu. Masukkan kode berikut untuk melanjutkan.
                        @endif
                    </p>
                    <div style="text-align:center;margin:26px 0;">
                        <span style="display:inline-block;background:#F7F5EF;border:1px dashed #D4AF37;border-radius:14px;padding:16px 28px;font-size:34px;font-weight:800;letter-spacing:10px;color:#1F2937;">{{ $kode }}</span>
                    </div>
                    <p style="margin:0 0 6px;font-size:12px;color:#4B5563;">Kode berlaku <strong>{{ $menit }} menit</strong> dan hanya bisa dipakai satu kali.</p>
                    <p style="margin:0;font-size:12px;color:#B42318;">Jangan bagikan kode ini kepada siapa pun, termasuk yang mengaku dari Mooya.</p>
                </td>
            </tr>
            <tr>
                <td style="padding:18px 32px;background:#F8F6F0;font-size:11px;color:#8B8F97;">
                    Bukan kamu yang meminta kode ini? Abaikan email ini; akunmu tetap aman.
                </td>
            </tr>
        </table>
    </td></tr>
</table>
</body>
</html>
