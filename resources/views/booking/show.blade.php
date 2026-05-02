@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Detail Booking #{{ $booking->id }}</h4>
                <span class="badge bg-{{ $booking->status == 'selesai' ? 'success' : ($booking->status == 'dikerjakan' ? 'primary' : 'warning') }} px-3 py-2">
                    {{ strtoupper($booking->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Informasi Pemilik</h6>
                        <p class="fw-bold mb-1">{{ $booking->user->name }}</p>
                        <p class="small text-muted mb-0"><i class="bi bi-telephone me-1"></i> {{ $booking->user->customer->no_hp ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Kendaraan</h6>
                        <p class="fw-bold mb-0">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
                        <p class="small text-muted">{{ $booking->vehicle->license_plate }} ({{ $booking->vehicle->color }})</p>
                    </div>
                </div>

                <div class="row mb-4 border-top pt-3">
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Jadwal</h6>
                        <p class="mb-1"><i class="bi bi-calendar-event me-2"></i> {{ $booking->booking_date }}</p>
                        <p><i class="bi bi-clock me-2"></i> {{ $booking->booking_time }} WIB</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Mekanik Terpilih</h6>
                        <p class="fw-bold">{{ $booking->mechanic->name ?? 'Belum Ditugaskan' }}</p>
                    </div>
                </div>

                <div class="mb-4 border-top pt-3">
                    <h6 class="text-muted small text-uppercase">Layanan yang Dipilih</h6>
                    <ul class="list-group list-group-flush">
                        @foreach($booking->services as $svc)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            {{ $svc->nama }}
                            <span class="fw-bold">Rp {{ number_format($svc->harga, 0, ',', '.') }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mb-4 border-top pt-3">
                    <h6 class="text-muted small text-uppercase">Keluhan / Catatan</h6>
                    <div class="p-3 bg-light rounded">
                        {{ $booking->complaint ?? 'Tidak ada catatan.' }}
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('booking.index') }}" class="btn btn-light">Kembali</a>
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'mekanik')
                    <a href="{{ route('booking.edit', $booking->id) }}" class="btn btn-primary px-4">Edit Booking</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
