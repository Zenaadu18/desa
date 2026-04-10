<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\officials;
use App\Models\Hukum;
use App\Models\OrganizationStructure;

class PemerintahController extends Controller
{
    // Menampilkan Pemerintah Desa (Kades, Sekdes, KAUR)
    public function pemdes()
    {
        $officials = officials::pemdes()->where('is_active', true)->get();
        return view('pemerintah.pemdes', compact('officials'));
    }

    // Menampilkan BPD (Profil, Tugas & Fungsi)
    public function bpd()
    {
        $bpdMembers = officials::bpd()->where('is_active', true)->get();
        return view('pemerintah.bpd', compact('bpdMembers'));
    }

   

    public function struktur()
    {
          $struktur = OrganizationStructure::active()->latest()->first();
        return view('pemerintah.struktur', compact('struktur'));
    }

}
