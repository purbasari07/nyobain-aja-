@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Edit Transaksi</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('transaksi.update', $transaction->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group mb-3">
                        <label>ID Booking</label>
                        <input type="text" class="form-control" value="#{{ $transaction->booking_id }}" readonly>
                        <input type="hidden" name="booking_id" value="{{ $transaction->booking_id }}">
                    </div>

                    <div class="form-group mb-3">
                        <label>Total Service (Rp)</label>
                        <input type="number" name="total_service" class="form-control" value="{{ $transaction->total_service }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Total Sparepart (Rp)</label>
                        <input type="number" name="total_sparepart" class="form-control" value="{{ $transaction->total_sparepart }}" required>
                    </div>

                    <div class="summary-box bg-light p-3 rounded mb-3">
                        <div class="d-flex justify-content-between">
                            <strong>Grand Total:</strong>
                            <strong id="grandTotalText">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-light">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
