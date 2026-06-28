<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::latest()->get();
        return view('admin.shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.shifts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_shift' => 'required|string|max:255',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i',
            'toleransi_telat_masuk' => 'required|integer|min:0',
            'toleransi_pulang_cepat' => 'required|integer|min:0',
        ]);

        Shift::create($request->all());

        return redirect()->route('admin.shifts.index')->with('success', 'Data Shift berhasil ditambahkan!');
    }

    public function edit(Shift $shift)
    {
        return view('admin.shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $request->validate([
            'nama_shift' => 'required|string|max:255',
            'jam_masuk' => 'required|date_format:H:i|before:jam_pulang',
            'jam_pulang' => 'required|date_format:H:i|after:jam_masuk',
            'toleransi_telat_masuk' => 'required|integer|min:0',
            'toleransi_pulang_cepat' => 'required|integer|min:0',
        ]);

        $shift->update($request->all());

        return redirect()->route('admin.shifts.index')->with('success', 'Data Shift berhasil diperbarui!');
    }

    public function destroy(Shift $shift)
    {
        // Cek dulu apakah shift ini lagi dipake di jadwal? Kalau iya, jangan boleh dihapus!
        if ($shift->schedules()->count() > 0) {
            return redirect()->route('admin.shifts.index')->with('error', 'Gagal dihapus! Shift ini sedang digunakan pada Jadwal Presensi Pegawai.');
        }

        $shift->delete();
        return redirect()->route('admin.shifts.index')->with('success', 'Data Shift berhasil dihapus!');
    }
}