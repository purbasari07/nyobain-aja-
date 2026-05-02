@extends('layouts.app')

@section('content')

<style>
:root {
    --primary: #435ebe;
    --primary-light: #6ea8fe;
    --primary-dark: #2d4aa8;
    --bg: #f0f4ff;
    --card-bg: #ffffff;
    --text: #1e293b;
    --text-muted: #64748b;
    --border: #e2e8f0;
}
.card-box {
    background: var(--card-bg);
    border-radius: 16px;
    border: 1px solid var(--border);
    overflow: hidden;
}
.mod-table { width: 100%; border-collapse: collapse; }
.mod-table thead th {
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .6px; color: var(--text-muted);
    padding: 11px 16px; background: var(--bg);
    border-bottom: 1px solid var(--border);
}
.mod-table tbody td {
    padding: 13px 16px; font-size: 13px; color: var(--text);
    border-bottom: 1px solid var(--border); vertical-align: middle;
}
.badge-status {
    padding: 4px 12px; border-radius: 20px;
    font-size: 11px; font-weight: 700; display: inline-block;
}
.bs-success { background: #dcfce7; color: #166534; }
.bs-info    { background: #dbeafe; color: #1e40af; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-800 mb-1">Pembayaran</h4>
        <p class="text-muted small mb-0">Riwayat pembayaran yang telah diterima.</p>
    </div>
    @if(in_array(auth()->user()->role, ['admin', 'kasir']))
    <a href="{{ route('payment.create') }}" class="btn btn-primary rounded-pill px-4" style="font-weight:600; font-size:13px;">
        <i class="bi bi-plus-lg me-1"></i> Input Pembayaran Baru
    </a>
    @endif
</div>

<div class="card-box">
    <div style="overflow-x:auto;">
    <table class="mod-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Transaksi</th>
                <th>Metode</th>
                <th>Jumlah Bayar</th>
                <th>Status</th>
                @if(in_array(auth()->user()->role, ['admin', 'kasir']))
                <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
            <tr>
                <td>{{ \Carbon\Carbon::parse($d->payment_date)->format('d M Y') }}</td>
                <td>
                    <div class="fw-bold text-primary">#TRX-{{ $d->transaction_id }}</div>
                    <div class="text-muted small">{{ $d->transaction->booking->user->name ?? '-' }}</div>
                </td>
                <td><span class="badge bg-light text-dark px-3">{{ $d->payment_method }}</span></td>
                <td><span class="fw-bold text-dark">Rp {{ number_format($d->amount_paid, 0, ',', '.') }}</span></td>
                <td>
                    <span class="badge-status bs-success">
                        <i class="bi bi-check-all me-1"></i> {{ $d->payment_status }}
                    </span>
                </td>
                @if(in_array(auth()->user()->role, ['admin', 'kasir']))
                <td>
                    <form action="{{ route('payment.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat pembayaran ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" style="font-size:11px;">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">Belum ada data pembayaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
