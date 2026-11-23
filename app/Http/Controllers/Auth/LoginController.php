<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $input = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $loginField = filter_var($input['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $credentials = [
            $loginField => $input['login'],
            'password' => $input['password']
        ];

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!empty($user->status) && strtoupper(trim($user->status)) !== 'AKTIF') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
                ])->with('error', 'Akun Anda tidak aktif. Silakan hubungi administrator.')->onlyInput('login');
            }

            $request->session()->regenerate();

            // Redirect based on role
            return redirect()->intended($this->getRedirectPath($user->role));
        }

        return back()->withErrors([
            'login' => 'Email/Nomor Telepon atau password salah.',
        ])->with('error', 'Email/Nomor Telepon atau password salah.')->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    protected function getRedirectPath($role)
    {
        return match ($role) {
            'super_admin', 'admin' => '/backend/admin/dashboard',
            'dosen' => '/backend/dosen/dashboard',
            'mahasiswa' => '/backend/mahasiswa/dashboard',
            'keuangan' => '/backend/keuangan/dashboard',
            default => '/',
        };
    }
}
