@extends('layouts.admin')

@section('title', 'Data Reservasi - Admin')
@section('header', 'Manajemen Data Reservasi')

@section('content')
<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-800/70 text-slate-300 uppercase text-xs">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Tamu</th>
                <th class="p-4">Kamar</th>
                <th class="p-4">Check-In / Out</th>
                <th class="p-4">Total</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Ubah Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($reservasis as $res)
                <tr class="hover:bg-slate-800/40">
                    <td class="p-4 font-bold text-amber-400">#{{ $res->id_reservasi }}</td>
                    <td class="p-4">
                        <p class="font-medium">{{ $res->user->nama }}</p>
                        <p class="text-xs text-slate-400">{{ $res->user->no_hp ?? $res->user->email }}</p>
                    </td>
                    <td class="p-4">
                        <p class="font-medium">{{ $res->kamar->tipe_kamar }}</p>
                        <p class="text-xs text-slate-400">No. {{ $res->kamar->nomor_kamar }}</p>
                    </td>
                    <td class="p-4 text-xs">
                        <p>{{ $res->checkin->format('d M Y') }}</p>
                        <p class="text-slate-400">s/d {{ $res->checkout->format('d M Y') }}</p>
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
                    <td class="p-4 text-right">
                        <form action="{{ route('admin.reservasi.status', $res->id_reservasi) }}" method="POST" class="inline-flex items-center space-x-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="bg-slate-950 border border-slate-700 rounded-lg px-2 py-1 text-xs">
                                <option value="menunggu" {{ $res->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="dikonfirmasi" {{ $res->status == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                <option value="selesai" {{ $res->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ $res->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold px-3 py-1 rounded-lg text-xs">
                                Simpan
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-slate-400">Belum ada data reservasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection