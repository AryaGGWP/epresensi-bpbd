<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Ambil SEMUA pegawai tanpa pandang bulu (termasuk lu dan Budiman)
        $pegawais = DB::table('pegawais')->get();
        $today = Carbon::create(2026, 7, 17);

        $this->command->info('Mereset jadwal lama dan membuat jadwal baru yang manusiawi...');

        // Hapus semua jadwal dan presensi khusus bulan Juli biar nggak duplikat
        DB::table('presences')->whereMonth('waktu_absen', 7)->delete();
        DB::table('schedules')->whereMonth('tanggal', 7)->delete();

        // Ambil ID Shift yang valid
        $shiftIds = DB::table('shifts')->pluck('id')->toArray();

        foreach ($pegawais as $peg) {
            for ($date = Carbon::create(2026, 7, 1); $date->lte(Carbon::create(2026, 7, 31)); $date->addDay()) {
                
                // SKENARIO LIBUR: Tiap hari ada peluang 25% pegawai ini libur
                $isLibur = rand(1, 100) <= 25; 
                
                // Set null kalau libur, biar sesuai sama kodingan controller lu
                $shiftId = $isLibur ? null : $shiftIds[array_rand($shiftIds)]; 

                $scheduleId = DB::table('schedules')->insertGetId([
                    'pegawai_id' => $peg->id,
                    'tanggal' => $date->format('Y-m-d'),
                    'shift_id' => $shiftId,
                    'status_kehadiran' => $isLibur ? 'Libur' : 'Hadir',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Bikin presensi HANYA JIKA bukan hari libur dan tanggalnya udah lewat
                if (!$isLibur && $date->lt($today)) {
                    $chance = rand(1, 100);
                    
                    if ($chance <= 90) { 
                        $jamMasuk = rand(7, 8);
                        $menitMasuk = rand(0, 59);
                        $waktuAbsen = $date->copy()->setTime($jamMasuk, $menitMasuk, rand(0, 59));
                        
                        $jamPulang = rand(16, 17);
                        $waktuPulang = $date->copy()->setTime($jamPulang, rand(0, 59), rand(0, 59));

                        $statusHadir = ($jamMasuk >= 8 && $menitMasuk > 0) ? 'Telat' : 'Tepat Waktu';

                        DB::table('presences')->insert([
                            'pegawai_id' => $peg->id,
                            'schedule_id' => $scheduleId,
                            'jenis_absen' => 'Masuk',
                            'lat_absen' => '-7.7956', 
                            'lng_absen' => '110.3695',
                            
                            // --- DUA BARIS INI YANG TADI KETINGGALAN ---
                            'image_path' => '-', 
                            'foto_pulang' => '-',
                            
                            'waktu_absen' => $waktuAbsen,
                            'status_kehadiran' => $statusHadir,
                            'status_validasi' => 'Approved', 
                            'jam_pulang' => $waktuPulang,
                            'is_offline' => 0,
                            'created_at' => $waktuAbsen,
                            'updated_at' => $waktuPulang,
                        ]);
                    } else { 
                        // Skenario 10% Izin
                        DB::table('schedules')->where('id', $scheduleId)->update([
                            'status_kehadiran' => 'Izin'
                        ]);
                    }
                }
            }
        }

        $this->command->info('Beres cuy! Semua pegawai udah punya jadwal, ada liburnya, dan presensi beres!');
    }
}