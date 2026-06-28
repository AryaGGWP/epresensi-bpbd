<?php

namespace App\Models;

// Ini kunci pentingnya biar model bisa dikenali sama sistem Auth Laravel
use Illuminate\Foundation\Auth\User as Authenticatable; 

class Admin extends Authenticatable
{
    // Biar mass assignment aman
    protected $guarded = ['id'];
}