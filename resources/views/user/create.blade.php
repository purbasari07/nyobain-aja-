@extends('layouts.app')

@section('content')

<style>
:root { --primary: #435ebe; --primary-light: #6ea8fe; --primary-dark: #2d4aa8; --bg: #f0f4ff; --card-bg: #ffffff; --text: #1e293b; --text-muted: #64748b; --border: #e2e8f0; }
body.dark-mode { --bg:#0f172a; --card-bg:#1e293b; --text:#e2e8f0; --text-muted:#94a3b8; --border:#334155; }
.page-heading { background: linear-gradient(135deg, var(--primary-dark), var(--primary), var(--primary-light)); padding: 24px 28px; border-radius: 16px; color: white; margin-bottom: 24px; }
.page-heading h3 { font-weight: 800; font-size: 20px; margin-bottom: 4px; }
.form-card { background: var(--card-bg); border-radius: 16px; border: 1px solid var(--border); padding: 28px; }
.form-label { font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; display: block; }
.form-control, .form-select {
    width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 10px;
    font-size: 13px; color: var(--text); background: var(--bg); outline: none; transition: border-color .2s;
}
.form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(67,94,190,.12); }
.form-group { margin-bottom: 20px; }
.btn-save { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; border: none; border-radius: 10px; padding: 10px 24px; font-size: 13px; font-weight: 600; cursor: pointer; }
.btn-cancel { background: var(--bg); color: var(--text-muted); border: 1px solid var(--border); border-radius: 10px; padding: 10px 24px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-block; }
.error-msg { color: #dc3545; font-size: 12px; margin-top: 4px; }
</style>

<div class="page-heading">
    <h3><i class="bi bi-person-plus-fill me-2"></i>Tambah User</h3>
    <p>Buat akun baru dengan role yang sesuai</p>
</div>

<div class="form-card">
    <form action="{{ route('user.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap">
                    @error('name')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.com">
                    @error('email')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                    @error('password')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="">-- Pilih Role --</option>
                        @foreach(['admin','mekanik','kasir','customer','owner'] as $r)
                            <option value="{{ $r }}" {{ old('role') == $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                    @error('role')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div style="display:flex;gap:12px;margin-top:8px;">
            <button type="submit" class="btn-save"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            <a href="{{ route('user.index') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>

@endsection
