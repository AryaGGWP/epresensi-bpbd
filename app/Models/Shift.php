<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_shift',
        'jam_masuk',
        'jam_pulang',
        'toleransi_telat_masuk',
        'toleransi_pulang_cepat',
    ];

    // Relasi: Satu Shift bisa dipakai di banyak Jadwal (Schedule)
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}