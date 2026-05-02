@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Pembayaran Online</h4>
            </div>
            <div class="card-body text-center py-5">
                <h5 class="mb-4">Tagihan #TRX-{{ $transaction->id }}</h5>
                <h2 class="text-primary mb-4">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</h2>
                
                <p class="text-muted mb-4">Selesaikan pembayaran Anda menggunakan berbagai metode pembayaran yang tersedia melalui Midtrans.</p>
                
                <button id="pay-button" class="btn btn-primary btn-lg rounded-pill px-5">Bayar Sekarang</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-light btn-lg rounded-pill px-5 ms-2">Batal</a>
            </div>
        </div>
    </div>
</div>

@if($snapToken)
<script src="{{ env('MIDTRANS_SNAP_URL') }}" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        // SnapToken acquired from previous step
        snap.pay('{{ $snapToken }}', {
            // Optional
            onSuccess: function(result){
                /* You may add your own js here, this is just example */
                alert("Pembayaran Berhasil!");
                window.location.href = "{{ route('transaksi.index') }}";
            },
            // Optional
            onPending: function(result){
                /* You may add your own js here, this is just example */
                alert("Menunggu pembayaran Anda!");
                window.location.href = "{{ route('transaksi.index') }}";
            },
            // Optional
            onError: function(result){
                /* You may add your own js here, this is just example */
                alert("Pembayaran Gagal!");
            }
        });
    };
</script>
@else
<div class="alert alert-danger mt-3">Gagal mengambil token pembayaran. Silakan hubungi admin.</div>
@endif

@endsection
