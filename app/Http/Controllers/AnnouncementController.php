<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    // 1. Tampilkan Halaman Kelola Pengumuman
    public function index()
    {
        $announcements = Announcement::latest()->get();
        return view('admin.announcements.index', compact('announcements'));
    }

    // 2. Simpan Pengumuman Baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi_pesan' => 'required|string'
        ]);

        Announcement::create([
            'judul' => $request->judul,
            'isi_pesan' => $request->isi_pesan,
            'is_active' => 1 
        ]);

        return back()->with('success', 'Pengumuman berhasil ditambahkan!');
    }

    // 3. Update / Edit Pengumuman
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi_pesan' => 'required|string'
        ]);

        Announcement::findOrFail($id)->update([
            'judul' => $request->judul,
            'isi_pesan' => $request->isi_pesan,
        ]);

        return back()->with('success', 'Pengumuman berhasil diperbarui!');
    }

    // 4. Hapus Pengumuman
    public function destroy($id)
    {
        Announcement::findOrFail($id)->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus!');
    }
}