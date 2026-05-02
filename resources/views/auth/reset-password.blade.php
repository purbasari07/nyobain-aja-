@extends('layouts.guest')

@section('content')
<div class="auth-card">
    <div class="auth-header" style="background: linear-gradient(135deg, #030f2b 0%, #061640 100%);">
        <a href="/" class="brand mb-2">
            <div class="brand-logo">🔧</div>
            <span class="brand-name">Bengkel<em>Ku</em></span>
        </a>
        <p class="mb-0" style="opacity: 0.8; font-size: 14px; color: #a8c8ff;">Masukkan password baru Anda.</p>
    </div>
    <div class="auth-body">

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label fw-bold text-muted small text-uppercase">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input id="email" type="email" name="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
                </div>
                @error('email')
                    <div class="text-danger mt-1 small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label fw-bold text-muted small text-uppercase mb-1">Password Baru</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input id="password" type="password" name="password" class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" required autocomplete="new-password">
                </div>
                @error('password')
                    <div class="text-danger mt-1 small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-bold text-muted small text-uppercase mb-1">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-check-circle text-muted"></i></span>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control border-start-0 ps-0 @error('password_confirmation') is-invalid @enderror" required autocomplete="new-password">
                </div>
                @error('password_confirmation')
                    <div class="text-danger mt-1 small">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
        </form>
    </div>
</div>
@endsection
