<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - CustomFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/customflow.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            {{-- Sidebar Admin --}}
            <aside class="col-md-3 col-lg-2 admin-sidebar d-flex flex-column justify-content-between p-3">
                <div>
                    <div class="pb-3 mb-3 border-bottom border-cf">
                        <a href="{{ route('admin.dashboard') }}" class="fs-5 fw-bold text-decoration-none" style="color: var(--cf-text);">
                            CustomFlow
                        </a>
                        <div class="small opacity-75">Panel Admin</div>
                    </div>

                    <ul class="nav flex-column gap-1">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}"
                               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.categories.index') }}"
                               class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                                Kategori
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}"
                               class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                                Produk & Varian
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="pt-3 mt-4 border-top border-cf">
                    <div class="small fw-semibold text-truncate mb-2">{{ auth()->user()->name }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-cf-outline w-100">Logout</button>
                    </form>
                </div>
            </aside>

            {{-- Konten Utama --}}
            <main class="col-md-9 col-lg-10 p-4">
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>