<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

// Import untuk pengolahan gambar (Intervention Image v3)
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class BeritaController extends Controller
{
    /**
     * Menampilkan daftar semua berita
     */
    public function index(): View
    {
        $beritas = Berita::latest()->paginate(10); 
        
        return view('admin.berita.index', compact('beritas'));
    }

    /**
     * Menampilkan form tambah berita
     */
    public function create(): View
    {
        return view('admin.berita.create');
    }

    /**
     * Menyimpan berita baru
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul'  => 'required|max:255',
            'konten' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:10240' // Max 10MB
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            try {
                // Mencoba kompresi gambar jika library GD aktif
                $manager = new ImageManager(new Driver());
                $img = $manager->read($file);
                $img->scale(width: 1000);
                
                $path = storage_path('app/public/berita/' . $namaGambar);
                $img->save($path, quality: 70);
            } catch (\Throwable $e) {
                // JALUR AMAN: Jika library GD error/tidak ditemukan di server,
                // simpan file asli tanpa kompresi agar aplikasi tidak crash.
                $file->storeAs('berita', $namaGambar, 'public');
            }
        }

        Berita::create([
            'judul'  => $request->judul,
            'slug'   => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar' => $namaGambar,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit berita
     */
    public function edit($id): View
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    /**
     * Memperbarui data berita
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul'  => 'required|max:255',
            'konten' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:10240'
        ]);

        $namaGambar = $berita->gambar;

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($berita->gambar) {
                Storage::disk('public')->delete('berita/' . $berita->gambar);
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            try {
                $manager = new ImageManager(new Driver());
                $img = $manager->read($file);
                $img->scale(width: 1000);
                $path = storage_path('app/public/berita/' . $namaGambar);
                $img->save($path, quality: 70);
            } catch (\Throwable $e) {
                $file->storeAs('berita', $namaGambar, 'public');
            }
        }

        $berita->update([
            'judul'  => $request->judul,
            'slug'   => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar' => $namaGambar,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Menghapus berita
     */
    public function destroy($id): RedirectResponse
    {
        $berita = Berita::findOrFail($id);

        if ($berita->gambar) {
            Storage::disk('public')->delete('berita/' . $berita->gambar);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }

    /**
     * Menampilkan detail berita (untuk sisi publik/admin)
     */
    public function show($slug): View
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('berita.show', compact('berita'));
    }
}