<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Autentikasi mencocokkan input dengan tabel akun_pemerintah
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Redirect berdasarkan peran (Role-Based Routing)
            $role = Auth::user()->role_akses;
            if ($role === 'Admin_Daerah') return redirect()->route('daerah.demand.create');
            if ($role === 'Admin_Pusat') return redirect()->route('pusat.stok.index');
            if ($role === 'Tim_SAR') return redirect()->route('sar.rute.index');
            if ($role === 'Koordinator') return redirect()->route('koordinator.dashboard');
            
            return redirect('/');
        }

        return back()->withErrors([
            'username' => 'Kredensial tidak valid atau akun tidak ditemukan.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}