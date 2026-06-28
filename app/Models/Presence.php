<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    protected $guarded = ['id'];

    public function pegawai() {
        return $this->belongsTo(Pegawai::class);
    }

    public function schedule() {
        return $this->belongsTo(Schedule::class);
    }
}
