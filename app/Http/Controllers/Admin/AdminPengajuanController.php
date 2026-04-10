<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\LampiranPengajuan; // Pastikan pakai model ini
use Illuminate\Http\Request;

// Gunakan Namespace yang lengkap dan benar:
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;


class AdminPengajuanController extends Controller
{
    // Menampilkan semua pengajuan yang masuk ke desa
    public function index()
    {
        $pengajuanMasuk = Pengajuan::with(['user', 'layanan'])
                            ->latest()
                            ->paginate(10);
                            
        return view('admin.pengajuan.index', compact('pengajuanMasuk'));
    }

    // Melihat detail isi pengajuan dan file lampiran
    public function show($id)
    {
        $pengajuan = Pengajuan::with(['user', 'layanan', 'detail', 'lampiran'])->findOrFail($id);
        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    // Update Status (Terima/Tolak/Selesai)
    public function updateStatus(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:proses,selesai,ditolak',
            'catatan_admin' => 'nullable|string'
        ]);

        $pengajuan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin
        ]);

        return back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }

    // Fungsi Generate PDF Surat Permohonan
public function downloadSurat($id)
{
    $pengajuan = Pengajuan::with(['user', 'layanan', 'detail'])->findOrFail($id);
    
    // Kita buat view khusus untuk format suratnya
    $pdf = Pdf::loadView('admin.pengajuan.cetak_pdf', compact('pengajuan'));
    
    // Nama file: permohonan_nama_jenis.pdf
    return $pdf->download('surat_permohonan_'.$pengajuan->user->name.'.pdf');
}

// Fungsi Download Lampiran Satuan
// Jangan lupa import modelnya di bagian atas controller:
// use App\Models\LampiranPengajuan;

public function downloadLampiran($id)
    {
        $lampiran = LampiranPengajuan::findOrFail($id);
        
        // Menggunakan storage_path untuk mengambil lokasi fisik file di server
        $fullPath = storage_path('app/public/' . $lampiran->path_file);

        if (file_exists($fullPath)) {
            $extension = pathinfo($fullPath, PATHINFO_EXTENSION);
            
            // HAPUS backslash (\) di depan Str karena sudah ada 'use' di atas
            // Atau gunakan helper str() seperti di bawah ini:
            $filename = Str::slug($lampiran->judul_file) . '.' . $extension;

            return response()->download($fullPath, $filename);
        }

        return back()->with('error', 'File fisik tidak ditemukan di: ' . $lampiran->path_file);
    }
}
