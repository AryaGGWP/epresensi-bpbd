<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // <-- Import ini

class Location extends Model
{
    use HasFactory, SoftDeletes; // <-- Panggil di sini

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'radius'
    ];
}