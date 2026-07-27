<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Perpustakaan') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="auth-wrapper">
            <div class="auth-form-panel">
                {{ $slot }}
            </div>
            <div class="auth-visual-panel">
                <div class="auth-visual-content">
                    <i class="bi bi-book-half auth-visual-icon"></i>
                    <h2>Kelola Perpustakaan Lebih Mudah</h2>
                    <p>PerpusKu membantu mengelola koleksi buku, anggota, peminjaman, dan laporan perpustakaan dalam satu sistem terpadu.</p>
                </div>
            </div>
        </div>
    </body>
</html>