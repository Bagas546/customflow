@extends('layouts.customer')
@section('title', 'Katalog Produk')

@section('content')
<div class="card card-cf-accent p-3 mb-4">
    <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-center">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari stiker, poster, banner..." class="form-control">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-cf-primary w-100">Cari</button>
        </div>
    </form>
</div>

<div class="row g-4">
    @forelse ($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card card-cf h-100">
                @if ($product->images->first())
                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                         class="card-img-top" alt="{{ $product->name }}" style="height: 190px; object-fit: cover;">
                @else
                    <div class="bg-cf-accent d-flex align-items-center justify-content-center" style="height: 190px;">
                        <span class="small opacity-75">Belum ada foto</span>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge badge-cf align-self-start mb-2">{{ $product->category->name ?? 'Umum' }}</span>
                    <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                    @php $minPrice = $product->variants->min('price'); @endphp
                    <p class="fw-semibold mb-3">
                        {{ $minPrice !== null ? 'Mulai Rp' . number_format($minPrice, 0, ',', '.') : 'Belum ada harga' }}
                    </p>
                     <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-cf-primary mt-auto">Lihat Detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 opacity-75">Produk tidak ditemukan.</div>
    @endforelse
</div>

<div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection