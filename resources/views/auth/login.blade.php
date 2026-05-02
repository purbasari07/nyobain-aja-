@extends('layouts.guest')

@section('content')
<div class="auth-card">
    <div class="auth-header" style="background: linear-gradient(135deg, #030f2b 0%, #061640 100%);">
        <a href="/" class="brand mb-2">
            <div class="brand-logo">🔧</div>
            <span class="brand-name">Bengkel<em>Ku</em></span>
        </a>
        <p class="mb-0" style="opacity: 0.8; font-size: 14px; color: #a8c8ff;">Selamat datang kembali, silakan login.</p>
    </div>
    <div class="auth-body">
        
        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success mb-4 text-sm text-center">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="form-label fw-bold text-muted small text-uppercase">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input id="email" type="email" name="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Enter your email">
                </div>
                @error('email')
                    <div class="text-danger mt-1 small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label fw-bold text-muted small text-uppercase mb-0">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none">Forgot password?</a>
                    @endif
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input id="password" type="password" name="password" class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" required autocomplete="current-password" placeholder="Enter your password">
                </div>
                @error('password')
                    <div class="text-danger mt-1 small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-4 form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label for="remember_me" class="form-check-label text-muted small">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Log In</button>

            <div class="text-center text-muted small">
                Belum punya akun? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Daftar sekarang</a>
            </div>
        </form>
    </div>
</div>
@endsection
