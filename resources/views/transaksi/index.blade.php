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
.bs-danger  { background: #fee2e2; color: #991b1b; }
.bs-warning { background: #fef3c7; color: #92400e; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-800 mb-1">Transaksi</h4>
        <p class="text-muted small mb-0">Kelola tagihan dan pembayaran customer.</p>
    </div>
    @if(in_array(auth()->user()->role, ['admin', 'kasir']))
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary rounded-pill px-4" style="font-weight:600; font-size:13px;">
        <i class="bi bi-plus-lg me-1"></i> Buat Tagihan Baru
    </a>
    @endif
</div>

<div class="card-box">
    <div style="overflow-x:auto;">
    <table class="mod-table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Customer / Kendaraan</th>
                <th>Total Service</th>
                <th>Sparepart</th>
                <th>Grand Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
            <tr>
                <td><span class="fw-bold text-primary">#TRX-{{ $d->id }}</span></td>
                <td>
                    <div class="fw-bold">{{ $d->booking->user->name ?? 'Unknown' }}</div>
                    <div class="text-muted small">{{ $d->booking->vehicle->brand }} - {{ $d->booking->vehicle->license_plate }}</div>
                </td>
                <td>Rp {{ number_format($d->total_service, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($d->total_sparepart, 0, ',', '.') }}</td>
                <td><span class="fw-bold text-dark">Rp {{ number_format($d->grand_total, 0, ',', '.') }}</span></td>
                <td>
                    <div class="d-flex gap-2">
                        @if($d->payments->count() > 0)
                            <span class="badge bg-light-success text-success" style="font-size:11px;padding:8px;border-radius:20px;">Lunas</span>
                            <a href="{{ route('transaksi.print', $d->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size:11px;" target="_blank">Nota</a>
                        @else
                            @if(auth()->user()->role === 'kasir')
                            <a href="{{ route('payment.create', ['transaction_id' => $d->id]) }}" class="btn btn-sm btn-success rounded-pill px-3" style="font-size:11px;">Bayar Offline</a>
                            @elseif(auth()->user()->role === 'customer')
                            <a href="{{ route('transaksi.pay', $d->id) }}" class="btn btn-sm btn-primary rounded-pill px-3" style="font-size:11px;">Bayar Online</a>
                            @endif
                        @endif
                        <a href="{{ route('transaksi.show', $d->id) }}" class="btn btn-sm btn-light rounded-pill px-3" style="font-size:11px;">Detail</a>
                        @if(auth()->user()->role === 'kasir')
                        <form action="{{ route('transaksi.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" style="font-size:11px;">Hapus</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">Belum ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
