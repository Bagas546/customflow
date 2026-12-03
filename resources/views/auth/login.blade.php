<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - CustomFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/customflow.css') }}" rel="stylesheet">
</head>
<body>
<div class="cf-auth-wrapper">
    <div class="cf-auth-card shadow-sm">
        <div class="cf-auth-header">
            <a href="{{ route('home') }}" class="fs-4 fw-bold text-decoration-none" style="color: var(--cf-primary);">CustomFlow</a>
            <p class="small mb-0 mt-1 opacity-75">Masuk ke akun kamu</p>
        </div>

        <div class="cf-auth-body">
            @if (session('status'))
                <div class="alert card-cf-accent small py-2">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small py-2">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold mb-0">Password</label>
                        <a href="{{ route('password.request') }}" class="small cf-link">Lupa password?</a>
                    </div>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label small">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-cf-primary btn-cf-pill w-100">Masuk</button>
            </form>

            <div class="text-center small mt-4">
                Belum punya akun? <a href="{{ route('register') }}" class="cf-link">Daftar sekarang</a>
            </div>
            <div class="text-center small mt-2">
                <a href="{{ route('home') }}" class="text-decoration-none opacity-75" style="color: var(--cf-text);">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>