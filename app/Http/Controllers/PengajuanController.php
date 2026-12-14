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
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewPengajuanNotification;
use App\Http\Requests\StorePengajuanRequest;
use App\Services\PengajuanService;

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
public function store(StorePengajuanRequest $request, PengajuanService $service)
{
    // Validasi sudah ditangani oleh StorePengajuanRequest
    // Data utama pengajuan
    $pengajuanData = $request->only(['layanan_id', 'no_hp']);
    
    // Data isi form (tanpa token, tanda_tangan, dll)
    $isiForm = $request->except(['_token', 'layanan_id', 'lampiran_file', 'tanda_tangan', 'no_hp']);
    
    // File
    $tandaTangan = $request->tanda_tangan;
    $lampiranFiles = $request->file('lampiran_file');

    try {
        $service->submitPengajuan($pengajuanData, $isiForm, $tandaTangan, $lampiranFiles);
        return redirect()->route('pengajuan.index')->with('success', 'Permohonan berhasil dikirim!');
    } catch (\Exception $e) {
        return redirect()->back()->withInput()->with('error', $e->getMessage());
    }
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