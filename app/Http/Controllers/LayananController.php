<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;

class LayananController extends Controller
{
public function Alur() {
 return view('layanan.alur') ;  
}

public function Pengajuan() {
 return view('layanan.pengajuan') ;  
}

public function Sktm() {
 return view('layanan.sktm') ;  
}

public function Sku(){
    return view('layanan.sku');
}

public function Skck(){
    return view('layanan.skck');
}

public function Akta(){
    return view('layanan.akta');
}

public function Tracking(){
    return view('layanan.tracking');
}

public function Lapor(){
    return view('layanan.lapor');
}


}

