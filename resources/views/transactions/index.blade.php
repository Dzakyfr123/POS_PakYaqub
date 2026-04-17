@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="display: flex; align-items: center; gap: 0.5rem; margin: 0;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg>
        Riwayat Transaksi
    </h1>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>Tanggal</th>
                <th style="text-align: right;">Total Transaksi</th>
                <th style="text-align: right;">Uang Bayar</th>
                <th style="text-align: right;">Kembalian</th>
                <th style="text-align: center; width: 100px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr>
                <td style="font-weight: 600; color: var(--text-muted);">#{{ $trx->id }}</td>
                <td>
                    <div style="font-weight: 500;">{{ $trx->created_at->format('d M Y') }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $trx->created_at->format('H:i') }} WIB</div>
                </td>
                <td style="text-align: right; font-weight: 700; color: var(--text-main);">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                <td style="text-align: right; color: var(--text-muted);">Rp {{ number_format($trx->paid_amount, 0, ',', '.') }}</td>
                <td style="text-align: right; color: var(--secondary); font-weight: 600;">Rp {{ number_format($trx->change_amount, 0, ',', '.') }}</td>
                <td style="text-align: center;">
                    <a href="{{ route('transactions.show', $trx) }}" class="btn btn-outline" style="padding: 0.35rem 0.75rem; font-size: 0.875rem;">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 4rem 1rem; color: var(--text-muted);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem auto; display: block; opacity: 0.5;"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                    Belum ada riwayat transaksi.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1.5rem;">
    {{ $transactions->links() }}
</div>

@endsection