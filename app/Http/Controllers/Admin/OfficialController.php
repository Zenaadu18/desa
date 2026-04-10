<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Officials; // Pastikan Model Anda bernama Official
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfficialController extends Controller
{
    // Tampilkan Daftar Perangkat Desa
    public function index()
    {
        $officials = Officials::orderBy('order', 'asc')->get();
        return view('admin.pemerintah.index', compact('officials'));
    }

    // Form Tambah Baru
    public function create()
    {
        return view('admin.pemerintah.create');
    }

    // Simpan Data Baru
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'position' => 'required|string',
        'category' => 'required|string',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'order' => 'required|integer',
        // Tambahkan validasi profile & task_function jika ingin diisi dari form
        'profile' => 'nullable|string',
        'task_function' => 'nullable|string',
    ]);

    $data = $request->all();
    $data['is_active'] = $request->has('is_active');

    // SOLUSI: Berikan nilai default jika form tidak mengirimkan data profile/task
    // Agar database tidak error 1364 (Field doesn't have a default value)
    $data['profile'] = $request->input('profile', '-'); 
    $data['task_function'] = $request->input('task_function', 'Melaksanakan tugas sesuai jabatan.');

    // Handle Upload Foto
    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('officials', 'public');
    }

    Officials::create($data);

    return redirect()->route('admin.pemerintah.index')->with('success', 'Perangkat desa berhasil ditambahkan.');
}

    // Form Edit
    public function edit($id)
    {
        $official = Officials::findOrFail($id);
        return view('admin.pemerintah.edit', compact('official'));
    }

    // Update Data
    public function update(Request $request, $id)
    {
        $official = Officials::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Handle Update Foto
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($official->photo) {
                Storage::disk('public')->delete($official->photo);
            }
            $data['photo'] = $request->file('photo')->store('officials', 'public');
        }

        $official->update($data);

        return redirect()->route('admin.pemerintah.index')->with('success', 'Data berhasil diperbarui.');
    }

    // Hapus Data
    public function destroy($id)
    {
        $official = Officials::findOrFail($id);
        
        if ($official->photo) {
            Storage::disk('public')->delete($official->photo);
        }
        
        $official->delete();

        return redirect()->route('admin.pemerintah.index')->with('success', 'Data berhasil dihapus.');
    }
}