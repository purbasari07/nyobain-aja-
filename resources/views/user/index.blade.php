@extends('layouts.app')

@section('content')

<style>
:root {
    --primary: #435ebe; --primary-light: #6ea8fe; --primary-dark: #2d4aa8;
    --bg: #f0f4ff; --card-bg: #ffffff; --text: #1e293b;
    --text-muted: #64748b; --border: #e2e8f0;
}
body.dark-mode { --bg:#0f172a; --card-bg:#1e293b; --text:#e2e8f0; --text-muted:#94a3b8; --border:#334155; }
.page-heading {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary), var(--primary-light));
    padding: 24px 28px; border-radius: 16px; color: white; margin-bottom: 24px;
}
.page-heading h3 { font-weight: 800; font-size: 20px; margin-bottom: 4px; }
.page-heading p  { opacity: .8; font-size: 13px; margin: 0; }
.card-box { background: var(--card-bg); border-radius: 16px; border: 1px solid var(--border); overflow: hidden; }
.card-head { padding: 16px 22px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
.card-head h5 { font-weight: 700; font-size: 15px; margin: 0; color: var(--text); }
.mod-table { width: 100%; border-collapse: collapse; }
.mod-table thead th { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--text-muted); padding: 11px 16px; background: var(--bg); border-bottom: 1px solid var(--border); }
.mod-table tbody td { padding: 13px 16px; font-size: 13px; color: var(--text); border-bottom: 1px solid var(--border); vertical-align: middle; }
.mod-table tbody tr:last-child td { border-bottom: none; }
.mod-table tbody tr:hover { background: rgba(67,94,190,.05); }
.btn-add { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; border: none; border-radius: 10px; padding: 8px 18px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: opacity .2s; }
.btn-add:hover { opacity: .85; color: white; }
.role-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; }
.role-admin    { background: #fee2e2; color: #991b1b; }
.role-mekanik  { background: #dbeafe; color: #1e40af; }
.role-kasir    { background: #dcfce7; color: #166534; }
.role-owner    { background: #fef3c7; color: #92400e; }
.role-customer { background: #f3e8ff; color: #6b21a8; }
</style>

<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3><i class="bi bi-people-fill me-2"></i>Manajemen User</h3>
        <p>Kelola akun dan hak akses pengguna sistem</p>
    </div>
    <a href="{{ route('user.create') }}" class="btn-add">
        <i class="bi bi-plus-lg"></i> Tambah User
    </a>
</div>

@if(session('success'))
    <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:12px 18px;border-radius:12px;margin-bottom:20px;font-size:13px;font-weight:600;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="card-box">
    <div class="card-head">
        <h5>Daftar User</h5>
        <span style="font-size:11px;padding:4px 12px;background:rgba(67,94,190,.1);color:var(--primary);border-radius:20px;font-weight:700;">
            {{ $users->count() }} User
        </span>
    </div>
    <div style="overflow-x:auto;">
    <table class="mod-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $u)
            <tr>
                <td style="color:var(--text-muted);font-size:12px;">{{ $i+1 }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-light));display:flex;align-items:center;justify-content:center;color:white;font-size:12px;font-weight:700;">
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </div>
                        <strong>{{ $u->name }}</strong>
                    </div>
                </td>
                <td style="color:var(--text-muted);">{{ $u->email }}</td>
                <td>
                    <span class="role-badge role-{{ $u->role }}">{{ ucfirst($u->role) }}</span>
                </td>
                <td style="font-size:12px;color:var(--text-muted);">
                    {{ $u->created_at->format('d M Y') }}
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('user.edit', $u->id) }}"
                           style="width:32px;height:32px;border-radius:8px;background:rgba(253,126,20,.12);color:#fd7e14;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('user.destroy', $u->id) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus user {{ $u->name }}?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:32px;height:32px;border-radius:8px;background:rgba(220,53,69,.12);color:#dc3545;border:none;cursor:pointer;font-size:14px;">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);">
                <i class="bi bi-people" style="font-size:36px;display:block;margin-bottom:12px;opacity:.4;"></i>
                Belum ada user.
            </td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
