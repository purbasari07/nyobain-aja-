@extends('layouts.app')

@section('content')
<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3>Owner Dashboard</h3>
        <p>Ringkasan laporan bisnis dan performa bengkel.</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-primary rounded-pill px-4">Lihat Laporan Lengkap</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon purple mb-2"><i class="bi bi-cash-stack"></i></div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Pendapatan</h6>
                        <h6 class="font-extrabold mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon blue mb-2"><i class="bi bi-people-fill"></i></div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Customer</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalCustomer }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon green mb-2"><i class="bi bi-calendar-check-fill"></i></div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Booking</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalBooking }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon red mb-2"><i class="bi bi-receipt-cutoff"></i></div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Transaksi</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalTransaksi }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header border-0 bg-transparent py-3">
                <h4 class="card-title">Transaksi Terbaru (Monitor)</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-lg">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi as $t)
                            <tr>
                                <td class="col-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-md"><i class="bi bi-person-circle"></i></div>
                                        <p class="font-bold ms-3 mb-0">{{ $t->booking->user->name ?? 'N/A' }}</p>
                                    </div>
                                </td>
                                <td class="col-auto">
                                    <p class="mb-0">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</p>
                                </td>
                                <td class="col-auto">
                                    @php $isPaid = $t->payments->count() > 0; @endphp
                                    <span class="badge {{ $isPaid ? 'bg-success' : 'bg-warning' }}">
                                        {{ $isPaid ? 'Lunas' : 'Belum Bayar' }}
                                    </span>
                                </td>
                                <td class="col-auto">
                                    <p class="mb-0 text-muted small">{{ \Carbon\Carbon::parse($t->created_at)->format('d M Y') }}</p>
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
                <h4>Status Perangkat</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-7">
                        <div class="d-flex align-items-center">
                            <svg class="bi text-primary" width="32" height="32" fill="blue" style="width:10px">
                                <use xlink:href="{{ asset('template/mazer/dist/assets/static/images/bootstrap-icons.svg#circle-fill') }}" />
                            </svg>
                            <h5 class="mb-0 ms-3">Sistem Online</h5>
                        </div>
                    </div>
                    <div class="col-5">
                        <h5 class="mb-0 text-end">Active</h5>
                    </div>
                    <div class="col-12 mt-4">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i> Laporan bulanan akan dikirim ke email Owner setiap tanggal 1.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
