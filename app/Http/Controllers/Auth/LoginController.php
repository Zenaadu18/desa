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

        // Cek apakah input @ (email) atau string biasa (username/name)
        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $credentials = [
            $loginType => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Catat ke Log Aktivitas
            ActivityLog::create([
                'user_id'     => Auth::id(),
                'activity'    => 'LOGIN',
                'description' => 'Admin masuk via ' . $loginType . ': ' . $request->login,
                'ip_address'  => $request->ip(),
            ]);

            return redirect()->intended('admin.dashboard');
        }

        return redirect()->back()
            ->withInput($request->only('login'))
            ->withErrors(['login' => 'Kredensial tidak valid.']);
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