<?php

namespace App\Http\Controllers;

use App\Models\OrganizationStructure;
use Illuminate\Http\Request;

class OrganizationStructureController extends Controller
{
    /**
     * Menampilkan halaman struktur organisasi di front-end.
     */
    public function index()
    {
        // Mengambil data struktur yang aktif dan terbaru
        $structure = OrganizationStructure::where('is_active', true)
            ->latest()
            ->first();

        // Mengirimkan data ke view
        return view('informasi.struktur', [
            'structure' => $structure
        ]);
    }
}