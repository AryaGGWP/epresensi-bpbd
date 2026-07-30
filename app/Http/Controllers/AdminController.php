<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Presence; // <-- TAMBAHAN WAJIB
use App\Models\Announcement; // <-- TAMBAHAN WAJIB
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard() {
        // 1. Ambil Total Pegawai
        $totalPegawai = Pegawai::count();

        // 2. Hitung Hadir & Telat Hari Ini (Pake distinct biar ga ngitung orang yang sama dobel)
        $hadirHariIni = Presence::whereDate('waktu_absen', today())
            ->whereIn('status_kehadiran', ['Hadir', 'Tepat Waktu', 'Telat'])
            ->distinct('pegawai_id')
            ->count('pegawai_id');

        // 3. Hitung Absen / Cuti Hari Ini (Pake distinct juga)
        $absenCuti = Presence::whereDate('waktu_absen', today())
            ->whereIn('status_kehadiran', ['Sakit', 'Izin', 'Cuti', 'Alpa'])
            ->distinct('pegawai_id')
            ->count('pegawai_id');

        // 4. Ambil 5 Aktivitas Presensi Terbaru Hari Ini
        $recentPresences = Presence::with('pegawai') 
            ->whereDate('waktu_absen', today())
            ->orderBy('waktu_absen', 'desc')
            ->get();

        // 5. Ambil 3 Pengumuman Aktif Terbaru
        $announcements = Announcement::where('is_active', 1)
            ->latest()
            ->get();

        return view('admin.dashboard', compact('totalPegawai', 'hadirHariIni', 'absenCuti', 'recentPresences', 'announcements'));
    }

    public function index(\Illuminate\Http\Request $request)
    {
        // Siapin pondasi query
        $query = \App\Models\Pegawai::query();

        // Kalau Admin ngetik sesuatu di kolom Search
        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
        }

        // Ambil data, paginasi per 10 orang, dan SIMPAN KATA KUNCI SEARCH-NYA (withQueryString)
        $pegawais = $query->latest()->paginate(10)->withQueryString()->onEachSide(1);

        return view('admin.pegawai', compact('pegawais'));
    }

    public function create() {
        return view('admin.pegawai_create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required|regex:/^[a-zA-Z\s\.,]+$/|max:255', 
            'nik' => 'required|numeric|digits:16|unique:pegawais,nik', 
            'no_hp' => 'required|numeric|digits_between:10,14', 
            'password' => 'required|min:8', 
        ], [
            'nama.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, atau koma.',
            'nik.numeric' => 'NIK harus berupa angka!',
            'nik.digits' => 'NIK wajib 16 digit!',
            'nik.unique' => 'NIK ini sudah terdaftar!',
            'no_hp.numeric' => 'Nomor HP harus berupa angka!',
            'no_hp.digits_between' => 'Nomor HP tidak valid (harus 10-14 digit)!',
            'password.min' => 'Password minimal harus 8 karakter!'
        ]);

        Pegawai::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.pegawai')->with('success', 'Pegawai berhasil ditambahkan!');
    }

    public function edit($id) {
        $pegawai = Pegawai::findOrFail($id);
        return view('admin.pegawai_edit', compact('pegawai'));
    }

    public function update(Request $request, $id) {
        $pegawai = Pegawai::findOrFail($id);

        $request->validate([
            'nama' => 'required|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'nik' => 'required|numeric|digits:16|unique:pegawais,nik,' . $pegawai->id,
            'no_hp' => 'required|numeric|digits_between:10,13',
            'password' => 'nullable|min:8', 
        ], [
            'nama.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, atau koma.',
            'nik.unique' => 'NIK ini sudah terdaftar oleh pegawai lain!',
            'password.min' => 'Password baru minimal harus 8 karakter!'
        ]);

        $pegawai->nama = $request->nama;
        $pegawai->nik = $request->nik;
        $pegawai->no_hp = $request->no_hp;

        // --- LOGIKA CEK PASSWORD BARU VS LAMA (TAMBAHAN BARU) ---
        if ($request->filled('password')) {
            // Cek apakah password yang diketik SAMA dengan password di database
            if (Hash::check($request->password, $pegawai->password)) {
                return back()->withErrors(['password' => 'Password baru tidak boleh sama dengan password sebelumnya!'])->withInput();
            }
            // Kalau beda, baru di-hash dan disimpan
            $pegawai->password = Hash::make($request->password);
        }

        $pegawai->save();

        return redirect()->route('admin.pegawai')->with('success', 'Data pegawai berhasil diperbarui!');
    }

    public function destroy($id) {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('admin.pegawai')->with('success', 'Data pegawai berhasil dihapus!');
    }
}