<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // 2. Cek Credential ke Database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // 3. Cek Role dan Redirect ke Halaman Masing-masing
            $role = Auth::user()->role;

            switch ($role) {
                case 'Admin':
                    return redirect()->route('dashboard'); // Ke Dashboard Admin
                case 'Manajer Produksi':
                    return redirect()->route('manager.dashboard'); // Ke Dashboard Manajer
                case 'Staff Gudang':
                    return redirect()->route('gudang.dashboard'); // Ke Dashboard Gudang
                case 'Operator Produksi':
                    return redirect()->route('operator.dashboard'); // Ke Dashboard Operator
                default:
                    return redirect()->route('dashboard'); // Default fallback
            }
        }

        // 4. Jika Gagal Login
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}