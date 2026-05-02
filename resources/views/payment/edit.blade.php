@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Edit Pembayaran</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('payment.update', $payment->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group mb-3">
                        <label>Transaksi</label>
                        <input type="text" class="form-control" value="#TRX-{{ $payment->transaction_id }}" readonly>
                        <input type="hidden" name="transaction_id" value="{{ $payment->transaction_id }}">
                    </div>

                    <div class="form-group mb-3">
                        <label>Jumlah Bayar (Rp)</label>
                        <input type="number" name="amount_paid" class="form-control" value="{{ $payment->amount_paid }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Cash" {{ $payment->payment_method == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="Transfer" {{ $payment->payment_method == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="QRIS" {{ $payment->payment_method == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label>Status Pembayaran</label>
                        <select name="payment_status" class="form-select" required>
                            <option value="Paid" {{ $payment->payment_status == 'Paid' ? 'selected' : '' }}>Paid</option>
                            <option value="Unpaid" {{ $payment->payment_status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('payment.index') }}" class="btn btn-light">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
