@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Edit Customer</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('customer.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ $customer->nama }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Nomor HP (WhatsApp)</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ $customer->no_hp }}" placeholder="Contoh: 081234567890">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('customer.index') }}" class="btn btn-light">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
