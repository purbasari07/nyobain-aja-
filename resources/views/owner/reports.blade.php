@extends('layouts.app')

@section('content')
<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3>Laporan & Analitik Bisnis</h3>
        <p>Pantau performa bengkel, layanan terpopuler, dan inventaris.</p>
    </div>
    <div>
        <a href="{{ route('reports.export', request()->all()) }}" class="btn btn-danger shadow-sm rounded-pill px-4" target="_blank">
            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Export PDF
        </a>
    </div>
</div>

<!-- FILTERS -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('reports.index') }}" method="GET" class="row align-items-end g-3">
            <div class="col-md-3">
                <label class="form-label small fw-bold">Pilih Bulan</label>
                <select name="month" class="form-select border-0 bg-light rounded-pill">
                    <option value="">Semua Bulan</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Pilih Hari</label>
                <select name="day" class="form-select border-0 bg-light rounded-pill">
                    <option value="">Semua Hari</option>
                    @foreach(range(1, 31) as $d)
                        <option value="{{ $d }}" {{ request('day') == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Limit Data</label>
                <select name="limit" class="form-select border-0 bg-light rounded-pill">
                    <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>Top 5</option>
                    <option value="10" {{ request('limit') == 10 ? 'selected' : '' }}>Top 10</option>
                    <option value="20" {{ request('limit') == 20 ? 'selected' : '' }}>Top 20</option>
                </select>
            </div>
            <div class="col-md-5">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 w-100">
                        <i class="bi bi-filter me-2"></i>Terapkan Filter
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-light rounded-pill px-4 w-100">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <!-- Grafik Pendapatan -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="card-title">Tren Pendapatan Bulanan</h4>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Performa Mekanik -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="card-title">Performa Mekanik</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Selesai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mechanicPerformance as $m)
                            <tr>
                                <td>{{ $m->name }}</td>
                                <td><span class="badge bg-primary rounded-pill">{{ $m->total_jobs }} Jobs</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Service Terpopuler -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="card-title">Top 5 Layanan</h4>
            </div>
            <div class="card-body">
                <canvas id="serviceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Sparepart Terlaris -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="card-title">Top 5 Sparepart Terlaris</h4>
            </div>
            <div class="card-body">
                <canvas id="sparepartChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Revenue Chart
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueData->pluck('date_label')) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($revenueData->pluck('total')) !!},
                borderColor: '#435ebe',
                backgroundColor: 'rgba(67, 94, 190, 0.1)',
                fill: true,
                tension: 0.4
            }]
        }
    });

    // 2. Service Chart
    const ctxService = document.getElementById('serviceChart').getContext('2d');
    new Chart(ctxService, {
        type: 'bar',
        data: {
            labels: {!! json_encode($popularServices->pluck('nama')) !!},
            datasets: [{
                label: 'Jumlah Pesanan',
                data: {!! json_encode($popularServices->pluck('total')) !!},
                backgroundColor: '#6ea8fe'
            }]
        }
    });

    // 3. Sparepart Chart
    const ctxSpare = document.getElementById('sparepartChart').getContext('2d');
    new Chart(ctxSpare, {
        type: 'pie',
        data: {
            labels: {!! json_encode($popularSpareparts->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($popularSpareparts->pluck('total_qty')) !!},
                backgroundColor: ['#435ebe', '#6ea8fe', '#2d4aa8', '#a855f7', '#ec4899']
            }]
        }
    });
</script>

@endsection
