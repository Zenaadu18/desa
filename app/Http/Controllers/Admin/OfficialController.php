<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Official;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfficialController extends Controller
{
    public function index()
    {
        $officials = Official::orderBy('order', 'asc')->paginate(15);
        return view('admin.pemerintah.index', compact('officials'));
    }

    public function create()
    {
        return view('admin.pemerintah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'position'      => 'required|string|max:255',
            'category'      => 'required|string|max:100',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'order'         => 'required|integer|min:0',
            'profile'       => 'nullable|string',
            'task_function' => 'nullable|string',
        ]);

        $data = collect($validated)->except('photo')->toArray();
        $data['is_active'] = $request->has('is_active');
        $data['profile'] = $request->input('profile') ?: '-';
        $data['task_function'] = $request->input('task_function') ?: 'Melaksanakan tugas sesuai jabatan.';

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('officials', 'public');
        }

        Official::create($data);

        return redirect()->route('admin.pemerintah.index')->with('success', 'Perangkat desa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $official = Official::findOrFail($id);
        return view('admin.pemerintah.edit', compact('official'));
    }

    public function update(Request $request, $id)
    {
        $official = Official::findOrFail($id);

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'position'      => 'required|string|max:255',
            'category'      => 'sometimes|required|string|max:100',
            'order'         => 'sometimes|required|integer|min:0',
            'profile'       => 'nullable|string',
            'task_function' => 'nullable|string',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = collect($validated)->except('photo')->toArray();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('photo')) {
            $rawPhoto = $official->getRawOriginal('photo');
            if ($rawPhoto && Storage::disk('public')->exists($rawPhoto)) {
                Storage::disk('public')->delete($rawPhoto);
            }
            $data['photo'] = $request->file('photo')->store('officials', 'public');
        }

        $official->update($data);

        return redirect()->route('admin.pemerintah.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $official = Official::findOrFail($id);

        $rawPhoto = $official->getRawOriginal('photo');
        if ($rawPhoto && Storage::disk('public')->exists($rawPhoto)) {
            Storage::disk('public')->delete($rawPhoto);
        }

        $official->delete();

        return redirect()->route('admin.pemerintah.index')->with('success', 'Data berhasil dihapus.');
    }
}
