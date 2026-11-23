<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoogleController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Check if a user with this email exists in our database
            $user = User::where('email', $googleUser->email)->first();

            if ($user) {
                // Check if user is active
                if (strtoupper(trim((string) $user->status)) !== 'AKTIF') {
                    return redirect()->route('login')->with('error', 'Akun Anda tidak aktif. Silakan hubungi admin.');
                }

                // Bind or verify immutable google_id explicitly (outside mass-assignment)
                if (empty($user->google_id)) {
                    $user->google_id = $googleUser->id;
                    $user->save();
                } elseif ((string) $user->google_id !== (string) $googleUser->id) {
                    return redirect()->route('login')->with('error', 'Akun Google tidak sesuai dengan identitas yang terikat pada akun ini.');
                }

                // Log the user in & regenerate session to prevent session fixation
                Auth::login($user);
                $request->session()->regenerate();

                // Redirect based on role
                if ($user->role == 'super_admin' || $user->role == 'admin') {
                    return redirect()->route('backend.admin.dashboard');
                } elseif ($user->role == 'mahasiswa') {
                    return redirect()->route('backend.mahasiswa.dashboard');
                } elseif ($user->role == 'dosen') {
                    return redirect()->route('backend.dosen.dashboard');
                } elseif ($user->role == 'keuangan') {
                    return redirect()->route('backend.keuangan.dashboard');
                } else {
                    return redirect('/');
                }

            } else {
                // User not found in database, reject access
                return redirect()->route('login')->with('error', 'Akses Ditolak! Email Anda tidak terdaftar sebagai Mahasiswa/Staf di Matla University.');
            }

        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal login dengan Google. Silakan coba lagi.');
        }
    }
}
