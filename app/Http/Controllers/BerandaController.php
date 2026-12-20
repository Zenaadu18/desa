<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Apbdesa;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\HeroBanner;
use App\Models\Penduduks;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BerandaController extends Controller
{
    public function index(Request $request): View
{
    // Bungkus semua query di dalam Cache::remember (1800 detik = 30 menit)
    $data = Cache::remember('beranda_data', 1800, function () {
        $tahun = date('Y');
        $apbData = \App\Models\Apbdesa::where('tahun', $tahun)->get();
        $statistikCtrl = new StatistikController();

        return [
            'heroBanners' => HeroBanner::active()->get(),
            'infos' => Announcement::where('is_active', true)->orderBy('order', 'asc')->get(),
            'galeris' => Galeri::latest()->take(6)->get(),
            'beritas' => Berita::latest()->take(6)->get(),
            'totalPenduduk' => $this->TotalPenduduk()['total_jiwa'],
            'statsData' => $statistikCtrl->getSummaryBeranda(),
            
            // APBDesa Data
            'tahun' => $tahun,
            'total_pendapatan' => $apbData->where('jenis', 'pendapatan')->sum('anggaran'),
            'realisasi_pendapatan' => $apbData->where('jenis', 'pendapatan')->sum('realisasi'),
            'total_belanja' => $apbData->where('jenis', 'belanja')->sum('anggaran'),
            'realisasi_belanja' => $apbData->where('jenis', 'belanja')->sum('realisasi'),
            'list_pendapatan' => $apbData->where('jenis', 'pendapatan'),
            'list_belanja' => $apbData->where('jenis', 'belanja'),
        ];
    });

    // 5. Kirim data ke view 'beranda'
    return view('beranda', $data);
}

    public function TotalPenduduk()
    {
         $data['total_jiwa'] = Penduduks::count();
         return $data;
    }
}