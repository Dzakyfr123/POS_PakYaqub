@extends('layouts.app')
@section('title', 'Produk')
@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="display: flex; align-items: center; gap: 0.5rem; margin: 0;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 16.58A5 5 0 0 0 18 7h-1.26A8 8 0 1 0 4 15.25"/><path d="m11.5 12.5 5 5-5 5"/><path d="m16.5 17.5-5-5-5 5"/></svg>
        Daftar Produk
    </h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        Tambah Produk
    </a>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th style="text-align: right;">Harga</th>
                <th style="text-align: center;">Stok</th>
                <th style="text-align: center; width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td style="font-weight: 600; font-size: 1.05rem;">{{ $product->name }}</td>
                <td style="text-align: right; font-weight: 600; color: var(--primary);">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td style="text-align: center;">
                    <span class="badge {{ $product->stock > 0 ? 'badge-success' : '' }}" style="{{ $product->stock <= 0 ? 'background: var(--danger); color: white;' : '' }}">
                        {{ $product->stock }}
                    </span>
                </td>
                <td>
                    <div style="display: flex; justify-content: center; gap: 0.5rem;">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline" style="padding: 0.35rem 0.75rem; font-size: 0.875rem;">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" style="padding: 0.35rem 0.75rem; font-size: 0.875rem;">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 4rem 1rem; color: var(--text-muted);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem auto; display: block; opacity: 0.5;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    Belum ada produk. Silakan tambahkan produk baru.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1.5rem;">
    {{ $products->links() }}
</div>
@endsection