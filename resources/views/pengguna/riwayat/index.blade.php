@extends('layouts.pengguna')

@section('title', 'Riwayat Reservasi - Grand Hotel')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-amber-400">Riwayat Reservasi Saya</h1>
    <p class="text-sm text-slate-400">Pantau status pemesanan kamar dan konfirmasi pembayaran Anda.</p>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-800/70 text-slate-300 uppercase text-xs">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Kamar</th>
                <th class="p-4">Check-In / Out</th>
                <th class="p-4">Total Harga</th>
                <th class="p-4">Status Booking</th>
                <th class="p-4">Pembayaran</th>
                <th class="p-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($reservasis as $res)
                <tr class="hover:bg-slate-800/40">
                    <td class="p-4 font-bold text-amber-400">#{{ $res->id_reservasi }}</td>
                    <td class="p-4">
                        <p class="font-medium">{{ $res->kamar->tipe_kamar }}</p>
                        <p class="text-xs text-slate-400">No. {{ $res->kamar->nomor_kamar }}</p>
                    </td>
                    <td class="p-4 text-xs">
                        <p>In: {{ $res->checkin->format('d M Y') }}</p>
                        <p class="text-slate-400">Out: {{ $res->checkout->format('d M Y') }}</p>
                    </td>
                    <td class="p-4 font-semibold">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</td>
                    <td class="p-4">
                        @php
                            $badge = match($res->status) {
                                'menunggu' => 'bg-amber-500/10 text-amber-400',
                                'dikonfirmasi' => 'bg-emerald-500/10 text-emerald-400',
                                'selesai' => 'bg-sky-500/10 text-sky-400',
                                'dibatalkan' => 'bg-red-500/10 text-red-400',
                            };
                        @endphp
                        <span class="{{ $badge }} px-2.5 py-1 rounded-full text-xs capitalize">{{ $res->status }}</span>
                    </td>
                    <td class="p-4 text-xs">
                        @if (!$res->pembayaran)
                            <span class="text-slate-400">Belum dibayar</span>
                        @elseif ($res->pembayaran->status === 'pending')
                            <span class="text-amber-400">Menunggu Verifikasi</span>
                        @elseif ($res->pembayaran->status === 'diterima')
                            <span class="text-emerald-400 font-semibold">Lunas (Diterima)</span>
                        @else
                            <span class="text-red-400 font-semibold">Ditolak (Upload Ulang)</span>
                        @endif
                    </td>
                    <td class="p-4 text-right space-x-2">
                        @if ($res->status === 'menunggu' && (!$res->pembayaran || $res->pembayaran->status === 'ditolak'))
                            <a href="{{ route('pengguna.pembayaran.create', $res->id_reservasi) }}"
                               class="inline-block bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold px-3 py-1.5 rounded-lg text-xs">
                                Bayar
                            </a>
                            <form action="{{ route('pengguna.reservasi.batal', $res->id_reservasi) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Batalkan reservasi ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-red-500/10 text-red-400 hover:bg-red-500/20 px-3 py-1.5 rounded-lg text-xs">
                                    Batal
                                </button>
                            </form>
                        @elseif ($res->status === 'dikonfirmasi' || $res->status === 'selesai')
                            <a href="{{ route('pengguna.reservasi.cetak', $res->id_reservasi) }}" target="_blank"
   class="inline-block bg-sky-500/10 text-sky-400 hover:bg-sky-500/20 px-3 py-1.5 rounded-lg text-xs">
    Cetak Struk
</a>
                        @else
                            <span class="text-xs text-slate-500">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-slate-400">Belum ada riwayat reservasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection