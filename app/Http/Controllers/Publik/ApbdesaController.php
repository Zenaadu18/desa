<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Apbdesa;
use Illuminate\Http\Request;

class ApbdesaController extends Controller
{
    // Method untuk Sub-Menu 3: Infografis (Utama)
    public function index(Request $request)
{
    $tahun = $request->get('tahun', 2026);
    $data = Apbdesa::where('tahun', $tahun)->get();
    
    $pendapatan = $data->where('jenis', 'pendapatan');
    $belanja = $data->where('jenis', 'belanja');

    // Gunakan underscore agar sesuai dengan pemanggilan di Blade dan compact
    $total_pendapatan = $pendapatan->sum('anggaran');
    $total_belanja = $belanja->sum('anggaran');
    $total_realisasi_belanja = $belanja->sum('realisasi');
    
    $persen_total = $total_belanja > 0 ? round(($total_realisasi_belanja / $total_belanja) * 100, 1) : 0;

    // Sekarang variabel ini sudah ada ($total_pendapatan dan $total_belanja)
    return view('apbdesa.infografis', compact(
        'pendapatan', 
        'belanja', 
        'total_pendapatan', 
        'total_belanja', 
        'persen_total', 
        'tahun'
    ));
}

    // Method untuk Sub-Menu 1: Pendapatan
    public function pendapatan(Request $request)
    {
        $tahun = $request->get('tahun', 2026);
        $pendapatan = Apbdesa::where('tahun', $tahun)->where('jenis', 'pendapatan')->get();
        
        return view('apbdesa.pendapatan', compact('pendapatan', 'tahun'));
    }

    // Method untuk Sub-Menu 2: Belanja
    public function belanja(Request $request)
    {
        $tahun = $request->get('tahun', 2026);
        $belanja = Apbdesa::where('tahun', $tahun)->where('jenis', 'belanja')->get();
        
        return view('apbdesa.belanja', compact('belanja', 'tahun'));
    }
}