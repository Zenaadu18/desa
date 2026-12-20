<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index(): View
    {
        $beritas = Berita::latest()->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    public function create(): View
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'             => 'required|max:255',
            'konten'            => 'required',
            'kategori'          => 'required',
            'keterangan_gambar' => 'required',
            'gambar'            => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        Berita::create([
            'judul'             => $request->judul,
            'slug'              => $this->makeUniqueSlug($request->judul),
            'konten'            => $request->konten,
            'kategori'          => $request->kategori,
            'keterangan_gambar' => $request->keterangan_gambar,
            'gambar'            => ImageService::uploadAndOptimize($request->file('gambar'), 'berita'),
        ]);

        Cache::forget('beranda_data');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diterbitkan!');
    }

    public function edit($id): View
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul'             => 'required|max:255',
            'konten'            => 'required',
            'kategori'          => 'required',
            'keterangan_gambar' => 'required',
            'gambar'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $namaGambar = $berita->gambar;
        if ($request->hasFile('gambar')) {
            ImageService::delete($berita->gambar);
            $namaGambar = ImageService::uploadAndOptimize($request->file('gambar'), 'berita');
        }

        $berita->update([
            'judul'             => $request->judul,
            'slug'              => $this->makeUniqueSlug($request->judul, $berita->id),
            'kategori'          => $request->kategori,
            'konten'            => $request->konten,
            'keterangan_gambar' => $request->keterangan_gambar,
            'gambar'            => $namaGambar,
        ]);

        Cache::forget('beranda_data');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        ImageService::delete($berita->gambar);
        $berita->delete();

        Cache::forget('beranda_data');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }

    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $counter = 2;

        while (Berita::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
