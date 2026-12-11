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
        @if ($product->variants->isEmpty())
        <div class="alert card-cf-accent">Belum ada varian tersedia untuk produk ini.</div>
        @else
        @php
        $firstAvailable = $product->variants->firstWhere('stock', '>', 0);
        $selectedVariantId = old('product_variant_id', $firstAvailable?->id);
        $selectedVariant = $product->variants->firstWhere('id', $selectedVariantId) ?? $firstAvailable;
        @endphp

        <form method="POST" action="{{ route('cart.store') }}">
            @csrf
            <div class="list-group mb-3">
                @foreach ($product->variants as $variant)
                <label class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-cf {{ $variant->stock < 1 ? 'opacity-50' : '' }}"
                    @if ($variant->stock > 0) style="cursor: pointer;" @else style="cursor: not-allowed;" @endif>
                    <div class="d-flex align-items-center">
                        <input class="form-check-input me-3 variant-radio"
                            type="radio"
                            name="product_variant_id"
                            value="{{ $variant->id }}"
                            data-stock="{{ $variant->stock }}"
                            {{ (string) $selectedVariantId === (string) $variant->id ? 'checked' : '' }}
                            {{ $variant->stock < 1 ? 'disabled' : '' }}>
                        <div>
                            <div class="fw-semibold">{{ $variant->size }} · {{ $variant->material }}</div>
                            <small class="opacity-75">
                                {{ $variant->stock > 0 ? 'Stok: ' . $variant->stock : 'Stok habis' }}
                            </small>
                        </div>
                    </div>
                    <div class="fw-bold cf-price">Rp{{ number_format($variant->price, 0, ',', '.') }}</div>
                </label>
                @endforeach
            </div>

            @auth
            @if (auth()->user()->role === 'customer')
            @if ($firstAvailable)
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group" style="width: 145px;">
                    <span class="input-group-text border-cf bg-cf-accent fw-semibold">Qty</span>
                    <input id="qty-input"
                        type="number"
                        name="qty"
                        value="{{ old('qty', 1) }}"
                        min="1"
                        max="{{ $selectedVariant?->stock ?? 1 }}"
                        class="form-control border-cf"
                        required>
                </div>
                <button type="submit" class="btn btn-cf-primary btn-cf-pill">
                    Tambah ke Keranjang
                </button>
            </div>
            @else
            <div class="alert alert-warning mb-0">Semua varian produk ini sedang habis stoknya.</div>
            @endif
            @else
            <p class="small opacity-75 mb-0">Masuk dengan akun customer untuk menambahkan produk ke keranjang.</p>
            @endif
            @else
            <a href="{{ route('login') }}" class="btn btn-cf-primary btn-cf-pill">Masuk untuk Membeli</a>
            @endauth
        </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const qtyInput = document.getElementById('qty-input');
    const variantRadios = document.querySelectorAll('.variant-radio');

    if (qtyInput && variantRadios.length > 0) {
        variantRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                const maxStock = parseInt(radio.dataset.stock || '1', 10);
                qtyInput.max = maxStock;
                if (parseInt(qtyInput.value || '1', 10) > maxStock) {
                    qtyInput.value = maxStock;
                }
            });
        });
    }
</script>
@endpush