<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita; 
use Illuminate\Http\Request; 
use Illuminate\Support\Str; 
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageService;

class BeritaController extends Controller
{
    /**
     * Tampilan daftar berita di Dashboard Admin
     */
    public function index(): View
    {
        $beritas = Berita::latest()->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    /**
     * Form tambah berita
     */
    public function create(): View
    {
        return view('admin.berita.create');
    }

    /**
     * Simpan berita baru ke Database
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'             => 'required|max:255',
            'konten'            => 'required',
            'kategori'          => 'required', 
            'keterangan_gambar' => 'required', 
            'gambar'            => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        Berita::create([
            'judul'             => $request->judul,
            'slug'              => Str::slug($request->judul),
            'konten'            => $request->konten,
            'kategori'          => $request->kategori, 
            'keterangan_gambar' => $request->keterangan_gambar,
            'gambar'            => ImageService::uploadAndOptimize($request->file('gambar'), 'berita'),
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diterbitkan!');
    }

    public function edit($id): View
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    /**
     * Update berita yang sudah ada
     */
    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul'             => 'required|max:255',
            'konten'            => 'required',
            'kategori'          => 'required',
            'keterangan_gambar' => 'required',
            'gambar'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $namaGambar = $berita->gambar;
        if ($request->hasFile('gambar')) {
            ImageService::delete($berita->gambar);
            $namaGambar = ImageService::uploadAndOptimize($request->file('gambar'), 'berita');
        }

        $berita->update([
            'judul'             => $request->judul,
            'slug'              => Str::slug($request->judul),
            'kategori'          => $request->kategori,
            'konten'            => $request->konten,
            'keterangan_gambar' => $request->keterangan_gambar,
            'gambar'            => $namaGambar,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        ImageService::delete($berita->gambar);
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }
}