<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Pengguna\ReservasiController as PenggunaReservasiController;
use App\Http\Controllers\Pengguna\PembayaranController as PenggunaPembayaranController;
use App\Models\Kamar;
use App\Models\Reservasi;

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Group Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalKamar = Kamar::count();
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();
        $totalReservasi = Reservasi::count();
        $totalPendapatan = Reservasi::whereIn('status', ['dikonfirmasi', 'selesai'])->sum('total_harga');

        return view('admin.dashboard', compact('totalKamar', 'kamarTersedia', 'totalReservasi', 'totalPendapatan'));
    })->name('dashboard');

    Route::resource('kamar', KamarController::class)->except(['show']);

    Route::get('/reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('reservasi.status');

    Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::patch('/pembayaran/{pembayaran}/verifikasi', [AdminPembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');

    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [AdminLaporanController::class, 'cetak'])->name('laporan.cetak');
});

// Group Pengguna
Route::middleware(['auth', 'role:pengguna'])->prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/dashboard', function () {
        $kamarTerbaru = Kamar::where('status', 'tersedia')->take(3)->get();
        return view('pengguna.dashboard', compact('kamarTerbaru'));
    })->name('dashboard');

    Route::get('/kamar', [PenggunaReservasiController::class, 'daftarKamar'])->name('kamar.index');
    Route::get('/reservasi/{kamar}', [PenggunaReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [PenggunaReservasiController::class, 'store'])->name('reservasi.store');

    Route::get('/riwayat', [PenggunaReservasiController::class, 'riwayat'])->name('riwayat.index');
    Route::patch('/reservasi/{reservasi}/batal', [PenggunaReservasiController::class, 'batal'])->name('reservasi.batal');
    Route::get('/reservasi/{reservasi}/cetak', [PenggunaReservasiController::class, 'cetak'])->name('reservasi.cetak');

    Route::get('/pembayaran/{reservasi}', [PenggunaPembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran/{reservasi}', [PenggunaPembayaranController::class, 'store'])->name('pembayaran.store');
});