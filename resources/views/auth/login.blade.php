<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusKu - Masuk Ke Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
        }
        /* Sisi Kiri: Gambar Background (Disamakan dengan Register) */
        .bg-image {
            background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=1200');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body>

    <div class="container-fluid h-100">
        <div class="row h-100">
            
            <div class="col-md-6 d-none d-md-flex bg-image flex-column justify-content-between p-5 text-white position-relative">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50" style="z-index: 1;"></div>
                
                <div class="position-relative" style="z-index: 2;">
                    <h3 class="fw-bold tracking-wide">PerpusKu</h3>
                </div>
                
                <div class="position-relative" style="z-index: 2; mb-4">
                    <h1 class="display-4 fw-bold mb-3">Selamat Datang Kembali.</h1>
                    <p class="lead text-light">Masuk untuk melanjutkan membaca buku favoritmu dan mengelola peminjaman perpustakaan.</p>
                </div>
                
                <div class="position-relative small text-light" style="z-index: 2;">
                    &copy; 2026 PerpusKu. Hak Cipta Dilindungi.
                </div>
            </div>

            <div class="col-10 col-sm-8 col-md-6 mx-auto d-flex flex-column justify-content-center px-4 px-md-5 py-5">
                
                <div class="mb-4">
                    <h3 class="fw-bold text-primary d-md-none mb-3">PerpusKu</h3>
                    
                    <h2 class="fw-bold text-dark mb-1">Masuk</h2>
                    <p class="text-muted">Masuk untuk mengakses sistem manajemen perpustakaan.</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="/login" method="POST">
                    @csrf  
                     <div class="mb-3">
                        
                        <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <input type="email" class="form-control form-control-lg fs-6" name="email" placeholder="contoh@email.com" required value="{{ old('email') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <input type="password" class="form-control form-control-lg fs-6" name="password" placeholder="Masukkan password Anda" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 small">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold text-primary">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm mb-4 fs-6">
                        Masuk
                    </button>
                </form>

                <p class="text-center text-muted mb-0 small">
                    Belum punya akun? <a href="/register" class="text-decoration-none fw-bold text-primary">Daftar sekarang</a>
                </p>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>