@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('template/mazer/dist/assets/compiled/css/iconly.css') }}">
<style>
    .stats-icon { width: 3rem; height: 3rem; border-radius: .5rem; display: flex; align-items: center; justify-content: center; }
    .stats-icon.purple { background-color: #9694ff; color: #fff; }
    .stats-icon.blue { background-color: #57caeb; color: #fff; }
    .stats-icon.green { background-color: #5ddab4; color: #fff; }
    .stats-icon.red { background-color: #ff7976; color: #fff; }
    .font-extrabold { font-weight: 800; }
</style>
@endsection

@section('content')
<div class="page-heading">
    <h3>Admin Dashboard</h3>
    <p>Ringkasan data operasional bengkel secara menyeluruh.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon purple mb-2"><i class="bi bi-people-fill"></i></div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Customer</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalCustomer }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon blue mb-2"><i class="bi bi-calendar-check-fill"></i></div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Booking</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalBooking }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon green mb-2"><i class="bi bi-cash-stack"></i></div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Pendapatan</h6>
                        <h6 class="font-extrabold mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon red mb-2"><i class="bi bi-receipt"></i></div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Transaksi</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalTransaksi }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4>Grafik Transaksi</h4>
            </div>
            <div class="card-body">
                <div id="chart-profile-visit"></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4>Booking Terbaru</h4>
            </div>
            <div class="card-body">
                @foreach($booking as $b)
                <div class="recent-message d-flex px-4 py-3 border-bottom">
                    <div class="avatar avatar-lg">
                        <i class="bi bi-person-circle fs-2 text-primary"></i>
                    </div>
                    <div class="name ms-4">
                        <h5 class="mb-1">{{ $b->user->name ?? 'Unknown' }}</h5>
                        <h6 class="text-muted mb-0">{{ $b->vehicle->plat ?? '-' }} - {{ ucfirst($b->status) }}</h6>
                    </div>
                </div>
                @endforeach
                <div class="px-4 mt-3">
                    <a href="{{ route('booking.index') }}" class='btn btn-block btn-xl btn-outline-primary font-bold mt-3'>Lihat Semua Booking</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('template/mazer/dist/assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
<script>
    var optionsProfileVisit = {
        annotations: { position: 'back' },
        dataLabels: { enabled: false },
        chart: { type: 'bar', height: 300 },
        fill: { opacity: 1 },
        plotOptions: {},
        series: [{ name: 'Transaksi', data: [9, 20, 30, 20, 10, 20, 30, 20, 10, 20, 30, 20] }],
        colors: '#435ebe',
        xaxis: {
            categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        },
    }
    var chartProfileVisit = new ApexCharts(document.querySelector("#chart-profile-visit"), optionsProfileVisit);
    chartProfileVisit.render();
</script>
@endsection