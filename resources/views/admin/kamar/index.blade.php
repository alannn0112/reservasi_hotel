@extends('layouts.admin')

@section('title', 'Kelola Kamar - Admin')
@section('header', 'Daftar Kamar Hotel')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-sm text-slate-400">Kelola nomor kamar, tarif per malam, fasilitas, dan status ketersediaan.</p>
    <a href="{{ route('admin.kamar.create') }}"
       class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold px-4 py-2 rounded-lg text-sm transition">
        + Tambah Kamar
    </a>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-800/70 text-slate-300 uppercase text-xs">
            <tr>
                <th class="p-4">Foto</th>
                <th class="p-4">No. Kamar</th>
                <th class="p-4">Tipe Kamar</th>
                <th class="p-4">Harga / Malam</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($kamars as $kamar)
                <tr class="hover:bg-slate-800/40">
                    <td class="p-4">
                        <img src="{{ asset('assets/img/' . ($kamar->gambar ?? 'kamar1.jpg')) }}"
                             alt="{{ $kamar->nomor_kamar }}" class="w-16 h-12 object-cover rounded-lg border border-slate-700">
                    </td>
                    <td class="p-4 font-bold text-amber-400">{{ $kamar->nomor_kamar }}</td>
                    <td class="p-4">
                        <p class="font-medium text-slate-100">{{ $kamar->tipe_kamar }}</p>
                        <p class="text-xs text-slate-400 line-clamp-1">{{ $kamar->fasilitas }}</p>
                    </td>
                    <td class="p-4">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
                    <td class="p-4">
                        @if ($kamar->status === 'tersedia')
                            <span class="bg-emerald-500/10 text-emerald-400 px-2.5 py-1 rounded-full text-xs">Tersedia</span>
                        @else
                            <span class="bg-red-500/10 text-red-400 px-2.5 py-1 rounded-full text-xs">Tidak Tersedia</span>
                        @endif
                    </td>
                    <td class="p-4 text-right space-x-2">
                        <a href="{{ route('admin.kamar.edit', $kamar->id_kamar) }}"
                           class="inline-block bg-sky-500/10 text-sky-400 hover:bg-sky-500/20 px-3 py-1.5 rounded-lg text-xs">
                            Edit
                        </a>
                        <form action="{{ route('admin.kamar.destroy', $kamar->id_kamar) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus kamar {{ $kamar->nomor_kamar }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500/10 text-red-400 hover:bg-red-500/20 px-3 py-1.5 rounded-lg text-xs">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-slate-400">Belum ada data kamar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection