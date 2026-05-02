@extends('layouts.app')

@section('content')

<div class="container">
    <h3 class="mb-4">Dashboard Customer</h3>

    <div class="row">

        <!-- BOOKING -->
        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5 class="card-title">Booking Servis</h5>
                    <p class="card-text">Pesan servis kendaraan Anda</p>
                    <a href="/booking" class="btn btn-primary">Masuk</a>
                </div>
            </div>
        </div>

        <!-- KENDARAAN -->
        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5 class="card-title">Kendaraan Saya</h5>
                    <p class="card-text">Lihat & kelola kendaraan</p>
                    <a href="/kendaraan" class="btn btn-success">Masuk</a>
                </div>
            </div>
        </div>

        <!-- TRANSAKSI -->
        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5 class="card-title">Histori Transaksi</h5>
                    <p class="card-text">Lihat riwayat servis & pembayaran</p>
                    <a href="/transaksi" class="btn btn-info">Masuk</a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection