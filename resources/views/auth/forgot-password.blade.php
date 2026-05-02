@extends('layouts.guest')

@section('content')
<div class="auth-card">
    <div class="auth-header" style="background: linear-gradient(135deg, #030f2b 0%, #061640 100%);">
        <a href="/" class="brand mb-2">
            <div class="brand-logo">🔧</div>
            <span class="brand-name">Bengkel<em>Ku</em></span>
        </a>
        <p class="mb-0" style="opacity: 0.8; font-size: 14px; color: #a8c8ff;">Kami akan mengirimkan link reset ke email Anda.</p>
    </div>
    <div class="auth-body">

        <div class="mb-4 text-sm text-muted">
            {{ __('Lupa password Anda? Tidak masalah. Beritahu kami alamat email Anda dan kami akan mengirimkan link untuk membuat password baru.') }}
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success mb-4 text-sm text-center">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="form-label fw-bold text-muted small text-uppercase">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input id="email" type="email" name="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="Masukkan email terdaftar">
                </div>
                @error('email')
                    <div class="text-danger mt-1 small">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Kirim Link Reset Password</button>

            <div class="text-center text-muted small">
                <a href="{{ route('login') }}" class="text-secondary fw-bold text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Kembali ke Login</a>
            </div>
        </form>
    </div>
</div>
@endsection
