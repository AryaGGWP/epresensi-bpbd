<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;
    
    // Izinkan kolom-kolom ini buat disimpen
    protected $fillable = ['judul', 'isi_pesan', 'is_active'];
}