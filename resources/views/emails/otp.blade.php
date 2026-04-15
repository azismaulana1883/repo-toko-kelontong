<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol"; background-color: #f8fafc; margin: 0; padding: 0; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f8fafc; padding-bottom: 60px; }
        .main { background-color: #ffffff; margin: 0 auto; width: 100%; max-width: 600px; border-spacing: 0; color: #0f172a; border-radius: 12px; overflow: hidden; margin-top: 40px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
        .content { padding: 40px; }
        .header { background-color: #f8fafc; padding: 30px; text-align: center; border-bottom: 1px solid #e2e8f0; }
        .logo-text { font-size: 24px; font-weight: 800; color: #0f172a; margin: 0; }
        .logo-text span { color: #059669; }
        .title { font-size: 18px; font-weight: 700; margin-bottom: 20px; }
        .desc { font-size: 14px; line-height: 1.6; color: #475569; margin-bottom: 30px; }
        .code-box { background-color: #ecfdf5; border: 1px dashed #34d399; padding: 20px; text-align: center; border-radius: 12px; margin-bottom: 30px; }
        .code-title { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #059669; font-weight: 700; margin-bottom: 10px; }
        .code { font-size: 32px; font-weight: 800; color: #065f46; letter-spacing: 6px; margin: 0; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="main" width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="header">
                    <h1 class="logo-text">Kelontong<span>.</span></h1>
                </td>
            </tr>
            <tr>
                <td class="content">
                    <h2 class="title">Verifikasi Pendaftaran Toko Anda</h2>
                    <p class="desc">
                        Halo!<br><br>
                        Anda baru saja mendaftarkan toko di platform Toko Kelontong. Untuk menyelesaikan proses pendaftaran dan mengaktifkan akun Anda, masukkan kode OTP berikut:
                    </p>
                    <div class="code-box">
                        <div class="code-title">Kode Berakhir Dalam 15 Menit</div>
                        <h1 class="code">{{ $otp }}</h1>
                    </div>
                    <p class="desc">
                        PENTING: Jangan berikan kode ini kepada siapapun, termasuk staf Toko Kelontong, untuk alasan keamanan!
                        <br><br>
                        Terima kasih,<br>
                        Toko Kelontong Team
                    </p>
                </td>
            </tr>
        </table>
        <div class="footer">
            &copy; {{ date('Y') }} Toko Kelontong Nusantara. All rights reserved.
        </div>
    </div>
</body>
</html>
