<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Digital #{{ $transaction->id }}</title>
    <style>
        body { font-family: 'Inter', sans-serif; color: #333; margin: 0; padding: 20px; background: #f4f7f6; }
        .invoice-box { max-width: 800px; margin: auto; padding: 40px; background: #fff; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #f0f0f0; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: 800; color: #435ebe; }
        .info { font-size: 14px; line-height: 1.6; }
        .table { width: 100%; border-collapse: collapse; margin: 30px 0; }
        .table th { background: #f8f9fa; text-align: left; padding: 12px; font-size: 13px; text-transform: uppercase; color: #666; border-bottom: 2px solid #eee; }
        .table td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        .total-section { text-align: right; margin-top: 20px; }
        .total-row { display: flex; justify-content: flex-end; margin-bottom: 8px; }
        .total-label { font-weight: 600; width: 150px; }
        .total-value { font-weight: 800; width: 150px; color: #435ebe; }
        .footer { text-align: center; margin-top: 50px; font-size: 12px; color: #888; border-top: 1px solid #eee; padding-top: 20px; }
        .status-badge { display: inline-block; padding: 6px 15px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .paid { background: #e6fffa; color: #234e52; }
        .unpaid { background: #fff5f5; color: #c53030; }
        @media print {
            body { background: #fff; padding: 0; }
            .invoice-box { box-shadow: none; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="max-width:800px; margin: 0 auto 20px auto; text-align: right;">
        <button onclick="window.print()" style="background:#435ebe; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Download / Cetak PDF</button>
        <a href="{{ route('transaksi.index') }}" style="color:#666; text-decoration:none; margin-left:15px; font-size:14px;">Kembali</a>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div>
                <div class="logo">BENGKEL PRO</div>
                <div class="info">Sistem Manajemen Bengkel Modern</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 20px; font-weight: 700;">NOTA DIGITAL</div>
                <div class="info">No: #TRX-{{ $transaction->id }}</div>
                <div class="info">Tanggal: {{ $transaction->created_at->format('d M Y') }}</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
            <div>
                <h6 style="margin: 0 0 10px 0; color: #888; font-size: 11px; text-transform: uppercase;">Ditagihkan Kepada:</h6>
                <div style="font-weight: 700;">{{ $transaction->booking->user->name }}</div>
                <div class="info">{{ $transaction->booking->vehicle->brand }} ({{ $transaction->booking->vehicle->license_plate }})</div>
                <div class="info">{{ $transaction->booking->user->customer->no_hp ?? '-' }}</div>
            </div>
            <div style="text-align: right;">
                <h6 style="margin: 0 0 10px 0; color: #888; font-size: 11px; text-transform: uppercase;">Status Pembayaran:</h6>
                @php $isPaid = $transaction->payments->count() > 0; @endphp
                <span class="status-badge {{ $isPaid ? 'paid' : 'unpaid' }}">
                    {{ $isPaid ? 'LUNAS' : 'BELUM DIBAYAR' }}
                </span>
                @if($isPaid)
                <div class="info" style="margin-top:5px;">via {{ $transaction->payments->first()->payment_method }}</div>
                @endif
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Deskripsi Layanan / Barang</th>
                    <th style="text-align: right;">Biaya</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->booking->services as $svc)
                <tr>
                    <td>{{ $svc->nama }}</td>
                    <td style="text-align: right;">Rp {{ number_format($svc->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                
                @if($transaction->total_sparepart > 0)
                <tr>
                    <td>Biaya Sparepart / Suku Cadang</td>
                    <td style="text-align: right;">Rp {{ number_format($transaction->total_sparepart, 0, ',', '.') }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row">
                <div class="total-label">Subtotal</div>
                <div class="total-value">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</div>
            </div>
            <div class="total-row" style="margin-top: 15px; border-top: 2px solid #435ebe; padding-top: 10px;">
                <div class="total-label" style="font-size: 18px;">GRAND TOTAL</div>
                <div class="total-value" style="font-size: 18px;">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="footer">
            <p>Terima kasih telah mempercayakan perawatan kendaraan Anda kepada kami.</p>
            <p>Simpan nota ini sebagai bukti pengerjaan yang sah.</p>
        </div>
    </div>
</body>
</html>
