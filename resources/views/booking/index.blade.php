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

.avatar-sm {
    width: 32px; height: 32px; border-radius: 8px;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; color: white;
    flex-shrink: 0; margin-right: 8px; text-transform: uppercase;
}
.badge-status {
    padding: 4px 12px; border-radius: 20px;
    font-size: 11px; font-weight: 700; display: inline-block;
}
.bs-success { background: #dcfce7; color: #166534; }
.bs-warning { background: #fef3c7; color: #92400e; }
.bs-info    { background: #dbeafe; color: #1e40af; }
.bs-danger  { background: #fee2e2; color: #991b1b; }
body.dark-mode .bs-success { background: rgba(22,101,52,.25);  color: #86efac; }
body.dark-mode .bs-warning { background: rgba(146,64,14,.25);  color: #fde68a; }
body.dark-mode .bs-info    { background: rgba(30,64,175,.25);  color: #93c5fd; }
body.dark-mode .bs-danger  { background: rgba(153,27,27,.25);  color: #fca5a5; }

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
</style>

<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3><i class="bi bi-calendar-check-fill me-2"></i>Booking</h3>
        <p>Daftar semua booking kendaraan</p>
    </div>
    @if(in_array(auth()->user()->role, ['mekanik', 'customer']))
    <a href="{{ route('booking.create') }}" class="btn-add">
        <i class="bi bi-plus-lg"></i> Tambah Booking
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
        <h5>Daftar Booking</h5>
        <span style="font-size:11px;padding:4px 12px;background:rgba(67,94,190,.1);color:var(--primary);border-radius:20px;font-weight:700;">
            {{ $data->count() ?? count($data) }} Data
        </span>
    </div>
    <div style="overflow-x:auto;">
    <table class="mod-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Customer</th>
                <th>Kendaraan</th>
                <th>Tanggal</th>
                <th>Mekanik</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $d)
            <tr>
                <td style="color:var(--text-muted);font-size:12px;">{{ $i+1 }}</td>
                <td>
                    <div style="display:flex;align-items:center;">
                        <span class="avatar-sm">{{ substr($d->user->name ?? '??',0,2) }}</span>
                        {{ $d->user->name ?? 'Unknown' }}
                    </div>
                </td>
                <td>
                    <span style="display:flex;align-items:center;gap:6px;">
                        <i class="bi bi-truck-front-fill" style="color:var(--primary);"></i>
                        {{ $d->vehicle->license_plate ?? '-' }}
                    </span>
                </td>
                <td style="font-size:12px;">
                    <i class="bi bi-calendar3 me-1" style="color:var(--text-muted);"></i>
                    {{ \Carbon\Carbon::parse($d->booking_date)->format('d M Y') }}
                </td>
                <td>
                    @if($d->mechanic)
                        <span class="badge bg-light-primary text-primary">{{ $d->mechanic->name }}</span>
                    @else
                        <span class="text-muted" style="font-size:11px;">Belum ada</span>
                    @endif
                </td>
                <td>
                    @php
                        $sc = match(strtolower($d->status)) {
                            'selesai','done'     => 'bs-success',
                            'proses','dikerjakan' => 'bs-warning',
                            'batal','cancelled'  => 'bs-danger',
                            default              => 'bs-info',
                        };
                    @endphp
                    <span class="badge-status {{ $sc }}">{{ ucfirst($d->status) }}</span>
                </td>
                <td>
                        {{-- Edit Button for Kasir --}}
                        @if(auth()->user()->role === 'kasir')
                        <a href="{{ route('booking.edit', $d->id) }}"
                           style="width:32px;height:32px;border-radius:8px;background:rgba(253,126,20,.12);color:#fd7e14;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;">
                            <i class="bi bi-pencil-fill"></i>
                        </a>

                            @if($d->status == 'selesai' && !$d->transaction)
                                <a href="{{ route('transaksi.create', ['booking_id' => $d->id]) }}"
                                   style="height:32px;border-radius:8px;background:rgba(67,94,190,.12);color:var(--primary);display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:11px;font-weight:700;padding:0 12px;gap:4px;">
                                    <i class="bi bi-receipt"></i> Tagihan
                                </a>
                            @elseif($d->transaction)
                                <span class="badge bg-light-success text-success" style="font-size:10px;padding:8px;border-radius:8px;">Terbayar</span>
                            @endif
                        @endif

                        {{-- View Button for everyone --}}
                        <a href="{{ route('booking.show', $d->id) }}"
                           style="width:32px;height:32px;border-radius:8px;background:rgba(67,94,190,.12);color:var(--primary);display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;">
                            <i class="bi bi-eye-fill"></i>
                        </a>

                        @if(auth()->user()->role === 'admin')
                        {{-- Admin can only see, maybe delete if critical --}}
                        <form action="{{ route('booking.destroy', $d->id) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus booking ini?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:32px;height:32px;border-radius:8px;background:rgba(220,53,69,.12);color:#dc3545;border:none;cursor:pointer;font-size:14px;">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                        @endif

                        @if(auth()->user()->role === 'mekanik')
                        {{-- Mekanik: update status only --}}
                        <form action="{{ route('booking.update', $d->id) }}" method="POST" style="display:inline;">
                            @csrf @method('PUT')
                            @if($d->status == 'pending')
                                <input type="hidden" name="status" value="dikerjakan">
                                <button type="submit" class="btn btn-sm btn-warning" style="font-size:10px;">Kerjakan</button>
                            @elseif($d->status == 'dikerjakan')
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" class="btn btn-sm btn-success" style="font-size:10px;">Selesai</button>
                            @else
                                <span class="text-muted" style="font-size:11px;">Selesai</span>
                            @endif
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6">
                <div class="empty-state">
                    <i class="bi bi-calendar-x d-block"></i>
                    Belum ada data booking.
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
