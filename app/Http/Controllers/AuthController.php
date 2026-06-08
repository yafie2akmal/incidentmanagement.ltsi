<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan form login admin
     */
    public function loginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login admin
     */
    public function login(Request $request)
    {
        Auth::logout(); // ⬅️ PENTING: bersihkan session lama

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials['role'] = 'admin';

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // PERUBAHAN: Tambahkan notifikasi sukses saat berhasil login
            return redirect('/incidents')->with('success', 'Anda berhasil login, Selamat datang!');
        }

        // PERUBAHAN: Kembali ke halaman login (bukan dashboard) dengan pesan error spesifik
        return back()->withErrors([
            'login' => 'Email Address atau Password anda salah.',
        ])->withInput($request->only('email')); // Menyimpan inputan email agar tidak perlu ketik ulang
    }


    /**
     * Logout admin
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}