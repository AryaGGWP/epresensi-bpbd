<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login'); 
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required', 
            'password' => 'required',
        ]);

        // Cek apakah checkbox 'remember' dicentang
        $remember = $request->has('remember');

        // 1. Coba Login sebagai Admin (Otomatis ngecek ke tabel admins)
        if (Auth::guard('admin')->attempt([
            'username' => $request->identifier, 'password' 
            => $request->password], $remember)) {
            return redirect()->route('admin.dashboard');
        }

        // 2. Coba Login sebagai Pegawai (Otomatis ngecek ke tabel pegawais)
        if (Auth::guard('pegawai')->attempt([
            'nik' => $request->identifier, 'password' 
            => $request->password], $remember)) {
            return redirect()->route('pegawai.dashboard');
        }

        // Kalau dua-duanya gagal, tendang pake error merah
        return back()->withErrors(['identifier' => 'Identitas atau password salah.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}