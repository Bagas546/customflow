<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CustomFlow')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/customflow.css') }}" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- Navbar Customer --}}
    <nav class="navbar navbar-expand-md customer-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">CustomFlow</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="customerNav">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Katalog</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                    @if (auth()->user()->role === 'customer')
                    @php
                    $cartCount = auth()->user()->cartItems()->sum('qty');
                    @endphp
                    <a href="{{ route('cart.index') }}"
                        class="btn btn-sm {{ request()->routeIs('cart.*') ? 'btn-cf-primary' : 'btn-cf-outline' }} btn-cf-pill">
                        Keranjang
                        @if ($cartCount > 0)
                        <span class="badge rounded-pill bg-light text-dark ms-1">{{ $cartCount }}</span>
                        @endif
                    </a>
                    @endif
                    <span class="badge badge-cf rounded-pill py-2 px-3">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-cf-outline btn-cf-pill">Logout</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-cf-outline btn-cf-pill">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-cf-primary btn-cf-pill">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="container py-4 grow-1">
        @if (session('success'))
        <div class="alert card-cf-accent alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-top border-cf py-3 text-center small opacity-75">
        © {{ date('Y') }} CustomFlow.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>