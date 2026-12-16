<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        $query = Reservasi::with(['user', 'kamar'])
            ->whereIn('status', ['dikonfirmasi', 'selesai']);

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('checkin', [$tanggalMulai, $tanggalSelesai]);
        }

        $reservasis = $query->orderBy('checkin', 'desc')->get();
        $totalPendapatan = $reservasis->sum('total_harga');

        return view('admin.laporan.index', compact(
            'reservasis',
            'totalPendapatan',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }

    public function cetak(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        $query = Reservasi::with(['user', 'kamar'])
            ->whereIn('status', ['dikonfirmasi', 'selesai']);

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('checkin', [$tanggalMulai, $tanggalSelesai]);
        }

        $reservasis = $query->orderBy('checkin', 'asc')->get();
        $totalPendapatan = $reservasis->sum('total_harga');

        return view('admin.laporan.cetak', compact(
            'reservasis',
            'totalPendapatan',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}