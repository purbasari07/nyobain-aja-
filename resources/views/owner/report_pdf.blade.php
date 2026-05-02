<!DOCTYPE html>
<html>
<head>
    <title>Laporan BengkelKu</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #435ebe; padding-bottom: 10px; }
        .header h1 { color: #435ebe; margin: 0; }
        .meta { margin-bottom: 20px; font-size: 12px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .summary-box { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .summary-box h3 { margin-top: 0; color: #435ebe; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BengkelKu - Laporan Bisnis</h1>
        <p>Solusi Servis Mobil Modern</p>
    </div>

    <div class="meta">
        Dicetak pada: {{ date('d M Y H:i') }} <br>
        Filter: 
        @if($day) Hari: {{ $day }} @endif
        @if($month) Bulan: {{ date('F', mktime(0, 0, 0, $month, 10)) }} @endif
        @if(!$day && !$month) Semua Data @endif
    </div>

    <div class="summary-box">
        <h3>Ringkasan Performa</h3>
        <table style="border:none;">
            <tr style="border:none;">
                <td style="border:none; width: 50%;"><strong>Total Pendapatan:</strong></td>
                <td style="border:none;">Rp {{ number_format($revenue, 0, ',', '.') }}</td>
            </tr>
            <tr style="border:none;">
                <td style="border:none;"><strong>Total Booking Selesai:</strong></td>
                <td style="border:none;">{{ $totalBookings }}</td>
            </tr>
        </table>
    </div>

    <h3>Layanan Terpopuler</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Jumlah Penggunaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($popularServices as $i => $s)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->total }} x</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} BengkelKu. Dokumen ini sah dihasilkan oleh sistem.
    </div>
</body>
</html>
