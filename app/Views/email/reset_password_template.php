<!-- app/Views/email/reset_password_template.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sistem Peminjaman Alat</title>
    <style>
        /* Reset & Base */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7fc;
            color: #1e2a3e;
            line-height: 1.5;
        }
        .container {
            max-width: 560px;
            margin: 0 auto;
            padding: 32px 20px;
        }
        /* Card utama */
        .email-card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid #e9edf2;
        }
        /* Header */
        .email-header {
            background-color: #1a4d8c;
            padding: 32px 24px 24px 24px;
            text-align: center;
            color: white;
        }
        .logo-icon {
            font-size: 44px;
            margin-bottom: 12px;
        }
        .email-header h1 {
            margin: 0 0 8px 0;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -0.3px;
        }
        .email-header p {
            margin: 0;
            font-size: 15px;
            opacity: 0.85;
        }
        /* Body */
        .email-body {
            padding: 32px 28px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .greeting strong {
            color: #1a4d8c;
        }
        .message {
            margin-bottom: 28px;
            color: #2c3e50;
        }
        /* Tombol */
        .btn-container {
            text-align: center;
            margin: 32px 0 24px;
        }
        .btn-reset {
            display: inline-block;
            background-color: #1a4d8c;
            color: #ffffff !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            padding: 12px 28px;
            border-radius: 40px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: background 0.2s ease;
            text-align: center;
        }
        .btn-reset:hover {
            background-color: #0f3b6a;
        }
        /* Info box */
        .info-box {
            background-color: #f8fafc;
            border-left: 4px solid #ffae42;
            padding: 16px 20px;
            margin: 28px 0;
            border-radius: 12px;
            font-size: 14px;
        }
        .info-box strong {
            color: #c47a2e;
            display: block;
            margin-bottom: 8px;
        }
        .info-box ul {
            margin: 8px 0 0 0;
            padding-left: 20px;
        }
        .info-box li {
            margin: 6px 0;
        }
        /* Fallback link */
        .fallback-link {
            background-color: #f1f5f9;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            word-break: break-all;
            font-family: monospace;
            margin: 16px 0 24px;
            border: 1px solid #e2e8f0;
            color: #1e293b;
        }
        hr {
            margin: 28px 0 16px;
            border: none;
            border-top: 1px solid #e2e8f0;
        }
        .note {
            font-size: 13px;
            color: #5b6e8c;
            text-align: center;
            margin-top: 8px;
        }
        /* Footer */
        .email-footer {
            background-color: #f9fbfd;
            padding: 20px 28px;
            text-align: center;
            font-size: 12px;
            color: #7c8ba0;
            border-top: 1px solid #e9edf2;
        }
        .email-footer p {
            margin: 6px 0;
        }
        @media (max-width: 600px) {
            .container {
                padding: 16px;
            }
            .email-body {
                padding: 24px 20px;
            }
            .btn-reset {
                display: block;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="email-card">
            <!-- Header -->
            <div class="email-header">
                <div class="logo-icon">🔐</div>
                <h1>Reset Kata Sandi</h1>
                <p>Sistem Peminjaman Alat</p>
            </div>

            <!-- Body -->
            <div class="email-body">
                <div class="greeting">
                    Yth. <strong><?= htmlspecialchars($nama) ?></strong>,
                </div>

                <div class="message">
                    Kami menerima permintaan untuk mereset kata sandi akun Anda. Jika memang Anda yang mengajukan permintaan ini, silakan gunakan tombol di bawah untuk membuat kata sandi baru.
                </div>

                <!-- Tombol reset (tanpa target="_blank" agar tetap aman) -->
                <div class="btn-container">
                    <a href="<?= htmlspecialchars($resetLink) ?>" class="btn-reset" style="color: #ffffff; text-decoration: none;">
                        Reset Kata Sandi
                    </a>
                </div>

                <!-- Informasi keamanan -->
                <div class="info-box">
                    <strong>⚠️ Perhatian Keamanan</strong>
                    <ul>
                        <li>Link reset ini hanya berlaku selama <strong><?= (int)$expiryHour ?> jam</strong>.</li>
                        <li>Jika Anda <strong>tidak</strong> meminta reset kata sandi, abaikan email ini. Tidak ada perubahan pada akun Anda.</li>
                        <li>Jangan pernah membagikan link ini kepada siapa pun, termasuk pihak yang mengaku dari admin.</li>
                    </ul>
                </div>

                <!-- Link alternatif jika tombol tidak bisa diklik -->
                <div style="font-size: 13px; color: #4a5b7a;">
                    Jika tombol di atas tidak berfungsi, salin dan tempel tautan berikut ke peramban (browser) Anda:
                </div>
                <div class="fallback-link">
                    <?= htmlspecialchars($resetLink) ?>
                </div>

                <hr />
                <div class="note">
                    Email ini dikirim secara otomatis oleh sistem. Mohon tidak membalas pesan ini.
                </div>
            </div>

            <!-- Footer -->
            <div class="email-footer">
                <p>&copy; <?= date('Y') ?> Sistem Peminjaman Alat. Seluruh hak cipta dilindungi.</p>
                <p>Email ini dikirim karena ada permintaan reset kata sandi untuk akun yang terdaftar dengan alamat ini.</p>
            </div>
        </div>
    </div>
</body>
</html>