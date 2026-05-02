@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Tambah Service</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('services.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label>Nama Service</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: Ganti Oli Mesin">
                    </div>
                    <div class="form-group mb-3">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" required placeholder="Contoh: 150000">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('services.index') }}" class="btn btn-light">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
