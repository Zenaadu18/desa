<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

use Illuminate\Support\Facades\File;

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
        'foto'  => 'required|image|mimes:jpeg,png,jpg|max:5120'
    ]);

    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        
        // Simpan file asli ke folder storage/app/public/galeri
        // Nama file akan otomatis di-generate secara unik oleh Laravel
        $path = $file->store('galeri', 'public'); 
        
        // Ambil nama filenya saja untuk simpan ke DB
        $namaFoto = basename($path);

        Galeri::create([
            'judul' => $request->judul,
            'foto'  => $namaFoto
        ]);
    }

    return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil disimpan!');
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
    // Hapus foto lama
    if ($galeri->foto) {
        Storage::disk('public')->delete('galeri/' . $galeri->foto);
    }

    $file = $request->file('foto');

    $namaFoto = uniqid() . '.webp';

    // Pakai ImageManager (v3)
    $manager = new ImageManager(
        new Driver()
    );

    $image = $manager->read($file)
        ->scale(width: 1200)
        ->toWebp(75);

    $image->save(storage_path('app/public/galeri/' . $namaFoto));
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