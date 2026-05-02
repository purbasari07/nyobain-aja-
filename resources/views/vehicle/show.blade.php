@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Detail Kendaraan</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-lg mx-auto mb-3" style="width:80px;height:80px;background:var(--bg);border-radius:20px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-car-front-fill text-primary" style="font-size:40px;"></i>
                    </div>
                    <h5 class="fw-bold mb-0">{{ $vehicle->brand }} {{ $vehicle->model }}</h5>
                    <span class="badge bg-light text-dark px-3 py-2 mt-2 border">{{ $vehicle->license_plate }}</span>
                </div>

                <div class="list-group list-group-flush border-top">
                    <div class="list-group-item d-flex justify-content-between px-0 py-3">
                        <span class="text-muted">Pemilik</span>
                        <span class="fw-bold">{{ $vehicle->user->name ?? $vehicle->customer->nama }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-3">
                        <span class="text-muted">Tahun</span>
                        <span class="fw-bold">{{ $vehicle->year }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-3">
                        <span class="text-muted">Warna</span>
                        <span class="fw-bold">{{ $vehicle->color }}</span>
                    </div>
                </div>

                <div class="mt-4 pt-3">
                    <h6 class="text-muted small text-uppercase mb-3">Histori Booking</h6>
                    @forelse($vehicle->bookings as $b)
                    <div class="d-flex align-items-center mb-3 p-3 border rounded-3 bg-light">
                        <div class="me-auto">
                            <div class="fw-bold small">#{{ $b->id }} - {{ $b->booking_date }}</div>
                            <div class="text-muted" style="font-size:11px;">Status: {{ ucfirst($b->status) }}</div>
                        </div>
                        <a href="{{ route('booking.show', $b->id) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                    </div>
                    @empty
                    <p class="text-center text-muted py-3">Belum ada histori booking untuk kendaraan ini.</p>
                    @endforelse
                </div>

                <div class="mt-4 border-top pt-3">
                    <a href="{{ route('vehicle.index') }}" class="btn btn-light">Kembali</a>
                    <a href="{{ route('vehicle.edit', $vehicle->id) }}" class="btn btn-warning px-4">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
