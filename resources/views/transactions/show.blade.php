@extends('layouts.app')
@section('title', 'Detail Transaksi #{{ $transaction->id }}')
@section('content')

<div style="max-width: 700px; margin: 0 auto;">
    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
        <a href="{{ route('transactions.index') }}" class="btn btn-outline" style="padding: 0.5rem; border-radius: 50%;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <h1 style="margin: 0;">Detail Transaksi</h1>
    </div>

    {{-- Receipt Card --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        {{-- Header --}}
        <div style="text-align: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px dashed var(--border);">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🧾</div>
            <h2 style="margin: 0 0 0.25rem;">POS App</h2>
            <p style="font-size: 0.875rem; margin: 0;">{{ $transaction->created_at->format('d M Y, H:i') }} WIB</p>
            <div class="badge" style="margin-top: 0.75rem;">#TRX-{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</div>
        </div>

        {{-- Item List --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 1.5rem;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="text-align: left; padding: 0.5rem 0; font-weight: 600; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em;">Produk</th>
                    <th style="text-align: center; padding: 0.5rem 0; font-weight: 600; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em;">Qty</th>
                    <th style="text-align: right; padding: 0.5rem 0; font-weight: 600; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->items as $item)
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.875rem 0;">
                        <div style="font-weight: 600;">{{ $item->product_name }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">{{ 'Rp ' . number_format($item->price, 0, ',', '.') }} / pcs</div>
                    </td>
                    <td style="text-align: center; padding: 0.875rem 0;">
                        <span class="badge">× {{ $item->quantity }}</span>
                    </td>
                    <td style="text-align: right; padding: 0.875rem 0; font-weight: 700;">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Summary --}}
        <div style="background: var(--bg-color); border-radius: var(--radius-md); padding: 1.25rem; border: 1px solid var(--border);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; color: var(--text-muted);">
                <span>Subtotal</span>
                <span style="font-weight: 500; color: var(--text-main);">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; color: var(--text-muted);">
                <span>Uang Bayar</span>
                <span style="font-weight: 500; color: var(--text-main);">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div style="height: 1px; background: var(--border); margin-bottom: 0.75rem;"></div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 700; font-size: 1.125rem;">Total</span>
                <span style="font-weight: 800; font-size: 1.25rem; color: var(--primary);">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.75rem;">
                <span style="font-weight: 600; color: var(--text-muted);">Kembalian</span>
                <span style="font-weight: 700; font-size: 1.1rem; color: var(--secondary);">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Footer --}}
        <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px dashed var(--border); color: var(--text-muted); font-size: 0.875rem;">
            <p>Terima kasih telah berbelanja! 🙏</p>
        </div>
    </div>

    <div style="display: flex; gap: 1rem; justify-content: center;">
        <a href="{{ route('transactions.index') }}" class="btn btn-outline">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Kembali ke Riwayat
        </a>
        <a href="{{ route('cashier.index') }}" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            Transaksi Baru
        </a>
    </div>
</div>

@endsection
