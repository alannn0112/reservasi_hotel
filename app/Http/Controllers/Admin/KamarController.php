<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::orderBy('nomor_kamar', 'asc')->get();
        return view('admin.kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('admin.kamar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar',
            'tipe_kamar' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:tersedia,tidak tersedia',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img'), $filename);
            $validated['gambar'] = $filename;
        }

        Kamar::create($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        return view('admin.kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar,' . $kamar->id_kamar . ',id_kamar',
            'tipe_kamar' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:tersedia,tidak tersedia',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika bukan gambar bawaan seeder
            if ($kamar->gambar && !in_array($kamar->gambar, ['kamar1.jpg', 'kamar2.jpg', 'kamar3.jpg'])) {
                $oldPath = public_path('assets/img/' . $kamar->gambar);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img'), $filename);
            $validated['gambar'] = $filename;
        }

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->gambar && !in_array($kamar->gambar, ['kamar1.jpg', 'kamar2.jpg', 'kamar3.jpg'])) {
            $oldPath = public_path('assets/img/' . $kamar->gambar);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil dihapus.');
    }
}