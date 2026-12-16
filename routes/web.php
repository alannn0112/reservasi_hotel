<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\AuthController;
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
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalKamar = Kamar::count();
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();
        $totalReservasi = Reservasi::count();
        $totalPendapatan = Reservasi::whereIn('status', ['dikonfirmasi', 'selesai'])->sum('total_harga');

        return view('admin.dashboard', compact('totalKamar', 'kamarTersedia', 'totalReservasi', 'totalPendapatan'));
    })->name('dashboard');

    Route::resource('kamar', KamarController::class)->except(['show']);
});

// Group Pengguna
Route::middleware(['auth', 'role:pengguna'])->prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/dashboard', function () {
        $kamarTerbaru = Kamar::where('status', 'tersedia')->take(3)->get();
        return view('pengguna.dashboard', compact('kamarTerbaru'));
    })->name('dashboard');
});