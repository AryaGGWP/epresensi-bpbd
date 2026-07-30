<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use Illuminate\Http\Request;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');
        $search = $request->search; // 1. Tangkap inputan pencarian dari blade
        
        // --- 1. QUERY TABEL (PAGINASI 10 DATA + FITUR SEARCH) ---
        $query = \App\Models\Schedule::with(['pegawai', 'shift', 'presence'])
            ->whereDate('tanggal', $tanggal);

        // 2. Kalau admin ngetik di kotak search, filter datanya
        if ($search) {
            $query->whereHas('pegawai', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        // 3. Eksekusi query tabel pakai paginasi
        $schedules = $query->paginate(8)->withQueryString()->onEachSide(1); // <-- FIX PAGINASI ERROR "Undefined offset: 1"


        // --- 2. QUERY STATISTIK (AMBIL SEMUA TANPA PAGINASI & TANPA SEARCH) ---
        $allSchedulesForStats = \App\Models\Schedule::with(['shift', 'presence'])
            ->whereDate('tanggal', $tanggal)
            ->get();

        $stats = ['hadir' => 0, 'telat' => 0, 'izin_sakit_alpa' => 0, 'belum_absen' => 0];
        $waktuSekarang = \Carbon\Carbon::now();
        $isHariIni = \Carbon\Carbon::parse($tanggal)->isToday();

        // Loop pakai data $allSchedulesForStats biar ngitungnya akurat 100% se-instansi
        foreach ($allSchedulesForStats as $schedule) {
            // CEK 1: Apakah dia lagi Libur?
            if (is_null($schedule->shift_id) || $schedule->status_kehadiran === 'Libur') {
                continue; // Skip hitungan statistik
            }

            // CEK 2: Jika ADA data presensi di database
            if ($schedule->presence) {
                $status = $schedule->presence->status_kehadiran;
                if (in_array($status, ['Hadir', 'Tepat Waktu'])) $stats['hadir']++;
                elseif ($status === 'Telat') $stats['telat']++;
                elseif (in_array($status, ['Sakit', 'Izin', 'Cuti', 'Alpa'])) $stats['izin_sakit_alpa']++;
            } 
            // CEK 3: Jika BELUM ADA data presensi
            else {
                // Logika Cerdas: Cek apakah jam pulang shift ini sudah lewat?
                $jamPulangShift = \Carbon\Carbon::parse($tanggal . ' ' . ($schedule->shift->jam_pulang ?? '17:00:00'));

                if (\Carbon\Carbon::parse($tanggal)->isBefore(today())) {
                    $stats['izin_sakit_alpa']++; // Auto Alpa karena hari udah lewat
                } elseif ($isHariIni && $waktuSekarang->greaterThan($jamPulangShift)) {
                    $stats['izin_sakit_alpa']++; // Auto Alpa karena jam shift udah lewat (Sesi Berakhir)
                } else {
                    $stats['belum_absen']++; // Memang belum absen (masih di dalam jam shift)
                }
            }
        }

        return view('admin.presences.index', compact('tanggal', 'schedules', 'stats', 'waktuSekarang', 'isHariIni'));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'status_kehadiran' => 'required|in:Masuk,Sakit,Izin,Alpa'
        ]);

        $schedule = \App\Models\Schedule::with(['pegawai', 'shift'])->findOrFail($request->schedule_id);
        $inputStatus = $request->status_kehadiran;

        try {
            $existingPresence = \App\Models\Presence::where('schedule_id', $schedule->id)->first();
            $jamMasukShift = $schedule->shift ? $schedule->shift->jam_masuk : '08:00:00';

            // --- LOGIKA CERDAS SKENARIO MATI LAMPU & HACKER ---
            if ($inputStatus === 'Masuk') {
                $statusDiDB = 'Tepat Waktu';
                $waktuAbsenFix = $schedule->tanggal . ' ' . $jamMasukShift;
            } else {
                $statusDiDB = $inputStatus;
                $waktuAbsenFix = $existingPresence ? $existingPresence->waktu_absen : ($schedule->tanggal . ' ' . $jamMasukShift);
            }

            if ($existingPresence) {
                \Illuminate\Support\Facades\DB::table('presences')
                    ->where('id', $existingPresence->id)
                    ->update([
                        'status_kehadiran' => $statusDiDB,
                        'waktu_absen' => $waktuAbsenFix, 
                        'status_validasi' => 'Pending',
                        'updated_at' => now(),
                    ]);
            } else {
                \Illuminate\Support\Facades\DB::table('presences')->insert([
                    'schedule_id' => $schedule->id,
                    'pegawai_id' => $schedule->pegawai_id,
                    'jenis_absen' => 'Masuk',
                    'waktu_absen' => $waktuAbsenFix,
                    'status_validasi' => 'Pending',
                    'image_path' => '-', 
                    'lat_absen' => 0,
                    'lng_absen' => 0,
                    'status_kehadiran' => $statusDiDB, 
                    'is_offline' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // --- FIX ERROR "ALPA" DI TABEL SCHEDULES ---
            $statusJadwal = $inputStatus;
            // Kalau Masuk atau Alpa, jadwal aslinya tetap kita itung "Hadir" biar DB gak ngamuk
            if ($inputStatus === 'Masuk' || $inputStatus === 'Alpa') {
                $statusJadwal = 'Hadir'; 
            }

            \Illuminate\Support\Facades\DB::table('schedules')
                ->where('id', $schedule->id)
                ->update(['status_kehadiran' => $statusJadwal]);

            return response()->json([
                'success' => true, 
                'message' => 'Status presensi ' . $schedule->pegawai->nama . ' berhasil diubah menjadi ' . $inputStatus . '!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'System Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $presence = Presence::with(['pegawai', 'schedule.shift'])->findOrFail($id);

        // Foto Masuk
        $fotoMasuk = ($presence->image_path && $presence->image_path !== '-') 
            ? asset('storage/' . $presence->image_path) 
            : 'https://ui-avatars.com/api/?name=No+Photo&background=random';

        // Foto Pulang (Kalau kosong, kita kirim URL gambar Tanda Tanya)
        $fotoPulang = ($presence->foto_pulang && $presence->foto_pulang !== '-') 
            ? asset('storage/' . $presence->foto_pulang) 
            : 'https://ui-avatars.com/api/?name=?&background=f87171&color=fff&size=512&font-size=0.6';

        // Hitung status pulang cepat buat di modal
        $waktuPulangPegawai = $presence->jam_pulang ? substr($presence->jam_pulang, 11, 8) : null;
        $jadwalPulang = $presence->schedule->shift->jam_pulang ?? '17:00:00';
        
        $statusPulang = 'Belum Absen Pulang';
        if ($waktuPulangPegawai) {
            // Tarik toleransi pulang cepat dari DB
            $menitToleransiPulang = (int) ($presence->schedule->shift->toleransi_pulang_cepat ?? 0);
            
            // Hitung batas aman pulang (misal 16:00 dikurangi 5 menit = 15:55)
            $batasAmanPulang = \Carbon\Carbon::parse($jadwalPulang)->subMinutes($menitToleransiPulang)->format('H:i:s');
            
            $statusPulang = ($waktuPulangPegawai < $batasAmanPulang) ? 'Pulang Cepat' : 'Tepat Waktu';
        }

        return response()->json([
            'success' => true,
            'data' => [
                'nama' => $presence->pegawai->nama,
                'nik' => $presence->pegawai->nik,
                'shift' => $presence->schedule?->shift?->nama_shift ?? 'Tanpa Shift', 
                'waktu_absen' => $presence->waktu_absen,
                'jam_pulang' => $presence->jam_pulang, // Kirim jam pulang
                'status_masuk' => $presence->status_kehadiran,
                'status_pulang' => $statusPulang, // Kirim status pulang
                'lat' => $presence->lat_absen,
                'lng' => $presence->lng_absen,
                'foto_masuk' => $fotoMasuk,
                'foto_pulang' => $fotoPulang, // Kirim foto pulang
                'ip_address' => $presence->ip_address ?? 'Gagal Mendeteksi IP',
                'device_info' => $presence->user_agent ?? 'Gagal Mendeteksi Perangkat' // <-- Ganti $presence->device_info jadi $presence->user_agent
            ]
        ]);
    }

    public function rekap(Request $request)
    {
        // Ambil bulan dan tahun dari request, default bulan ini
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        
        // Cari tau jumlah hari di bulan ini (misal: 28, 30, atau 31)
        $jumlahHari = \Carbon\Carbon::createFromDate($tahun, $bulan)->daysInMonth;
        
        // Ambil semua pegawai & pejabat
        $pegawais = \App\Models\Pegawai::all();
        $pejabats = \App\Models\Pejabat::all(); 

        // Ambil semua jadwal di bulan ini, lengkap sama presensinya, terus di-group per ID Pegawai
        $schedules = \App\Models\Schedule::with(['presence', 'shift'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get()
            ->groupBy('pegawai_id');

        return view('admin.presences.rekap', compact('bulan', 'tahun', 'jumlahHari', 'pegawais', 'schedules', 'pejabats'));
    }

    // Fungsi baru buat simpan pejabat dari modal TTD
    public function storePejabat(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
        ]);

        \App\Models\Pejabat::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'nip' => $request->nip ?? '-',
        ]);

        return back()->with('success', 'Penandatangan berhasil ditambahkan!');
    }

    // Fungsi buat hapus pejabat
    public function destroyPejabat($id)
    {
        \App\Models\Pejabat::findOrFail($id)->delete();
        return back()->with('success', 'Penandatangan berhasil dihapus!');
    }
}