@extends('layouts.pengguna')

@section('title', 'Daftar Kamar - Grand Hotel')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-amber-400">Daftar Kamar Tersedia</h1>
    <p class="text-sm text-slate-400">Pilih tipe kamar sesuai kebutuhan Anda dan tentukan jadwal menginap.</p>
</div>

@if ($errors->any())
    <div class="bg-red-500/10 border border-red-500 text-red-400 text-sm p-3 rounded-lg mb-6">
        {{ $errors->first() }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse ($kamars as $kamar)
        <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden flex flex-col justify-between shadow-lg">
            <div>
                <img src="{{ asset('assets/img/' . ($kamar->gambar ?? 'kamar1.jpg')) }}"
                     alt="{{ $kamar->tipe_kamar }}" class="w-full h-48 object-cover">
                <div class="p-5">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs bg-amber-500/10 text-amber-400 px-2.5 py-1 rounded-full font-semibold">
                            No. {{ $kamar->nomor_kamar }}
                        </span>
                        <span class="text-sm font-bold text-emerald-400">
                            Rp {{ number_format($kamar->harga, 0, ',', '.') }} <span class="text-xs font-normal text-slate-400">/malam</span>
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-100">{{ $kamar->tipe_kamar }}</h3>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">{{ $kamar->fasilitas }}</p>
                </div>
            </div>
            <div class="px-5 pb-5">
                <a href="{{ route('pengguna.reservasi.create', $kamar->id_kamar) }}"
                   class="block text-center bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold py-2.5 rounded-lg transition text-sm">
                    Pesan Kamar Ini
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-3 bg-slate-900 border border-slate-800 rounded-xl p-8 text-center text-slate-400">
            Saat ini belum ada kamar yang tersedia.
        </div>
    @endforelse
</div>
@endsection