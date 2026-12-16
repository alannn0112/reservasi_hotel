@extends('layouts.admin')

@section('title', 'Edit Kamar - Admin')
@section('header', 'Edit Data Kamar ' . $kamar->nomor_kamar)

@section('content')
<div class="max-w-2xl bg-slate-900 border border-slate-800 rounded-xl p-6">
    @if ($errors->any())
        <div class="bg-red-500/10 border border-red-500 text-red-400 text-sm p-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kamar.update', $kamar->id_kamar) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm mb-1 text-slate-300">Nomor Kamar</label>
                <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required
                       class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:border-amber-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm mb-1 text-slate-300">Tipe Kamar</label>
                <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" required
                       class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:border-amber-400 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm mb-1 text-slate-300">Harga per Malam (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $kamar->harga) }}" required
                       class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:border-amber-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm mb-1 text-slate-300">Status</label>
                <select name="status" class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:border-amber-400 focus:outline-none">
                    <option value="tersedia" {{ old('status', $kamar->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="tidak tersedia" {{ old('status', $kamar->status) == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm mb-1 text-slate-300">Fasilitas</label>
            <textarea name="fasilitas" rows="3"
                      class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:border-amber-400 focus:outline-none">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
        </div>

        <div>
            <label class="block text-sm mb-1 text-slate-300">Ganti Foto Kamar (Opsional)</label>
            @if ($kamar->gambar)
                <img src="{{ asset('assets/img/' . $kamar->gambar) }}" alt="Preview" class="w-28 h-20 object-cover rounded-lg mb-2 border border-slate-700">
            @endif
            <input type="file" name="gambar" accept="image/*"
                   class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
        </div>

        <div class="flex items-center space-x-3 pt-2">
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold px-6 py-2.5 rounded-lg transition">
                Perbarui Kamar
            </button>
            <a href="{{ route('admin.kamar.index') }}" class="text-sm text-slate-400 hover:text-slate-200">Batal</a>
        </div>
    </form>
</div>
@endsection