@extends('layouts.customer')
@section('title', $product->name)

@section('content')
<a href="{{ route('products.index') }}" class="btn btn-sm btn-cf-outline mb-3">← Kembali ke Katalog</a>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card card-cf p-2">
            @if ($product->images->isNotEmpty())
                <img id="main-image" src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                     class="w-100 rounded mb-2" style="height: 320px; object-fit: cover;">
                @if ($product->images->count() > 1)
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach ($product->images as $img)
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                 onclick="document.getElementById('main-image').src = this.src"
                                 class="rounded border border-cf" style="width: 64px; height: 64px; object-fit: cover; cursor: pointer;">
                        @endforeach
                    </div>
                @endif
            @else
                <div class="bg-cf-accent rounded d-flex align-items-center justify-content-center" style="height: 320px;">
                    Belum ada foto
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-7">
        <span class="badge badge-cf mb-2">{{ $product->category->name ?? 'Umum' }}</span>
        <h3 class="fw-bold">{{ $product->name }}</h3>
        <p class="opacity-75">{{ $product->description }}</p>

        <h6 class="fw-bold mt-4 mb-2">Pilihan Varian</h6>
        <div class="list-group mb-3">
            @foreach ($product->variants as $variant)
                <div class="list-group-item d-flex justify-content-between align-items-center border-cf">
                    <div>
                        <div class="fw-semibold">{{ $variant->size }} · {{ $variant->material }}</div>
                        <small class="opacity-75">Stok: {{ $variant->stock }}</small>
                    </div>
                    <div class="fw-bold">Rp{{ number_format($variant->price, 0, ',', '.') }}</div>
                </div>
            @endforeach
        </div>

        <p class="small opacity-75">Tombol "Tambah ke Keranjang" akan kita aktifkan di Tahap 3.</p>
    </div>
</div>
@endsection