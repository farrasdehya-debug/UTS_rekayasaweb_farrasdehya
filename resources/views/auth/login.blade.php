<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Lensa Alam Indonesia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(8, 28, 21, 0.92) 0%, rgba(27, 67, 50, 0.88) 100%),
                        url('{{ asset("assets/images/bromo-sunrise.jpg") }}') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
            overflow: hidden;
        }

        .login-header {
            background: #081c15;
            color: #ffffff;
            padding: 2rem 2rem 1.75rem;
            text-align: center;
        }

        .btn-forest {
            background-color: #1b4332;
            border-color: #1b4332;
            color: #ffffff;
            font-weight: 600;
            padding: 0.7rem 1.25rem;
            border-radius: 10px;
        }

        .btn-forest:hover {
            background-color: #2d6a4f;
            border-color: #2d6a4f;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                 style="width: 56px; height: 56px; background: rgba(82, 183, 136, 0.2); color: #52b788;">
                <i class="bi bi-camera2 fs-3"></i>
            </div>
            <h3 class="font-serif fw-bold mb-1">Lensa Alam Admin</h3>
            <p class="small text-white-50 mb-0">Masuk untuk mengelola konten website</p>
        </div>

        <div class="p-4 p-md-4">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email Administrator</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="admin@lensaalam.id"
                               required
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-forest w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                </button>
            </form>

            <div class="bg-light border rounded-3 p-3 small text-muted mb-3">
                <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle me-1 text-success"></i> Akun Demo Administrator:</div>
                <div>Email: <code>admin@lensaalam.id</code></div>
                <div>Password: <code>password123</code></div>
            </div>

            <div class="text-center">
                <a href="{{ route('photos.index') }}" class="text-decoration-none small text-success fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Website Utama
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
