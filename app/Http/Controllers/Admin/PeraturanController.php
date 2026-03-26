<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peraturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeraturanController extends Controller
{
    public function index()
    {
        $peraturan = Peraturan::latest()->get();
        return view('admin.peraturan.index', compact('peraturan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'nomor' => 'required',
            'tahun' => 'required|digits:4',
            'jenis' => 'required',
            'file_pdf' => 'required|mimes:pdf|max:10000',
        ]);

        // Proses simpan file ke storage/app/public/peraturan
        $path = $request->file('file_pdf')->store('peraturan', 'public');

        Peraturan::create([
            'judul' => $request->judul,
            'nomor' => $request->nomor,
            'tahun' => $request->tahun,
            'jenis' => $request->jenis,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Peraturan berhasil diterbitkan!');
    }

    // Tambahkan juga fungsi update() dan destroy() di sini...
}