@extends('layouts.app')
@section('title', 'Edit Produk')
@section('content')

<div style="max-width: 600px; margin: 0 auto;">
    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
        <a href="{{ route('products.index') }}" class="btn btn-outline" style="padding: 0.5rem; border-radius: 50%;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <h1 style="margin: 0;">Edit Produk</h1>
    </div>

    <div class="card">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" placeholder="Contoh: Kopi Susu Aren" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" class="form-control" placeholder="Contoh: 15000" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Stok Awal</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="form-control" placeholder="Contoh: 50" required>
            </div>
            
            <hr style="margin: 2rem 0; border: none; border-top: 1px solid var(--border);">
            
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('products.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection