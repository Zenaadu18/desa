<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pengaduan;
use Illuminate\Support\Str;
use App\Services\ImageService;

class PengaduanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'tanggal_kejadian' => 'required|date',
            'isi_laporan' => 'required|string',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $data = $request->except('foto_bukti');

        if ($request->hasFile('foto_bukti')) {
            $data['foto_bukti'] = ImageService::uploadAndOptimize($request->file('foto_bukti'), 'pengaduan');
        }

        Pengaduan::create($data);

        return redirect()->back()->with('success', 'Laporan Anda berhasil dikirim dan akan segera ditindaklanjuti.');
    }
}
