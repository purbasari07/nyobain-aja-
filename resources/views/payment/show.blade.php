@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Detail Pembayaran</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>ID Transaksi</th>
                        <td>#TRX-{{ $payment->transaction_id }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Bayar</th>
                        <td>{{ $payment->payment_date }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Metode</th>
                        <td>{{ $payment->payment_method }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td><span class="badge bg-success">{{ $payment->payment_status }}</span></td>
                    </tr>
                </table>
                <a href="{{ route('payment.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
