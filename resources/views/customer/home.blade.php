@extends('layouts.customer')
@section('title', 'Beranda - CustomFlow')

@section('content')
{{-- Hero Banner --}}
<section class="cf-hero mb-4">
    <h1 class="fw-bold mb-2">Stiker, poster, banner, dan gantungan kunci</h1>
    <p class="mb-3">Beli yang sudah jadi, atau kirim idemu untuk dibuatkan desain.</p>
    <div class="d-flex flex-wrap gap-2">
        <a href="#katalog" class="btn btn-cf-primary btn-cf-pill">Lihat Katalog</a>
        @auth
            <a href="{{ route('products.index') }}" class="btn btn-cf-outline btn-cf-pill">Request Desain</a>
        @else
            <button type="button" class="btn btn-cf-outline btn-cf-pill" data-bs-toggle="modal" data-bs-target="#loginPromptModal">
                Request Desain
            </button>
        @endauth
    </div>
</section>

{{-- Preview Katalog --}}
<section id="katalog">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <input id="cari-produk" type="search" class="form-control cf-search flex-grow-1" style="min-width: 220px; max-width: 380px;" placeholder="Cari produk...">
        <button type="button" class="cf-chip active" data-kat="semua">Semua</button>
        @foreach ($categories as $cat)
            <button type="button" class="cf-chip" data-kat="{{ $cat->slug }}">{{ $cat->name }}</button>
        @endforeach
    </div>

    <div class="row g-3" id="daftar-produk">
        @forelse ($latestProducts as $product)
            @php
                $minPrice = $product->variants->min('price');
                $catSlug = $product->category->slug ?? 'umum';
                $catName = $product->category->name ?? 'Umum';
            @endphp
            <div class="col-sm-6 col-md-4 col-lg-3 item-produk"
                 data-nama="{{ strtolower($product->name) }}"
                 data-kat="{{ $catSlug }}">
                <article class="cf-card h-100 d-flex flex-column">
                    <div class="cf-card-thumb">
                        @if ($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}">
                        @else
                            <span class="small opacity-75">Belum ada foto</span>
                        @endif
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <span class="badge badge-cf rounded-pill align-self-start mb-2">{{ $catName }}</span>
                        <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                        <p class="cf-price mb-3">
                            {{ $minPrice !== null ? 'Mulai Rp' . number_format($minPrice, 0, ',', '.') : 'Belum ada harga' }}
                        </p>

                        @auth
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-cf-primary btn-cf-pill mt-auto">
                                Beli
                            </a>
                        @else
                            <button type="button" class="btn btn-sm btn-cf-primary btn-cf-pill mt-auto"
                                    data-bs-toggle="modal" data-bs-target="#loginPromptModal">
                                Beli
                            </button>
                        @endauth
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12 text-center py-4 opacity-75">Belum ada produk.</div>
        @endforelse
    </div>

    <p id="pesan-kosong" class="text-center py-4 opacity-75 d-none">Produk tidak ditemukan.</p>

    {{-- Efek Blur untuk Tamu, Tombol Lihat Semua untuk User Login --}}
    @guest
        <div class="cf-lock-wrapper">
            <div class="row g-3 cf-lock-blur" aria-hidden="true">
                @foreach (['Stiker', 'Poster', 'Banner', 'Gantungan Kunci'] as $dummy)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="cf-card">
                            <div class="cf-card-thumb"><span class="small opacity-50">{{ $dummy }}</span></div>
                            <div class="p-3">
                                <h6 class="fw-bold mb-1">Produk lainnya</h6>
                                <p class="cf-price mb-0">Rp ••••••</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="cf-lock-overlay">
                <div class="cf-lock-box shadow-sm">
                    <h5 class="fw-bold mb-1">Masih ada produk lainnya</h5>
                    <p class="small mb-3">Masuk atau daftar untuk melihat semua katalog.</p>
                    <button type="button" class="btn btn-cf-primary btn-cf-pill" data-bs-toggle="modal" data-bs-target="#loginPromptModal">
                        Masuk untuk melihat semua
                    </button>
                </div>
            </div>
        </div>
    @else
        <div class="text-center mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-cf-outline btn-cf-pill">Lihat Semua Katalog →</a>
        </div>
    @endguest
</section>

{{-- Modal Ajakan Masuk / Daftar (untuk Tamu) --}}
@guest
<div class="modal fade" id="loginPromptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center p-4" style="border-radius: 16px; border: 1px solid var(--cf-secondary);">
            <h5 class="fw-bold mb-2">Masuk dulu, ya</h5>
            <p class="small mb-4">Untuk membeli atau request desain, kamu perlu punya akun.</p>
            <div class="d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-sm btn-cf-outline btn-cf-pill" data-bs-dismiss="modal">Nanti saja</button>
                <a href="{{ route('login') }}" class="btn btn-sm btn-cf-primary btn-cf-pill">Masuk</a>
            </div>
            <div class="mt-3 small">
                Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold" style="color: var(--cf-primary);">Daftar</a>
            </div>
        </div>
    </div>
</div>
@endguest
@endsection

@push('scripts')
<script>
    const inputCari = document.getElementById('cari-produk');
    const chips = document.querySelectorAll('.cf-chip');
    const items = document.querySelectorAll('.item-produk');
    const pesanKosong = document.getElementById('pesan-kosong');
    let kategoriAktif = 'semua';

    function filterProduk() {
        const keyword = inputCari.value.trim().toLowerCase();
        let tampil = 0;

        items.forEach(item => {
            const cocokKat = kategoriAktif === 'semua' || item.dataset.kat === kategoriAktif;
            const cocokNama = item.dataset.nama.includes(keyword);
            const show = cocokKat && cocokNama;
            item.classList.toggle('d-none', !show);
            if (show) tampil++;
        });

        pesanKosong.classList.toggle('d-none', tampil > 0 || items.length === 0);
    }

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            kategoriAktif = chip.dataset.kat;
            chips.forEach(c => c.classList.toggle('active', c === chip));
            filterProduk();
        });
    });

    inputCari.addEventListener('input', filterProduk);
</script>
@endpush