<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageService;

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
        Galeri::create([
            'judul' => $request->judul,
            'foto'  => ImageService::uploadAndOptimize($request->file('foto'), 'galeri')
        ]);
        Cache::forget('beranda_data');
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
            ImageService::delete($galeri->foto);
            $namaFoto = ImageService::uploadAndOptimize($request->file('foto'), 'galeri');
        }

        $galeri->update([
            'judul' => $request->judul,
            'foto'  => $namaFoto
        ]);

        Cache::forget('beranda_data');

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        
        ImageService::delete($galeri->foto);
        
        $galeri->delete();

        Cache::forget('beranda_data');

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus!');
    }
}