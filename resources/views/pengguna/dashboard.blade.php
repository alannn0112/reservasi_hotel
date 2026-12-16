@extends('layouts.pengguna')

@section('title', 'Beranda - Reservasi Hotel')

@section('content')
<div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 mb-8 flex flex-col md:flex-row items-center justify-between gap-6">
    <div>
        <h1 class="text-3xl font-bold text-amber-400 mb-2">Selamat Datang, {{ auth()->user()->nama }}!</h1>
        <p class="text-slate-400 text-sm max-w-xl mb-6">
            Temukan kamar terbaik dengan fasilitas lengkap untuk kenyamanan istirahat dan perjalanan bisnis Anda.
        </p>
        <a href="{{ route('pengguna.kamar.index') }}" class="inline-block bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold px-6 py-3 rounded-lg transition">
            Pesan Kamar Sekarang
        </a>
    </div>
    <div class="w-full md:w-1/3">
        <img src="{{ asset('assets/img/hotel.jpg') }}" alt="Foto Hotel" class="rounded-xl border border-slate-700 object-cover w-full h-48">
    </div>
</div>

<h2 class="text-xl font-bold mb-4">Rekomendasi Kamar Tersedia</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach ($kamarTerbaru as $kamar)
        <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden flex flex-col justify-between">
            <div>
                <img src="{{ asset('assets/img/' . ($kamar->gambar ?? 'kamar1.jpg')) }}" alt="{{ $kamar->tipe_kamar }}" class="w-full h-44 object-cover">
                <div class="p-5">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs bg-amber-500/10 text-amber-400 px-2.5 py-1 rounded-full font-medium">Kamar {{ $kamar->nomor_kamar }}</span>
                        <span class="text-sm font-bold text-emerald-400">Rp {{ number_format($kamar->harga, 0, ',', '.') }} / malam</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-100">{{ $kamar->tipe_kamar }}</h3>
                    <p class="text-xs text-slate-400 mt-2 line-clamp-2">{{ $kamar->fasilitas }}</p>
                </div>
            </div>
            <div class="px-5 pb-5">
                <a href="{{ route('pengguna.reservasi.create', $kamar->id_kamar) }}" class="block text-center bg-slate-800 hover:bg-amber-500 hover:text-slate-900 text-slate-200 font-medium py-2 rounded-lg transition text-sm">
                    Pilih Kamar
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection