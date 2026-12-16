<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pendapatan Hotel</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; margin: 30px; font-size: 13px; }
        .header { text-align: center; border-bottom: 2px solid #111; padding-bottom: 12px; margin-bottom: 20px; }
        .header h2 { margin: 0 0 4px 0; }
        .header p { margin: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 8px 16px; cursor: pointer;">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h2>GRAND HOTEL - LAPORAN PENDAPATAN RESERVASI</h2>
        <p>
            Periode:
            @if ($tanggalMulai && $tanggalSelesai)
                {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}
            @else
                Semua Periode
            @endif
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Booking</th>
                <th>Nama Tamu</th>
                <th>Kamar</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th class="text-right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservasis as $index => $res)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>#{{ $res->id_reservasi }}</td>
                    <td>{{ $res->user->nama }}</td>
                    <td>{{ $res->kamar->tipe_kamar }} (No. {{ $res->kamar->nomor_kamar }})</td>
                    <td>{{ $res->checkin->format('d/m/Y') }}</td>
                    <td>{{ $res->checkout->format('d/m/Y') }}</td>
                    <td class="text-right">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="6" class="text-right">TOTAL PENDAPATAN</td>
                <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 30px; text-align: right; font-size: 12px;">
        Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB
    </p>
</body>
</html>