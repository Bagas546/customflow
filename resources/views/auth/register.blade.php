<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - CustomFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/customflow.css') }}" rel="stylesheet">
</head>
<body>
<div class="cf-auth-wrapper">
    <div class="cf-auth-card shadow-sm">
        <div class="cf-auth-header">
            <a href="{{ route('home') }}" class="fs-4 fw-bold text-decoration-none" style="color: var(--cf-primary);">CustomFlow</a>
            <p class="small mb-0 mt-1 opacity-75">Buat akun customer baru</p>
        </div>

        <div class="cf-auth-body">
            @if ($errors->any())
                <div class="alert alert-danger small py-2">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama lengkap" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">No. HP / WhatsApp <span class="opacity-50">(opsional)</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xxxxxxxxxx">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-cf-primary btn-cf-pill w-100">Daftar</button>
            </form>

            <div class="text-center small mt-4">
                Sudah punya akun? <a href="{{ route('login') }}" class="cf-link">Masuk</a>
            </div>
            <div class="text-center small mt-2">
                <a href="{{ route('home') }}" class="text-decoration-none opacity-75" style="color: var(--cf-text);">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>