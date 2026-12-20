<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Penduduks;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withTrashed()
            ->with('penduduk')
            ->where('role', 'warga')
            ->latest();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $wargas = $query->paginate(15)->withQueryString();

        $existingNiks = User::withTrashed()->whereNotNull('nik')->pluck('nik');
        $pendudukSiapDaftar = Penduduks::hidup()
            ->whereNotIn('nik', $existingNiks)
            ->orderBy('nama')
            ->limit(250)
            ->get(['nik', 'nama', 'dusun']);

        return view('admin.warga.index', compact('wargas', 'pendudukSiapDaftar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'      => 'required|digits:16|unique:users,nik',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'nik'      => $validated['nik'],
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->role = 'warga';
        $user->save();

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'activity'    => 'TAMBAH_WARGA',
            'description' => 'Mendaftarkan akun warga: ' . $user->name . ' (NIK ' . $user->nik . ')',
            'ip_address'  => $request->ip(),
        ]);

        return back()->with('success', 'Akun warga berhasil didaftarkan.');
    }

    public function update(Request $request, $id)
    {
        $user = User::withTrashed()->where('role', 'warga')->findOrFail($id);

        $validated = $request->validate([
            'nik'      => 'required|digits:16|unique:users,nik,' . $user->id,
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
        ]);

        $data = [
            'nik'   => $validated['nik'],
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if ($request->boolean('restore') && $user->trashed()) {
            $user->restore();
        }

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'activity'    => 'UPDATE_WARGA',
            'description' => 'Memperbarui akun warga: ' . $user->name . ' (NIK ' . $user->nik . ')',
            'ip_address'  => $request->ip(),
        ]);

        return back()->with('success', 'Data akun warga berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::where('role', 'warga')->findOrFail($id);
        $user->delete();

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'activity'    => 'NONAKTIFKAN_WARGA',
            'description' => 'Menonaktifkan akun warga: ' . $user->name . ' (NIK ' . $user->nik . ')',
            'ip_address'  => $request->ip(),
        ]);

        return back()->with('success', 'Akun warga dinonaktifkan.');
    }
}

