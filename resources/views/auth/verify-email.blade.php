@extends('layouts.guest')

@section('content')
<div class="auth-card">
    <div class="auth-header" style="background: linear-gradient(135deg, #030f2b 0%, #061640 100%);">
        <a href="/" class="brand mb-2">
            <div class="brand-logo">🔧</div>
            <span class="brand-name">Bengkel<em>Ku</em></span>
        </a>
        <p class="mb-0" style="opacity: 0.8; font-size: 14px; color: #a8c8ff;">Hampir selesai! Silakan periksa kotak masuk Anda.</p>
    </div>
    <div class="auth-body text-center">

        <div class="mb-4 text-sm text-muted">
            {{ __('Terima kasih telah mendaftar! Sebelum memulai, mohon verifikasi alamat email Anda dengan mengklik link yang baru saja kami kirimkan. Jika Anda tidak menerima email tersebut, kami akan dengan senang hati mengirimkan ulang.') }}
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success mb-4 text-sm fw-bold">
                {{ __('Link verifikasi baru telah dikirim ke alamat email yang Anda gunakan saat mendaftar.') }}
            </div>
        @endif

        <div class="mt-4 d-flex justify-content-between align-items-center">
            <form method="POST" action="{{ route('verification.send') }}" class="w-100 me-2">
                @csrf
                <button type="submit" class="btn btn-primary w-100">Kirim Ulang Email</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-light px-4">Logout</button>
            </form>
        </div>
    </div>
</div>
@endsection
