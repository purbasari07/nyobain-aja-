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
    --border: #e2e8f0;
}
.form-card {
    background: var(--card-bg);
    border-radius: 16px;
    border: 1px solid var(--border);
    padding: 30px;
    max-width: 800px;
    margin: 0 auto;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}
.form-title {
    font-weight: 800;
    font-size: 24px;
    margin-bottom: 8px;
    color: var(--primary-dark);
}
.form-subtitle {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 24px;
}
.form-group label {
    font-weight: 700;
    font-size: 13px;
    color: var(--text);
    margin-bottom: 8px;
    display: block;
}
.form-control, .form-select {
    border-radius: 10px;
    padding: 10px 15px;
    border: 1px solid var(--border);
    font-size: 14px;
    transition: all 0.2s;
}
.form-control:focus, .form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1);
}
.btn-submit {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px 24px;
    font-weight: 700;
    width: 100%;
    margin-top: 20px;
    transition: transform 0.2s;
}
.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(67, 94, 190, 0.3);
    color: white;
}
</style>

<div class="form-card">
    <div class="form-title">Buat Booking Baru</div>
    <div class="form-subtitle">Silakan isi formulir di bawah ini untuk menjadwalkan service.</div>

    <form action="{{ route('booking.store') }}" method="POST">
        @csrf

        @if(auth()->user()->role === 'mekanik')
        <div class="form-group mb-3">
            <label>Pilih Customer</label>
            <select name="user_id" class="form-select" required>
                <option value="">-- Pilih Customer --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->email }})</option>
                @endforeach
            </select>
            <small class="text-muted">Pilih akun customer yang datang langsung.</small>
        </div>
        @endif

        <div class="form-group mb-3">
            <label>Pilih Kendaraan</label>
            <select name="vehicle_id" class="form-select" required>
                <option value="">-- Pilih Kendaraan --</option>
                @foreach($vehicles as $v)
                    @if(auth()->user()->role !== 'customer' || (isset($v->customer) && $v->customer->user_id == auth()->id()))
                        <option value="{{ $v->id }}">{{ $v->brand }} - {{ $v->license_plate }} ({{ $v->customer->nama ?? '??' }})</option>
                    @endif
                @endforeach
            </select>
            @if(auth()->user()->role === 'customer' && count($vehicles) == 0)
                <small class="text-danger">Anda belum mendaftarkan kendaraan. <a href="{{ route('vehicle.create') }}">Tambah di sini</a></small>
            @endif
        </div>

        {{-- Jika customer belum punya nomor HP --}}
        @if(auth()->user()->role === 'customer' && (!$customer || !$customer->no_hp))
        <div class="form-group mb-3">
            <label>Nomor HP (WhatsApp)</label>
            <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 081234567890" required>
            <small class="text-muted">Kami butuh nomor HP Anda untuk konfirmasi pengerjaan.</small>
        </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Tanggal Booking</label>
                    <input type="date" name="booking_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Waktu</label>
                    <input type="time" name="booking_time" class="form-control" value="{{ date('H:i') }}" required>
                </div>
            </div>
        </div>

        @if(auth()->user()->role === 'customer')
        <div class="form-group mb-3">
            <label>Tipe Kedatangan</label>
            <select name="type" class="form-select" required>
                <option value="online">Online Reservation</option>
                <option value="walk-in">Datang Langsung (Walk-in)</option>
            </select>
        </div>
        @else
        <input type="hidden" name="type" value="walk-in">
        @endif

        <div class="form-group mb-3">
            <label>Pilih Layanan (Services)</label>
            <div class="row px-3 py-2 border rounded-4 bg-light">
                @foreach($services as $s)
                <div class="col-md-6 mb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="services[]" value="{{ $s->id }}" id="svc{{ $s->id }}">
                        <label class="form-check-label pt-1" for="svc{{ $s->id }}" style="font-weight:500;">
                            {{ $s->nama }} <span class="text-primary">(Rp {{ number_format($s->harga, 0, ',', '.') }})</span>
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
            <small class="text-muted mt-1 d-block">Pilih layanan yang diinginkan (bisa dipilih nanti oleh admin).</small>
        </div>

        <div class="form-group mb-3">
            <label>Keluhan / Catatan</label>
            <textarea name="complaint" class="form-control" rows="3" placeholder="Ceritakan masalah kendaraan Anda..."></textarea>
        </div>

        <input type="hidden" name="status" value="pending">

        <button type="submit" class="btn btn-submit">Konfirmasi Booking</button>
        <a href="{{ route('booking.index') }}" class="btn btn-link w-100 mt-2 text-muted" style="text-decoration:none; font-size:13px;">Kembali</a>
    </form>
</div>

@endsection
