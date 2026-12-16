@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran - Admin')
@section('header', 'Verifikasi Bukti Pembayaran')

@section('content')
<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-800/70 text-slate-300 uppercase text-xs">
            <tr>
                <th class="p-4">ID Bayar</th>
                <th class="p-4">Reservasi & Tamu</th>
                <th class="p-4">Nominal</th>
                <th class="p-4">Bukti Transfer</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Verifikasi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($pembayarans as $bayar)
                <tr class="hover:bg-slate-800/40">
                    <td class="p-4 font-bold text-amber-400">#{{ $bayar->id_pembayaran }}</td>
                    <td class="p-4">
                        <p class="font-medium">Reservasi #{{ $bayar->id_reservasi }} - {{ $bayar->reservasi->user->nama }}</p>
                        <p class="text-xs text-slate-400">Kamar {{ $bayar->reservasi->kamar->nomor_kamar }} ({{ $bayar->reservasi->kamar->tipe_kamar }})</p>
                    </td>
                    <td class="p-4 font-semibold text-emerald-400">
                        Rp {{ number_format($bayar->reservasi->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="p-4">
                        <a href="{{ asset('assets/upload/' . $bayar->bukti) }}" target="_blank"
                           class="inline-flex items-center space-x-2 text-xs text-sky-400 hover:underline">
                            <img src="{{ asset('assets/upload/' . $bayar->bukti) }}" alt="Bukti" class="w-12 h-12 object-cover rounded border border-slate-700">
                            <span>Lihat Penuh</span>
                        </a>
                    </td>
                    <td class="p-4">
                        @if ($bayar->status === 'pending')
                            <span class="bg-amber-500/10 text-amber-400 px-2.5 py-1 rounded-full text-xs">Pending</span>
                        @elseif ($bayar->status === 'diterima')
                            <span class="bg-emerald-500/10 text-emerald-400 px-2.5 py-1 rounded-full text-xs">Diterima</span>
                        @else
                            <span class="bg-red-500/10 text-red-400 px-2.5 py-1 rounded-full text-xs">Ditolak</span>
                        @endif
                    </td>
                    <td class="p-4 text-right space-x-2">
                        @if ($bayar->status === 'pending')
                            <form action="{{ route('admin.pembayaran.verifikasi', $bayar->id_pembayaran) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="diterima">
                                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-900 font-semibold px-3 py-1.5 rounded-lg text-xs">
                                    Terima
                                </button>
                            </form>
                            <form action="{{ route('admin.pembayaran.verifikasi', $bayar->id_pembayaran) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="bg-red-500/10 text-red-400 hover:bg-red-500/20 px-3 py-1.5 rounded-lg text-xs">
                                    Tolak
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-slate-500">Sudah diverifikasi</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-slate-400">Belum ada data pembayaran masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection