<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function alur()
    {
        return view('layanan.alur');
    }

    public function pengajuan()
    {
        return view('layanan.pengajuan');
    }

    public function sktm()
    {
        return view('layanan.sktm');
    }

    public function sku()
    {
        return view('layanan.sku');
    }

    public function skck()
    {
        return view('layanan.skck');
    }

    public function akta()
    {
        return view('layanan.akta');
    }

    public function tracking(Request $request)
    {
        $kode = trim((string) $request->input('kode', ''));
        $hasil = null;

        if ($kode !== '') {
            $hasil = Pengajuan::with('layanan:id,nama_layanan')
                ->where('kode_tracking', $kode)
                ->first(['id', 'layanan_id', 'kode_tracking', 'status', 'catatan_admin', 'created_at', 'updated_at']);
        }

        return view('layanan.tracking', compact('kode', 'hasil'));
    }

    public function lapor()
    {
        return view('layanan.lapor');
    }
}
