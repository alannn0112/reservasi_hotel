@extends('layouts.pengguna')

@section('title', 'Form Reservasi - Grand Hotel')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('pengguna.kamar.index') }}" class="text-sm text-slate-400 hover:text-amber-400 inline-block mb-4">
        ← Kembali ke Daftar Kamar
    </a>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden grid grid-cols-1 md:grid-cols-5">
        <!-- Info Kamar -->
        <div class="md:col-span-2 bg-slate-800/50 p-6 flex flex-col justify-between border-b md:border-b-0 md:border-r border-slate-800">
            <div>
                <img src="{{ asset('assets/img/' . ($kamar->gambar ?? 'kamar1.jpg')) }}"
                     alt="{{ $kamar->tipe_kamar }}" class="w-full h-40 object-cover rounded-xl mb-4">
                <span class="text-xs bg-amber-500/10 text-amber-400 px-2.5 py-1 rounded-full font-medium">
                    Kamar {{ $kamar->nomor_kamar }}
                </span>
                <h2 class="text-xl font-bold text-slate-100 mt-2">{{ $kamar->tipe_kamar }}</h2>
                <p class="text-xs text-slate-400 mt-2">{{ $kamar->fasilitas }}</p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-700">
                <p class="text-xs text-slate-400">Tarif per malam</p>
                <p class="text-lg font-bold text-emerald-400">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Form Booking -->
        <div class="md:col-span-3 p-6">
            <h3 class="text-lg font-bold text-amber-400 mb-4">Detail Pemesanan</h3>

            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500 text-red-400 text-sm p-3 rounded-lg mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('pengguna.reservasi.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="id_kamar" value="{{ $kamar->id_kamar }}">

                <div>
                    <label class="block text-sm mb-1 text-slate-300">Nama Pemesan</label>
                    <input type="text" value="{{ auth()->user()->nama }}" disabled
                           class="w-full px-4 py-2 rounded-lg bg-slate-950/60 border border-slate-800 text-slate-400 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm mb-1 text-slate-300">Tanggal Check-In</label>
                        <input type="date" id="checkin" name="checkin" value="{{ old('checkin', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}" required
                               class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:border-amber-400 focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-sm mb-1 text-slate-300">Tanggal Check-Out</label>
                        <input type="date" id="checkout" name="checkout"
                               value="{{ old('checkout', date('Y-m-d', strtotime('+1 day'))) }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                               class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:border-amber-400 focus:outline-none text-sm">
                    </div>
                </div>

                <!-- Ringkasan Harga Otomatis -->
                <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 space-y-2 text-sm">
                    <div class="flex justify-between text-slate-400">
                        <span>Durasi Menginap</span>
                        <span id="durasiText" class="text-slate-200 font-medium">1 Malam</span>
                    </div>
                    <div class="flex justify-between text-slate-400 border-t border-slate-800 pt-2">
                        <span>Total Pembayaran</span>
                        <span id="totalText" class="text-amber-400 font-bold text-base">
                            Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold py-2.5 rounded-lg transition">
                    Konfirmasi Reservasi
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const hargaPerMalam = {{ $kamar->harga }};
    const checkinInput = document.getElementById('checkin');
    const checkoutInput = document.getElementById('checkout');
    const durasiText = document.getElementById('durasiText');
    const totalText = document.getElementById('totalText');

    function hitungTotal() {
        const d1 = new Date(checkinInput.value);
        const d2 = new Date(checkoutInput.value);
        const diffTime = d2 - d1;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        if (diffDays > 0) {
            const total = diffDays * hargaPerMalam;
            durasiText.textContent = diffDays + ' Malam';
            totalText.textContent = 'Rp ' + total.toLocaleString('id-ID');
        } else {
            durasiText.textContent = 'Tanggal tidak valid';
            totalText.textContent = 'Rp 0';
        }
    }

    checkinInput.addEventListener('change', hitungTotal);
    checkoutInput.addEventListener('change', hitungTotal);
    hitungTotal();
</script>
@endsection