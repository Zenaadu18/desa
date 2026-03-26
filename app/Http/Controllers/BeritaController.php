<?php

namespace App\Http\Controllers;

use App\Models\Berita; 
use Illuminate\Http\Request; 
use Illuminate\Support\Str; 
use Illuminate\Contracts\View\View;

class BeritaController extends Controller
{
    /**
     * UNTUK USER: Daftar Berita (Halaman Depan)
     */
    public function index()
{
    // Mengambil data dari database menggunakan Model Berita
    $beritas = \App\Models\Berita::latest()->get(); 

    // Pastikan nama di dalam compact('...') sama dengan di View ($...)
    return view('berita.index', compact('beritas'));
}

    /**
     * UNTUK ADMIN: Daftar Berita (Dashboard)
     */
    public function adminIndex(): View
    {
        $beritas = Berita::latest()->get();
        return view('admin.berita.index', compact('beritas'));
    }

    /**
     * UNTUK ADMIN: Form Tambah
     */
    public function create(): View
    {
        return view('admin.berita.create');
    }

    /**
 * UNTUK ADMIN: Simpan Berita Baru
 */
public function store(Request $request)
{
    $request->validate([
        'judul' => 'required|max:255',
        'konten' => 'required',
        'gambar' => 'image|mimes:jpeg,png,jpg|max:2048'
    ]);

    $namaGambar = null;
    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $namaGambar = time() . '_' . $file->getClientOriginalName();
        
        // GUNAKAN DISK PUBLIC: Ini akan otomatis masuk ke storage/app/public/berita
        $file->storeAs('berita', $namaGambar, 'public');
    }

    Berita::create([
        'judul'  => $request->judul,
        'slug'   => Str::slug($request->judul),
        'konten' => $request->konten,
        'gambar' => $namaGambar,
    ]);

    return redirect('/admin/berita')->with('success', 'Berita berhasil diterbitkan!');
}

/**
 * UNTUK ADMIN: Proses Update
 */
public function update(Request $request, $id)
{
    $berita = Berita::findOrFail($id);

    $request->validate([
        'judul' => 'required|max:255',
        'konten' => 'required',
        'gambar' => 'image|mimes:jpeg,png,jpg|max:2048'
    ]);

    if ($request->hasFile('gambar')) {
        // Hapus gambar lama jika ada
        if ($berita->gambar) {
            // Gunakan Disk 'public' agar path-nya sesuai
            \Illuminate\Support\Facades\Storage::disk('public')->delete('berita/' . $berita->gambar);
        }
        
        $file = $request->file('gambar');
        $namaGambar = time() . '_' . $file->getClientOriginalName();
        
        // Simpan ke disk public
        $file->storeAs('berita', $namaGambar, 'public');
        $berita->gambar = $namaGambar;
    }

    $berita->update([
        'judul'  => $request->judul,
        'slug'   => Str::slug($request->judul),
        'konten' => $request->konten,
        'gambar' => $berita->gambar,
    ]);

    return redirect('/admin/berita')->with('success', 'Berita berhasil diperbarui!');
}

    /**
     * UNTUK USER: Detail Berita
     */
    public function show($slug) // Ubah parameter dari $id ke $slug
{
    // Cari berdasarkan kolom slug, bukan ID
    $berita = Berita::where('slug', $slug)->firstOrFail();
    
    return view('berita.show', compact('berita'));
}
}