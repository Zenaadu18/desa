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
    // 1. Validasi Dinamis (Tambahkan tanda_tangan)
    $request->validate([
        'layanan_id' => 'required|exists:layanan,id',
        'tanda_tangan' => 'required', // Tambahkan validasi ini
        'lampiran_file' => 'required|array', 
        'lampiran_file.*' => 'file|mimes:jpeg,png,jpg,pdf|max:5120',
    ]);

    // 2. Simpan ke tabel 'pengajuan'
    $pengajuan = Pengajuan::create([
        'user_id'       => Auth::id(),
        'layanan_id'    => $request->layanan_id,
        'status'        => 'pending',
        'kode_tracking' => 'REG-' . date('Ymd') . strtoupper(Str::random(5)),
    ]);

    // --- LOGIC TANDA TANGAN START ---
    if ($request->tanda_tangan) {
        $image_64 = $request->tanda_tangan; 
        
        // Mengambil format (png/jpg) dan data gambarnya
        $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1];   
        $replace = substr($image_64, 0, strpos($image_64, ',')+1); 
        $image = str_replace($replace, '', $image_64); 
        $image = str_replace(' ', '+', $image); 
        
        // Nama file unik: ttd_tracking_random.png
        $ttdName = 'ttd_' . $pengajuan->kode_tracking . '_' . Str::random(5) . '.' . $extension;
        
        // Simpan fisik file ke storage/app/public/ttd
        Storage::disk('public')->put('ttd/' . $ttdName, base64_decode($image));
        
        // Simpan path ke kolom ttd_path di tabel pengajuan
        $pengajuan->update(['ttd_path' => 'ttd/' . $ttdName]);
    }
    // --- LOGIC TANDA TANGAN END ---

    // 3. Simpan Data Form (Kecuali token, file, dan tanda_tangan)
    // Penting: Hapus 'tanda_tangan' agar JSON tidak berukuran MB-an
    $isiForm = $request->except(['_token', 'layanan_id', 'lampiran_file', 'tanda_tangan']);
    
    $pengajuan->detail()->create([
        'data_form' => json_encode($isiForm) 
    ]);

    // 4. Simpan File secara Dinamis
    if ($request->hasFile('lampiran_file')) {
        foreach ($request->file('lampiran_file') as $key => $file) {
            $folderName = $pengajuan->kode_tracking;
            $path = $file->store('pengajuan/' . $folderName, 'public');
            
            $pengajuan->lampiran()->create([
                'judul_file' => strtoupper($key),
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