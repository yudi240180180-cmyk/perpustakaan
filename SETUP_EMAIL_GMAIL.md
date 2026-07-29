# Setup Email dengan Gmail untuk Fitur Forgot Password

## Langkah-Langkah Setup:

### 1. Aktifkan Gmail App Passwords
- Buka Google Account: https://myaccount.google.com/
- Klik **Security** (Keamanan) di menu kiri
- Aktifkan **2-Step Verification** jika belum aktif
- Cari **App passwords** atau klik di sini: https://myaccount.google.com/apppasswords
- Pilih:
  - Mail
  - Windows Computer (atau device Anda)
- Google akan generate password khusus (16 karakter tanpa spasi)
- **Salin password ini**

### 2. Update File `.env`

Buka file `.env` di root project dan update bagian MAIL:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password-16-karakter
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="PerpusKu - Perpustakaan Digital"
```

**Contoh:**
```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yudi@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
MAIL_FROM_ADDRESS="yudi@gmail.com"
MAIL_FROM_NAME="PerpusKu - Perpustakaan Digital"
```

### 3. Test Email Configuration

Jalankan command:
```bash
php artisan tinker
```

Kemudian di tinker shell:
```php
Mail::raw('Test email dari PerpusKu', function ($message) {
    $message->to('email-tujuan@gmail.com')->subject('Test');
});
```

Jika berhasil akan muncul `=> true`

### 4. Test Forgot Password Flow

1. Buka aplikasi: `http://localhost:8000/login`
2. Klik **Lupa password?**
3. Masukkan email yang terdaftar
4. Cek inbox email (atau spam folder)
5. Klik link atau copy kode dari email
6. Reset password dengan password baru

## ⚠️ PENTING - Keamanan:

**JANGAN PUSH `.env` ke GitHub!** File `.env` sudah di `.gitignore`.

Jika teman mendapat `.env.example`, mereka harus:
1. Copy file menjadi `.env`
2. Update credentials mereka sendiri

## Alternatif Email Provider:

### Menggunakan Mailtrap (untuk development):
```env
MAIL_MAILER=smtp
MAIL_HOST=live.smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=api
MAIL_PASSWORD=your-mailtrap-token
MAIL_FROM_ADDRESS="noreply@perpusku.local"
MAIL_FROM_NAME="PerpusKu"
```

### Menggunakan SendGrid:
```env
MAIL_MAILER=sendgrid
SENDGRID_API_KEY=your-sendgrid-api-key
MAIL_FROM_ADDRESS="noreply@perpusku.com"
MAIL_FROM_NAME="PerpusKu"
```

## Template Email:

File template ada di: `resources/views/emails/reset-password.blade.php`

Anda bisa customize tampilannya sesuai brand.

## Troubleshooting:

### Error: "SMTP Connect Failed"
- Pastikan `MAIL_HOST=smtp.gmail.com`
- Pastikan `MAIL_PORT=587`
- Pastikan 2FA + App Password sudah diaktifkan

### Error: "Invalid login"
- Double-check `MAIL_USERNAME` dan `MAIL_PASSWORD`
- Pastikan tidak ada spasi di awal/akhir
- Coba buat app password baru

### Email tidak dikirim
- Cek file log: `storage/logs/laravel-*.log`
- Gunakan `tail -f storage/logs/laravel-*.log` untuk monitor real-time

## Konfigurasi untuk Production:

Gunakan environment variable di hosting:
```bash
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=production-email@gmail.com
MAIL_PASSWORD=production-app-password
```

Atau gunakan dedicated email service seperti:
- SendGrid
- Mailgun
- AWS SES
- Postmark

Kami rekomendasikan SendGrid atau Mailgun untuk production karena lebih reliable dan punya better deliverability.
