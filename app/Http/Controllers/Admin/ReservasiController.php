<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasis = Reservasi::with(['user', 'kamar', 'pembayaran'])
            ->orderByDesc('id_reservasi')
            ->get();

        return view('admin.reservasi.index', compact('reservasis'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,dibatalkan,selesai',
        ]);

        $reservasi->update(['status' => $validated['status']]);

        return back()->with('success', "Status reservasi #{$reservasi->id_reservasi} berhasil diperbarui.");
    }
}