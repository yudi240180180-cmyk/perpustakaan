<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - PerpusKu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .content {
            padding: 30px;
        }
        .content h2 {
            color: #333;
            margin-top: 0;
        }
        .token-box {
            background-color: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 16px;
            font-weight: bold;
            word-break: break-all;
            color: #667eea;
        }
        .reset-link {
            text-align: center;
            margin: 30px 0;
        }
        .reset-link a {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            font-weight: bold;
        }
        .footer {
            background-color: #f9f9f9;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #eee;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #856404;
            font-size: 14px;
        }
        .info {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
            padding: 12px 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #155724;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🔐 Reset Password</h1>
            <p>Perpustakaan Digital PerpusKu</p>
        </div>

        <div class="content">
            <h2>Halo,</h2>
            <p>Kami menerima permintaan untuk mengubah password akun Anda di sistem perpustakaan. Jika ini bukan permintaan Anda, abaikan email ini.</p>

            <p>Gunakan kode reset di bawah ini untuk mengubah password Anda:</p>

            <div class="token-box">
                {{ $token }}
            </div>

            <div class="info">
                <strong>ℹ️ Informasi Penting:</strong><br>
                Kode ini berlaku selama <strong>1 jam</strong>. Jangan bagikan kode ini kepada siapapun!
            </div>

            <p style="margin-top: 30px;">
                <strong>Cara menggunakan kode reset:</strong><br>
                1. Buka halaman <a href="{{ env('APP_URL') }}/reset-password" style="color: #667eea;">Reset Password</a><br>
                2. Masukkan email Anda<br>
                3. Masukkan kode reset di atas<br>
                4. Masukkan password baru (minimal 8 karakter, gabungan huruf + angka)<br>
                5. Klik "Reset Password"
            </p>

            <div class="warning">
                <strong>⚠️ Keamanan:</strong> Pastikan password baru Anda kuat dan mudah diingat. Jangan pernah membagikan password kepada orang lain.
            </div>

            <p style="margin-top: 30px; color: #777;">
                Jika Anda tidak melakukan permintaan ini, silakan hubungi administrator perpustakaan.<br>
                <strong>Email Anda:</strong> {{ $email }}
            </p>
        </div>

        <div class="footer">
            <p>© 2026 PerpusKu - Sistem Manajemen Perpustakaan Digital<br>
            Email ini dikirim otomatis. Mohon tidak balas email ini.</p>
        </div>
    </div>
</body>
</html>
