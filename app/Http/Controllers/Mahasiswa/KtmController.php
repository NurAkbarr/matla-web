<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KtmController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load(['profil', 'skills', 'portofolio']);
        return view('mahasiswa.ktm.show', compact('user'));
    }

    public function publicShow(string $qr_token)
    {
        $user = \App\Models\User::where('qr_token', $qr_token)
            ->where('role', 'mahasiswa')
            ->with(['profil', 'skills', 'portofolio'])
            ->firstOrFail();

        return view('mahasiswa.ktm.public', compact('user'));
    }
}
