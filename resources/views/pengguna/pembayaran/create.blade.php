@extends('layouts.pengguna')

@section('title', 'Upload Pembayaran - Grand Hotel')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('pengguna.riwayat.index') }}" class="text-sm text-slate-400 hover:text-amber-400 inline-block mb-4">
        ← Lihat Riwayat Reservasi
    </a>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6">
        <div>
            <h2 class="text-xl font-bold text-amber-400">Pembayaran Reservasi #{{ $reservasi->id_reservasi }}</h2>
            <p class="text-xs text-slate-400 mt-1">Silakan transfer sesuai nominal tagihan lalu unggah bukti transfer.</p>
        </div>

        <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-slate-400">Kamar</span>
                <span class="font-medium">{{ $reservasi->kamar->tipe_kamar }} (No. {{ $reservasi->kamar->nomor_kamar }})</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Jadwal</span>
                <span>{{ $reservasi->checkin->format('d M Y') }} - {{ $reservasi->checkout->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between border-t border-slate-800 pt-2">
                <span class="text-slate-400">Total Tagihan</span>
                <span class="text-amber-400 font-bold text-base">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-amber-500/10 border border-amber-500/30 rounded-xl p-4 text-xs text-amber-200 space-y-1">
            <p class="font-semibold text-amber-400">Informasi Rekening Tujuan:</p>
            <p>Bank BCA: <strong>1234567890</strong> a.n. <strong>PT Grand Hotel Indonesia</strong></p>
            <p>Bank Mandiri: <strong>0987654321</strong> a.n. <strong>PT Grand Hotel Indonesia</strong></p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500 text-red-400 text-sm p-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('pengguna.pembayaran.store', $reservasi->id_reservasi) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm mb-1 text-slate-300">Upload Bukti Transfer (JPG/PNG, Max 2MB)</label>
                <input type="file" name="bukti" accept="image/*" required
                       class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
            </div>

            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold py-2.5 rounded-lg transition">
                Kirim Bukti Pembayaran
            </button>
        </form>
    </div>
</div>
@endsection