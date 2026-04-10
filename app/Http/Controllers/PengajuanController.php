<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LampiranPengajuan;
use App\Models\Layanan;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    // Menampilkan daftar riwayat pengajuan milik si warga tersebut
    public function index()
{
    $riwayat = Pengajuan::where('user_id', Auth::id())
                ->with('layanan')
                ->latest()
                ->get();
    
    // Sesuaikan path view jika folder Anda adalah resources/views/layanan/index.blade.php
    return view('layanan.index', compact('riwayat'));
}

    // Menampilkan form pilih layanan dan isi data
    public function create($slug)
{
    // Cari data layanan berdasarkan slug (skck, sku, akta, dll)
    $layanan = Layanan::where('slug', $slug)->firstOrFail();

    // Arahkan ke file blade yang sudah Anda punya (misal: resources/views/layanan/skck.blade.php)
    return view('layanan.' . $slug, compact('layanan'));
}

public function pilihLayanan()
    {
        // Mengambil semua data layanan dari database
        $layanans = Layanan::all(); 

        // Mengarahkan ke file resources/views/layanan/daftar.blade.php
        return view('layanan.daftar', compact('layanans'));
    }

    // Menyimpan pengajuan warga (Logic 3 Tabel)
    // Menyimpan pengajuan warga
public function store(Request $request)
{
    // 1. Validasi Dinamis
    // Kita buat required|file agar fleksibel untuk PDF atau Gambar
    $request->validate([
        'layanan_id' => 'required|exists:layanan,id',
        'lampiran_file' => 'required|array', 
        'lampiran_file.*' => 'file|mimes:jpeg,png,jpg,pdf|max:5120', // Naikkan ke 5MB untuk PDF
    ]);

    // 2. Simpan ke tabel 'pengajuan'
    $pengajuan = Pengajuan::create([
        'user_id'    => Auth::id(),
        'layanan_id' => $request->layanan_id,
        'status'     => 'pending',
        // Pastikan kode_tracking di-generate jika tidak ada di bootable model
        'kode_tracking' => 'REG-' . date('Ymd') . strtoupper(\Illuminate\Support\Str::random(5)),
    ]);

    // 3. Simpan Data Form (Semua input text/radio/select masuk ke JSON)
    $isiForm = $request->except(['_token', 'layanan_id', 'lampiran_file']);
    $pengajuan->detail()->create([
        'data_form' => json_encode($isiForm) // Simpan sebagai JSON
    ]);

    // 4. Simpan File secara Dinamis
    if ($request->hasFile('lampiran_file')) {
        foreach ($request->file('lampiran_file') as $key => $file) {
            // $key di sini akan mengambil 'nama' dari input file di Blade
            // Contoh: <input name="lampiran_file[KTP]"> maka $key adalah 'KTP'
            
            $folderName = $pengajuan->kode_tracking;
            $path = $file->store('pengajuan/' . $folderName, 'public');
            
            $pengajuan->lampiran()->create([
                'judul_file' => strtoupper($key), // Simpan label (KTP, KK, dll)
                'path_file' => $path
            ]);
        }
    }

    return redirect()->route('pengajuan.index')->with('success', 'Permohonan berhasil dikirim!');
}

public function show($id)
{
    // Ambil data pengajuan beserta relasinya
    $pengajuan = Pengajuan::with(['layanan', 'detail', 'lampiran'])
                ->where('user_id', Auth::id())
                ->findOrFail($id);

    // Decode data JSON dari detail agar bisa dibaca di Blade sebagai array
    $dataForm = json_decode($pengajuan->detail->data_form, true);

    return view('layanan.show', compact('pengajuan', 'dataForm'));
}



}