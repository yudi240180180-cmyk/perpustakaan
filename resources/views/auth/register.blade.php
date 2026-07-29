<!DOCTYPE html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Cache busting meta tags -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>PerpusKu - Daftar Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            background-color: #f8f9fa;
        }
        
        /* Membuat container utama memenuhi layar tanpa overflow horizontal */
        .main-wrapper {
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sisi Kiri: Gambar tetap penuh di layar laptop */
        .bg-image {
            background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=1200');
            background-size: cover;
            background-position: center;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 50%;
        }

        /* Sisi Kanan: Mengimbangi kolom kiri yang di-fixed agar tidak tertutup */
        .form-content-col {
            margin-left: 50%;
        }

        /* Tampilan Responsif: Jika dibuka di HP / Layar Kecil */
        @media (max-width: 767.98px) {
            .bg-image {
                position: relative;
                width: 100%;
                height: 300px;
            }
            .form-content-col {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0 main-wrapper">
        <div class="row g-0">
            
            <div class="col-md-6 d-flex bg-image flex-column justify-content-between p-5 text-white">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50" style="z-index: 1;"></div>
                
                <div class="position-relative" style="z-index: 2;">
                    <h3 class="fw-bold tracking-wide">PerpusKu</h3>
                </div>
                
                <div class="position-relative my-auto" style="z-index: 2;">
                    <h1 class="display-5 fw-bold mb-3">Mulai Petualangan Membacamu.</h1>
                    <p class="lead text-light">Bergabunglah dengan komunitas perpustakaan digital kami dan akses ribuan buku dengan mudah.</p>
                </div>
                
                <div class="position-relative small text-light-50" style="z-index: 2;">
                    &copy; 2026 PerpusKu. Hak Cipta Dilindungi.
                </div>
            </div>

            <div class="col-12 col-md-6 form-content-col d-flex align-items-center justify-content-center py-5">
                <div class="col-10 col-sm-9 col-lg-8 py-4">
                    
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary d-md-none mb-3">PerpusKu</h3>
                        <h2 class="fw-bold text-dark mb-1">Daftar Akun Baru</h2>
                        <p class="text-muted">Lengkapi data di bawah ini untuk membuat akun perpustakaan resmi.</p>
                    </div>
@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/register" method="POST">
...
                    <form action="/register" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-lg fs-6" name="name" placeholder="Masukkan nama lengkap Anda" required value="{{ old('name') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                            <input type="email" class="form-control form-control-lg fs-6" name="email" placeholder="contoh@email.com" required value="{{ old('email') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Jenis Kelamin</label>
                            <select class="form-select form-select-lg fs-6" name="jenis_kelamin" required>
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">No. Telepon</label>
                            <input type="text" 
                                   class="form-control form-control-lg fs-6 @error('no_telepon') is-invalid @enderror" 
                                   id="no_telepon"
                                   name="no_telepon" 
                                   placeholder="Contoh: 0822XXXXXXXX" 
                                   required 
                                   value="{{ old('no_telepon') }}"
                                   inputmode="numeric"
                                   maxlength="20"
                                   pattern="[0-9]{1,20}"
                                   title="Hanya boleh angka, maksimal 20 digit">
                            @error('no_telepon')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-1">Hanya angka, maksimal 20 digit</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Alamat Tempat Tinggal</label>
                            <textarea class="form-control fs-6 @error('alamat') is-invalid @enderror" 
                                      name="alamat" 
                                      rows="3" 
                                      placeholder="Masukkan alamat lengkap sesuai KTP/KTM" 
                                      required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-1">Harus mengandung minimal satu huruf, tidak boleh hanya angka</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Password</label>
                            <input type="password" class="form-control form-control-lg fs-6 @error('password') is-invalid @enderror" 
                                   name="password" 
                                   placeholder="Minimal 8 karakter (angka + huruf)" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-1">Minimal 8 karakter, harus gabungan angka dan huruf (contoh: Password123)</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Konfirmasi Password</label>
                            <input type="password" class="form-control form-control-lg fs-6 @error('password_confirmation') is-invalid @enderror" 
                                   name="password_confirmation" 
                                   placeholder="Ulangi password Anda" 
                                   required>
                            @error('password_confirmation')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm mb-4 fs-6">
                            Daftar Sekarang
                        </button>
                    </form>

                    <p class="text-center text-muted mb-0 small">
                        Sudah punya akun? <a href="/login" class="text-decoration-none fw-bold text-primary">Masuk di sini</a>
                    </p>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Filter No. Telepon - hanya angka yang bisa diketik
        document.getElementById('no_telepon').addEventListener('input', function(e) {
            // Hanya izinkan angka (0-9)
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Batasi maksimal 20 digit
            if (this.value.length > 20) {
                this.value = this.value.slice(0, 20);
            }
        });
        
        // Cegah paste yang mengandung huruf
        document.getElementById('no_telepon').addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const digitsOnly = pastedText.replace(/[^0-9]/g, '').slice(0, 20);
            this.value = digitsOnly;
        });
    </script>
</body>
</html>