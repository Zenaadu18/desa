<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar admin dan log aktivitas
     */
    public function index()
    {
        // Mengambil semua user kecuali yang sedang login
        $users = User::whereIn('role', ['admin', 'super_admin'])
                     ->where('id', '!=', Auth::id())
                     ->orderBy('created_at', 'desc')
                     ->get();

        // Mengambil 10 log aktivitas terbaru dengan relasi user
        $logs = ActivityLog::with('user')->latest()->take(10)->get();

        return view('admin.users.index', compact('users', 'logs'));
    }

    /**
     * Daftarkan admin baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:admin,super_admin',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
        
        $user->role = $request->role;
        $user->save();

        // Catat Log Aktivitas
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'activity'    => 'TAMBAH_ADMIN',
            'description' => 'Mendaftarkan admin baru: ' . $user->name . ' (' . $user->email . ')',
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Admin baru berhasil didaftarkan.');
    }

    /**
     * Update data admin
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
            'role'     => 'required|in:admin,super_admin',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->role = $request->role;
        $user->save();

        // Catat Log Aktivitas
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'activity'    => 'UPDATE_ADMIN',
            'description' => 'Memperbarui data admin: ' . $user->email,
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Data admin berhasil diperbarui.');
    }

    /**
     * Hapus admin
     */
    public function destroy(User $user)
    {
        // Proteksi agar tidak menghapus diri sendiri
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // Simpan info user sebelum dihapus agar bisa dicatat di log
        $adminEmail = $user->email;
        $adminName = $user->name;
        
        $user->delete();

        // Catat Log Aktivitas (Setelah user dihapus, data nama diambil dari variabel backup)
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'activity'    => 'HAPUS_ADMIN',
            'description' => 'Menghapus admin: ' . $adminName . ' (' . $adminEmail . ')',
            'ip_address'  => request()->ip(),
        ]);

        return redirect()->back()->with('success', 'Akun admin telah dihapus.');
    }

   
}