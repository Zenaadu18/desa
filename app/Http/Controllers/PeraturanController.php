<?php

namespace App\Http\Controllers;

use App\Models\Peraturan; // Import Model
use Illuminate\Http\Request;

class PeraturanController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil data dari database, bukan dummy lagi
        $query = Peraturan::query();

        // Fitur Search sederhana untuk user
        if ($request->has('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('nomor', 'like', '%' . $request->search . '%');
        }

        $peraturan = $query->latest()->paginate(10); // Pakai pagination agar rapi

        return view('peraturan.index', compact('peraturan'));
    }
}