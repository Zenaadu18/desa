<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Pengaduan;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBerita'       => Berita::count(),
            'totalGaleri'       => Galeri::count(),
            'beritaHariIni'     => Berita::whereDate('created_at', today())->count(),
            'pengajuanPending'  => Pengajuan::where('status', 'pending')->count(),
            'pengajuanDiproses' => Pengajuan::where('status', 'diproses')->count(),
            'pengaduanBaru'     => Pengaduan::where('status', 'pending')->count(),
            'recentBeritas'     => Berita::latest()->take(5)->get(),
        ]);
    }
}
