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

        // 1. Coba Login sebagai Admin
        $admin = Admin::where('username', $request->identifier)->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            // Lempar variabel $remember ke fungsi login
            Auth::guard('admin')->login($admin, $remember);
            return redirect()->route('admin.dashboard');
        }

        // 2. Coba Login sebagai Pegawai
        $pegawai = Pegawai::where('nik', $request->identifier)->first();
        if ($pegawai && Hash::check($request->password, $pegawai->password)) {
            // Lempar variabel $remember ke fungsi login
            Auth::guard('pegawai')->login($pegawai, $remember);
            return redirect()->route('pegawai.dashboard');
        }

        return back()->withErrors(['identifier' => 'Identitas atau password salah.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}