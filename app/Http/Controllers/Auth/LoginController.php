<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\ActivityLog;

class LoginController extends Controller
{
    /**
     * Tampilkan View Login
     */
    public function showLoginForm()
    {
        return view('auth.login'); 
    }

    /**
     * Logika Authentikasi
     */
    public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'login'    => 'required|string',
        'password' => 'required|string',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // 1. Tentukan Login Type secara dinamis
    $loginValue = $request->login;
    $loginType = 'name'; // Default

    if (filter_var($loginValue, FILTER_VALIDATE_EMAIL)) {
        $loginType = 'email';
    } elseif (is_numeric($loginValue) && strlen($loginValue) == 16) {
        $loginType = 'nik'; // Jika input adalah angka 16 digit, anggap sebagai NIK
    }

    $credentials = [
        $loginType => $loginValue,
        'password' => $request->password,
    ];

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $user = Auth::user();

        // 2. Catat Log Aktivitas
        ActivityLog::create([
            'user_id'     => $user->id,
            'activity'    => 'LOGIN',
            'description' => 'User masuk via ' . $loginType . ': ' . $loginValue,
            'ip_address'  => $request->ip(),
        ]);

        // 3. Redirect Berdasarkan Role
        // Pastikan Anda sudah menambahkan kolom 'role' di tabel users
        if ($user->role === 'warga') {
            return redirect()->intended('/layanan/saya');
        }

        // Jika dia admin/superadmin, arahkan ke dashboard admin
        return redirect()->intended('/admin');
    }

    return redirect()->back()
        ->withInput($request->only('login'))
        ->withErrors(['login' => 'Kredensial tidak valid (NIK/Email/Username atau Password salah).']);
}

    /**
     * Log Out
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}