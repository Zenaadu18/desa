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

        $loginValue = $request->login;
        $loginType = $this->getLoginType($loginValue);

        if (Auth::attempt([$loginType => $loginValue, 'password' => $request->password])) {
            $request->session()->regenerate();
            
            $this->logActivity(Auth::user(), $loginType, $loginValue, $request->ip());
            
            return $this->authenticatedRedirect(Auth::user());
        }

        return redirect()->back()
            ->withInput($request->only('login'))
            ->withErrors(['login' => 'Kredensial tidak valid (NIK/Email/Username atau Password salah).']);
    }

    protected function getLoginType($loginValue)
    {
        if (filter_var($loginValue, FILTER_VALIDATE_EMAIL)) {
            return 'email';
        } elseif (is_numeric($loginValue) && strlen($loginValue) == 16) {
            return 'nik';
        }
        return 'name';
    }

    protected function logActivity($user, $loginType, $loginValue, $ip)
    {
        ActivityLog::create([
            'user_id'     => $user->id,
            'activity'    => 'LOGIN',
            'description' => 'User masuk via ' . $loginType . ': ' . $loginValue,
            'ip_address'  => $ip,
        ]);
    }

    protected function authenticatedRedirect($user)
    {
        if ($user->role === 'warga') {
            return redirect()->route('pengajuan.index');
        }

        if (in_array($user->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }

        return redirect('/');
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