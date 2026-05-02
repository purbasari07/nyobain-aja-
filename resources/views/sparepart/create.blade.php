@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Tambah Sparepart</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('sparepart.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label>Nama Sparepart</label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Oli Shell Helix">
                    </div>
                    <div class="form-group mb-3">
                        <label>Merk</label>
                        <input type="text" name="brand" class="form-control" placeholder="Contoh: Shell">
                    </div>
                    <div class="form-group mb-3">
                        <label>Stok</label>
                        <input type="number" name="stock" class="form-control" required placeholder="0">
                    </div>
                    <div class="form-group mb-3">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" required placeholder="0">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('sparepart.index') }}" class="btn btn-light">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
