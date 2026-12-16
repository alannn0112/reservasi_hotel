<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Reservasi #{{ $reservasi->id_reservasi }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; background: #f4f4f4; padding: 30px; }
        .voucher { max-width: 600px; margin: auto; background: #fff; border: 1px solid #ccc; padding: 25px; border-radius: 8px; }
        .header { border-bottom: 2px dashed #999; padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; color: #b45309; }
        .badge { background: #dcfce7; color: #166534; padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 12px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        td { padding: 8px 4px; border-bottom: 1px solid #eee; }
        td.label { color: #555; width: 40%; }
        td.val { font-weight: bold; text-align: right; }
        .total { font-size: 16px; color: #b45309; }
        .footer { text-align: center; font-size: 12px; color: #666; border-top: 2px dashed #999; padding-top: 15px; }
        @media print { body { background: #fff; padding: 0; } .voucher { border: none; } .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="max-width: 600px; margin: 0 auto 15px auto;">
        <button onclick="window.print()" style="padding: 8px 16px; cursor: pointer;">Cetak / Simpan PDF</button>
    </div>

    <div class="voucher">
        <div class="header">
            <div>
                <h2>GRAND HOTEL</h2>
                <small>Bukti Konfirmasi Reservasi Kamar</small>
            </div>
            <span class="badge">{{ $reservasi->status }}</span>
        </div>

        <table>
            <tr>
                <td class="label">Kode Booking</td>
                <td class="val">#RSV-{{ str_pad($reservasi->id_reservasi, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="label">Nama Tamu</td>
                <td class="val">{{ $reservasi->user->nama }}</td>
            </tr>
            <tr>
                <td class="label">No. Telepon / Email</td>
                <td class="val">{{ $reservasi->user->no_hp ?? '-' }} / {{ $reservasi->user->email }}</td>
            </tr>
            <tr>
                <td class="label">Tipe & Nomor Kamar</td>
                <td class="val">{{ $reservasi->kamar->tipe_kamar }} (Kamar {{ $reservasi->kamar->nomor_kamar }})</td>
            </tr>
            <tr>
                <td class="label">Check-In</td>
                <td class="val">{{ $reservasi->checkin->format('d F Y') }} (14:00 WIB)</td>
            </tr>
            <tr>
                <td class="label">Check-Out</td>
                <td class="val">{{ $reservasi->checkout->format('d F Y') }} (12:00 WIB)</td>
            </tr>
            <tr>
                <td class="label">Durasi Menginap</td>
                <td class="val">{{ $reservasi->checkin->diffInDays($reservasi->checkout) }} Malam</td>
            </tr>
            <tr>
                <td class="label total">Total Pembayaran</td>
                <td class="val total">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="footer">
            Harap tunjukkan bukti reservasi ini kepada resepsionis saat proses Check-In.<br>
            Terima kasih telah memilih Grand Hotel.
        </div>
    </div>
</body>
</html>