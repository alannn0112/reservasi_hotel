<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    public function daftarKamar()
    {
        $kamars = Kamar::where('status', 'tersedia')
            ->orderBy('harga', 'asc')
            ->get();

        return view('pengguna.kamar.index', compact('kamars'));
    }

    public function create(Kamar $kamar)
    {
        if ($kamar->status !== 'tersedia') {
            return redirect()->route('pengguna.kamar.index')
                ->withErrors(['kamar' => 'Maaf, kamar ini sedang tidak tersedia.']);
        }

        return view('pengguna.reservasi.create', compact('kamar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'checkin' => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin',
        ], [
            'checkin.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'checkout.after' => 'Tanggal check-out harus setelah tanggal check-in.',
        ]);

        $kamar = Kamar::findOrFail($validated['id_kamar']);

        // Cek apakah kamar sudah dibooking pada rentang tanggal tersebut (Date Overlap Check)
        $bentrok = Reservasi::where('id_kamar', $kamar->id_kamar)
            ->whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->where(function ($query) use ($validated) {
                $query->where('checkin', '<', $validated['checkout'])
                      ->where('checkout', '>', $validated['checkin']);
            })
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->withErrors(['checkin' => 'Kamar sudah dipesan pada rentang tanggal tersebut. Silakan pilih tanggal atau kamar lain.']);
        }

        $checkin = Carbon::parse($validated['checkin']);
        $checkout = Carbon::parse($validated['checkout']);
        $jumlahMalam = $checkin->diffInDays($checkout);
        $totalHarga = $jumlahMalam * $kamar->harga;

        $reservasi = Reservasi::create([
            'id_user' => Auth::id(),
            'id_kamar' => $kamar->id_kamar,
            'checkin' => $validated['checkin'],
            'checkout' => $validated['checkout'],
            'total_harga' => $totalHarga,
            'status' => 'menunggu',
        ]);

        // Sementara arahkan ke dashboard dengan pesan sukses (di Commit 6 akan diarahkan ke halaman upload pembayaran)
        return redirect()->route('pengguna.dashboard')
            ->with('success', "Reservasi kamar {$kamar->nomor_kamar} berhasil dibuat ({$jumlahMalam} malam). Total: Rp " . number_format($totalHarga, 0, ',', '.'));
    }
}