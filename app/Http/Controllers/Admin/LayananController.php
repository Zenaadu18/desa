<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    public function index()
    {
        $semuaLayanan = Layanan::orderBy('nama_layanan')->get();
        return view('admin.layanan.index', compact('semuaLayanan'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255|unique:layanan,nama_layanan',
            'deskripsi'    => 'nullable|string',
            'persyaratan'  => 'nullable',
        ]);

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'slug'         => Str::slug($request->nama_layanan),
            'deskripsi'    => $request->deskripsi,
            'persyaratan'  => $request->persyaratan,
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambah!');
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $request->validate([
            'nama_layanan' => 'required|string|max:255|unique:layanan,nama_layanan,' . $layanan->id,
            'deskripsi'    => 'nullable|string',
            'persyaratan'  => 'nullable',
        ]);

        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'slug'         => Str::slug($request->nama_layanan),
            'deskripsi'    => $request->deskripsi,
            'persyaratan'  => $request->persyaratan,
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus!');
    }
}
