<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apbdesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ApbdesaController extends Controller
{
    public function index(Request $request)
{
    // 1. Tangkap tahun dari request (default 2026 sesuai database Anda)
    $tahun = $request->get('tahun', 2026);

    // 2. Ambil data mentah untuk ditampilkan di tabel
    $apbdesa = \App\Models\Apbdesa::where('tahun', $tahun)
                ->orderBy('jenis', 'asc')
                ->get();

    // Hitung Anggaran
$total_pendapatan = \App\Models\Apbdesa::where('tahun', $tahun)->where('jenis', 'pendapatan')->sum('anggaran');
$total_belanja = \App\Models\Apbdesa::where('tahun', $tahun)->where('jenis', 'belanja')->sum('anggaran');

// Hitung Realisasi (Ini yang akan membedakan card kiri dan kanan secara visual)
$realisasi_pendapatan = \App\Models\Apbdesa::where('tahun', $tahun)->where('jenis', 'pendapatan')->sum('realisasi');
$realisasi_belanja = \App\Models\Apbdesa::where('tahun', $tahun)->where('jenis', 'belanja')->sum('realisasi');

return view('admin.apbdesa.index', compact(
    'apbdesa', 'tahun', 
    'total_pendapatan', 'total_belanja', 
    'realisasi_pendapatan', 'realisasi_belanja'
));
}

public function create()
    {
        return view('admin.apbdesa.create');
    }

public function edit($id)
    {
        // 1. Cari data berdasarkan ID, jika tidak ada tampilkan 404
        $apbdesa = \App\Models\Apbdesa::findOrFail($id);
        return view('admin.apbdesa.edit', compact('apbdesa'));
    }
    public function store(Request $request)
    {
        $validasi = $request->validate([
            'tahun' => 'required|digits:4',
            'jenis' => 'required|in:pendapatan,belanja',
            'kategori' => 'required|string|max:255',
            'anggaran' => 'required|numeric',
            'realisasi' => 'nullable|numeric',
        ]);

        Apbdesa::create($validasi);
        Cache::forget('beranda_data');

        return redirect()->back()->with('success', 'Data Anggaran berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $item = Apbdesa::findOrFail($id);
        $validasi = $request->validate([
            'tahun' => 'required|digits:4',
            'jenis' => 'required|in:pendapatan,belanja',
            'kategori' => 'required|string|max:255',
            'anggaran' => 'required|numeric',
            'realisasi' => 'nullable|numeric',
        ]);
        $item->update($validasi);
        Cache::forget('beranda_data');

        return redirect()->back()->with('success', 'Data Anggaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Apbdesa::destroy($id);
        Cache::forget('beranda_data');
        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}