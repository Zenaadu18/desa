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
        $peraturan = Peraturan::latest()->paginate(12);
        return view('admin.peraturan.index', compact('peraturan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'nomor'    => 'required|string|max:100',
            'tahun'    => 'required|digits:4',
            'jenis'    => 'required|string|max:100',
            'file_pdf' => 'required|mimes:pdf|max:10000',
        ]);

        $path = $request->file('file_pdf')->store('peraturan', 'public');

        Peraturan::create([
            'judul'     => $request->judul,
            'nomor'     => $request->nomor,
            'tahun'     => $request->tahun,
            'jenis'     => $request->jenis,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Peraturan berhasil diterbitkan!');
    }

    public function edit($id)
    {
        $item = Peraturan::findOrFail($id);
        return view('admin.peraturan.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Peraturan::findOrFail($id);

        $request->validate([
            'judul'    => 'required|string|max:255',
            'nomor'    => 'required|string|max:100',
            'tahun'    => 'required|digits:4',
            'jenis'    => 'required|string|max:100',
            'file_pdf' => 'nullable|mimes:pdf|max:10000',
        ]);

        $path = $item->file_path;
        if ($request->hasFile('file_pdf')) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('file_pdf')->store('peraturan', 'public');
        }

        $item->update([
            'judul'     => $request->judul,
            'nomor'     => $request->nomor,
            'tahun'     => $request->tahun,
            'jenis'     => $request->jenis,
            'file_path' => $path,
        ]);

        return redirect()->route('admin.peraturan.index')->with('success', 'Peraturan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Peraturan::findOrFail($id);

        if ($item->file_path && Storage::disk('public')->exists($item->file_path)) {
            Storage::disk('public')->delete($item->file_path);
        }

        $item->delete();

        return back()->with('success', 'Peraturan berhasil dihapus!');
    }
}
