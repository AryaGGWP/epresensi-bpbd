<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Announcement; 
use App\Models\Schedule;
use App\Models\Presence;
use Illuminate\Support\Facades\Storage;

class PegawaiController extends Controller
{
    public function dashboard()
    {
        $pegawai = Auth::guard('pegawai')->user();
        $announcements = \App\Models\Announcement::where('is_active', 1)->latest()->get();

        $jadwalHariIni = \App\Models\Schedule::with('shift')
            ->where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', today())
            ->first();

        $presensiHariIni = null;
        if ($jadwalHariIni) {
            $presensiHariIni = \App\Models\Presence::where('pegawai_id', $pegawai->id)
                ->where('schedule_id', $jadwalHariIni->id)
                ->first();
        }

        $statusAbsen = 'Belum Absen';
        $pesanSantai = ''; 

        if (!$jadwalHariIni || $jadwalHariIni->shift_id == 0 || $jadwalHariIni->shift_id == null) {
            $statusAbsen = 'Libur';
            $pesanSantai = 'Hari ini Anda sedang libur atau bebas tugas. Selamat beristirahat!';
        } elseif ($presensiHariIni) {
            
            $st = strtolower(trim($presensiHariIni->status_kehadiran ?? ''));
            $ket = strtolower(trim($presensiHariIni->keterangan ?? ''));

            if (str_contains($st, 'sakit') || str_contains($ket, 'sakit')) {
                $statusAbsen = 'Sakit';
                $pesanSantai = "Anda tercatat sedang Sakit hari ini. Semoga lekas sembuh dan selamat beristirahat!";
            } elseif (str_contains($st, 'izin') || str_contains($ket, 'izin')) {
                $statusAbsen = 'Izin';
                $pesanSantai = "Anda tercatat sedang Izin hari ini. Selamat beristirahat!";
            } elseif (str_contains($st, 'cuti') || str_contains($ket, 'cuti')) {
                $statusAbsen = 'Cuti';
                $pesanSantai = "Anda sedang dalam masa Cuti. Selamat menikmati waktu libur Anda!";
            } elseif (!empty($presensiHariIni->jam_pulang)) { 
                $statusAbsen = 'Selesai Bertugas';
                $pesanSantai = 'Anda telah menyelesaikan tugas hari ini. Terima kasih atas kerja kerasnya, hati-hati di jalan pulang!';
            } elseif (!empty($presensiHariIni->waktu_absen) && empty($presensiHariIni->jam_pulang)) {
                
                // LOGIKA BARU: TOMBOL PULANG BEBAS DIAKSES KAPAN SAJA
                $statusAbsen = 'Belum Absen Pulang';
                $pesanSantai = 'Selamat bertugas! Jangan lupa lakukan presensi pulang. Peringatan: Pulang sebelum waktunya akan tercatat sebagai "Pulang Cepat".';
            
            } else {
                // LOGIKA BARU: ABSEN MASUK DIKUNCI KALAU KEPAGIAN (Admin insert data kosong)
                $jamMasuk = \Carbon\Carbon::parse($jadwalHariIni->shift->jam_masuk);
                $waktuMulaiAbsen = $jamMasuk->copy()->subMinutes(15);

                if (now()->greaterThanOrEqualTo($waktuMulaiAbsen)) {
                    $statusAbsen = 'Belum Absen Masuk';
                    $pesanSantai = 'Sudah waktunya absen! Silakan lakukan presensi masuk sekarang.';
                } else {
                    $statusAbsen = 'Belum Waktunya Absen';
                    $pesanSantai = 'Belum waktunya absen masuk. Absensi dibuka pukul ' . $waktuMulaiAbsen->format('H:i') . ' WIB (15 menit sebelum shift).';
                }
            }
        } else {
            // LOGIKA BARU: CEK ALPHA & KUNCI KEPAGIAN (Belum ada data di DB)
            $jamMasuk = \Carbon\Carbon::parse($jadwalHariIni->shift->jam_masuk);
            $waktuMulaiAbsen = $jamMasuk->copy()->subMinutes(15);
            $jamPulangShift = \Carbon\Carbon::parse($jadwalHariIni->shift->jam_pulang); // Tambahan batas akhir

            // 1. Cek apakah waktu sekarang sudah lewat jam pulang?
            if (now()->greaterThan($jamPulangShift)) {
                $statusAbsen = 'Alpha (Sesi Berakhir)';
                $pesanSantai = 'Sesi absensi untuk shift ini sudah berakhir. Anda tercatat Alpha.';
            } 
            // 2. Cek apakah sudah masuk waktu absen?
            elseif (now()->greaterThanOrEqualTo($waktuMulaiAbsen)) {
                $statusAbsen = 'Belum Absen Masuk';
                $pesanSantai = 'Sudah waktunya absen! Silakan lakukan presensi masuk sekarang.';
            } 
            // 3. Jika masih terlalu pagi
            else {
                $statusAbsen = 'Belum Waktunya Absen';
                $pesanSantai = 'Belum waktunya absen masuk. Absensi dibuka pukul ' . $waktuMulaiAbsen->format('H:i') . ' WIB (15 menit sebelum shift).';
            }
        }

        return view('pegawai.dashboard', compact('pegawai', 'announcements', 'jadwalHariIni', 'statusAbsen', 'pesanSantai'));
    }

    public function presensi()
    {
        $pegawai = Auth::guard('pegawai')->user();
        
        $jadwalHariIni = \App\Models\Schedule::with('shift')
            ->where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', today())
            ->first();

        // 1. Validasi Keamanan Lapis 1 (Kalau nyasar ngetik URL padahal libur)
        if (!$jadwalHariIni || $jadwalHariIni->shift_id == 0 || $jadwalHariIni->shift_id == null) {
            return redirect()->route('pegawai.dashboard')->with('error', 'Akses ditolak! Anda sedang libur hari ini.');
        }
        $presensi = \App\Models\Presence::where('pegawai_id', $pegawai->id)
            ->where('schedule_id', $jadwalHariIni->id)
            ->first();

        // 1.5 Validasi Keamanan Lapis Ekstra (Cegah absen masuk kalau jam pulang udah lewat)
        $jamPulangShift = \Carbon\Carbon::parse($jadwalHariIni->shift->jam_pulang);
        
        if (!$presensi && now()->greaterThan($jamPulangShift)) {
            return redirect()->route('pegawai.dashboard')->with('error', 'Sesi absensi masuk sudah ditutup! Anda tercatat Alpha.');
        }

        // 2. Validasi Keamanan Lapis 2 (Kalau lagi sakit/izin nyoba masuk)
        if ($presensi) {
            $st = strtolower(trim($presensi->status_kehadiran ?? ''));
            $ket = strtolower(trim($presensi->keterangan ?? ''));
            if (str_contains($st, 'sakit') || str_contains($ket, 'sakit') || str_contains($st, 'izin') || str_contains($ket, 'izin') || str_contains($st, 'cuti') || str_contains($ket, 'cuti')) {
                return redirect()->route('pegawai.dashboard')->with('error', 'Akses ditolak! Anda terdaftar sedang Sakit/Izin/Cuti.');
            }
        }

        // 3. Tentukan ini Absen MASUK atau PULANG
        $jenisAbsen = 'Masuk';
        if ($presensi && !empty($presensi->waktu_absen)) {
            if (!empty($presensi->jam_pulang)) {
                return redirect()->route('pegawai.dashboard')->with('success', 'Anda sudah menyelesaikan absensi hari ini.');
            }
            $jenisAbsen = 'Pulang';
        }

       // 4. Tarik SEMUA Titik Zona Absen (MULTI-ZONE GEOFENCING)
        $daftarZona = \App\Models\Location::all();

        return view('pegawai.presensi', compact('pegawai', 'jadwalHariIni', 'jenisAbsen', 'daftarZona'));
      }

    public function profile()
    {
        $pegawai = Auth::guard('pegawai')->user();
        return view('pegawai.profile', compact('pegawai')); 
    }

    public function updateProfile(Request $request)
    {
        // 1. Validasi Inputan
        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|min:8|max:32', // Tambahan validasi password
        ], [
            'foto.image' => 'File harus berupa gambar!',
            'foto.max' => 'Ukuran gambar maksimal 2MB!',
            'password.min' => 'Password baru minimal 8 karakter!',
            'password.max' => 'Password baru maksimal 32 karakter!',
        ]);

        $pegawai = Auth::guard('pegawai')->user();

        // 2. Handle Update Foto
        if ($request->hasFile('foto')) {
            if ($pegawai->foto && \Illuminate\Support\Facades\Storage::exists('public/profil_pegawai/' . $pegawai->foto)) {
                \Illuminate\Support\Facades\Storage::delete('public/profil_pegawai/' . $pegawai->foto);
            }

            $file = $request->file('foto');
            $namaFile = time() . '_' . $pegawai->nik . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('profil_pegawai'), $namaFile);
            
            $pegawai->foto = $namaFile;
        }

        // 3. Handle Update Password (Kalau diisi)
        if ($request->filled('password')) {
            $pegawai->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        // 4. Simpan ke Database
        $pegawai->save();

        return back()->with('success', 'Data profil berhasil diperbarui!');
    }

    public function jadwal(\Illuminate\Http\Request $request)
    {
        $pegawai = Auth::guard('pegawai')->user();
        
        // Ambil filter bulan & tahun, kalau kosong pakai bulan sekarang
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Tarik semua pegawai buat baris matrix
        $pegawais = \App\Models\Pegawai::orderBy('nama', 'asc')->paginate(20)->withQueryString()->onEachSide(1);
        
        // Tarik jadwal sebulan penuh untuk SEMUA pegawai
        $schedules = \App\Models\Schedule::whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->get();

        // Susun data matrix biar gampang dibaca di Blade
        // Formatnya: $matrix[ID_PEGAWAI][TANGGAL] = SHIFT_ID
        $matrix = [];
        foreach ($schedules as $jadwal) {
            $tanggal = (int) date('j', strtotime($jadwal->tanggal));
            $matrix[$jadwal->pegawai_id][$tanggal] 
            = $jadwal->shift_id === null ? 0 : $jadwal->shift_id;
        }

        $hariDalamBulan = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        return view('pegawai.jadwal', compact('pegawai', 'pegawais', 'bulan', 'tahun', 'hariDalamBulan', 'matrix'));
    }

    public function storePresensi(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'image' => 'required',
            'lat' => 'required',
            'lng' => 'required',
        ]);

        $pegawai = Auth::guard('pegawai')->user();
        
        $jadwalHariIni = \App\Models\Schedule::with('shift')
            ->where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', today())
            ->first();

        if (!$jadwalHariIni) {
            return response()->json(['status' => 'error', 'message' => 'Jadwal tidak ditemukan!'], 400);
        }

        // 1. PROSES GAMBAR DARI WEBCAM
        $image_parts = explode(";base64,", $request->image);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = time() . '_' . $pegawai->nik . '.png';
        
        $path = public_path('presensi_pegawai');
        if (!\Illuminate\Support\Facades\File::exists($path)) {
            \Illuminate\Support\Facades\File::makeDirectory($path, 0777, true, true);
        }
        file_put_contents($path . '/' . $fileName, $image_base64);

        // 2. TANGKAP METADATA (ANTI-FRAUD)
        $ipAddress = $request->ip();
        $userAgent = $request->header('User-Agent');

        $presensi = \App\Models\Presence::where('pegawai_id', $pegawai->id)
            ->where('schedule_id', $jadwalHariIni->id)
            ->first();

        if ($presensi && !empty($presensi->waktu_absen)) {
            // ---- EKSEKUSI ABSEN PULANG ----
            $presensi->jam_pulang = now();
            $presensi->foto_pulang = $fileName;
            
            // Simpan koordinat pulang (Pastiin di DB lu ada kolom lat_pulang & lng_pulang, kalau namanya beda, sesuaikan ya bos)
            $presensi->lat_pulang = $request->lat;
            $presensi->lng_pulang = $request->lng;
            
            $presensi->save();

            return response()->json(['status' => 'success', 'message' => 'Absen Pulang berhasil dicatat! Hati-hati di jalan.']);
        } else {
            // ---- EKSEKUSI ABSEN MASUK ----
            $jamMasukShift = \Carbon\Carbon::parse($jadwalHariIni->shift->jam_masuk);
            
            // PAKE NAMA KOLOM YANG BENER DARI DB LU
            $menitToleransi = (int) ($jadwalHariIni->shift->toleransi_telat_masuk ?? 0);
            $batasToleransi = $jamMasukShift->copy()->addMinutes($menitToleransi);

            // UBAH JADI STRING (H:i:s)
            $jamAbsenSekarang = now()->format('H:i:s'); 
            $jamBatasToleransi = $batasToleransi->format('H:i:s');

            // ADU STRING
            $statusKehadiran = ($jamAbsenSekarang > $jamBatasToleransi) ? 'Telat' : 'Tepat Waktu';
            // ------------------------------------

            // TANGKAP RADAR IP & DEVICE
            $ipAddress = $request->ip();
            $userAgent = $request->header('User-Agent');

            if (!$presensi) {
                \App\Models\Presence::create([
                    'pegawai_id' => $pegawai->id,
                    'schedule_id' => $jadwalHariIni->id,
                    'waktu_absen' => now(),
                    'image_path' => $fileName,
                    'lat_absen' => $request->lat,
                    'lng_absen' => $request->lng,
                    'status_kehadiran' => $statusKehadiran,
                    'jenis_absen' => 'Masuk',
                    'is_offline' => 0,
                    'status_validasi' => 'Pending',
                    // SIMPAN KE DATABASE:
                    'ip_address' => $ipAddress,
                    'user_agent' => $userAgent
                ]);
            } else {
                $presensi->waktu_absen = now();
                $presensi->image_path = $fileName;
                $presensi->lat_absen = $request->lat;
                $presensi->lng_absen = $request->lng;
                $presensi->status_kehadiran = $statusKehadiran;
                // SIMPAN KE DATABASE:
                $presensi->ip_address = $ipAddress;
                $presensi->user_agent = $userAgent;
                $presensi->save();
            }

            return response()->json(['status' => 'success', 'message' => 'Absen Masuk berhasil dicatat! Selamat bertugas.']);
        }
    }

    public function riwayat(\Illuminate\Http\Request $request)
    {
        $pegawai = Auth::guard('pegawai')->user();
        
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $riwayat = \App\Models\Presence::with('schedule.shift')
            ->where('pegawai_id', $pegawai->id)
            ->whereMonth('waktu_absen', $bulan)
            ->whereYear('waktu_absen', $tahun)
            ->orderBy('waktu_absen', 'desc')
            ->paginate(7)->withQueryString()->onEachSide(1);

        return view('pegawai.riwayat', compact('pegawai', 'riwayat', 'bulan', 'tahun'));
    }

    public function faq()
    {
        return view('pegawai.faq');
    }

    public function pengumuman()
    {
        // Ambil semua pengumuman yang aktif
        $announcements = \App\Models\Announcement::where('is_active', 1)->latest()->get();
        return view('pegawai.pengumuman', compact('announcements'));
    }
}