<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
{
    // Gunakan paginate, bukan get()
    // Angka 10 adalah jumlah data per halaman
    $galeris = Galeri::latest()->paginate(10); 

    return view('admin.galeri.index', compact('galeris'));
}

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'foto'  => 'required|image|mimes:jpeg,png,jpg|max:5120' // Maks 5MB
        ]);

        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            // Menggunakan format yang sama dengan BeritaController
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            
            // Simpan ke storage/app/public/galeri
            $file->storeAs('galeri', $namaFoto, 'public');
        }

        Galeri::create([
            'judul' => $request->judul,
            'foto'  => $namaFoto
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil ditambahkan ke Galeri!');
    }

    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);
        
        $request->validate([
            'judul' => 'required|max:255',
            'foto'  => 'nullable|image|mimes:jpeg,png,jpg|max:5120'
        ]);

        $namaFoto = $galeri->foto; // Ambil nama lama jika tidak ganti foto

        if ($request->hasFile('foto')) {
            // Hapus foto lama dari disk public
            if ($galeri->foto) {
                Storage::disk('public')->delete('galeri/' . $galeri->foto);
            }
            
            // Upload foto baru
            $file = $request->file('foto');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('galeri', $namaFoto, 'public');
        }

        $galeri->update([
            'judul' => $request->judul,
            'foto'  => $namaFoto
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        
        // Pastikan file fisik juga dihapus
        if ($galeri->foto) {
            Storage::disk('public')->delete('galeri/' . $galeri->foto);
        }
        
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus!');
    }
}