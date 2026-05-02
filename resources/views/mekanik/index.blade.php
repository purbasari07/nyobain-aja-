@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Mekanik Dashboard</h3>
    <p>Halo, {{ auth()->user()->name }}! Berikut tugas pengerjaan Anda hari ini.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 d-flex justify-content-start">
                        <div class="stats-icon orange mb-2"><i class="bi bi-clock-history"></i></div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="text-muted font-semibold">Tugas Pending</h6>
                        <h6 class="font-extrabold mb-0">{{ $pendingBookings }}</h6>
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
                        <div class="stats-icon blue mb-2"><i class="bi bi-wrench-adjustable"></i></div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="text-muted font-semibold">Sedang Dikerjakan</h6>
                        <h6 class="font-extrabold mb-0">{{ $ongoingBookings }}</h6>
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
                        <div class="stats-icon green mb-2"><i class="bi bi-check-circle-fill"></i></div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="text-muted font-semibold">Selesai Hari Ini</h6>
                        <h6 class="font-extrabold mb-0">{{ $completedToday }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header border-0 bg-transparent py-3">
                <h4 class="card-title">Daftar Pekerjaan (Tugas Saya)</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kendaraan</th>
                                <th>Pelanggan</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myBookings as $b)
                            <tr>
                                <td>
                                    <strong>{{ $b->vehicle->plat ?? '-' }}</strong><br>
                                    <small class="text-muted">{{ $b->vehicle->merk ?? '' }} {{ $b->vehicle->tipe ?? '' }}</small>
                                </td>
                                <td>{{ $b->user->name ?? 'N/A' }}</td>
                                <td>{{ Str::limit($b->complaint, 30) }}</td>
                                <td>
                                    @php
                                        $sc = match(strtolower($b->status)) {
                                            'selesai'   => 'bg-success',
                                            'dikerjakan' => 'bg-warning',
                                            default     => 'bg-info',
                                        };
                                    @endphp
                                    <span class="badge {{ $sc }}">{{ ucfirst($b->status) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('booking.index') }}" class="btn btn-sm btn-outline-primary">
                                        Update Status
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
</div>
@endsection
