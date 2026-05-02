@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Kasir Dashboard</h3>
    <p>Manajemen pembayaran dan transaksi hari ini.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 d-flex justify-content-start">
                        <div class="stats-icon blue mb-2"><i class="bi bi-wallet2"></i></div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="text-muted font-semibold">Total Pendapatan (Hari Ini)</h6>
                        <h6 class="font-extrabold mb-0">Rp {{ number_format($incomeToday, 0, ',', '.') }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 d-flex justify-content-start">
                        <div class="stats-icon orange mb-2"><i class="bi bi-exclamation-circle-fill"></i></div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="text-muted font-semibold">Transaksi Unpaid</h6>
                        <h6 class="font-extrabold mb-0">{{ $unpaidCount }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 d-flex justify-content-start">
                        <div class="stats-icon green mb-2"><i class="bi bi-check-all"></i></div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="text-muted font-semibold">Selesai Dibayar</h6>
                        <h6 class="font-extrabold mb-0">{{ $paidToday }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header border-0 bg-transparent py-3 d-flex justify-content-between align-items-center">
                <h4 class="card-title">Transaksi Perlu Tindakan</h4>
                <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingTransactions as $t)
                            <tr>
                                <td>{{ $t->customer->nama ?? 'N/A' }}</td>
                                <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td><span class="badge bg-warning">Unpaid</span></td>
                                <td>
                                    <a href="{{ route('payment.index') }}" class="btn btn-sm btn-success">
                                        Proses Bayar
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header border-0 bg-transparent py-3">
                <h4>Booking Selesai (Siap Tagih)</h4>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach($completedBookings as $b)
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <div>
                            <h6 class="mb-0">{{ $b->user->name ?? 'N/A' }}</h6>
                            <small class="text-muted">{{ $b->vehicle->plat ?? '-' }}</small>
                        </div>
                        <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-outline-info">Buat Tagihan</a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
