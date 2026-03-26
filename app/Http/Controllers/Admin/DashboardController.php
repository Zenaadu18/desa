<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;

class DashboardController extends Controller
{
    // File: app/Http/Controllers/Admin/DashboardController.php

public function index()
{
    $totalBerita = Berita::count();
    $totalGaleri = Galeri::count();
    $beritaTerbaru = Berita::latest()->take(5)->get();

    // Panggil isinya, jangan bingkainya!
    return view('admin.dashboard', [
        'totalBerita'   => \App\Models\Berita::count(),
        'totalGaleri'   => \App\Models\Galeri::count(),
        'beritaHariIni' => \App\Models\Berita::whereDate('created_at', today())->count(),
        'recentBeritas' => \App\Models\Berita::latest()->take(5)->get(),
    ]);
}
}