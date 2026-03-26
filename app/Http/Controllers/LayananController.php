<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;

class LayananController extends Controller
{
    public function pkb1Tahun()
{
    return view('layanan.pkb.bayar-pajak-1-tahun');
}

 public function pkb5Tahun()
{
    return view('layanan.pkb.bayar-pajak-5-tahun');
}

public function bbn()
{
    return view('layanan.pkb.bea-balik-nama');
}

public function KendaraanBaru()
{
    return view('layanan.pkb.kendaraan-baru');
}

public function MutasiKeluar()
{
    return view('layanan.pkb.mutasi-keluar');
}

public function PindahAlamat()
{
    return view('layanan.pkb.pindah-alamat');
}

public function StnkDuplikat()
{
    return view('layanan.pkb.stnk-duplikat');
}

public function Pap() {
 return view('layanan.pap') ;  
}

public function Pab() {
 return view('layanan.pab') ;  
}

public function Pbbkb() {
 return view('layanan.pbbkb') ;  
}

public function bayarOnline(){
    return view ('layanan.bayar-online');
}
}

