@extends('layouts.admin')
@section('title', 'Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Produk & Varian</h4>
    <a href="{{ route('admin.products.create') }}" class="btn btn-cf-primary">+ Tambah Produk</a>
</div>

<div class="card card-cf">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-cf-accent">
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Varian & Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                         alt="{{ $product->name }}" class="rounded border border-cf" style="width: 48px; height: 48px; object-fit: cover;">
                                @else
                                    <div class="rounded bg-cf-accent d-flex align-items-center justify-content-center small" style="width: 48px; height: 48px;">No Img</div>
                                @endif
                                <span class="fw-semibold">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td class="small">
                            {{ $product->variants->count() }} varian · Total stok: <strong>{{ $product->variants->sum('stock') }}</strong>
                        </td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'badge-cf' : 'bg-secondary' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-cf-outline">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 opacity-75">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection