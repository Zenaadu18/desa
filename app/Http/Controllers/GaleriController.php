<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Contracts\View\View;

class GaleriController extends Controller
{
    /**
     * Menampilkan daftar galeri (Index)
     */
    public function index(): View
    {
        // Ambil data terbaru dari database
        $galeris = Galeri::latest()->get();
        
        // Sesuaikan nama variabel yang dikirim ke view
        return view('galeri.index', compact('galeris'));
    }

    /**
     * Menampilkan detail satu foto (Show)
     */
    public function show($id): View
    {
        // Cari foto berdasarkan ID atau munculkan 404 jika tidak ada
        $item = Galeri::findOrFail($id);

        // Fitur "Next": Mencari ID foto selanjutnya yang lebih besar
        $next_item = Galeri::where('id', '>', $id)->first();
        
        // Jika tidak ada foto berikutnya, kembali ke foto pertama (loop)
        $next_id = $next_item ? $next_item->id : Galeri::min('id');

        return view('galeri.show', compact('item', 'next_id'));
    }
}