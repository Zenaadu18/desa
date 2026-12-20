<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Pengaduan;
use App\Services\ImageService;

class AdminPengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::latest()->paginate(12);
        return view('admin.pengaduan.index', compact('pengaduans'));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        
        // Hapus foto jika ada
        ImageService::delete($pengaduan->foto_bukti);

        $pengaduan->delete();

        return redirect()->route('admin.pengaduan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
