@extends('layouts.app')

@section('content')

<div class="container">
    <h4 class="mb-4">Buat Transaksi</h4>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        {{-- PILIH BOOKING --}}
        <div class="mb-3">
            <label>Booking (Opsional)</label>
            <select name="booking_id" class="form-control">
                <option value="">-- Tanpa Booking (Manual) --</option>
                @foreach($bookings as $b)
                    <option value="{{ $b->id }}">
                        #{{ $b->id }} - {{ $b->user->name }} ({{ $b->vehicle->license_plate }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- TOTAL SERVICE --}}
        <div class="mb-3">
            <label>Total Service</label>
            <input type="number" name="total_service" class="form-control" value="0">
        </div>

        {{-- SPAREPART --}}
        <h5 class="mt-4">Sparepart</h5>

        <div id="sparepart-wrapper">

            <div class="row mb-2">
                <div class="col">
                    <select name="sparepart_id[]" class="form-control">
                        <option value="">-- pilih sparepart --</option>
                        @foreach($spareparts as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col">
                    <input type="number" name="qty[]" class="form-control" placeholder="Qty">
                </div>

                <div class="col">
                    <input type="number" name="price[]" class="form-control" placeholder="Harga">
                </div>

                <div class="col">
                    <input type="number" name="subtotal[]" class="form-control" placeholder="Subtotal">
                </div>
            </div>

        </div>

        {{-- BUTTON --}}
        <button type="submit" class="btn btn-primary mt-3">
            Simpan Transaksi
        </button>

    </form>
</div>

@endsection