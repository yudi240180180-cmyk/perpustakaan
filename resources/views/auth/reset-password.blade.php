<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusKu - Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reset-password-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 450px;
            width: 100%;
        }

        .reset-password-container h2 {
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .reset-password-container .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 12px 15px;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-reset {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: bold;
            color: white;
            width: 100%;
            margin-top: 20px;
            transition: transform 0.2s;
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            color: white;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .form-label {
            color: #333;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .info-text {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 12px 15px;
            border-radius: 4px;
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
        }

        .requirements {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px 15px;
            border-radius: 4px;
            font-size: 13px;
            color: #856404;
            margin-top: 15px;
        }

        .requirements ul {
            margin: 8px 0 0 0;
            padding-left: 20px;
        }

        .requirements li {
            margin: 4px 0;
        }
    </style>
</head>
<body>
    <div class="reset-password-container">
        <h2>🔑 Reset Password</h2>
        <p class="subtitle">Buat password baru untuk akun Anda</p>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="info-text">
            <i class="bi bi-info-circle"></i>
            Pastikan password baru Anda aman dan mudah diingat.
        </div>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       name="email" 
                       placeholder="Masukkan email Anda"
                       value="{{ old('email') }}"
                       required>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Reset</label>
                <input type="text" 
                       class="form-control @error('token') is-invalid @enderror" 
                       name="token" 
                       placeholder="Masukkan kode reset dari email"
                       value="{{ old('token', $token) }}"
                       required>
                @error('token')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       name="password" 
                       placeholder="Masukkan password baru"
                       required>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" 
                       class="form-control @error('password_confirmation') is-invalid @enderror" 
                       name="password_confirmation" 
                       placeholder="Ulangi password baru"
                       required>
                @error('password_confirmation')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="requirements">
                <strong>Persyaratan Password:</strong>
                <ul>
                    <li>✓ Minimal 8 karakter</li>
                    <li>✓ Mengandung huruf (A-Z, a-z)</li>
                    <li>✓ Mengandung angka (0-9)</li>
                </ul>
            </div>

            <button type="submit" class="btn btn-reset">
                Reset Password
            </button>
        </form>

        <div class="back-link">
            <p><a href="{{ route('login') }}">← Kembali ke login</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
