<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $guarded = ['id'];

    public function pegawai() {
        return $this->belongsTo(Pegawai::class);
    }

    public function presence() {
        return $this->hasOne(Presence::class);
    }

    public function shift() {
        return $this->belongsTo(Shift::class);
    }
}