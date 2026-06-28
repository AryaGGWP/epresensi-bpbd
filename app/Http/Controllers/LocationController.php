<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location; 

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::all(); 
        return view('admin.locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer|min:10', 
        ]);

        Location::create([
            'name' => $request->name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius,
        ]);

        return redirect()->route('admin.locations.index')->with('success', 'Titik lokasi presensi berhasil ditambahkan!');
    }

    // --- FUNGSI BARU BUAT NANGKEP HASIL EDITAN ---
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer|min:10',
        ]);

        $location = Location::findOrFail($id);
        $location->update([
            'name' => $request->name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius,
        ]);

        return redirect()->route('admin.locations.index')->with('success', 'Zona presensi berhasil di-update!');
    }

    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $location->delete(); // Ini sekarang bakal jalanin Soft Delete

        return redirect()->route('admin.locations.index')->with('success', 'Titik lokasi presensi berhasil dihapus!');
    }
}