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
    --text-muted: #64748b;
    --border: #e2e8f0;
}
body.dark-mode {
    --bg: #0f172a; --card-bg: #1e293b;
    --text: #e2e8f0; --text-muted: #94a3b8; --border: #334155;
}
.page-heading {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary), var(--primary-light));
    padding: 24px 28px; border-radius: 16px; color: white;
    margin-bottom: 24px; position: relative; overflow: hidden;
}
.page-heading::before {
    content:''; position:absolute; top:-40px; right:-40px;
    width:180px; height:180px; background:rgba(255,255,255,.07); border-radius:50%;
}
.page-heading h3 { font-weight: 800; font-size: 20px; margin-bottom: 4px; }
.page-heading p  { opacity: .8; font-size: 13px; margin: 0; }

.card-box {
    background: var(--card-bg);
    border-radius: 16px;
    border: 1px solid var(--border);
    overflow: hidden;
}
.card-head {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
}
.card-head h5 { font-weight: 700; font-size: 15px; margin: 0; color: var(--text); }

.mod-table { width: 100%; border-collapse: collapse; }
.mod-table thead th {
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .6px; color: var(--text-muted);
    padding: 11px 16px; background: var(--bg);
    border-bottom: 1px solid var(--border);
}
.mod-table tbody td {
    padding: 13px 16px; font-size: 13px; color: var(--text);
    border-bottom: 1px solid var(--border); vertical-align: middle;
}
.mod-table tbody tr:last-child td { border-bottom: none; }
.mod-table tbody tr:hover { background: rgba(67,94,190,.05); }

.icon-box {
    width: 32px; height: 32px; border-radius: 8px;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 14px; color: white;
    flex-shrink: 0; margin-right: 8px;
}
.btn-add {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white; border: none; border-radius: 10px;
    padding: 8px 18px; font-size: 13px; font-weight: 600;
    text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
    transition: opacity .2s;
}
.btn-add:hover { opacity: .85; color: white; }

.empty-state {
    text-align: center; padding: 48px 20px; color: var(--text-muted);
}
.empty-state i { font-size: 40px; margin-bottom: 12px; opacity: .4; }

.desc-text {
    max-width: 220px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: var(--text-muted);
    font-size: 12px;
}
.price-tag {
    font-weight: 700;
    color: var(--primary);
}
</style>

<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3><i class="bi bi-tools me-2"></i>Service</h3>
        <p>Daftar semua layanan service bengkel</p>
    </div>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('services.create') }}" class="btn-add">
        <i class="bi bi-plus-lg"></i> Tambah Service
    </a>
    @endif
</div>

@if(session('success'))
    <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:12px 18px;border-radius:12px;margin-bottom:20px;font-size:13px;font-weight:600;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="card-box">
    <div class="card-head">
        <h5>Daftar Service</h5>
        <span style="font-size:11px;padding:4px 12px;background:rgba(67,94,190,.1);color:var(--primary);border-radius:20px;font-weight:700;">
            {{ $services->count() ?? count($services) }} Data
        </span>
    </div>
    <div style="overflow-x:auto;">
    <table class="mod-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Service</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $i => $s)
            <tr>
                <td style="color:var(--text-muted);font-size:12px;">{{ $i+1 }}</td>
                <td>
                    <div style="display:flex;align-items:center;">
                        <span class="icon-box"><i class="bi bi-wrench-adjustable"></i></span>
                        <span style="font-weight:600;">{{ $s->nama }}</span>
                    </div>
                </td>
                <td>
                    <span class="price-tag">
                        <i class="bi bi-cash-stack me-1"></i>
                        Rp {{ number_format($s->harga, 0, ',', '.') }}
                    </span>
                </td>
                <td>
                    <span class="desc-text" title="{{ $s->deskripsi }}">
                        {{ $s->deskripsi ?? '-' }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('services.edit', $s->id) }}"
                           style="width:32px;height:32px;border-radius:8px;background:rgba(253,126,20,.12);color:#fd7e14;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        <form action="{{ route('services.destroy', $s->id) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus service ini?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:32px;height:32px;border-radius:8px;background:rgba(220,53,69,.12);color:#dc3545;border:none;cursor:pointer;font-size:14px;">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                        @else
                        <span style="font-size:12px;color:var(--text-muted);">Lihat saja</span>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">
                <div class="empty-state">
                    <i class="bi bi-tools d-block"></i>
                    Belum ada data service.
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
