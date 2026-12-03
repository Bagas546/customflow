<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Password - CustomFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/customflow.css') }}" rel="stylesheet">
</head>
<body>
<div class="cf-auth-wrapper">
    <div class="cf-auth-card shadow-sm">
        <div class="cf-auth-header">
            <a href="{{ route('home') }}" class="fs-4 fw-bold text-decoration-none" style="color: var(--cf-primary);">CustomFlow</a>
            <p class="small mb-0 mt-1 opacity-75">Buat password baru</p>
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

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email', request('email')) }}" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
                </div>

                <button type="submit" class="btn btn-cf-primary btn-cf-pill w-100">Simpan Password Baru</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>