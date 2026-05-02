@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Detail Transaksi #TRX-{{ $transaction->id }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Informasi Customer</h6>
                        <p class="fw-bold mb-0">{{ $transaction->booking->user->name }}</p>
                        <p class="small text-muted">{{ $transaction->booking->vehicle->brand }} - {{ $transaction->booking->vehicle->license_plate }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-muted small text-uppercase">Tanggal Transaksi</h6>
                        <p class="fw-bold">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Biaya Service</td>
                            <td class="text-end">Rp {{ number_format($transaction->total_service, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Total Biaya Sparepart</td>
                            <td class="text-end">Rp {{ number_format($transaction->total_sparepart, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="table-primary fw-bold">
                            <td>GRAND TOTAL</td>
                            <td class="text-end">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>

                <h6 class="text-muted small text-uppercase mt-4">Status Pembayaran</h6>
                @if($transaction->payments->count() > 0)
                    @foreach($transaction->payments as $p)
                        <div class="alert alert-success d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Lunas via {{ $p->payment_method }}</strong><br>
                                <span class="small">Diterima pada {{ $p->payment_date }}</span>
                            </div>
                            <span class="badge bg-success">PAID</span>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-warning d-flex justify-content-between align-items-center">
                        <strong>Belum ada pembayaran.</strong>
                        <span class="badge bg-warning">UNPAID</span>
                    </div>
                @endif

                <a href="{{ route('transaksi.index') }}" class="btn btn-light mt-3">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
