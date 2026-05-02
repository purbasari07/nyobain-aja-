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
    <div class="form-title">Edit Booking</div>
    <div class="form-subtitle">Update informasi jadwal atau status booking #{{ $booking->id }}.</div>

    <form action="{{ route('booking.update', $booking->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if(auth()->user()->role === 'kasir')
        <div class="form-group mb-3">
            <label>Customer</label>
            <select name="user_id" class="form-select" required>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ $booking->user_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>Kendaraan</label>
            <select name="vehicle_id" class="form-select" required>
                @foreach($vehicles as $v)
                    <option value="{{ $v->id }}" {{ $booking->vehicle_id == $v->id ? 'selected' : '' }}>
                        {{ $v->brand }} - {{ $v->license_plate }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Tanggal Booking</label>
                    <input type="date" name="booking_date" class="form-control" value="{{ $booking->booking_date }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Jam Booking</label>
                    <input type="time" name="booking_time" class="form-control" value="{{ $booking->booking_time }}" required>
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <label>Tugaskan Mekanik</label>
            <select name="mechanic_id" class="form-select">
                <option value="">-- Pilih Mekanik --</option>
                @foreach($mechanics as $m)
                    <option value="{{ $m->id }}" {{ $booking->mechanic_id == $m->id ? 'selected' : '' }}>
                        {{ $m->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="dikerjakan" {{ $booking->status == 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                <option value="selesai" {{ $booking->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="batal" {{ $booking->status == 'batal' ? 'selected' : '' }}>Batal</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label>Pilih Layanan (Services)</label>
            <div class="row px-3 py-2 border rounded-4 bg-light">
                @foreach($services as $s)
                <div class="col-md-6 mb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="services[]" value="{{ $s->id }}" id="svc{{ $s->id }}"
                            {{ $booking->services->contains($s->id) ? 'checked' : '' }}>
                        <label class="form-check-label" for="svc{{ $s->id }}" style="font-weight:500;">
                            {{ $s->nama }} <span class="text-primary">(Rp {{ number_format($s->harga, 0, ',', '.') }})</span>
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
            <small class="text-muted mt-1 d-block">Pilih satu atau lebih layanan yang diperlukan.</small>
        </div>

        <div class="form-group mb-3">
            <label>Hasil Inspeksi & Saran Mekanik</label>
            <textarea name="inspection_notes" class="form-control" rows="3" placeholder="Tuliskan hasil pengecekan kendaraan di sini...">{{ $booking->inspection_notes }}</textarea>
            <small class="text-muted">Informasikan biaya pengerjaan/sparepart kepada pelanggan berdasarkan catatan ini.</small>
        </div>

        <div class="form-group mb-3">
            <label>Keluhan / Catatan Customer</label>
            <textarea name="complaint" class="form-control" rows="3">{{ $booking->complaint }}</textarea>
        </div>

        @elseif(auth()->user()->role === 'mekanik')
        <div class="alert alert-info">
            <strong>Info:</strong> Sebagai mekanik, Anda hanya dapat mengubah status pengerjaan.
        </div>
        <div class="form-group mb-3">
            <label>Status Pengerjaan</label>
            <select name="status" class="form-select" required>
                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="dikerjakan" {{ $booking->status == 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                <option value="selesai" {{ $booking->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        @endif

        <button type="submit" class="btn btn-submit">Simpan Perubahan</button>
        <a href="{{ route('booking.index') }}" class="btn btn-link w-100 mt-2 text-muted" style="text-decoration:none; font-size:13px;">Kembali</a>
    </form>
</div>

@endsection
