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
    max-width: 700px;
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
    <div class="form-title">Tambah Kendaraan</div>
    <div class="form-subtitle">Daftarkan kendaraan baru ke dalam sistem.</div>

    <form action="{{ route('vehicle.store') }}" method="POST">
        @csrf

        @if(auth()->user()->role === 'admin')
        <div class="form-group mb-3">
            <label>Owner (Customer)</label>
            <select name="customer_id" class="form-select" required>
                <option value="">-- Pilih Owner --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->nama }}</option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="form-group mb-3">
            <label>Nomor Plat (License Plate)</label>
            <input type="text" name="license_plate" class="form-control" placeholder="Contoh: B 1234 ABC" value="{{ old('license_plate') }}" required>
            @error('license_plate') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Merk (Brand)</label>
                    <input type="text" name="brand" class="form-control" placeholder="Contoh: Honda, Toyota" value="{{ old('brand') }}" required>
                    @error('brand') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Tipe / Model</label>
                    <input type="text" name="model" class="form-control" placeholder="Contoh: Vario 150, Avanza" value="{{ old('model') }}" required>
                    @error('model') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Tahun (Year)</label>
                    <input type="number" name="year" class="form-control" placeholder="Contoh: 2022" value="{{ old('year', date('Y')) }}" required>
                    @error('year') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Warna (Color)</label>
                    <input type="text" name="color" class="form-control" placeholder="Contoh: Hitam, Putih" value="{{ old('color') }}">
                    @error('color') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-submit">Simpan Kendaraan</button>
        <a href="{{ route('vehicle.index') }}" class="btn btn-link w-100 mt-2 text-muted" style="text-decoration:none; font-size:13px;">Kembali</a>
    </form>
</div>

@endsection
