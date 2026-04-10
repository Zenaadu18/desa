<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Penduduks;
use Illuminate\Contracts\View\View;
use App\Models\Announcement;
use App\Models\Apbdesa;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request): View
{
    // 1. Ambil data Info/Announcement untuk Marquee (Data Baru)
    $infos = Announcement::where('is_active', true)
                        ->orderBy('order', 'asc')
                        ->get();

    // 2. Ambil 6 foto terbaru dari Galeri untuk Hero Slider
    $galeris = Galeri::latest()->take(6)->get();

    // 3. Ambil 6 berita terbaru untuk Slider Berita
    $beritas = Berita::latest()->take(6)->get();

    // 4. Ambil data total penduduk
    $res = $this->TotalPenduduk();
    $totalPenduduk = $res['total_jiwa'];

    $statistikCtrl = new StatistikController();
    $statsData = $statistikCtrl->getSummaryBeranda();

    // --- TAMBAHAN LOGIKA APBDESA ---
    $tahun = 2026;
    $apbData = \App\Models\Apbdesa::where('tahun', $tahun)->get();

    // Data untuk Card 1 (Ringkasan Global)
    $total_pendapatan = $apbData->where('jenis', 'pendapatan')->sum('anggaran');
    $realisasi_pendapatan = $apbData->where('jenis', 'pendapatan')->sum('realisasi');
    
    $total_belanja = $apbData->where('jenis', 'belanja')->sum('anggaran');
    $realisasi_belanja = $apbData->where('jenis', 'belanja')->sum('realisasi');

    // Data untuk Card 2 & 3 (List Detail)
    $list_pendapatan = $apbData->where('jenis', 'pendapatan');
    $list_belanja = $apbData->where('jenis', 'belanja');
    // -------------------------------

    // 5. Kirim data ke view 'beranda'
    return view('beranda', compact(
        'infos', // Pastikan infos dikirim ke view
        'galeris', 
        'beritas', 
        'totalPenduduk', 
        'statsData',
        'total_pendapatan', 
        'realisasi_pendapatan',
        'total_belanja', 
        'realisasi_belanja',
        'list_pendapatan', 
        'list_belanja', 
        'tahun'
    ));
}

    public function TotalPenduduk()
    {
         $data['total_jiwa'] = Penduduks::count();
         return $data;
    }
}