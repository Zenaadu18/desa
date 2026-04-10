<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    // 1. Menampilkan daftar semua layanan (KK, SKM, dll)
    public function index()
    {
        $semuaLayanan = Layanan::all();
        return view('admin.layanan.index', compact('semuaLayanan'));
    }

    // 2. Menampilkan form tambah layanan baru
    public function create()
    {
        return view('admin.layanan.create');
    }

    // 3. Menyimpan layanan baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|unique:layanan,nama_layanan',
            'deskripsi'    => 'nullable',
        ]);

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'slug'         => Str::slug($request->nama_layanan),
            'deskripsi'    => $request->deskripsi,
            'persyaratan'  => $request->persyaratan, // Ini akan otomatis jadi JSON karena $casts di Model
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambah!');
    }

    // 4. Menampilkan form edit
    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('admin.layanan.edit', compact('layanan'));
    }

    // 5. Update data layanan
    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);
        
        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'slug'         => Str::slug($request->nama_layanan),
            'deskripsi'    => $request->deskripsi,
            'persyaratan'  => $request->persyaratan,
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui!');
    }
}
