<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        // Menggunakan paginate agar sinkron dengan index yang rapi
        $galeris = Galeri::latest()->paginate(9);
        return view('galeri.index', compact('galeris'));
    }

    public function show($id)
    {
        // 1. Ambil data foto yang diklik
        $item = Galeri::findOrFail($id);

        // 2. Logika untuk Tombol 'Next'
        // Mencari ID yang lebih besar dari sekarang (foto setelahnya)
        $next = Galeri::where('id', '>', $item->id)->orderBy('id', 'asc')->first();

        // Jika tidak ada foto berikutnya (sudah di ujung), balik ke foto pertama
        // atau Anda bisa isi dengan ID yang sama agar tidak error
        $next_id = $next ? $next->id : Galeri::min('id');

        return view('galeri.show', compact('item', 'next_id'));
    }
}