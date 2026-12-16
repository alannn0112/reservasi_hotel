@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Ringkasan Statistik Hotel')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-slate-900 border border-slate-800 p-6 rounded-xl">
        <p class="text-sm text-slate-400">Total Kamar</p>
        <p class="text-3xl font-bold text-amber-400 mt-2">{{ $totalKamar }}</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-6 rounded-xl">
        <p class="text-sm text-slate-400">Kamar Tersedia</p>
        <p class="text-3xl font-bold text-emerald-400 mt-2">{{ $kamarTersedia }}</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-6 rounded-xl">
        <p class="text-sm text-slate-400">Total Reservasi</p>
        <p class="text-3xl font-bold text-sky-400 mt-2">{{ $totalReservasi }}</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-6 rounded-xl">
        <p class="text-sm text-slate-400">Pendapatan Dikonfirmasi</p>
        <p class="text-2xl font-bold text-amber-400 mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-slate-900 border border-slate-800 p-6 rounded-xl">
    <h3 class="text-lg font-semibold mb-2">Selamat Datang, {{ auth()->user()->nama }}</h3>
    <p class="text-sm text-slate-400">Gunakan menu di samping kiri untuk mengelola data kamar, memverifikasi pembayaran tamu, dan mencetak laporan reservasi.</p>
</div>
@endsection