<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shift;

class ShiftSeeder extends Seeder
{
    public function run()
    {
        $shifts = [
            [
                'nama_shift' => 'Shift 1',
                'jam_masuk' => '07:30:00',
                'jam_pulang' => '16:00:00',
                'toleransi_telat_masuk' => 15, // Kasih toleransi telat 15 menit, bisa diedit nanti
                'toleransi_pulang_cepat' => 0, // Nggak boleh pulang lebih cepat wkwk
            ],
            [
                'nama_shift' => 'Shift 2',
                'jam_masuk' => '14:00:00',
                'jam_pulang' => '22:30:00',
                'toleransi_telat_masuk' => 15,
                'toleransi_pulang_cepat' => 0,
            ],
        ];

        foreach ($shifts as $shift) {
            Shift::create($shift);
        }
    }
}