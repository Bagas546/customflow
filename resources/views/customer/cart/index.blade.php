@extends('layouts.customer')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Keranjang Belanja</h3>
        <p class="small opacity-75 mb-0">Periksa varian dan jumlah sebelum melanjutkan ke checkout.</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-sm btn-cf-outline btn-cf-pill">← Lanjut Belanja</a>
</div>

@if ($cartItems->isEmpty())
    <div class="cf-card p-5 text-center">
        <h5 class="fw-bold mb-2">Keranjangmu masih kosong</h5>
        <p class="small opacity-75 mb-3">Yuk pilih produk stiker, poster, banner, atau gantungan kunci di katalog.</p>
        <a href="{{ route('products.index') }}" class="btn btn-cf-primary btn-cf-pill">Lihat Katalog</a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-3">
                @foreach ($cartItems as $item)
                    @php
                        $variant = $item->variant;
                        $product = $variant?->product;
                        $thumb = $product?->images?->first();
                        $lineTotal = ($variant && $product && $product->is_active && ! $product->trashed())
                            ? $variant->price * $item->qty
                            : 0;
                    @endphp
                    <div class="cf-card p-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-3 col-sm-2">
                                <div class="rounded overflow-hidden bg-cf-accent d-flex align-items-center justify-content-center"
                                     style="height: 76px;">
                                    @if ($thumb)
                                        <img src="{{ asset('storage/' . $thumb->image_path) }}"
                                             alt="{{ $product->name }}"
                                             class="w-100 h-100"
                                             style="object-fit: cover;">
                                    @else
                                        <span class="small opacity-75">No Img</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-9 col-sm-5">
                                @if ($product && $product->is_active && ! $product->trashed())
                                    <a href="{{ route('products.show', $product) }}" class="fw-bold text-decoration-none cf-link">
                                        {{ $product->name }}
                                    </a>
                                @else
                                    <div class="fw-bold">{{ $product?->name ?? 'Produk tidak tersedia' }}</div>
                                @endif

                                @if ($variant)
                                    <div class="small opacity-75">{{ $variant->size }} · {{ $variant->material }}</div>
                                    <div class="small cf-price mt-1">Rp{{ number_format($variant->price, 0, ',', '.') }}</div>
                                    <div class="small opacity-75">Stok tersedia: {{ $variant->stock }}</div>
                                @endif

                                @if (! $item->is_available)
                                    <span class="badge text-bg-danger mt-1">
                                        @if (! $variant || ! $product || ! $product->is_active || $product->trashed())
                                            Produk/varian tidak tersedia
                                        @elseif ($variant->stock < 1)
                                            Stok habis
                                        @else
                                            Jumlah melebihi stok ({{ $variant->stock }})
                                        @endif
                                    </span>
                                @endif
                            </div>

                            <div class="col-12 col-sm-5">
                                <div class="d-flex flex-wrap align-items-center justify-content-sm-end gap-2">
                                    @if ($variant && $product && $product->is_active && ! $product->trashed() && $variant->stock > 0)
                                        <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex align-items-center gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number"
                                                   name="qty"
                                                   value="{{ $item->qty }}"
                                                   min="1"
                                                   max="{{ $variant->stock }}"
                                                   class="form-control form-control-sm border-cf"
                                                   style="width: 74px;">
                                            <button type="submit" class="btn btn-sm btn-cf-outline">Ubah</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>

                                @if ($lineTotal > 0)
                                    <div class="text-sm-end mt-2 fw-bold cf-price">
                                        Subtotal: Rp{{ number_format($lineTotal, 0, ',', '.') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="cf-card p-4">
                <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="opacity-75">Total Item</span>
                    <span class="fw-semibold">{{ $totalQty }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-3 border-bottom border-cf">
                    <span class="opacity-75">Subtotal Produk</span>
                    <span class="fw-bold fs-5 cf-price">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                @if ($hasIssue)
                    <div class="alert alert-warning small">
                        Ada item yang stoknya habis/kurang atau sudah tidak aktif. Sesuaikan atau hapus item tersebut sebelum checkout.
                    </div>
                @endif

                <p class="small opacity-75 mb-3">
                    Ongkir flat per wilayah akan dihitung pada halaman Checkout.
                </p>

                <button type="button" class="btn btn-cf-primary btn-cf-pill w-100" disabled>
                    Lanjut ke Checkout (Langkah Berikutnya)
                </button>
            </div>
        </div>
    </div>
@endif
@endsection
