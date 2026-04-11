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

        // 1. Tentukan Login Type secara dinamis (Email, NIK, atau Username)
        $loginValue = $request->login;
        $loginType = 'name'; // Default adalah Username

        if (filter_var($loginValue, FILTER_VALIDATE_EMAIL)) {
            $loginType = 'email';
        } elseif (is_numeric($loginValue) && strlen($loginValue) == 16) {
            $loginType = 'nik'; // Jika input angka 16 digit, anggap NIK
        }

        $credentials = [
            $loginType => $loginValue,
            'password' => $request->password,
        ];

        // 2. Proses Attempt Login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 3. Catat Log Aktivitas ke Database
            ActivityLog::create([
                'user_id'     => $user->id,
                'activity'    => 'LOGIN',
                'description' => 'User masuk via ' . $loginType . ': ' . $loginValue,
                'ip_address'  => $request->ip(),
            ]);

            // 4. REDIRECT BERDASARKAN ROLE (Solusi Masalah Anda)
            
            // Jika role adalah warga
            if ($user->role === 'warga') {
                return redirect()->route('pengajuan.index');
            }

            // Jika role adalah admin atau super_admin
            if ($user->role === 'admin' || $user->role === 'super_admin') {
                return redirect()->route('admin.dashboard');
            }

            // Default redirect jika role tidak spesifik
            return redirect('/');
        }

        // Jika Login Gagal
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