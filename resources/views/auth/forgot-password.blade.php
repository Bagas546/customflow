<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - CustomFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/customflow.css') }}" rel="stylesheet">
</head>
<body>
<div class="cf-auth-wrapper">
    <div class="cf-auth-card shadow-sm">
        <div class="cf-auth-header">
            <a href="{{ route('home') }}" class="fs-4 fw-bold text-decoration-none" style="color: var(--cf-primary);">CustomFlow</a>
            <p class="small mb-0 mt-1 opacity-75">Reset password kamu</p>
        </div>

        <div class="cf-auth-body">
            <p class="small opacity-75 mb-3">
                Masukkan email yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang password kamu.
            </p>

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

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
                </div>

                <button type="submit" class="btn btn-cf-primary btn-cf-pill w-100">Kirim Tautan Reset</button>
            </form>

            <div class="text-center small mt-4">
                <a href="{{ route('login') }}" class="cf-link">← Kembali ke Login</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>