<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\LampiranPengajuan; 
use App\Http\Requests\UpdateStatusPengajuanRequest;
use Illuminate\Http\Request;

// Gunakan Namespace yang lengkap dan benar:
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\PengajuanStatusUpdatedNotification;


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
    // Mengambil data lengkap beserta relasi
    $pengajuan = Pengajuan::with(['user', 'layanan', 'detail', 'lampiran'])->findOrFail($id);
    
    // Decode data_form agar bisa di-looping di view admin
    $dataForm = [];
    if ($pengajuan->detail && $pengajuan->detail->data_form) {
        $dataForm = is_array($pengajuan->detail->data_form) 
                    ? $pengajuan->detail->data_form 
                    : json_decode($pengajuan->detail->data_form, true);
    }

    return view('admin.pengajuan.show', compact('pengajuan', 'dataForm'));
}

    // Update Status (Terima/Tolak/Selesai)
    public function updateStatus(UpdateStatusPengajuanRequest $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        
        $pengajuan->status = $request->status;
        $pengajuan->catatan_admin = $request->catatan_admin;
        $pengajuan->save();

        // Kirim Notifikasi ke User
        if ($pengajuan->user) {
            $pengajuan->user->notify(new PengajuanStatusUpdatedNotification($pengajuan));
        }

        return back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }

    // Fungsi Generate PDF Surat Permohonan
public function downloadSurat($id)
{
    // 1. Panggil relasi lengkap (user, layanan, detail)
    $pengajuan = Pengajuan::with(['user', 'layanan', 'detail'])->findOrFail($id);
    
    // 2. Olah data form dari JSON menjadi array
    $dataForm = [];
    if ($pengajuan->detail && $pengajuan->detail->data_form) {
        $dataForm = is_array($pengajuan->detail->data_form) 
                    ? $pengajuan->detail->data_form 
                    : json_decode($pengajuan->detail->data_form, true);
    }
    
    // 3. Pastikan $dataForm dimasukkan ke dalam compact() agar terkirim ke view
    $pdf = Pdf::loadView('admin.pengajuan.cetak_pdf', compact('pengajuan', 'dataForm'));
    
    // 4. Set format kertas jika perlu (Opsional, default A4)
    $pdf->setPaper('a4', 'portrait');
    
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
