<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class PembayaranController extends Controller
{
    public function create(Reservasi $reservasi)
    {
        if ($reservasi->id_user !== Auth::id()) {
            abort(403);
        }

        $reservasi->load(['kamar', 'pembayaran']);

        return view('pengguna.pembayaran.create', compact('reservasi'));
    }

    public function store(Request $request, Reservasi $reservasi)
    {
        if ($reservasi->id_user !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'bukti' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $file = $request->file('bukti');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/upload'), $filename);

        // Jika sebelumnya ditolak dan user upload ulang, hapus file lama & perbarui record
        if ($reservasi->pembayaran) {
            $oldPath = public_path('assets/upload/' . $reservasi->pembayaran->bukti);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $reservasi->pembayaran->update([
                'bukti' => $filename,
                'status' => 'pending',
            ]);
        } else {
            Pembayaran::create([
                'id_reservasi' => $reservasi->id_reservasi,
                'bukti' => $filename,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('pengguna.riwayat.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }
}