<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Menampilkan Form Login Rumah Sakit
    public function showLogin() {
        return view('auth.login');
    }

    // 2. Memproses Session Login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cek apakah email dan password cocok dengan database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Membuat session baru yang aman
            
            return redirect()->intended('/dashboard');
        }

        // Jika salah, kembali ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password salah!',
        ])->onlyInput('email');
    }

    // 3. Menampilkan Form Pendaftaran Pasien/Staff
    public function showRegister() {
        return view('auth.register');
    }

    // 4. Memproses Pembuatan Akun Baru
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin', // Kita set default role-nya sebagai admin dulu
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silahkan login.');
    }

    // 5. Menghapus Session (Logout)
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}