<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with(['reservasi.user', 'reservasi.kamar'])
            ->orderByDesc('id_pembayaran')
            ->get();

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $pembayaran->update(['status' => $validated['status']]);

        // Otomatis konfirmasi reservasi jika pembayaran diterima
        if ($validated['status'] === 'diterima') {
            $pembayaran->reservasi->update(['status' => 'dikonfirmasi']);
        }

        return back()->with('success', 'Status pembayaran berhasil diverifikasi.');
    }
}