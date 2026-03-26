<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class BerandaController extends Controller
{
    public function index(Request $request): View
    {
        // 1. Ambil 3 foto terbaru dari Galeri untuk Hero Slider
        $galeris = Galeri::latest()->take(3)->get();

        // 2. Ambil 6 berita terbaru untuk Slider Berita
        $beritas = Berita::latest()->take(6)->get();

        // 3. Kirim data ke view 'beranda'
        return view('beranda', compact('galeris', 'beritas'));
    }
}