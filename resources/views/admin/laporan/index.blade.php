@extends('layouts.admin')

@section('title', 'Laporan Keuangan - Admin')
@section('header', 'Laporan Pendapatan Reservasi')

@section('content')
<div class="bg-slate-900 border border-slate-800 rounded-xl p-6 mb-6">
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-xs text-slate-400 mb-1">Dari Tanggal Check-In</label>
            <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                   class="px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-amber-400 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1">Sampai Tanggal Check-In</label>
            <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}"
                   class="px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-amber-400 focus:outline-none">
        </div>
        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold px-5 py-2 rounded-lg text-sm transition">
            Filter Data
        </button>
        @if ($tanggalMulai || $tanggalSelesai)
            <a href="{{ route('admin.laporan.index') }}" class="text-sm text-slate-400 hover:text-slate-200 py-2">
                Reset
            </a>
        @endif
        <a href="{{ route('admin.laporan.cetak', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}"
           target="_blank"
           class="ml-auto bg-emerald-500 hover:bg-emerald-600 text-slate-900 font-semibold px-5 py-2 rounded-lg text-sm transition">
            Cetak / Simpan PDF
        </a>
    </form>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-800/70 text-slate-300 uppercase text-xs">
            <tr>
                <th class="p-4">No</th>
                <th class="p-4">ID Booking</th>
                <th class="p-4">Nama Tamu</th>
                <th class="p-4">Kamar</th>
                <th class="p-4">Check-In</th>
                <th class="p-4">Check-Out</th>
                <th class="p-4 text-right">Total Bayar</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($reservasis as $index => $res)
                <tr class="hover:bg-slate-800/40">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4 font-bold text-amber-400">#{{ $res->id_reservasi }}</td>
                    <td class="p-4">{{ $res->user->nama }}</td>
                    <td class="p-4">{{ $res->kamar->tipe_kamar }} (No. {{ $res->kamar->nomor_kamar }})</td>
                    <td class="p-4">{{ $res->checkin->format('d M Y') }}</td>
                    <td class="p-4">{{ $res->checkout->format('d M Y') }}</td>
                    <td class="p-4 text-right font-semibold">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-slate-400">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot class="bg-slate-800/90 font-bold text-amber-400">
            <tr>
                <td colspan="6" class="p-4 text-right uppercase text-xs">Total Pendapatan</td>
                <td class="p-4 text-right text-base">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection