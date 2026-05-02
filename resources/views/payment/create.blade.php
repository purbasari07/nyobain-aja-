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
    <div class="form-title">Input Pembayaran</div>
    <div class="form-subtitle">Catat pembayaran masuk dari customer.</div>

    @php
        $selectedTrx = null;
        if(request('transaction_id')) {
            $selectedTrx = $transaksi->firstWhere('id', request('transaction_id'));
        }
    @endphp

    <form action="{{ route('payment.store') }}" method="POST">
        @csrf

        <div class="form-group mb-4">
            <label>Pilih Transaksi (Tagihan)</label>
            <select name="transaction_id" class="form-select" required onchange="window.location.href = '{{ route('payment.create') }}?transaction_id=' + this.value">
                <option value="">-- Pilih Tagihan --</option>
                @foreach($transaksi as $t)
                    <option value="{{ $t->id }}" {{ (request('transaction_id') == $t->id) ? 'selected' : '' }}>
                        #TRX-{{ $t->id }} - {{ $t->booking->user->name }} (Rp {{ number_format($t->grand_total, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </div>

        @if($selectedTrx)
        <div class="form-group mb-3">
            <label>Jumlah yang Dibayarkan (Rp)</label>
            <input type="number" name="amount_paid" class="form-control" value="{{ $selectedTrx->grand_total }}" required>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Metode Pembayaran</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="Cash">Cash</option>
                        <option value="Transfer">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Tanggal Pembayaran</label>
                    <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
        </div>

        <input type="hidden" name="payment_status" value="Paid">
        @endif

        <button type="submit" class="btn btn-submit" {{ !$selectedTrx ? 'disabled' : '' }}>Simpan Pembayaran</button>
        <a href="{{ route('payment.index') }}" class="btn btn-link w-100 mt-2 text-muted" style="text-decoration:none; font-size:13px;">Kembali</a>
    </form>
</div>

@endsection
