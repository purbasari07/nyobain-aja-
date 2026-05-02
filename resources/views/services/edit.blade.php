@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Edit Service</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label>Nama Service</label>
                        <input type="text" name="nama" class="form-control" value="{{ $service->nama }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="{{ $service->harga }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('services.index') }}" class="btn btn-light">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
