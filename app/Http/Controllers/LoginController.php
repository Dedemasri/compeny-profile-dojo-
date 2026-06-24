<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // 1. FUNGSI PROSES LOGIN
    // 1. FUNGSI PROSES LOGIN
    public function loginAnggota(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // UBAH DI SINI: Arahkan kembali ke beranda
            return redirect('/');
        }

        return back()->with('error', 'Email atau Password yang Anda masukkan salah!');
    }

    // 2. FUNGSI PROSES REGISTER
    public function registerAnggota(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        // Simpan data
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);

        // UBAH DI SINI: Langsung otomatis login-kan user tersebut
        Auth::login($user);

        // Arahkan kembali ke beranda
        return redirect('/'); 
    }
    
    // FUNGSI LOGOUT ANGGOTA
    public function logoutAnggota(Request $request)
    {
        // 1. Proses logout menggunakan sistem Auth Laravel
        Auth::logout();

        // 2. Hapus (invalidate) semua data session agar aman
        $request->session()->invalidate();

        // 3. Buat ulang token keamanan (CSRF) untuk mencegah error saat login lagi
        $request->session()->regenerateToken();

        // 4. Arahkan kembali ke halaman Beranda
        return redirect('/')->with('success', 'Anda telah berhasil keluar (logout).');
    }
}