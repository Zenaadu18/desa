<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // Wajib ada ini untuk panggil API

class PkbController extends Controller
{
    public function index()
    {
        // Ini hanya untuk menampilkan halaman form awal
        return view('info-pkb.index');
    }

    public function cekPajak(Request $request)
    {
        // 1. Ambil data dari inputan user di form
        $nopol = str_replace(' ', '', $request->nopol); // Hapus spasi agar nopol rapat
        $rangka = $request->rangka;

        // 2. Tembak API Samsat untuk tipe DTD (Bayar di Kantor)
        // Tambahkan ->withoutVerifying() sebelum method post
$responseDTD = Http::withoutVerifying()->post('https://dash.bpad.nttprov.go.id/bankntt/bankntt/cek_pajak/', [
    'nopol' => $nopol,
    'rangka' => $rangka,
    'requestapp' => 'DTD'
]);

        // 3. Tembak API Samsat untuk tipe PRONTT (Diskon 5%)
        $responsePRONTT = Http::withoutVerifying()->post('https://dash.bpad.nttprov.go.id/bankntt/bankntt/cek_pajak/', [
    'nopol' => $nopol,
    'rangka' => $rangka,
    'requestapp' => 'PRONTT'
]);

        // 4. Ubah hasil respon menjadi format Array agar mudah dibaca Laravel
        $hasilDTD = $responseDTD->json();
        $hasilPRONTT = $responsePRONTT->json();

        // 5. Kirim hasilnya ke halaman Blade
        return view('info.tagihan', [
            'data' => $hasilDTD,
            'dataDiskon' => $hasilPRONTT,
            'sudahCek' => true
        ]);
    }
}